{{-- markdown-to-html page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang Markdown sa HTML</h2>
<p>Magsulat sa Markdown at makakuha ng malinis na HTML na maaari mong i-paste sa CMS, email template o web page. Ipinapakita ng live preview kung paano magiging itsura ang resulta habang nagta-type ka.</p>

<h2>Ano ang magagawa mo sa converter na ito?</h2>
<ul>
    <li>I-convert ang GitHub-flavored Markdown: mga heading, listahan, link, larawan, talahanayan, task list at fenced code block.</li>
    <li>Tingnan ang live preview ng na-render na HTML sa ilalim ng editor.</li>
    <li>Magbukas ng <code>.md</code> na file at i-download ang resulta bilang <code>.html</code> na file.</li>
</ul>

<h2>Paano i-convert ang Markdown sa HTML</h2>
<ol>
    <li>I-type o i-paste ang Markdown sa Input pane, o i-click ang Open file.</li>
    <li>Suriin ang resulta sa Preview.</li>
    <li>Kopyahin ang HTML o i-download ito.</li>
</ol>

<h2>Markdown cheat sheet</h2>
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
<p>Kailangan mo ba ang kabaligtaran? Gamitin ang <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML to Markdown converter</a>.</p>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
