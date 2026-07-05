## 1.3.0 — 2026-07-05

### Markdown-Showcase

Dieser Eintrag demonstriert die Darstellungsmöglichkeiten von GitHub Flavored
Markdown in diesem Widget: **fett**, *kursiv*, ***fett und kursiv***,
~~durchgestrichen~~ sowie `Inline-Code` lassen sich beliebig kombinieren.

#### Aufzählungen

- Einfacher Punkt
- Verschachtelte Liste
  - Unterpunkt A
  - Unterpunkt B
    - Noch eine Ebene tiefer
- [x] Erledigte Aufgabe
- [ ] Offene Aufgabe

1. Erster Schritt
2. Zweiter Schritt
   1. Teilschritt eins
   2. Teilschritt zwei
3. Dritter Schritt

#### Tabelle mit Spaltenausrichtung

| Feature     | Unterstützt | Kategorie      |
|:------------|:-----------:|---------------:|
| Tabellen    |     ✅      |    Formatierung |
| Task-Listen |     ✅      |          Listen |
| Fußnoten    |     ❌      |    nicht in GFM |

#### Zitate

> Ein einfaches Zitat, um z. B. Breaking Changes hervorzuheben.
>
> > Und ein verschachteltes Zitat innerhalb des Zitats.

#### Code

Inline-Code für Befehle: `composer require dmf/changelog-widget`

Fenced Code-Block:

```php
final class MarkdownRenderer
{
    public function render(string $markdown): string
    {
        return (new GithubFlavoredMarkdownConverter())
            ->convert($markdown)
            ->getContent();
    }
}
```

#### Links

- [Inline-Link zur TYPO3-Dokumentation](https://docs.typo3.org/)
- Automatisch erkannter Link: https://typo3.org
- [Referenz-Style-Link][coreapi]

[coreapi]: https://docs.typo3.org/m/typo3/reference-coreapi/main/en-us/ "TYPO3 Core API"

#### Trennlinie

---

#### Eingebettetes HTML

<p>Dieser Absatz kommt als <mark>rohes HTML</mark> direkt aus dem Markdown und
wird unverändert durchgereicht (siehe <code>html_input =&gt; allow</code> in
<code>MarkdownRenderer</code>).</p>

## 1.2.0 — 2026-07-01

### Neu
- Neues **Dashboard** mit frei konfigurierbaren Widgets.
- Dark Mode für das TYPO3-Backend.
- [x] Task-Listen werden jetzt in Markdown-Feldern unterstützt.

### Geändert
- Die Performance der Listenansicht wurde deutlich verbessert.
- Das Seitenbaum-Kontextmenü wurde überarbeitet.

### Behoben
- Ein Fehler beim Speichern von Inhaltselementen mit Sonderzeichen wurde behoben.

## 1.1.0 — 2026-05-15

### Neu
- Unterstützung für zusätzliche Dateitypen im Dateibrowser.

| Bereich   | Status      |
|-----------|-------------|
| Backend   | ✅ Fertig   |
| Frontend  | 🚧 In Arbeit |

### Behoben
- Diverse kleinere Darstellungsfehler im Backend-Modul „Info" wurden korrigiert.

## 1.0.0 — 2026-03-01

### Neu
- Initiales Release. 🎉

Weitere Informationen findest du in der [offiziellen Dokumentation](https://docs.typo3.org/).
