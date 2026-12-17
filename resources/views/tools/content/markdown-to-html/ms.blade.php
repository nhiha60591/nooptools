{{-- markdown-to-html page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tukar Markdown kepada HTML</h2>
<p>Tulis dalam Markdown dan dapatkan HTML yang kemas untuk ditampal ke dalam CMS, templat e-mel atau halaman web. Pratonton langsung menunjukkan rupa hasilnya semasa anda menaip.</p>

<h2>Apakah yang boleh anda lakukan dengan penukar ini?</h2>
<ul>
    <li>Tukar Markdown gaya GitHub: tajuk, senarai, pautan, imej, jadual, senarai tugasan dan blok kod berpagar.</li>
    <li>Lihat pratonton langsung HTML yang dipaparkan di bawah penyunting.</li>
    <li>Buka fail <code>.md</code> dan muat turun hasilnya sebagai fail <code>.html</code>.</li>
</ul>

<h2>Cara menukar Markdown kepada HTML</h2>
<ol>
    <li>Taip atau tampal Markdown dalam anak tetingkap Input, atau klik Buka fail.</li>
    <li>Semak hasilnya dalam Pratonton.</li>
    <li>Salin HTML atau muat turunnya.</li>
</ol>

<h2>Helaian rujukan pantas Markdown</h2>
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
<p>Perlukan arah sebaliknya? Gunakan <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">penukar HTML kepada Markdown</a>.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />
