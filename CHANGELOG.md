# Changelog

All notable changes to this project are documented here. The format follows
[Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses
[semantic versioning](https://semver.org/).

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
