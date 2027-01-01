# Changelog

All notable changes to Sharely. Versions follow semantic versioning.

## 1.4.0 (2027-01-01)

### Changed

- Ready for Teme 5, and still at home on Teme 4.2 and later.
- Teme now serves Sharely's small scripts, as it does for other plugins, so the
  update asks you to let Sharely run its own code in your readers' browsers.
  The scripts are the same, and each still loads only on pages that use it.

## 1.3.2 (2026-12-28)

### Changed

- The pin button on images is Pinterest's own mark, in place of a push pin.

### Fixed

- Pin buttons, and the picker for the Pinterest share button, leave out pictures
  that aren't the article's: ads placed inside it, and lists of other articles
  beside it, which would have been pinned with the wrong address.

## 1.3.1 (2026-12-28)

### Added

- **Choose your networks on the Buttons screen.** All 22 are there: add one with
  a click, remove it, and put them in order by dragging or with the arrow
  buttons, by mouse, touch or keyboard. The preview follows, and phones can have
  their own set (#9).

### Fixed

- The Buttons screen showed only the networks already turned on, with no sign
  that there were more.

## 1.3.0 (2026-12-28)

Screens of Sharely's own. A site that updates keeps every setting, and is asked
once to agree to Sharely running its own admin screens; until someone agrees,
Teme pauses the plugin.

### Added

- **A Buttons screen** with a live preview on one of your own articles, in
  light and dark, as a computer and as a phone. Look, places and extras change
  in the preview as you choose, and nothing is saved until you press Save (#8).
- **One Share button** in articles, in place of a row: it opens the phone's own
  share menu where there is one, and every network everywhere else (#11).
- A link to [Sharely in Teme's directory](https://temecms.com/plugins/sharely/)
  in the plugin's details.

### Changed

- **A clearer report:** clicks a day, where people share and which articles they
  share, for the last 30 days or all time, compared with the 30 days before.
  With counting off, it says so and offers to turn it on (#10).
- Both screens, and Sharely's settings, are now together under Plugins ›
  Sharely. The Novashare import is on the Buttons screen.

## 1.2.0 (2026-12-28)

Better buttons. A site that updates keeps every choice it made: its colors,
shape, alignment and counts mean what they did.

### Added

- **Six looks** to start from: Classic, Soft, Joined, Outline, Quiet and Your
  site, chosen from pictures (#3). Shape and alignment are chosen from pictures
  too.
- **One color you choose** for every button, beside the networks' colors, the
  site's accent and the text color (#3).
- **Counts for each place:** nothing, only a total, or a count on each button,
  set apart for articles and for the floating bar (#5).
- **Spread out**, a fifth alignment (#6).
- **Follow buttons** for Instagram, YouTube, TikTok, Twitch, Discord, GitHub,
  Medium, Patreon, SoundCloud, Spotify and Vimeo, and for anywhere else with a
  name and color of your own (#7).
- The network's name appears when someone points at an icon, or reaches it by
  keyboard (#4).
- The Novashare import brings over its button style, its counts for each place,
  and profiles on the new networks.

### Changed

- **Each network's real mark**, all the same size, in place of simplified
  shapes (#1). They are Simple Icons' (CC0).
- **White icons on every network's color.** A color is darkened only until
  white can be read on it, where some icons used to turn black. On a dark page,
  black brands such as X turn light (#2).
- **Every button in a row is one size,** with counts or without: a count sits
  under its icon. The total comes first, beside the buttons (#4).
- Names on buttons use the device's interface font, not the article's (#4).
- On a phone, More opens as a panel at the bottom of the screen.
- Needs Teme 4.2 or later, which draws the choices as pictures.

### Fixed

- The highlight bar, quote buttons and pin buttons have their icons again. Teme
  now leaves `<template>` out of a plugin's markup, and the icons were in one.
- A button that waits for its script no longer leaves a gap in the row.

## 1.1.0 (2026-11-22)

Ready for Teme's directory, and for a site to upload as a zip.

### Added

- A zip a site can upload from Plugins › Add plugin, built with
  `php tools/package.php` (or `composer package`). It holds one top-level
  folder with only what a site runs, a `composer.json` that carries the
  version Teme's upload needs, and is checked against the rules Teme applies
  when it uploads and unpacks a package. The same source always makes the
  same bytes, so its checksum can be trusted.
- A release workflow: push a version tag and GitHub builds the zip, checks
  that the tag, `teme-plugin.json` and this changelog agree, and publishes a
  release with the zip, its checksum and these notes.
- A test workflow that runs the unit tests and builds the zip on every push.
  Both workflows pin every action to a commit.
- An icon and three screenshots (`art/`), named in the manifest for Teme's
  directory and the Plugins screen.
- Install steps in the README, and `RELEASING.md`: how a version becomes a
  zip, a GitHub release and a listing in Teme's directory.
- `tools/directory-check.php`, which runs the directory's own inspection on
  what a tag will be, before the tag is pushed.

### Changed

- Needs Teme 1.3.1 or later (was 1.0): from 1.3.1 Teme installs plugins that
  require `teme/contracts`, which is what the directory and the upload
  install.
- `teme/contracts` is taken from Packagist (`^1.3`), so the package installs
  and its unit tests run anywhere, with no Teme checkout beside it.
- The header tool no longer rewrites a file's `@since`, so each file keeps the
  version it arrived in.

## 1.0.0 (2026-11-17)

The first release.

- Share buttons in articles (above, below or both) on the content types you
  choose, as plain links, through Teme's article insertions.
- A floating share bar on the left, the right or the bottom, through Teme's
  fixed insertions.
- 22 networks and tools, in the order you choose, with icons drawn for
  Sharely, a More button, and a separate set for phones.
- Shapes, sizes, labels, network or accent or outlined colors and alignment,
  drawn with the theme's tokens.
- Share clicks counted on the site with no reader tracking, off until you
  turn it on, and limited to one counted click per article per address in
  ten minutes, kept as a one-way code in the site's cache for those ten
  minutes; counts from Facebook, Pinterest, Reddit and Hacker News fetched
  by a scheduled job; a minimum count; counts that follow an item's old
  addresses.
- Pinterest pin buttons on images and an image picker.
- Highlight to share by mouse, touch or keyboard, and share buttons on quotes.
- Mastodon sharing to the reader's own server, remembered on their device,
  with or without a script. Only a public host name is accepted (no address
  numbers, `localhost`, private or internal names, user names, ports or
  paths), and a page that names the server, with a Continue link, comes
  before any redirect; a click is counted only when the reader continues.
- Follow buttons for the site's profiles, email and feed.
- UTM tags and Bitly short links.
- A share report in Sharely's own area, and a Sharing panel in the editor
  that previews each network's card and holds the item's options.
- Import of Novashare's settings from a WordPress site.
