# Plex & TV for Amazon Silk

A lightweight, multilingual, self-hosted web interface for Plex Media Server and live TV, designed for Amazon Echo Show and the Amazon Silk browser, also compatible with tablets, smartphones and desktop browsers.

Repository: `plex-tv-for-silk`.

[Italiano](README.it.md) · [Changelog](CHANGELOG.md) · [Security](SECURITY.md) · [Contributing](CONTRIBUTING.md)

## Features

- Plex browsing, search, continue watching and recently played.
- Movie and episode playback, resume, next episode and autoplay.
- Selectable transcoding quality, audio and subtitles.
- Watch-state controls, content information and library refresh.
- Ten configurable live TV slots, M3U import and individual stream URLs.
- Responsive layout, nine themes and five interface languages: English, Italian, French, German and Spanish.
- PHP-backed configuration and XML-based translations.

## Requirements

A PHP-enabled web server (PHP 8.2 recommended), a modern browser, and a reachable Plex Media Server for Plex features. TV requires authorized, browser-compatible streams. HLS.js and web fonts are loaded from external CDNs; native playback and browser compatibility vary. Plex transcoding capabilities depend on the server and account.

## Installation

Download `Plex-TV-for-Silk-v1.0.0.zip` from the repository Releases section when available.

1. Copy the application files to a dedicated directory on your PHP web server (for example QNAP Web Station or an equivalent PHP hosting setup).
2. Copy `config.example.xml` to `config.xml` if you want to initialize manually; otherwise `config.php` creates defaults on first use. Grant the PHP process only the necessary write permissions.
3. Restrict access to the application to trusted users and deny direct HTTP access to `config.xml`. See [SECURITY.md](SECURITY.md). Verify the restriction on your actual server.
4. Open `index.html` through the web server, not as a local file.
5. Open Settings, enable Plex if desired, enter your server URL and token, select libraries and save. Configure TV slots or import an authorized M3U playlist if desired.

The browser must be able to reach Plex and the streams. CORS, mixed-content restrictions, codecs and DRM may prevent playback. No streams or personal credentials are supplied. Do not expose the app directly to the internet.

## Frequently asked questions

**How can I watch Plex on Amazon Echo Show using Silk?**

Host Plex & TV on a PHP-enabled web server, open its address in Amazon Silk, and configure your reachable Plex Media Server in Settings. This is an independent browser-based interface, not an official Plex app or Alexa skill. Playback depends on browser and server capabilities.

**Can I watch live TV on Echo Show?**

Yes, with authorized browser-compatible streams configured in the ten TV slots or imported from an M3U playlist. DRM and other playback restrictions still apply.

**Is Amazon Silk required?**

No. The responsive interface is also designed for smartphones, tablets and desktop browsers.

## Languages

Copy `translator-template.xml` into `languages/` under the desired display name, set its `locale`, and fill in the `translation` elements. Preserve IDs, source strings and placeholders such as `{count}`. The language selector discovers valid XML files automatically. English is the fallback. Plex metadata is requested in the selected locale where supported; stored titles and summaries remain as supplied by Plex.

## Screenshots

Screenshots will be added after review using non-private demonstration content.

## License and attribution

Original project code is licensed under the [MIT License](LICENSE). Third-party assets are not relicensed. Plex & TV is an independent project, not affiliated with Plex, Amazon or broadcasters. Their trademarks and third-party assets remain their owners' property. HLS.js and fonts are subject to their own licenses. Broadcaster SVG artwork from the private installation is not included in the example configuration pending rights review.
