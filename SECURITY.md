# Security

This application is intended for a trusted private network. It does not provide its own authentication or per-user authorization. The configuration endpoint returns the Plex token to the browser, and the save endpoint is not an authentication boundary. Anyone with access to the app may obtain credentials or change settings. Origin checks are not a substitute for authentication.

- Do not expose the application directly to the internet. Use a trusted LAN or VPN and restrict access at the web server or reverse proxy. Use HTTPS where appropriate.
- Deny direct HTTP access to `config.xml` and backups. The supplied `.htaccess` is Apache-specific and may be ignored; verify an actual HTTP request is denied. Configure equivalent rules for other servers.
- Never commit `config.xml`, tokens, private URLs or logs. If a token is exposed, revoke it and remove it from repository history.
- Use only trusted playlists and SVG assets. Review third-party CDN dependencies before production deployment.
- Report vulnerabilities privately to the maintainer; do not include credentials in public issues. A public reporting contact has not yet been configured.

No independent security audit has been performed.
