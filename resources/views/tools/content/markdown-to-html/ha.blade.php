{{-- markdown-to-html page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Canza Markdown zuwa HTML</h2>
<p>Rubuta a Markdown ka samu HTML mai tsafta don liƙawa a cikin CMS, samfuri na imel ko shafin yanar gizo. Samfoti kai tsaye yana nuna yadda sakamakon zai kasance yayin da kake rubutu.</p>

<h2>Me za ka iya yi da wannan mai canzawa?</h2>
<ul>
    <li>Canza Markdown irin na GitHub: kanun labarai, jeri, hanyoyin haɗi, hotuna, teburi, jerin ayyuka da tubalan code da aka rufe.</li>
    <li>Ga samfoti kai tsaye na HTML da aka yi a ƙasan editan.</li>
    <li>Buɗe fayil <code>.md</code> kuma sauke sakamakon a matsayin fayil <code>.html</code>.</li>
</ul>

<h2>Yadda ake canza Markdown zuwa HTML</h2>
<ol>
    <li>Rubuta ko liƙa Markdown a cikin sashen Shigarwa, ko danna Buɗe fayil.</li>
    <li>Duba sakamakon a cikin Samfoti.</li>
    <li>Kwafi HTML ɗin ko sauke shi.</li>
</ol>

<h2>Takardar taƙaitaccen bayani ta Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Kana buƙatar akasin haka? Yi amfani da <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">mai canza HTML zuwa Markdown</a>.</p>

<h2>Misali</h2>
<x-tool-example :tool="$tool" />
