# Validation — piumaStream 1.1.0

## Completed

- Base: the 1.0.0 repository ZIP plus the confirmed fullscreen update (index, five language XML files and translation template).
- Node syntax checks on inline JavaScript.
- Isolated JavaScript test: all ten themes apply the expected CSS variables and selected state; switching back to graphite works.
- Fresh default configuration XML is semantically identical to the defaults embedded in config.php; new theme is first and active, ten channel slots are blank and no credentials are supplied.
- All five language files and the translator template share 223 unique, identical source IDs; English fallback covers all IDs.
- The fullscreen implementation is unchanged from the confirmed patch.
- HTML local paths and IDs, vector/raster assets, manifest icon sizes and sitemap validate.
- Soft cyan controls use dark foreground text for contrast.
- Independent attribution and private-network notice are present in the five languages, documentation and website.
- The old embedded Plex graphic is absent from both packages. A private SVG can be supplied in config.xml with reserved TVG-ID "plex"; the default and invalid-logo fallback is plain PLEX.
- Isolated JavaScript tests cover the four header states, optional logo validation/fallback, and channel toolbar distribution. These are mocks, not a full browser run.

- Final index supplied by the maintainer after testing; preserved byte-for-byte. CSS and SVG checked for 44 px hit target, 48 px artwork, disabled SVG pointer events and the help cursor.
- Nine current screenshots and two actual Echo Show photos supplied by the maintainer; two settings screenshots redacted before public packaging.

## Before publishing

The current build environment has neither a functioning Chromium executable nor a PHP CLI/server available. These static and isolated tests do not establish end-to-end playback, actual layout or migration behavior.

1. Back up the current installation, including the private config.xml.
2. Test in a separate directory on a PHP-enabled web server, accessible only on a trusted network.
3. Open a clean install: confirm graphite and soft cyan default, ten themes and language selector.
4. Copy a backup of the existing private config.xml to the test directory, rename its root to piumastreamConfig and use tvg-id="plex" for any optional Plex SVG: verify the existing selected theme, Plex settings and channel configuration are retained, and that selecting the new theme persists after save and reload.
5. Check Plex browsing, playback, resume, audio/subtitles, autoplay, TV, fullscreen controls and mobile layout on Echo Show and a desktop browser. Verify translations for settings, theme names and the new disclaimer. Test the fixed wordmark, contextual title and status on desktop and portrait; add a private Plex SVG and confirm fallback when removed.
6. Verify the app cannot be reached by untrusted users and direct HTTP access to config.xml is denied on the actual web server.
7. Review authorization to publicly display the third-party artwork and media visible in the new screenshots and photos.
8. The manifest supplies icons and standalone metadata but does not cache media, configuration or credentials. Verify whether adding to the home screen and standalone launch work on the target browser/HTTPS; no service worker is included.
9. Verify name availability and third-party branding/rights before final publication. No comprehensive trademark clearance has been performed.
