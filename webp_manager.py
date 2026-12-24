#!/usr/bin/env python3
"""
Unified Image Format & Size Audit + WebP Conversion Script
Supports Phase 1 (pccoe-entc), Phase 2 (pccoe-aiml), Phase 3 (pccoe-mca), or --site all.

Usage examples:
  python webp_manager.py --site entc --mode audit
  python webp_manager.py --site entc --mode audit --csv-out layout-audit/entc-images.csv
  python webp_manager.py --site entc --mode convert --scope active --max-width 1920
  python webp_manager.py --site entc --mode convert --scope active --update-refs
  python webp_manager.py --site entc --mode convert --scope all --max-width 1920 --update-refs
"""

import argparse
import csv
import json
import os
import re
import sys
import urllib.parse
from concurrent.futures import ThreadPoolExecutor
from pathlib import Path
from typing import Dict, List, Optional, Set, Tuple

try:
    from PIL import Image, ImageOps
except ImportError as exc:
    sys.stderr.write(
        "Pillow is required. Install with: pip install Pillow\n"
    )
    raise SystemExit(1) from exc


SITE_MAP: Dict[str, str] = {
    "entc": "pccoe-entc",
    "aiml": "pccoe-aiml",
    "mca": "pccoe-mca",
}

RASTER_CONVERTIBLE_EXTS = {".png", ".jpg", ".jpeg", ".bmp", ".tiff", ".tif", ".avif"}
ALL_IMAGE_EXTS = RASTER_CONVERTIBLE_EXTS | {".webp", ".gif", ".svg", ".ico"}
CODE_EXTS = {".php", ".css", ".js", ".html", ".htm"}

# Scratch/archive directories excluded from active-site code & asset scans
EXCLUDED_DIR_NAMES = {
    ".git",
    "node_modules",
    "dist",
    "pages_to_work_on",
    "qa-evidence",
    "tests",
    "vendor",
}
EXCLUDED_REL_FILES = {
    "assets/images/index.php",
}

IMG_REF_REGEX = re.compile(
    r"""(?P<path>(?:assets|images|img|uploads|media)/[^"'()<>\r\n]+?\.(?:png|jpe?g|gif|webp|svg|bmp|tiff?|ico|avif)|[A-Za-z0-9_./%-]+\.(?:png|jpe?g|gif|webp|svg|bmp|tiff?|ico|avif))""",
    re.IGNORECASE,
)


def is_excluded(rel_posix: str) -> bool:
    parts = rel_posix.split("/")
    if any(part in EXCLUDED_DIR_NAMES for part in parts[:-1]):
        return True
    if rel_posix in EXCLUDED_REL_FILES:
        return True
    if parts[0] == "assets" and rel_posix.endswith(".php"):
        return True
    return False


def iter_code_files(site_dir: Path) -> List[Path]:
    files: List[Path] = []
    for p in site_dir.rglob("*"):
        if not p.is_file() or p.suffix.lower() not in CODE_EXTS:
            continue
        rel = p.relative_to(site_dir).as_posix()
        if is_excluded(rel):
            continue
        files.append(p)
    return sorted(files)


def collect_code_references(site_dir: Path) -> Tuple[Dict[str, Set[str]], List[Tuple[str, str]]]:
    """
    Return:
      - ref_map: relative asset POSIX path -> set of referencing relative code file paths
      - unresolved_refs: list of (code_file_rel, matched_ref) where local asset file wasn't found
    """
    ref_map: Dict[str, Set[str]] = {}
    unresolved: List[Tuple[str, str]] = []

    for code_file in iter_code_files(site_dir):
        rel_code = code_file.relative_to(site_dir).as_posix()
        txt = code_file.read_text(encoding="utf-8", errors="ignore")
        for m in IMG_REF_REGEX.finditer(txt):
            raw = m.group("path")
            if raw.startswith("//") or raw.startswith("http:") or raw.startswith("https:"):
                continue
            clean = urllib.parse.unquote(raw).lstrip("./")
            candidate = site_dir / clean
            if not candidate.exists():
                candidate = code_file.parent / urllib.parse.unquote(raw)
            if candidate.exists() and candidate.is_file():
                try:
                    rel_asset = candidate.resolve().relative_to(site_dir.resolve()).as_posix()
                except ValueError:
                    continue
                ref_map.setdefault(rel_asset, set()).add(rel_code)
            else:
                unresolved.append((rel_code, raw))

    return ref_map, unresolved


def inspect_image(path: Path) -> Dict[str, object]:
    ext = path.suffix.lower()
    size_bytes = path.stat().st_size
    width: Optional[int] = None
    height: Optional[int] = None
    is_animated = False
    mode = ""

    if ext != ".svg":
        try:
            with Image.open(path) as img:
                width, height = img.size
                mode = img.mode
                is_animated = (img.format == "GIF") and bool(
                    getattr(img, "is_animated", False) and getattr(img, "n_frames", 1) > 1
                )
        except Exception:
            pass

    return {
        "ext": ext,
        "size_bytes": size_bytes,
        "size_kb": round(size_bytes / 1024, 1),
        "width": width,
        "height": height,
        "mode": mode,
        "is_animated": is_animated,
    }


def scan_site_images(
    site_dir: Path,
    scan_root_extras: bool = False,
) -> Tuple[List[Dict[str, object]], Dict[str, Set[str]], List[Tuple[str, str]]]:
    ref_map, unresolved = collect_code_references(site_dir)
    records: List[Dict[str, object]] = []

    search_roots = [site_dir] if scan_root_extras else [site_dir / "assets"]
    seen_paths: Set[Path] = set()

    for root in search_roots:
        if not root.exists():
            continue
        for p in sorted(root.rglob("*")):
            if not p.is_file() or p.suffix.lower() not in ALL_IMAGE_EXTS:
                continue
            resolved = p.resolve()
            if resolved in seen_paths:
                continue
            seen_paths.add(resolved)

            rel = p.relative_to(site_dir).as_posix()
            if not scan_root_extras and is_excluded(rel):
                continue

            info = inspect_image(p)
            webp_sibling = p.with_suffix(".webp")
            has_webp_sibling = p.suffix.lower() != ".webp" and webp_sibling.exists()
            used_by = sorted(ref_map.get(rel, set()))

            status = "webp"
            if info["ext"] == ".svg":
                status = "svg_vector"
            elif info["ext"] == ".gif":
                status = "gif_animated" if info["is_animated"] else ("has_webp" if has_webp_sibling else "needs_webp")
            elif info["ext"] == ".ico":
                status = "ico_favicon"
            elif info["ext"] != ".webp":
                status = "has_webp" if has_webp_sibling else "needs_webp"

            records.append({
                "site": site_dir.name,
                "path": rel,
                "abs_path": str(p),
                "webp_target": webp_sibling.relative_to(site_dir).as_posix(),
                "has_webp_sibling": has_webp_sibling,
                "status": status,
                "active_in_code": len(used_by) > 0,
                "ref_count": len(used_by),
                "used_by": used_by,
                **info,
            })

    return records, ref_map, unresolved


def convert_to_webp(
    src_path: Path,
    dst_path: Path,
    quality: int = 85,
    max_width: int = 0,
    convert_animated: bool = False,
) -> Tuple[bool, str]:
    try:
        with Image.open(src_path) as img:
            is_animated = (img.format == "GIF") and bool(
                getattr(img, "is_animated", False) and getattr(img, "n_frames", 1) > 1
            )
            if is_animated and not convert_animated:
                return False, "skipped animated GIF"

            img = ImageOps.exif_transpose(img)
            if max_width > 0 and img.width > max_width:
                new_h = max(1, int(round(img.height * (max_width / img.width))))
                img = img.resize((max_width, new_h), Image.Resampling.LANCZOS)

            has_alpha = img.mode in ("RGBA", "LA", "P") and (
                img.mode != "P" or "transparency" in img.info
            )
            if has_alpha:
                img = img.convert("RGBA")
            elif img.mode != "RGB":
                img = img.convert("RGB")

            # Use lossless WebP for small UI graphics/icons with transparency if compact
            use_lossless = has_alpha and src_path.stat().st_size <= 60 * 1024
            img.save(
                dst_path,
                format="WEBP",
                quality=quality,
                method=4,
                lossless=use_lossless,
            )
        return True, "lossless" if use_lossless else f"q={quality}"
    except Exception as exc:
        return False, f"error: {exc}"


def optimize_existing_webp(
    webp_path: Path,
    quality: int = 85,
    max_width: int = 1920,
    min_size_kb: float = 250.0,
) -> Tuple[bool, int, int, str]:
    """
    Downscale and recompress an existing oversized .webp file in place
    if its width exceeds max_width or its file size exceeds min_size_kb.
    Returns (changed, old_bytes, new_bytes, note).
    """
    old_bytes = webp_path.stat().st_size
    try:
        with Image.open(webp_path) as img:
            if img.format == "GIF" and getattr(img, "is_animated", False) and getattr(img, "n_frames", 1) > 1:
                return False, old_bytes, old_bytes, "skipped animated webp"
            w, h = img.size
            needs_resize = max_width > 0 and w > max_width
            needs_recompress = (old_bytes / 1024.0) > min_size_kb
            if not needs_resize and not needs_recompress:
                return False, old_bytes, old_bytes, "within limits"

            img = ImageOps.exif_transpose(img)
            if needs_resize:
                new_h = max(1, int(round(h * (max_width / w))))
                img = img.resize((max_width, new_h), Image.Resampling.LANCZOS)

            has_alpha = img.mode in ("RGBA", "LA", "P")
            if has_alpha:
                img = img.convert("RGBA")
            elif img.mode != "RGB":
                img = img.convert("RGB")

            tmp_path = webp_path.with_suffix(".tmp.webp")
            img.save(tmp_path, format="WEBP", quality=quality, method=4)
            new_bytes = tmp_path.stat().st_size
            if new_bytes < old_bytes:
                tmp_path.replace(webp_path)
                return True, old_bytes, new_bytes, f"{w}x{h}->{img.width}x{img.height}"
            tmp_path.unlink(missing_ok=True)
            return False, old_bytes, old_bytes, "already optimal or smaller"
    except Exception as exc:
        return False, old_bytes, old_bytes, f"error: {exc}"


def update_code_references(
    site_dir: Path,
    converted_rel_paths: Set[str],
    dry_run: bool = False,
) -> List[Tuple[str, int]]:
    """
    Update .php/.css/.js/.html references from .png/.jpg/.jpeg/.gif to .webp
    only when the target .webp exists on disk and the asset was in converted_rel_paths
    (or already had a .webp sibling in target set).
    """
    updated_files: List[Tuple[str, int]] = []
    for code_file in iter_code_files(site_dir):
        rel_code = code_file.relative_to(site_dir).as_posix()
        txt = code_file.read_text(encoding="utf-8", errors="ignore")
        replacements = 0

        def _replace(match: re.Match) -> str:
            nonlocal replacements
            raw = match.group("path")
            if raw.startswith("//") or raw.startswith("http:") or raw.startswith("https:"):
                return raw
            ext = Path(raw).suffix.lower()
            if ext not in RASTER_CONVERTIBLE_EXTS | {".gif"}:
                return raw
            clean = urllib.parse.unquote(raw).lstrip("./")
            candidate = site_dir / clean
            if not candidate.exists():
                candidate = code_file.parent / urllib.parse.unquote(raw)
            if not candidate.exists():
                return raw
            try:
                rel_asset = candidate.resolve().relative_to(site_dir.resolve()).as_posix()
            except ValueError:
                return raw
            webp_candidate = candidate.with_suffix(".webp")
            if rel_asset in converted_rel_paths and webp_candidate.exists():
                replacements += 1
                return str(Path(raw).with_suffix(".webp")).replace("\\", "/")
            return raw

        new_txt = IMG_REF_REGEX.sub(_replace, txt)
        if replacements > 0:
            if not dry_run:
                code_file.write_text(new_txt, encoding="utf-8")
            updated_files.append((rel_code, replacements))
    return updated_files


def print_audit_summary(
    site_name: str,
    records: List[Dict[str, object]],
    size_limit_kb: float,
    width_limit: int,
) -> None:
    ext_counts: Dict[str, int] = {}
    ext_mb: Dict[str, float] = {}
    for r in records:
        ext = str(r["ext"])
        ext_counts[ext] = ext_counts.get(ext, 0) + 1
        ext_mb[ext] = ext_mb.get(ext, 0.0) + float(r["size_bytes"]) / 1048576.0

    has_sib_active = [r for r in records if r["status"] == "has_webp" and r["active_in_code"]]
    has_sib_unused = [r for r in records if r["status"] == "has_webp" and not r["active_in_code"]]
    needs_active = [r for r in records if r["status"] == "needs_webp" and r["active_in_code"]]
    needs_unused = [r for r in records if r["status"] == "needs_webp" and not r["active_in_code"]]
    oversized = [
        r for r in records
        if r["active_in_code"] and (
            float(r["size_kb"]) > size_limit_kb
            or (r["width"] is not None and int(r["width"]) > width_limit)
        )
    ]

    total_mb = sum(ext_mb.values())
    print(f"\n==================== {site_name.upper()} IMAGE AUDIT ====================")
    print(f"Total image files (under assets/): {len(records)} ({total_mb:.2f} MB)")
    print("Format breakdown:")
    for ext in sorted(ext_counts):
        print(f"  {ext:6s}: {ext_counts[ext]:4d} files | {ext_mb[ext]:6.2f} MB")

    print(f"\nNon-WebP images WITH existing .webp sibling: {len(has_sib_active) + len(has_sib_unused)}")
    print(f"  - Still referenced by old ext in code: {len(has_sib_active)}")
    for r in has_sib_active[:20]:
        print(f"      {r['path']} ({r['size_kb']} KB) -> refs: {r['used_by']}")
    print(f"  - Unreferenced leftovers (safe to prune after verify): {len(has_sib_unused)}")

    print(f"\nNon-WebP images WITHOUT .webp counterpart: {len(needs_active) + len(needs_unused)}")
    print(f"  - Active (referenced in code): {len(needs_active)}")
    for r in sorted(needs_active, key=lambda x: -float(x["size_kb"]))[:25]:
        dims = f"{r['width']}x{r['height']}" if r["width"] else "n/a"
        print(f"      {r['size_kb']:7.1f} KB | {dims:11s} | {r['path']} | {r['used_by'][:2]}")
    if len(needs_active) > 25:
        print(f"      ... (+{len(needs_active) - 25} more active non-WebP images)")
    print(f"  - Unreferenced (not referenced in active PHP/CSS/JS): {len(needs_unused)}")

    print(f"\nOversized ACTIVE images (>{size_limit_kb:.0f} KB or >{width_limit}px wide): {len(oversized)}")
    for r in sorted(oversized, key=lambda x: -float(x["size_kb"]))[:20]:
        dims = f"{r['width']}x{r['height']}" if r["width"] else "n/a"
        print(f"  {r['size_kb']:7.1f} KB | {dims:11s} | {r['ext']:5s} | {r['path']}")


def write_csv_report(csv_path: Path, records: List[Dict[str, object]]) -> None:
    csv_path.parent.mkdir(parents=True, exist_ok=True)
    fields = [
        "site", "path", "ext", "size_kb", "width", "height", "is_animated",
        "status", "has_webp_sibling", "active_in_code", "ref_count", "used_by",
    ]
    with csv_path.open("w", newline="", encoding="utf-8") as f:
        writer = csv.DictWriter(f, fieldnames=fields)
        writer.writeheader()
        for r in records:
            row = {k: r.get(k) for k in fields}
            row["used_by"] = "; ".join(r.get("used_by", []))
            writer.writerow(row)


def main() -> None:
    parser = argparse.ArgumentParser(description="Audit image sizes/formats and convert non-WebP images to WebP.")
    parser.add_argument("--site", choices=["entc", "aiml", "mca", "all"], required=True, help="Target site phase.")
    parser.add_argument("--mode", choices=["audit", "convert"], default="audit", help="audit (default) or convert.")
    parser.add_argument("--scope", choices=["active", "all"], default="active", help="Convert active code-referenced images only, or all images under assets/.")
    parser.add_argument("--quality", type=int, default=85, help="WebP quality (1-100, default 85).")
    parser.add_argument("--max-width", type=int, default=1920, help="Resize images wider than N px (0 to disable, default 1920).")
    parser.add_argument("--size-limit-kb", type=float, default=200.0, help="Flag active images larger than this KB threshold in audit.")
    parser.add_argument("--width-limit", type=int, default=1920, help="Flag active images wider than this px threshold in audit.")
    parser.add_argument("--update-refs", action="store_true", help="Also rewrite .php/.css/.js/.html references to .webp during convert.")
    parser.add_argument("--delete-originals", action="store_true", help="Delete original non-WebP file after verified conversion.")
    parser.add_argument("--convert-animated", action="store_true", help="Also convert animated GIFs (skipped by default).")
    parser.add_argument("--optimize-webp", action="store_true", help="Downscale/recompress existing oversized .webp images (>max-width or >size-limit-kb).")
    parser.add_argument("--scan-root-extras", action="store_true", help="Include root/dist/scratch directories during audit.")
    parser.add_argument("--csv-out", type=Path, help="Optional CSV output path.")
    parser.add_argument("--json-out", type=Path, help="Optional JSON output path.")
    args = parser.parse_args()

    repo_root = Path(__file__).resolve().parent
    sites = ["entc", "aiml", "mca"] if args.site == "all" else [args.site]
    all_records: List[Dict[str, object]] = []

    for site_key in sites:
        site_dir = repo_root / SITE_MAP[site_key]
        if not site_dir.exists():
            print(f"Skipping missing site directory: {site_dir}")
            continue

        records, _, unresolved = scan_site_images(site_dir, scan_root_extras=args.scan_root_extras)
        all_records.extend(records)
        print_audit_summary(SITE_MAP[site_key], records, args.size_limit_kb, args.width_limit)

        if args.mode == "convert":
            to_convert = [
                r for r in records
                if r["status"] == "needs_webp" and (args.scope == "all" or r["active_in_code"])
            ]
            already_webp_targets: Set[str] = {
                str(r["path"]) for r in records if r["status"] == "has_webp" and r["active_in_code"]
            }
            converted_paths: Set[str] = set(already_webp_targets)
            converted_ok = 0
            saved_bytes = 0

            print(f"\nConverting {len(to_convert)} images in {SITE_MAP[site_key]} (scope={args.scope})...", flush=True)

            def _convert_one(r: Dict[str, object]) -> Tuple[bool, str, int, str]:
                src = Path(str(r["abs_path"]))
                dst = src.with_suffix(".webp")
                ok, note = convert_to_webp(
                    src,
                    dst,
                    quality=args.quality,
                    max_width=args.max_width,
                    convert_animated=args.convert_animated,
                )
                if ok and dst.exists():
                    old_sz = src.stat().st_size
                    new_sz = dst.stat().st_size
                    if args.delete_originals:
                        src.unlink()
                    return True, str(r["path"]), old_sz - new_sz, note
                return False, str(r["path"]), 0, note

            with ThreadPoolExecutor(max_workers=4) as ex:
                for ok, rel_p, delta, note in ex.map(_convert_one, to_convert):
                    if ok:
                        converted_ok += 1
                        converted_paths.add(rel_p)
                        saved_bytes += delta
                    else:
                        print(f"  [SKIP] {rel_p}: {note}", flush=True)

            print(f"Converted {converted_ok}/{len(to_convert)} files. Net size savings: {saved_bytes / 1048576:.2f} MB.")

            if args.optimize_webp:
                webp_candidates = [
                    r for r in records
                    if r["ext"] == ".webp" and (args.scope == "all" or r["active_in_code"])
                ]
                opt_cnt = 0
                opt_saved = 0
                for r in webp_candidates:
                    wp = Path(str(r["abs_path"]))
                    changed, ob, nb, note = optimize_existing_webp(
                        wp,
                        quality=args.quality,
                        max_width=args.max_width,
                        min_size_kb=args.size_limit_kb,
                    )
                    if changed:
                        opt_cnt += 1
                        opt_saved += (ob - nb)
                        print(f"  [OPT-WEBP] {r['path']}: {ob/1024:.1f}KB -> {nb/1024:.1f}KB ({note})")
                print(f"Optimized {opt_cnt} existing oversized .webp files. Extra savings: {opt_saved / 1048576:.2f} MB.")

            if args.update_refs:
                updated = update_code_references(site_dir, converted_paths, dry_run=False)
                print(f"Updated references in {len(updated)} files:")
                for rel_code, cnt in updated:
                    print(f"  {rel_code}: {cnt} refs updated")

    if args.csv_out:
        write_csv_report(args.csv_out, all_records)
        print(f"\nWrote CSV report: {args.csv_out}")
    if args.json_out:
        args.json_out.parent.mkdir(parents=True, exist_ok=True)
        args.json_out.write_text(json.dumps(all_records, indent=2), encoding="utf-8")
        print(f"Wrote JSON report: {args.json_out}")


if __name__ == "__main__":
    main()
