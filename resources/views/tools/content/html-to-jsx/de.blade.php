{{-- html-to-jsx page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML in JSX für React umwandeln</h2>
<p>Wer Markup aus einem Template, einem Design-Tool oder einer alten Seite in eine React-Komponente übernimmt, muss Dutzende Attribute von Hand korrigieren. Füge das HTML hier ein und erhalte JSX, das du direkt in eine Komponente einsetzen kannst.</p>

<h2>Was kannst du damit machen?</h2>
<ul>
    <li>Attribute umbenennen: <code>class</code> zu <code>className</code>, <code>for</code> zu <code>htmlFor</code>, <code>tabindex</code> zu <code>tabIndex</code> und mehr.</li>
    <li>Inline-Styles in Style-Objekte umwandeln.</li>
    <li>Leere Tags wie <code>&lt;img /&gt;</code> und <code>&lt;input /&gt;</code> selbstschließend machen.</li>
    <li>Mehrere Wurzelelemente in ein Fragment oder in eine komplette Komponente einbetten.</li>
</ul>

<h2>So funktioniert es</h2>
<ol>
    <li>Füge das HTML in das Eingabefeld ein.</li>
    <li>Aktiviere „In Komponente einbetten“, wenn du eine fertige Komponente möchtest.</li>
    <li>Kopiere das JSX in dein Projekt.</li>
</ol>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />
