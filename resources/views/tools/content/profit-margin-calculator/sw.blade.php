{{-- profit-margin-calculator page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margin, markup na bei katika sehemu moja</h2>
<p>Weka gharama ya bidhaa na bei unayoiuzia ili uone faida, margin na markup yako. Au anza na margin lengwa au markup lengwa ili kupata bei sahihi.</p>

<h2>Jinsi ya kuitumia</h2>
<ol>
    <li>Chini ya <strong>Mipangilio</strong>, chagua <strong>Hali</strong>.</li>
    <li>Weka <strong>Gharama</strong> ya bidhaa.</li>
    <li>Weka <strong>Bei ya kuuza</strong>, <strong>Margin lengwa</strong> au <strong>Markup lengwa</strong>, kulingana na hali uliyochagua.</li>
    <li>Soma matokeo. Husasishwa unapoandika.</li>
</ol>

<h2>Fomula</h2>
<table>
    <thead>
        <tr><th>Matokeo</th><th>Fomula</th></tr>
    </thead>
    <tbody>
        <tr><td>Faida</td><td>bei − gharama</td></tr>
        <tr><td>Margin</td><td>(bei − gharama) ÷ bei</td></tr>
        <tr><td>Markup</td><td>(bei − gharama) ÷ gharama</td></tr>
        <tr><td>Bei kutoka margin</td><td>gharama ÷ (1 − margin)</td></tr>
        <tr><td>Bei kutoka markup</td><td>gharama × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>Mfano halisi</h2>
<p>Bidhaa inagharimu 40.00 na inauzwa kwa 100.00. Faida ni 60.00, margin ya 60% na markup ya 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Margin au markup?</h2>
<p>Kwa bei ileile, margin huwa ndogo kuliko markup kila wakati. Markup ya 50% ni margin ya 33.33% pekee, kwa hiyo hakikisha unajua lengo la bei linamaanisha ipi kati ya hizo.</p>
