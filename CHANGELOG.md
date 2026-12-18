# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses
[semantic versioning](https://semver.org/).

## [2.1.0] - 2026-12-15

### Added
- New settings page: module header with state tiles (section, producers in the strip, logos), Producers and Heading
  tabs, and a save bar that counts changed fields.
- Each producer is ticked or unticked for the strip; a new producer shows until it is unticked.
- The section title and the link text to all producers are settings per language; empty hides that part.
- Strip speed: slow, normal, fast, or still and scrolled by hand.

### Changed
- `upgrade/upgrade-2.1.0.php` unticks the producers beyond the former "Most producers in the strip" number and
  stores the title and link text shown so far.

## [2.0.1] - 2026-12-11

### Fixed
- With few producers the strip repeats the logos as many times as its width needs, so the loop runs
  without an empty stretch.

## [2.0.0] - 2026-11-19

### Added
- Home page strip of active producers, alphabetically, up to the "Most producers in the strip" setting
  (24 by default): the logo from Catalog → Brands & Suppliers, or the name when a producer has no logo,
  and a link to the producer list.
- The strip moves at a steady speed; mouse hover and keyboard focus ease it to a stop and focus brings the
  logo out of the faded edge. It stands still off-screen; with reduced motion it does not move and
  scrolls by hand.
- Base layout in `views/css/front.css`, motion in `views/js/front.js`; a theme restyles the
  `.m4p-brands__*` classes.
- English and Polish catalogues.
