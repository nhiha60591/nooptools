{{-- markdown-to-html page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konvertera Markdown till HTML</h2>
<p>Skriv i Markdown och få ren HTML som du kan klistra in i ett CMS, en e-postmall eller en webbsida. En live-förhandsvisning visar hur resultatet kommer att se ut medan du skriver.</p>

<h2>Vad kan du göra med den här konverteraren?</h2>
<ul>
    <li>Konvertera GitHub-flavored Markdown: rubriker, listor, länkar, bilder, tabeller, uppgiftslistor och kodblock med inramning.</li>
    <li>Se en live-förhandsvisning av den renderade HTML:en under editorn.</li>
    <li>Öppna en <code>.md</code>-fil och ladda ner resultatet som en <code>.html</code>-fil.</li>
</ul>

<h2>Så konverterar du Markdown till HTML</h2>
<ol>
    <li>Skriv eller klistra in Markdown i fältet Indata, eller klicka på Öppna fil.</li>
    <li>Kontrollera resultatet i förhandsvisningen.</li>
    <li>Kopiera HTML:en eller ladda ner den.</li>
</ol>

<h2>Markdown-fusklapp</h2>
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
<p>Behöver du åt andra hållet? Använd <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML till Markdown-konverteraren</a>.</p>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />
