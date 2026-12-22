# Plex & TV for Amazon Silk

A lightweight, multilingual, self-hosted web interface for Plex Media Server and live TV, designed for Amazon Echo Show and the Amazon Silk browser, also compatible with tablets, smartphones and desktop browsers.

[Download latest release](https://github.com/r3tro80/plex-tv-for-silk/releases/latest) · MIT License

[Italiano](README.it.md) · [Changelog](CHANGELOG.md) · [Security](SECURITY.md) · [Contributing](CONTRIBUTING.md)

## Features

- Plex browsing, search, continue watching and recently played.
- Movie and episode playback, resume, next episode and autoplay.
- Selectable transcoding quality, audio and subtitles.
- Watch-state controls, content information and library refresh.
- Ten configurable live TV slots, M3U import and individual stream URLs.
- Responsive layout, nine themes and five interface languages: English, Italian, French, German and Spanish.
- PHP-backed configuration and XML-based translations.

## Screenshot

Real photographs of Plex & TV running on Amazon Echo Show with Silk:

| Live TV on Echo Show | Plex playback on Echo Show |
|---|---|
| <a href="screenshots/11-echo-show-live-tv.webp"><img src="screenshots/11-echo-show-live-tv.webp" alt="Live TV on Echo Show" width="420"></a> | <a href="screenshots/12-echo-show-plex.webp"><img src="screenshots/12-echo-show-plex.webp" alt="Plex playback on Echo Show" width="420"></a> |

### Browser interface

| Plex library and viewing history | Plex episode player |
|---|---|
| <a href="screenshots/01-plex-home.webp"><img src="screenshots/01-plex-home.webp" alt="Plex library and viewing history" width="420"></a> | <a href="screenshots/03-plex-player.webp"><img src="screenshots/03-plex-player.webp" alt="Plex episode player" width="420"></a> |

| Live TV on desktop | Settings and themes |
|---|---|
| <a href="screenshots/05-live-tv-desktop.webp"><img src="screenshots/05-live-tv-desktop.webp" alt="Live TV on desktop" width="420"></a> | <a href="screenshots/02-settings.webp"><img src="screenshots/02-settings.webp" alt="Settings and themes" width="420"></a> |

<details>
<summary>More screenshots</summary>

| Movie information | Playback settings |
|---|---|
| <a href="screenshots/07-content-information.webp"><img src="screenshots/07-content-information.webp" alt="Movie information" width="420"></a> | <a href="screenshots/08-playback-settings.webp"><img src="screenshots/08-playback-settings.webp" alt="Playback settings" width="420"></a> |

| Live TV — Rai 1 | Live TV in a compact browser window |
|---|---|
| <a href="screenshots/04-live-tv-rai.webp"><img src="screenshots/04-live-tv-rai.webp" alt="Live TV — Rai 1" width="420"></a> | <a href="screenshots/06-live-tv-compact.webp"><img src="screenshots/06-live-tv-compact.webp" alt="Live TV in a compact browser window" width="420"></a> |

| Compact Plex player | Narrow responsive layout |
|---|---|
| <a href="screenshots/09-compact-player.webp"><img src="screenshots/09-compact-player.webp" alt="Compact Plex player" width="420"></a> | <a href="screenshots/10-mobile-layout.webp"><img src="screenshots/10-mobile-layout.webp" alt="Narrow responsive layout" width="420"></a> |

</details>

Screenshots are illustrative; media artwork, channel logos and video frames belong to their respective rights holders. Connection details are hidden.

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

## License and attribution

Original project code is licensed under the [MIT License](LICENSE). Third-party assets are not relicensed. Plex & TV is an independent project, not affiliated with Plex, Amazon or broadcasters. Their trademarks and third-party assets remain their owners' property. HLS.js and fonts are subject to their own licenses. Broadcaster SVG artwork from the private installation is not included in the example configuration pending rights review.
