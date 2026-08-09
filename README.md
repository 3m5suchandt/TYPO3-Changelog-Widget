# Announcement Widget

[![CI](https://github.com/3m5suchandt/TYPO3-Announcement-widget/actions/workflows/ci.yml/badge.svg)](https://github.com/3m5suchandt/TYPO3-Announcement-widget/actions/workflows/ci.yml)
[![TYPO3](https://img.shields.io/badge/TYPO3-13.4%20%7C%2014-ff8700?logo=typo3&logoColor=white)](https://typo3.org/)
[![PHP](https://img.shields.io/badge/PHP-8.2%20%7C%208.3%20%7C%208.4-777bb4?logo=php&logoColor=white)](https://www.php.net/)
[![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](LICENSE)

TYPO3 Dashboard widget that renders a freely configurable Markdown file as
formatted HTML directly on the backend dashboard ("What's new?"). Point it at
any Markdown file — a changelog, a maintenance notice, an onboarding guide —
and editors see the content without anyone maintaining it twice.

![The Announcement widget on a TYPO3 14 dashboard](Documentation/Images/dashboard.png)

## Background

The TYPO3 dashboard is a strong foundation — particularly since version 14,
where it has become a genuinely useful entry point into the backend. What the
ecosystem around it still lacks is a broader set of widgets that add real
value beyond the ones shipped with the core.

This extension addresses one specific gap: there was no straightforward way
to leave a message for editors. That message might be a newly released
feature worth pointing out, a topic the editorial team should be aware of, or
a project-specific overview that belongs in front of everyone working on the
site.

Plain text alone would not stand out on a dashboard, so the content is
written in Markdown and rendered as formatted HTML — headings, lists, tables
and emphasis give an announcement enough structure to be read at a glance. On
top of that, images can be embedded from extension resources or from any FAL
storage, so a feature announcement can show the feature instead of only
describing it.

## Why use it

- **No double maintenance.** Whatever the source file already is — a
  changelog (e.g. following [Keep a Changelog](https://keepachangelog.com/)),
  a maintenance notice, a contact list, or editorial guidelines — this widget
  displays exactly that file, so nobody has to copy it into an email or a
  news record.
- **Reaches editors where they work.** Announcements show up on the backend
  dashboard instead of in a ticket comment or a mail nobody opens.
- **Follows your deployment, automatically.** The file ships with your
  project's Git repository, so staging and live each show their own current
  state without any manual editorial step after a release.
- **No editing rights or database record required.** It's a plain file on
  disk — no backend user needs write access to a database record.

## Typical use cases

**Release notes for editors.** In agency setups, the agency maintains a
changelog as part of the project repository; the client's editorial team sees
what changed directly on their dashboard, in their own words, without asking
a developer.

**Feature announcements.** Ship a new feature and want editors to notice it?
Add an entry with a screenshot — images are supported (see below) — so the
announcement is as visible as the feature itself, right where editors already
look.

**Editorial onboarding / info board.** Point the widget at a file with
onboarding notes, contact persons, or editorial guidelines — useful as a
standing info board on the dashboard.

**Multi-instance setups.** Configure a different file per environment or
tenant via the extension configuration, so each instance shows content
relevant to it.

## Installation

The extension is not published on Packagist yet — add the repository to your
project's `composer.json` first:

```json
{
    "repositories": [
        { "type": "vcs", "url": "https://github.com/3m5suchandt/TYPO3-Announcement-widget.git" }
    ]
}
```

Then require it:

```
composer require dmf/announcement-widget
```

The widget is then available in the dashboard under "Add widget" in the
**General** group as **Announcements**.

## Configuration

The extension ships one setting, maintained via the backend module
*Settings > Extension Configuration*:

| Setting                | Type   | Default                                                                  | Description                                                       |
|-------------------------|--------|---------------------------------------------------------------------------|----------------------------------------------------------------------|
| `announcementFilePath`  | string | `EXT:announcement_widget/Resources/Private/Announcement/ANNOUNCEMENT.md` | Path to the Markdown file to display (`EXT:` syntax or absolute)  |

> [!NOTE]
> If the path is empty, cannot be resolved, or the file is not readable, the
> widget shows an error message instead of the content.

Out of the box, the widget displays the bundled example file
`Resources/Private/Announcement/ANNOUNCEMENT.md`.

There is no separate setting for images — any image referenced in the
Markdown file is resolved automatically through TYPO3's File Abstraction
Layer. By design, only three source types are resolved:

- `fileadmin/...` paths
- FAL combined identifiers (`1:...`)
- extension resources (`EXT:ext_key/...`)

This is fixed behavior, not a configuration option — arbitrary external image
URLs are left untouched and won't display (see below).

## What you can put in the file

The file is rendered as GitHub Flavored Markdown:

- headings and paragraphs
- bold/italic/strikethrough
- ordered and unordered lists, including nested ones
- task lists (`- [x]`)
- tables with column alignment
- blockquotes
- inline and fenced code blocks
- thematic breaks
- links (inline, reference and automatically recognized)

**Images** are supported and resolved through TYPO3's File Abstraction
Layer, so all common notations work:

```markdown
![Alt](fileadmin/path/to/image.png)
![Alt](1:path/to/image.png)                              <!-- FAL combined identifier -->
![Alt](EXT:my_extension/Resources/Public/Images/image.png)
```

> [!IMPORTANT]
> A few things are intentionally not supported: raw HTML (see *Security*
> below), which also means image dimensions can't be set via `<img
> width="…">`; external image URLs are typically blocked by the backend's
> Content Security Policy; and footnotes aren't part of GitHub Flavored
> Markdown.

The entire file is rendered — there's no limit to a number of recent entries.
The widget itself scrolls if the content is longer than its visible area.

The bundled `Resources/Private/Announcement/ANNOUNCEMENT.md` doubles as a
living example of all supported syntax, including images.

## Security

No raw HTML is ever rendered — any HTML tags in the Markdown source are
stripped before conversion. Combined with the fixed set of resolvable image
sources described above, the announcement file cannot be used to inject
arbitrary markup or load third-party content into the TYPO3 backend, even if
its content isn't fully trusted (e.g. edited outside of code review).

## Development

```
composer install       # installs vendor + dev tools into .Build/
composer ci            # CGL, PHPStan (level 6), unit and functional tests
```

Functional tests need a database; for a local run without one, set
`typo3DatabaseDriver=pdo_sqlite`. CI runs the same steps via
`Build/Scripts/runTests.sh` on PHP 8.2, 8.3 and 8.4.

## License

Released under [GPL-2.0-or-later](LICENSE).
