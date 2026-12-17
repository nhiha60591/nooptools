{{-- jwt-decoder page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ṣàyẹ̀wò JSON Web Token</h2>
<p>JWT ní ẹ̀yà mẹ́ta tí Base64URL, tí àmì ìdálẹ́ (dot) yà sọ́tọ̀: àkọ̀ríì (header), ẹrù àṣẹ (payload) tó ní àwọn ààmì àkókò, àti ìbuwọ́lù (signature). Lẹ̀ token kan sínú rẹ̀ láti ka àkọ̀ríì àti ẹrù àṣẹ gẹ́gẹ́ bí JSON tí a ti ṣètò, kí o sì ṣàyẹ̀wò ìgbà tó máa parí rẹ̀.</p>

<h2>Kí lo lè ṣe pẹ̀lú ohun èlò JWT decoder yìí?</h2>
<ul>
    <li>Ka àkọ̀ríì (algorithm àti irú token) àti ẹrù àṣẹ gẹ́gẹ́ bí JSON tí a ti ṣètò.</li>
    <li>Wo àwọn àkókò A ṣẹ̀dá ní, Kò tó àkókò láti bẹ̀rẹ̀ àti Yóò parí ní gẹ́gẹ́ bí ọjọ́ tí o lè kà, pẹ̀lú ipò tó hàn kedere bóyá ó ti pari tàbí ó ṣì wà ní ààyè.</li>
    <li>Lẹ̀ gbogbo <code>Authorization</code> header: a ó yọ àmì <code>Bearer</code> kúrò fún ọ.</li>
</ul>

<h2>Bí a ṣe lè decode JWT</h2>
<ol>
    <li>Lẹ̀ token náà sínú Input pane, tàbí tẹ Sample.</li>
    <li>Ka àkọ̀ríì, ẹrù àṣẹ àti àwọn ààmì àkókò nínú Output pane.</li>
</ol>

<h2>Àwọn ààmì JWT tó wọ́pọ̀</h2>
<table>
    <thead><tr><th>Ààmì</th><th>Ìtumọ̀</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: ta ni token náà jẹ mọ́, sábà ID oníṣẹ́ (user)</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: ta ni ó ṣẹ̀dá token náà</td></tr>
        <tr><td><code>aud</code></td><td>Audience: fún ta ni token náà wà</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: nígbà tí a ṣẹ̀dá token náà</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: token náà kò wúlò ṣáájú àkókò yìí</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: token náà kò wúlò lẹ́yìn àkókò yìí</td></tr>
    </tbody>
</table>
