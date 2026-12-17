{{-- html-to-markdown page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML in Markdown umwandeln</h2>
<p>Dieser Konverter wandelt HTML in gut lesbares Markdown um. Füge eine Webseite, eine E-Mail-Vorlage oder einen CMS-Export ein und erhalte Markdown, das du direkt in eine README, einen Static-Site-Generator wie Hugo oder Jekyll, ein Wiki oder eine Dokumentationsseite übernehmen kannst.</p>

<h2>Was kannst du mit diesem Konverter machen?</h2>
<ul>
    <li>Überschriften, Absätze, Fett- und Kursivschrift, Links, Bilder, Zitate und Codeblöcke umwandeln.</li>
    <li>Verschachtelte Aufzählungen und nummerierte Listen mit korrekter Einrückung beibehalten.</li>
    <li>Zwischen CommonMark und GitHub Flavored Markdown (GFM) wählen. GFM unterstützt zusätzlich Tabellen, Durchstreichungen und Aufgabenlisten.</li>
    <li>Eine .html-Datei von deinem Computer öffnen und das Ergebnis anschließend kopieren oder als .md-Datei herunterladen.</li>
    <li>Unter Windows, macOS, Linux, Android und iOS in jedem modernen Browser nutzen.</li>
</ul>

<h2>So wandelst du HTML in Markdown um</h2>
<ol>
    <li>Füge dein HTML in das Eingabefeld ein oder klicke auf „Datei öffnen“, um eine .html-Datei zu laden.</li>
    <li>Wähle eine Markdown-Variante: GitHub Flavored für Tabellen und Aufgabenlisten, CommonMark für den strengen Standard.</li>
    <li>Das Markdown erscheint schon während der Eingabe im Ausgabefeld.</li>
    <li>Klicke auf „Kopieren“, um es zu kopieren, oder auf „Herunterladen“, um es als .md-Datei zu speichern.</li>
</ol>

<h2>Wie funktioniert das?</h2>
<p>Dein HTML wird vom HTML-Parser deines Browsers verarbeitet – demselben, der auch Webseiten anzeigt. So wird selbst unsauberes oder unvollständiges Markup genau so gelesen, wie ein Browser es lesen würde. Skripte, Styles und Formulare werden ignoriert, und es wird nie etwas ausgeführt oder heruntergeladen.</p>
<p>Die Umwandlung findet vollständig auf deinem Gerät statt. Dein HTML wird niemals auf unsere Server hochgeladen.</p>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />
