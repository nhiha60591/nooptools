{{-- json-formatter page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ṣe ọna kika, ṣayẹwo ati dín JSON</h2>
<p>Lẹ JSON láti inú èsì API, laini log tàbí faili ìṣètò rẹ, wàá sì rí i tí a ti ṣe ìfọ̀ sí i, tí ó rọrun láti kà. Olùṣe ọna kika yìí tún ń ṣàyẹ̀wò bóyá JSON náà tọ́, ó sì ń sọ ibi tí ó ti fọ́.</p>

<h2>Kí lo lè ṣe pẹ̀lú olùṣe ọna kika JSON yìí?</h2>
<ul>
    <li>Ṣe JSON ní ìfọ̀ pẹ̀lú àáyè 2, àáyè 4 tàbí tab.</li>
    <li>Dín JSON sí laini kan ṣoṣo láti fi àyè pamọ́ nínú ìbéèrè àti ibi ìpamọ́.</li>
    <li>Tò àwọn kọ́kọ́rọ́ object ní ìtẹ̀léra ahọ́n alfabeti, èyí tí ó mú kí ó rọrun láti fi ìwé méjì wéra.</li>
    <li>Wá àṣìṣe sintásì kíákíá: ìfiranṣẹ́ náà fún ọ ní laini àti ọwọ́n ìṣòro náà.</li>
    <li>Ṣí faili <code>.json</code> láti kọ̀ǹpútà rẹ, kí o sì gbà èsì náà sílẹ̀.</li>
</ul>

<h2>Bí a ṣe ń ṣe ọna kika JSON</h2>
<ol>
    <li>Lẹ JSON rẹ sí ojú-ìwé Input, tàbí tẹ Ṣí faili.</li>
    <li>Yan Format tàbí Minify, àti ìfọ̀ tí o fẹ́.</li>
    <li>Tan Sort keys bí o bá fẹ́ kí àwọn kọ́kọ́rọ́ wà ní ìtẹ̀léra alfabeti.</li>
    <li>Daakọ èsì náà tàbí gbà á sílẹ̀ gẹ́gẹ́ bí faili <code>.json</code>.</li>
</ol>

<h2>Àwọn àṣìṣe JSON tí a máa ń rí</h2>
<table>
    <thead><tr><th>Àṣìṣe</th><th>Àtúnṣe</th></tr></thead>
    <tbody>
        <tr><td>Comma tí ó pọ̀ ní ìparí: <code>[1, 2,]</code></td><td>Yọ comma lẹ́yìn nkan tí ó kẹ́hìn.</td></tr>
        <tr><td>Àmì ọ̀rọ̀ ẹyọ kan: <code>{'a': 1}</code></td><td>Lo àmì ọ̀rọ̀ méjì fún àwọn kọ́kọ́rọ́ àti ọ̀rọ̀.</td></tr>
        <tr><td>Kọ́kọ́rọ́ láìsí àmì: <code>{a: 1}</code></td><td>Fi àmì ọ̀rọ̀ méjì yí gbogbo kọ́kọ́rọ́ ká.</td></tr>
        <tr><td>Ọ̀rọ̀ àlàyé: <code>// note</code></td><td>Yọ wọ́n kúrò. JSON kò gba ọ̀rọ̀ àlàyé.</td></tr>
    </tbody>
</table>

<h2>Àpẹẹrẹ</h2>
<x-tool-example :tool="$tool" />
