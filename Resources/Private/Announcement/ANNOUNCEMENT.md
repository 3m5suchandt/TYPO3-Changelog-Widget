# 🚀 Neues Feature: Bilder in Ankündigungen

Diese Datei ist das **Beispiel**, das mit der Extension ausgeliefert wird.
Ersetze sie einfach durch eine eigene Markdown-Datei und passe
`announcementFilePath` in den Erweiterungseinstellungen an.

Ab sofort lassen sich Bilder direkt per Markdown-Syntax einbinden. Bildpfade
werden automatisch über die File Abstraction Layer (FAL) aufgelöst — es ist
keine zusätzliche Konfiguration nötig.

- [x] Bildunterstützung implementiert
- [x] Drei Schreibweisen für Bildpfade (siehe unten)
- [ ] Automatische Bildunterschriften (geplant)

![Beispiel-Screenshot des Dashboards](EXT:announcement_widget/Resources/Public/Icons/announcement-widget.svg)

## Unterstützte Bildpfade im Detail

- Extension-Ressource über `EXT:ext_key/...`, z. B. um ein mit der Extension
  ausgeliefertes Bild darzustellen (siehe Screenshot oben):
  `![Alt](EXT:announcement_widget/Resources/Public/Images/example-screenshot.png)`
- Klassischer, dateisystemnaher Pfad:
  `![Alt](fileadmin/announcement_widget/dashboard-screenshot.png)`
- FAL-Kombi-Kennung `<Storage-UID>:<Pfad>` (Storage `1` ist im
  Standard-Setup die Storage, die auf `fileadmin/` zeigt):
  `![Alt](1:announcement_widget/dashboard-screenshot.png)`

> Alle drei Schreibweisen werden über die FAL aufgelöst und als Bild
> angezeigt, sofern sich daraus eine öffentliche URL ergibt — unabhängig
> davon, ob die Datei unter `fileadmin/` oder innerhalb einer Extension
> liegt.
>
> > Kann eine Referenz nicht aufgelöst werden, bleibt sie unverändert stehen
> > und erscheint als defektes Bild.

### Nicht unterstützt: Bildgröße per HTML

Reine Markdown-Syntax (`![Alt](Pfad)`) kennt keine Attribute für Breite oder
Höhe. Da rohes HTML in der Ankündigung entfernt wird (siehe „Eingebettetes
HTML" weiter unten), lässt sich die Darstellungsgröße eines Bildes aktuell
nicht festlegen — ein `<img ... height="100">` würde ebenfalls
herausgefiltert.

### Externe Bilder

Externe Bild-URLs (`http://`, `https://` oder protokollrelativ `//`) werden
von der FAL-Auflösung nicht angefasst und landen unverändert im HTML – genau
wie bei jedem anderen Markdown-Renderer:

`![Externes Bild](https://placehold.co/600x200)`

![Externes Bild](https://placehold.co/600x200)

## Weitere Formatierungsmöglichkeiten

Der Rest dieser Ankündigung demonstriert, welche Markdown-Elemente sich
zusätzlich zu Bildern in diesem Widget nutzen lassen.

**fett**, *kursiv*, ***fett und kursiv***, ~~durchgestrichen~~ sowie
`Inline-Code` lassen sich beliebig kombinieren.

### Aufzählungen

- Einfacher Punkt
- Verschachtelte Liste
  - Unterpunkt A
  - Unterpunkt B
    - Noch eine Ebene tiefer

1. Erster Schritt
2. Zweiter Schritt
   1. Teilschritt eins
   2. Teilschritt zwei
3. Dritter Schritt

### Tabelle mit Spaltenausrichtung

| Feature     | Unterstützt | Kategorie       |
|:------------|:-----------:|----------------:|
| Tabellen    |     ✅      |    Formatierung |
| Bilder      |     ✅      |            Medien |
| Task-Listen |     ✅      |          Listen |
| Fußnoten    |     ❌      |    nicht in GFM |

### Code

Inline-Code für Befehle: `composer require dmf/announcement-widget`

Fenced Code-Block mit Syntax-Hervorhebung:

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

### Links

- [Inline-Link zur TYPO3-Dokumentation](https://docs.typo3.org/)
- Automatisch erkannter Link: https://typo3.org
- [Referenz-Style-Link][coreapi]

[coreapi]: https://docs.typo3.org/m/typo3/reference-coreapi/main/en-us/ "TYPO3 Core API"

### Trennlinie

---

### Eingebettetes HTML

Rohes HTML im Markdown-Quelltext wird entfernt (siehe `html_input =>
'strip'` in `MarkdownRenderer`). Aus

`<p>Dieser Absatz kommt als <mark>rohes HTML</mark> direkt aus dem Markdown.</p>`

wird beim Rendern also nichts angezeigt. Wer Text hervorheben möchte, nutzt
reine Markdown-Syntax wie **fett** oder *kursiv*.
