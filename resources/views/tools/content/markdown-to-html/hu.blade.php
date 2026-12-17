{{-- markdown-to-html page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown konvertálása HTML-re</h2>
<p>Írj Markdownban, és kapj tiszta HTML-t, amelyet beilleszthetsz egy CMS-be, egy e-mail-sablonba vagy egy weboldalba. Az élő előnézet gépelés közben mutatja, hogyan fog kinézni az eredmény.</p>

<h2>Mire használhatod ezt a konvertert?</h2>
<ul>
    <li>GitHub-stílusú Markdown konvertálása: címsorok, listák, linkek, képek, táblázatok, feladatlisták és kódblokkok.</li>
    <li>A szerkesztő alatt az elkészült HTML élő előnézete.</li>
    <li>Egy <code>.md</code> fájl megnyitása, és az eredmény letöltése <code>.html</code> fájlként.</li>
</ul>

<h2>Hogyan konvertálhatsz Markdownból HTML-be?</h2>
<ol>
    <li>Írj vagy illessz be Markdownt a Bemenet panelbe, vagy kattints a Fájl megnyitása gombra.</li>
    <li>Ellenőrizd az eredményt az Előnézetben.</li>
    <li>Másold ki a HTML-t, vagy töltsd le.</li>
</ol>

<h2>Markdown puskalap</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Cím</code></td><td><code>&lt;h1&gt;Cím&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**félkövér**</code></td><td><code>&lt;strong&gt;félkövér&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*dőlt*</code></td><td><code>&lt;em&gt;dőlt&lt;/em&gt;</code></td></tr>
        <tr><td><code>[szöveg](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;szöveg&lt;/a&gt;</code></td></tr>
        <tr><td><code>- elem</code></td><td><code>&lt;ul&gt;&lt;li&gt;elem&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`kód`</code></td><td><code>&lt;code&gt;kód&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>A fordított irányra van szükséged? Használd a <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML-ből Markdownba konvertert</a>.</p>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
