{{-- regex-tester page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Teste ein Muster, bevor du es einsetzt</h2>
<p>Gib einen regulären Ausdruck und einen Text ein und sieh sofort, was er findet. Jeder Treffer wird farbig markiert und mit Position und Gruppen aufgelistet.</p>

<h2>So geht's</h2>
<ol>
    <li>Gib das Muster ohne Schrägstriche ein und aktiviere die Flags, die du brauchst.</li>
    <li>Füge den Text ein, der durchsucht werden soll.</li>
    <li>Fülle optional <strong>Ersetzen durch</strong> aus, um den Text nach dem Ersetzen in der Vorschau zu sehen.</li>
</ol>

<h2>Kurzübersicht</h2>
<table>
    <thead>
        <tr><th>Muster</th><th>Findet</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Eine Ziffer</td></tr>
        <tr><td><code>\w</code></td><td>Einen Buchstaben von a bis z, eine Ziffer oder einen Unterstrich</td></tr>
        <tr><td><code>\s</code></td><td>Ein Leerzeichen, einen Tabulator oder einen Zeilenumbruch</td></tr>
        <tr><td><code>.</code></td><td>Ein beliebiges Zeichen außer einem Zeilenumbruch</td></tr>
        <tr><td><code>a*</code></td><td>Null- oder mehrmals</td></tr>
        <tr><td><code>a+</code></td><td>Ein- oder mehrmals</td></tr>
        <tr><td><code>a?</code></td><td>Null- oder einmal</td></tr>
        <tr><td><code>[abc]</code></td><td>Eines dieser Zeichen</td></tr>
        <tr><td><code>(abc)</code></td><td>Eine Gruppe, die du als <code>$1</code> wiederverwenden kannst</td></tr>
        <tr><td><code>^</code> und <code>$</code></td><td>Den Anfang und das Ende des Textes, mit dem Flag m auch jeder Zeile</td></tr>
    </tbody>
</table>
