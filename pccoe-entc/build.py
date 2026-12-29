"""Build and exercise the Apache document root using only Python and PHP CLI."""
from html import unescape
from http.cookiejar import CookieJar
from pathlib import Path
import re
import socket
import subprocess
import tempfile
import time
from urllib.error import HTTPError, URLError
from urllib.parse import urlencode, urlsplit, unquote
from urllib.request import build_opener, HTTPCookieProcessor, ProxyHandler
import xml.etree.ElementTree as ET
from zipfile import ZipFile, ZIP_DEFLATED

ROOT = Path(__file__).resolve().parent
DIST = ROOT / "dist"
ORIGIN = "https://entc.pccoepune.com/"
PHP = ["php", "-d", "date.timezone=Asia/Kolkata"]


def check(condition, message):
    if not condition:
        raise RuntimeError(message)


def smoke(site, pages, files):
    with socket.socket() as sock:
        sock.bind(("127.0.0.1", 0))
        address = f"127.0.0.1:{sock.getsockname()[1]}"
    client = build_opener(ProxyHandler({}), HTTPCookieProcessor(CookieJar()))

    def request(path, data=None, status=200):
        try:
            response = client.open("http://" + address + "/" + path,
                                   urlencode(data).encode() if data else None, timeout=5)
        except HTTPError as error:
            response = error
        with response:
            body = response.read().decode()
            check(response.code == status and "</html>" in body and
                  not re.search(r"(Warning|Deprecated|Notice|Fatal error):", body),
                  f"Bad response for {path}: {response.code} {body[:200]}")
            return body

    with tempfile.TemporaryFile() as log:
        server = subprocess.Popen(PHP + ["-d", "disable_functions=mail",
            "-d", "display_errors=1", "-d", "error_reporting=-1",
            "-d", "session.save_path=" + str(site.parent), "-S", address],
            cwd=site, stdout=log, stderr=log)
        try:
            for attempt in range(40):
                try:
                    request("")
                    break
                except URLError:
                    if server.poll() is not None or attempt == 39:
                        log.seek(0)
                        raise RuntimeError(log.read().decode())
                    time.sleep(.1)
            for page in sorted(pages | {"404.php"}):
                body = request(page, status=404 if page == "404.php" else 200)
                if page in pages:
                    check(f'href="{ORIGIN}{page}" rel="canonical"' in body, page)
                check(not re.search(r'https?://entc[.]pccoepune[.]com/(?:images|pdf)/', body),
                      f"{page}: legacy media URL")
                for attr, link in re.findall(r'(href|src|content)="([^"]+)"', body):
                    if link.startswith(ORIGIN):
                        link = link[len(ORIGIN):]
                    elif attr == "content" and not link.startswith('assets/'):
                        continue
                    url = urlsplit(unescape(link))
                    if not url.scheme and not url.netloc and url.path not in ('', '/'):
                        check(unquote(url.path).lstrip('/') in files, f'{page}: missing {link}')
            form = request("contact.php")
            token = re.search(r'name="csrf_token" type="hidden" value="([a-f0-9]+)"', form)[1]
            data = dict(send="", name="Test User", email="test@example.org",
                        message="Deployment test", subject="Test")
            check("security token was invalid" in request("contact.php", data), "CSRF")
            data["csrf_token"] = token
            check("Please enter a valid email" in request("contact.php", dict(data, email="bad")), "Validation")
            check("mail service is currently unavailable" in request("contact.php", data), "Mail fallback")
        finally:
            server.terminate()
            server.wait()


def public_media(files):
    # Only ship referenced public media, never old scripts, logs or staff documents.
    available = {p.relative_to(ROOT).as_posix()
                 for folder in ("assets/images", "assets/pdf")
                 for p in (ROOT / folder).rglob("*")
                 if p.is_file() and (p.suffix.lower() in {".jpg", ".jpeg", ".png", ".gif", ".webp", ".pdf"}
                                     or p == ROOT / "assets/images/team/person-placeholder.svg")}
    media = set()
    for name in files:
        if name.endswith(".php"):
            source = (ROOT / name).read_text(encoding="utf-8")
            for link in re.findall(r"""assets/(?:images|pdf)/[^"'?#]+""", source):
                path = unquote(unescape(link))
                check(path in available, f"{name}: missing or unsupported asset {path}")
                media.add(path)
    return media


def build():
    pages = {p.name for p in ROOT.glob("*.php")} - {"404.php"}
    urls = [node.text for node in ET.parse(ROOT / "sitemap.xml").iterfind(".//{*}loc")]
    check(sorted(urls) == sorted(ORIGIN + p for p in pages), "Sitemap mismatch")
    files = pages | {"404.php", ".htaccess", "robots.txt", "sitemap.xml",
        "includes/.htaccess", "partials/.htaccess", "includes/bootstrap.php",
        "includes/config.php", "partials/head.php", "partials/header.php", "partials/spotlight.php",
        "partials/sidebar.php", "partials/footer.php", "assets/css/main.css", "assets/css/elements.css", "assets/css/entc-style.css", "assets/js/main.js"}
    media = public_media(files)
    files.update(media)
    DIST.mkdir(exist_ok=True)
    with tempfile.TemporaryDirectory(dir=DIST) as tmp:
        archive = Path(tmp) / "pccoe-entc.zip"
        site = Path(tmp) / "public"
        with ZipFile(archive, "w", ZIP_DEFLATED) as bundle:
            for name in sorted(files):
                bundle.write(ROOT / name, name)
        with ZipFile(archive) as bundle:
            bundle.extractall(site)
        for name in sorted(files):
            if name.endswith(".php"):
                subprocess.run(PHP + ["-l", name], cwd=site, check=True, stdout=subprocess.DEVNULL)
        smoke(site, pages, files)
        (DIST / "local-media.txt").write_text("\n".join(sorted(media)) + "\n", encoding="utf-8")
        archive.replace(DIST / archive.name)
        print(f"Passed {len(pages)} pages, 404 and contact checks. {len(media)} local assets. Built dist/{archive.name}")


if __name__ == "__main__":
    build()
