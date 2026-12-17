{{-- markdown-to-html page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Yí Markdown padà sí HTML</h2>
<p>Kọ Markdown, kí o sì gba HTML tí ó mọ́ tónítóní láti fi sínú CMS, àwòrán ìmeeli tàbí ojú-ìwé wẹ́ẹ̀bù. Àwotẹ́lẹ̀ lẹ́sẹẹsẹ yóò fi bí èsì yóò ṣe rí hàn bí o ti ń tẹ̀ láti kọ.</p>

<h2>Kí ni o lè ṣe pẹ̀lú olùyípadà yìí?</h2>
<ul>
    <li>Yí Markdown tí ó jẹ́ GitHub-flavored padà: àkọlé, àkójọ, ìjápọ̀, àwòrán, tábìlì, àkojọ iṣẹ́ àti àwọn bulọ́ọ̀kì koodu tí a fi sínú ààlà.</li>
    <li>Wo àwotẹ́lẹ̀ lẹ́sẹẹsẹ ti HTML tí a ti ṣe lábẹ́ olóòtú.</li>
    <li>Ṣí fáìlì <code>.md</code> kí o sì gbé èsì sílẹ̀ gẹ́gẹ́ bí fáìlì <code>.html</code>.</li>
</ul>

<h2>Bí a ṣe ń yí Markdown padà sí HTML</h2>
<ol>
    <li>Tẹ̀ tàbí lẹ̀ Markdown sínú páànù Ìbáwọlé, tàbí tẹ Ṣí fáìlì.</li>
    <li>Ṣàyẹ̀wò èsì nínú Àwotẹ́lẹ̀.</li>
    <li>Daakọ HTML náà tàbí gbà á sílẹ̀.</li>
</ol>

<h2>Ìwé ìtọ́ka Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Àkọlé</code></td><td><code>&lt;h1&gt;Àkọlé&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**tó lágbára**</code></td><td><code>&lt;strong&gt;tó lágbára&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*ìtẹnumọ́*</code></td><td><code>&lt;em&gt;ìtẹnumọ́&lt;/em&gt;</code></td></tr>
        <tr><td><code>[ọ̀rọ̀](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;ọ̀rọ̀&lt;/a&gt;</code></td></tr>
        <tr><td><code>- nkan</code></td><td><code>&lt;ul&gt;&lt;li&gt;nkan&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`koodu`</code></td><td><code>&lt;code&gt;koodu&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Ṣé o nílò ní ọ̀nà mìíràn? Lo <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">olùyípadà HTML sí Markdown</a>.</p>

<h2>Àpẹẹrẹ</h2>
<x-tool-example :tool="$tool" />
