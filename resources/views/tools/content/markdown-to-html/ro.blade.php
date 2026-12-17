{{-- markdown-to-html page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertește Markdown în HTML</h2>
<p>Scrie în Markdown și obține HTML curat, pe care îl poți lipi într-un CMS, într-un șablon de e-mail sau într-o pagină web. Previzualizarea live arată cum va arăta rezultatul pe măsură ce scrii.</p>

<h2>Ce poți face cu acest convertor?</h2>
<ul>
    <li>Convertești Markdown cu aromă GitHub: titluri, liste, linkuri, imagini, tabele, liste de sarcini și blocuri de cod delimitate.</li>
    <li>Vezi o previzualizare live a HTML-ului randat sub editor.</li>
    <li>Deschizi un fișier <code>.md</code> și descarci rezultatul ca fișier <code>.html</code>.</li>
</ul>

<h2>Cum convertești Markdown în HTML</h2>
<ol>
    <li>Scrie sau lipește Markdown în panoul Intrare sau fă clic pe Deschide fișier.</li>
    <li>Verifică rezultatul în Previzualizare.</li>
    <li>Copiază HTML-ul sau descarcă-l.</li>
</ol>

<h2>Foaie de referință Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Titlu</code></td><td><code>&lt;h1&gt;Titlu&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- element</code></td><td><code>&lt;ul&gt;&lt;li&gt;element&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`cod`</code></td><td><code>&lt;code&gt;cod&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Ai nevoie de direcția inversă? Folosește <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">convertorul HTML în Markdown</a>.</p>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
