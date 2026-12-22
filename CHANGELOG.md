# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.0] - 2026-12-22

### Changed

- **Breaking:** Requires Flarum 2.0 and PHP 8.2.
- **Breaking:** `postedOn` and `postedOnMeta` are `null` when the author hides their platform. Before, only the frontend hid them.
- **Breaking:** `disclosePostedOn` is only visible to the user.
- **Breaking:** `postedOnMeta` of new posts has no `client.type`, `client.family` or `bot`.
- The `posted_on` column holds the operating system only. The display setting is applied in the frontend.
- Client hints are requested on forum pages only.

### Removed

- **Breaking:** The "Don't capture for guests" setting. Guests cannot create posts in Flarum 2.0.

### Fixed

- Editing a post replaced its platform with the editor's.
- Posts made with 0.x showed a globe instead of their operating system icon.
- The tooltip showed the operating system, browser and device on one line.

## [2.0.0-beta.2] - 2026-05-09

### Added

- Browser and device, shown in a tooltip.
- User-Agent Client Hints, to tell Windows 11 from Windows 10 and to get the real macOS version.
- The `postedOnMeta` attribute.
- Settings for what to show next to posts and for skipping guests.

### Changed

- Detection uses `matomo/device-detector`.

### Fixed

- Windows 11 was shown as Windows 10, and macOS 11 and later as 10.15.
- Windows and macOS versions are no longer guessed when the browser does not send client hints.
- Bots are no longer recorded.

## [2.0.0-beta.1] - 2026-02-24

### Changed

- Requires Flarum 2.0.

[2.0.0]: https://github.com/datlechin/flarum-posted-on/compare/v2.0.0-beta.2...v2.0.0
[2.0.0-beta.2]: https://github.com/datlechin/flarum-posted-on/compare/v2.0.0-beta.1...v2.0.0-beta.2
[2.0.0-beta.1]: https://github.com/datlechin/flarum-posted-on/compare/v0.2.1...v2.0.0-beta.1
