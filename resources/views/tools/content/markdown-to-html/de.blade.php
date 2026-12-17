{{-- markdown-to-html page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown in HTML umwandeln</h2>
<p>Schreibe in Markdown und erhalte sauberes HTML, das du in ein CMS, eine E-Mail-Vorlage oder eine Webseite einfügen kannst. Eine Live-Vorschau zeigt dir schon beim Tippen, wie das Ergebnis aussieht.</p>

<h2>Was kannst du mit diesem Konverter machen?</h2>
<ul>
    <li>GitHub-flavored Markdown umwandeln: Überschriften, Listen, Links, Bilder, Tabellen, Aufgabenlisten und eingezäunte Codeblöcke.</li>
    <li>Das gerenderte HTML in einer Live-Vorschau unter dem Editor ansehen.</li>
    <li>Eine <code>.md</code>-Datei öffnen und das Ergebnis als <code>.html</code>-Datei herunterladen.</li>
</ul>

<h2>So wandelst du Markdown in HTML um</h2>
<ol>
    <li>Gib Markdown in das Eingabefeld ein oder füge es dort ein, oder klicke auf „Datei öffnen“.</li>
    <li>Prüfe das Ergebnis in der Vorschau.</li>
    <li>Kopiere das HTML oder lade es herunter.</li>
</ol>

<h2>Markdown-Spickzettel</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Du brauchst die umgekehrte Richtung? Nutze den <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML-zu-Markdown-Konverter</a>.</p>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />
