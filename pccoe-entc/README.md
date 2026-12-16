# PCCOE E&TC department site

This site runs at the document root of https://entc.pccoepune.com/ on Apache 2.4 with PHP 8.2 or later. It needs PHP sessions and a writable session directory. No database, Composer or Node installation is required.

## Build and check

Run `python build.py` from this directory with Python 3.10+ and PHP CLI on PATH. The script creates a ZIP, extracts it into a temporary directory, lints the PHP, starts a loopback PHP server with mail disabled, and checks the sitemap, canonical URLs, page rendering, local links, 404 response, CSRF, form validation and mail fallback. Only a successful build replaces the release ZIP.

- Upload only `dist/pccoe-entc.zip`. It contains the document root, including three .htaccess files. Keep the build directory, source checkout, guides, demos and tests outside the public web root.
- The ZIP includes every public image and PDF referenced by the PHP templates. See `dist/local-media.txt` for exact paths. No separate legacy media folders are required. External services such as Google Fonts, Bootstrap, YouTube and Maps still require connectivity.
- The separate `assets/faculty-portal/` source uses relative document links. It is excluded from the public ZIP along with unused media, logs and legacy scripts. Keep staff files outside the public document root unless the server enforces authentication for the portal and its downloads.
- Use literal paths such as `assets/images/example.webp` and `assets/pdf/Example%20File.pdf` in PHP templates. The build checks filename case and supports JPG, JPEG, PNG, GIF, WebP and PDF. Extend public_media() for additional types or dynamically generated paths.
- When adding a page, update sitemap.xml and navigation. Update ASSET_VERSION in includes/config.php after changing CSS or JS.

## Release

1. Back up the current document root and server configuration. Prepare a staging document root. If legacy media URLs are bookmarked externally, retain their existing files or configure redirects to the matching assets/ paths.
2. Enable PHP handling, mod_dir and mod_rewrite. Allow the included .htaccess directives (FileInfo, Indexes, Options and AuthConfig). Enable mod_headers for the response headers. Disable MultiViews and enforce HTTPS at the host. If overrides are unavailable, apply equivalent rules in the virtual host, including denying HTTP access to includes/ and partials/.
3. Set PHP display_errors=Off, log_errors=On, date.timezone=Asia/Kolkata and session.cookie_secure=1 under HTTPS. Configure the host mail transport for PHP mail() with sender no-reply@entc.pccoepune.com. Check DEPT_EMAIL in includes/config.php before going live. Without mail transport, visitors see the direct email address and the server does not store their inquiry.
4. Extract the ZIP into staging with hidden files intact. Keep code read-only to the web process. Verify the server executes PHP. Check / and /contact.php return 200, /about.html redirects to /about.php with 301, /includes/config.php and /partials/header.php return 403, and /missing/path returns a styled 404. Check both logos, faculty photos and PDF downloads. Verify delivery with an authorized test inquiry. The PHP CLI checks do not exercise Apache rules or real delivery.
5. Switch the document root to the verified release, clear any host caches and repeat the HTTP checks. Restore the previous document root and configuration if checks fail.

For another domain or a subdirectory, adapt the root-relative Apache rules, 404 base URL, canonical origin, sitemap, robots.txt, build checks, and sender before deploying.
