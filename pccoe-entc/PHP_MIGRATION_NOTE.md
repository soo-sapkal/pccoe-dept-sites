# PHP migration status

The 28 public pages and the custom error page already use PHP. See [README.md](README.md) for the build, host requirements, media inventory and rollout checks.

Shared templates live in `partials/`. The navigation and metadata defaults live in `includes/config.php`. Contact form validation and delivery live in `contact.php`, with session and CSRF helpers in `includes/bootstrap.php`. Legacy HTML redirects are in `.htaccess`.
