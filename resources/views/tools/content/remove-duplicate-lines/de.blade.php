{{-- remove-duplicate-lines page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Jede Liste in Sekunden bereinigen</h2>
<p>Fügen Sie E-Mail-Adressen, Keywords, Namen oder Logzeilen ein, und jeder Eintrag bleibt nur einmal erhalten. Die Reihenfolge ändert sich nicht.</p>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

<h2>Welche Optionen sollten Sie verwenden?</h2>
<ul>
    <li><strong>Groß-/Kleinschreibung ignorieren</strong> behandelt Anna und ANNA als dieselbe Zeile.</li>
    <li><strong>Zeilen trimmen</strong> entfernt Leerzeichen am Anfang und Ende. Diese verstecken in kopierten Listen oft Duplikate.</li>
    <li><strong>Leere Zeilen entfernen</strong> löscht auch Leerzeilen. Andernfalls bleiben sie erhalten.</li>
</ul>
