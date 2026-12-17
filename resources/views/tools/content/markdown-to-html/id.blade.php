{{-- markdown-to-html page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konversi Markdown ke HTML</h2>
<p>Tulis dalam Markdown dan dapatkan HTML yang rapi untuk ditempel ke CMS, template email, atau halaman web. Pratinjau langsung menampilkan tampilan hasilnya saat Anda mengetik.</p>

<h2>Apa yang bisa dilakukan dengan konverter ini?</h2>
<ul>
    <li>Konversi Markdown versi GitHub: judul, daftar, tautan, gambar, tabel, daftar tugas, dan blok kode berpagar.</li>
    <li>Lihat pratinjau langsung HTML yang dirender di bawah editor.</li>
    <li>Buka file <code>.md</code> dan unduh hasilnya sebagai file <code>.html</code>.</li>
</ul>

<h2>Cara mengonversi Markdown ke HTML</h2>
<ol>
    <li>Ketik atau tempel Markdown di panel Input, atau klik Buka file.</li>
    <li>Periksa hasilnya di Pratinjau.</li>
    <li>Salin HTML-nya atau unduh.</li>
</ol>

<h2>Contekan Markdown</h2>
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
<p>Perlu arah sebaliknya? Gunakan <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">konverter HTML ke Markdown</a>.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />
