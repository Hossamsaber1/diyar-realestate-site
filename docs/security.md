# Security

- Automatic HTTPS + CSP/security headers (Caddy and app level).
- Login rate limiting, neutral login errors, XML-RPC off, author-enumeration blocked (mu-plugin).
- `DISALLOW_FILE_EDIT`, minor core auto-updates, non-public database directory, no directory indexes.
- Trivy scan gate in CI. Fonts bundled locally (no third-party requests).
