# Changelog Widget

TYPO3 Dashboard widget that renders the latest changelog entries from a freely
configurable Markdown file as formatted HTML ("What's new?").

Compatible with TYPO3 `^13.4 || ^14.0`, PHP `>=8.1`.

## Installation

```
composer require dmf/changelog-widget
```

The widget is then available in the dashboard under "Add widget" in the
**General** group as **Changelog**.

## Configuration

The extension ships one setting, maintained via the backend module
*Settings > Extension Configuration* (or programmatically through
`TYPO3\CMS\Core\Configuration\ExtensionConfiguration`):

| Setting              | Type   | Default                                                          | Description                                                    |
|----------------------|--------|-------------------------------------------------------------------|------------------------------------------------------------------|
| `changelogFilePath`  | string | `EXT:changelog_widget/Resources/Private/Changelog/CHANGELOG.md`   | Path to the Markdown file to display (`EXT:` syntax or absolute) |

If the path is empty, cannot be resolved, or the file is not readable, the
widget shows an error message instead of the content (see
`Classes/Service/ChangelogProvider.php`).

Out of the box, the widget displays the bundled example file
`Resources/Private/Changelog/CHANGELOG.md`.

## Widget registration (Services.yaml)

As described in the official Dashboard documentation, the widget is
registered via a `dashboard.widget` tag in `Configuration/Services.yaml`:

```yaml
Dmf\ChangelogWidget\Widget\ChangelogWidget:
  tags:
    - name: dashboard.widget
      identifier: 'changelogWidget'
      groupNames: 'general'
      title: 'LLL:EXT:changelog_widget/Resources/Private/Language/locallang.xlf:widget.changelog.title'
      description: 'LLL:EXT:changelog_widget/Resources/Private/Language/locallang.xlf:widget.changelog.description'
      iconIdentifier: 'changelog-widget'
      height: 'large'
      width: 'medium'
```

Available tag attributes: `identifier` (unique ID), `groupNames` (widget
group(s) in the selection dialog), `title`/`description` (LLL references),
`iconIdentifier` (registered in `Configuration/Icons.php`), `height`/`width`
(`small`, `medium`, `large`).

## Markdown rendering

Markdown is converted to HTML via
[`league/commonmark`](https://commonmark.thephpleague.com/) in GitHub
Flavored Markdown mode (`GithubFlavoredMarkdownConverter`) — including
tables, task lists, autolinks and strikethrough. Embedded raw HTML is passed
through (`html_input => 'allow'`), since the changelog file is treated as a
trusted source maintained by a developer/editor. If the file could
potentially come from an untrusted source, set `html_input` to `'escape'` in
`Classes/Service/MarkdownRenderer.php`.

**Note:** The rendered HTML is currently regenerated on every dashboard
request (no caching). The extension point for this is marked with a
`// TODO` in `MarkdownRenderer::render()`.

## Local development / tests

```
composer install
composer ci:cgl          # coding guidelines (php-cs-fixer, dry-run via --diff)
composer ci:stan         # PHPStan
composer ci:tests:unit   # unit tests
composer ci:tests:functional  # functional tests (needs a DB, see typo3/testing-framework)
composer ci              # everything combined
```

For the functional tests, the usual `typo3/testing-framework` environment
variables must be set (e.g. `typo3DatabaseDriver=pdo_sqlite` for a fast local
run without a separate database).
