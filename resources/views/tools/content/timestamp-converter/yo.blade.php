{{-- timestamp-converter page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ṣe ìyípadà àkókò Unix àti ọjọ́</h2>
<p>Unix timestamp ń ka iye ìṣẹ́jú-aáyá láti 1 January 1970 ní 00:00 UTC. Àwọn logs, databases àti APIs ń lo ó nítorí pé ó kúrú, kò sì ní agbègbè àkókò kankan. Irinṣẹ́ yìí ń yí timestamp padà sí ọjọ́ tí a lè kà, àti ọjọ́ padà sí timestamp.</p>

<h2>Kí lo lè ṣe pẹ̀lú olùyípadà yìí?</h2>
<ul>
    <li>Lẹ́ Unix seconds, Unix milliseconds tàbí ọjọ́ bíi <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Wo àkókò ní ìṣẹ́jú-aáyá, milliseconds, ISO 8601, UTC àti agbègbè àkókò rẹ ní ìgbà kan náà.</li>
    <li>Wo bí ó ti pẹ́ tó tí àkókò náà ti kọjá, tàbí bí ó ti jìnnà tó sí ọjọ́ iwájú.</li>
</ul>

<h2>Bí a ṣe ń yí timestamp padà</h2>
<ol>
    <li>Lẹ timestamp tàbí ọjọ́ sí inú Input pane. Tẹ Sample láti gbìyànjú ọ̀kan.</li>
    <li>Ka gbogbo ọ̀nà kíkọ tí ó wà nínú Output pane, kí o sì daako èyí tí o nílò.</li>
</ol>

<h2>Àwọn ọ̀nà kíkọ timestamp</h2>
<table>
    <thead><tr><th>Ọ̀nà kíkọ</th><th>Àpẹẹrẹ</th><th>Ẹni tí ń lò ó</th></tr></thead>
    <tbody>
        <tr><td>Unix seconds (nọ́mbà 10)</td><td><code>1767225600</code></td><td>Ọ̀pọ̀ databases, PHP, Python, JWT</td></tr>
        <tr><td>Unix milliseconds (nọ́mbà 13)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON APIs</td></tr>
    </tbody>
</table>
