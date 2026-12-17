{{-- markdown-to-html page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Badilisha Markdown kuwa HTML</h2>
<p>Andika kwa Markdown na upate HTML safi ya kubandika kwenye CMS, kiolezo cha barua pepe au ukurasa wa wavuti. Onyesho la moja kwa moja linaonyesha jinsi matokeo yatakavyoonekana unapoandika.</p>

<h2>Unaweza kufanya nini na kigeuzi hiki?</h2>
<ul>
    <li>Geuza Markdown ya mtindo wa GitHub: vichwa vya habari, orodha, viungo, picha, jedwali, orodha za kazi na vizuizi vya msimbo vilivyofungwa.</li>
    <li>Tazama onyesho la moja kwa moja la HTML iliyotolewa chini ya mhariri.</li>
    <li>Fungua faili la <code>.md</code> na upakue matokeo kama faili la <code>.html</code>.</li>
</ul>

<h2>Jinsi ya kubadilisha Markdown kuwa HTML</h2>
<ol>
    <li>Andika au bandika Markdown kwenye kidirisha cha Ingizo, au bofya Fungua faili.</li>
    <li>Angalia matokeo kwenye Onyesho la kukagua.</li>
    <li>Nakili HTML au ipakue.</li>
</ol>

<h2>Karatasi ya marejeleo ya Markdown</h2>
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
<p>Unahitaji mwelekeo wa kinyume? Tumia <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">kigeuzi cha HTML kuwa Markdown</a>.</p>

<h2>Mfano</h2>
<x-tool-example :tool="$tool" />
