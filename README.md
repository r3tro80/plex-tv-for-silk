# piumaStream

A lightweight, multilingual, self-hosted web interface for Plex Media Server and live TV, designed for Amazon Echo Show and the Amazon Silk browser, also compatible with tablets, smartphones and desktop browsers.

Website: https://r3tro80.github.io/piumastream/ · Repository: `piumastream`.

[Italiano](README.it.md) · [Changelog](CHANGELOG.md) · [Security](SECURITY.md) · [Contributing](CONTRIBUTING.md)

## Features

- Plex browsing, search, continue watching and recently played.
- Movie and episode playback, resume, next episode and autoplay.
- Selectable transcoding quality, audio and subtitles.
- Watch-state controls, content information and library refresh.
- Compact folded-corner content menu (48 px artwork, 44 px touch target).
- Full-page fullscreen toggle with browser-dependent support.
- Ten configurable live TV slots, M3U import and individual stream URLs.
- Responsive layout, ten themes and five interface languages: English, Italian, French, German and Spanish.
- PHP-backed configuration and XML-based translations.

## Requirements

A PHP-enabled web server (PHP 8.2 recommended), a modern browser, and a reachable Plex Media Server for Plex features. TV requires authorized, browser-compatible streams. HLS.js and web fonts are loaded from external CDNs; native playback and browser compatibility vary. Plex transcoding capabilities depend on the server and account.

## Installation

Download `piumaStream-v1.1.0.zip` from the repository Releases section.

1. Copy the application files to a dedicated directory on your PHP web server (for example QNAP Web Station or an equivalent PHP hosting setup).
2. Copy `config.example.xml` to `config.xml` if you want to initialize manually; otherwise `config.php` creates defaults on first use. Grant the PHP process only the necessary write permissions.
3. Restrict access to the application to trusted users and deny direct HTTP access to `config.xml`. See [SECURITY.md](SECURITY.md). Verify the restriction on your actual server.
4. Open `index.html` through the web server, not as a local file.
5. Open Settings, enable Plex if desired, enter your server URL and token, select libraries and save. Configure TV slots or import an authorized M3U playlist if desired.

The browser must be able to reach Plex and the streams. CORS, mixed-content restrictions, codecs and DRM may prevent playback. No streams or personal credentials are supplied. Do not expose the app directly to the internet.

## Frequently asked questions

**How can I watch Plex on Amazon Echo Show using Silk?**

Host piumaStream on a PHP-enabled web server, open its address in Amazon Silk, and configure your reachable Plex Media Server in Settings. This is an independent browser-based interface, not an official Plex app or Alexa skill. Playback depends on browser and server capabilities.

**Can I watch live TV on Echo Show?**

Yes, with authorized browser-compatible streams configured in the ten TV slots or imported from an M3U playlist. DRM and other playback restrictions still apply.

**Is Amazon Silk required?**

No. The responsive interface is also designed for smartphones, tablets and desktop browsers.

## Languages

Copy `translator-template.xml` into `languages/` under the desired display name, set its `locale`, and fill in the `translation` elements. Preserve IDs, source strings and placeholders such as `{count}`. The language selector discovers valid XML files automatically. English is the fallback. Plex metadata is requested in the selected locale where supported; stored titles and summaries remain as supplied by Plex.

## Screenshots

Actual screenshots of version 1.1.0 and photographs of a physical Echo Show. Examples show a privately configured instance; third-party logos, artwork and media are not supplied as application assets. Private server and stream values are hidden.

![Desktop home – piumaStream theme](docs/assets/screenshots/01-home-desktop.webp)

![Home on a real Echo Show](docs/assets/screenshots/11-echo-show-home.webp)

[Content information – Azure theme](docs/assets/screenshots/02-content-information.webp) · [Plex playback – Azure theme](docs/assets/screenshots/03-plex-playback.webp) · [Live TV – Azure theme](docs/assets/screenshots/04-live-tv.webp) · [Settings and themes – Netflix theme (private values hidden)](docs/assets/screenshots/05-settings.webp) · [Series and seasons – Netflix theme](docs/assets/screenshots/06-series-browsing.webp) · [Compact landscape layout](docs/assets/screenshots/07-tablet-layout.webp) · [Portrait smartphone layout](docs/assets/screenshots/08-mobile-layout.webp) · [TV slots and playlist settings (stream addresses hidden)](docs/assets/screenshots/09-tv-settings.webp) · [Plex playback on a real Echo Show](docs/assets/screenshots/10-echo-show-playback.webp)

## License and attribution

Original project code is licensed under the [MIT License](LICENSE). Third-party assets are not relicensed. piumaStream is an independent open-source project and is not affiliated with, endorsed by, or sponsored by Plex or Amazon. Plex, Amazon, Echo Show, Amazon Silk and other third-party trademarks remain the property of their respective owners and are referenced only to identify compatibility. HLS.js and fonts are subject to their own licenses. Broadcaster SVG artwork from the private installation is not included in the example configuration pending rights review.

## Updating from 1.0.0

Back up the application and keep your existing private `config.xml`. Before starting, manually rename its opening and closing root tags to `piumastreamConfig` and, if desired, move `activeLanguage` and `activeTheme` to the top as shown in the example. If a preliminary Plex SVG uses `id="plex"`, change it to `tvg-id="plex"`. Replace the public application files and add `assets/` and `manifest.webmanifest`. The new graphite and soft cyan theme is the default for clean installs; existing selections remain unchanged. Select **piumaStream (Default)** in Settings and save to switch. The former amber palette remains available as **Plex** (the existing XML ID is retained). No migration of media or credentials is required. The manifest declares the icons and standalone launch mode; installation and fullscreen support depend on the browser and secure-context requirements. No offline service worker is included.

### Optional custom SVG logos

Add one `logo` element inside `svgLogos` for each custom SVG, using the `tvg-id` attribute and placing the SVG markup inside CDATA. TV logos are selected by matching the channel's TVG-ID. The reserved `tvg-id="plex"` identifies the optional Plex source logo; if it is missing or invalid, the button displays PLEX. See `config.example.xml` for the format. Only use authorized SVG artwork and do not publish private configuration files.
