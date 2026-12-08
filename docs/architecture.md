# Stack

- **CMS:** WordPress 6.x (block theme, Site Editor) - every text and image editable from wp-admin.
- **Database:** SQLite (bundled) - no MySQL container needed. On shared hosting with MySQL, standard WordPress works; the theme is database-agnostic.
- **Forms:** Contact Form 7 (bundled, auto-seeded property-inquiry form).
- **Proxy:** Caddy 2 - automatic HTTPS, security headers, gzip.
- **CI:** GitHub Actions builds the image and gates on a Trivy scan (fails on HIGH/CRITICAL).
