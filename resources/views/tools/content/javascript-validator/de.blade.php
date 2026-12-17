{{-- javascript-validator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JavaScript-Syntax prüfen</h2>
<p>Eine fehlende Klammer oder ein fehlendes Komma kann eine ganze Seite lahmlegen. Füge ein Skript, einen Codeschnipsel aus einem Ticket oder eine in JavaScript geschriebene Konfigurationsdatei ein und sieh genau, an welcher Stelle die Syntax nicht stimmt.</p>

<h2>Was kannst du damit machen?</h2>
<ul>
    <li>Modernes JavaScript prüfen, einschließlich Klassen, async/await, Optional Chaining und Modulen.</li>
    <li>Module (import/export) automatisch erkennen lassen oder selbst Modul oder Skript wählen.</li>
    <li>Zeile, Spalte und eine Markierung an der Fehlerstelle sehen.</li>
    <li>Auf Nummer sicher gehen: Der Code wird nur geparst, nie ausgeführt.</li>
</ul>

<h2>So funktioniert’s</h2>
<ol>
    <li>Füge JavaScript in das Eingabefeld ein oder öffne eine <code>.js</code>-Datei.</li>
    <li>Lass den Quelltyp auf „Automatisch“ oder wähle Modul oder Skript.</li>
    <li>Korrigiere die gemeldete Zeile und prüfe erneut.</li>
</ol>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />
