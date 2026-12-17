{{-- sql-formatter page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatta le query SQL</h2>
<p>Incolla una query lunga su una sola riga, presa dal tuo codice, da un log di un ORM o da un report di query lente, e ottieni un SQL pulito con una clausola per riga. L'SQL leggibile è più facile da rivedere, debuggare e incollare in una pull request.</p>

<h2>Cosa puoi fare con questo formattatore SQL?</h2>
<ul>
    <li>Formattare per SQL standard, MySQL, PostgreSQL, SQLite, SQL Server o Oracle PL/SQL.</li>
    <li>Scrivere le parole chiave in MAIUSCOLO o minuscolo, oppure mantenerle come le hai scritte.</li>
    <li>Indentare con 2 spazi, 4 spazi o tabulazioni.</li>
    <li>Formattare più istruzioni in una volta, separate da punto e virgola.</li>
</ul>

<h2>Come formattare SQL</h2>
<ol>
    <li>Incolla il tuo SQL nel riquadro Input, oppure clicca su Apri file per caricare un file <code>.sql</code>.</li>
    <li>Scegli il dialetto usato dal tuo database, la capitalizzazione delle parole chiave e l'indentazione.</li>
    <li>Copia il risultato oppure scaricalo come file <code>.sql</code>.</li>
</ol>

<h2>Da sapere</h2>
<p>Il formattatore modifica solo gli spazi bianchi e la capitalizzazione delle parole chiave. Non esegue la tua query e non si connette ad alcun database, quindi non può verificare se tabelle o colonne esistono.</p>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
