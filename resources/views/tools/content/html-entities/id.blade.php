{{-- html-entities page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tampilkan kode dan simbol dengan aman di HTML</h2>
<p>Gunakan alat ini untuk menaruh contoh kode di artikel blog, atau untuk merapikan teks yang penuh kode seperti <code>&amp;amp;</code> dan <code>&amp;#39;</code>.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

<h2>Entity yang umum</h2>
<table>
    <thead>
        <tr><th>Karakter</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Spasi tanpa pemisah baris (non-breaking space)</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Apakah huruf beraksen perlu di-encode?</h2>
<p>Tidak untuk halaman biasa. Jika disimpan sebagai UTF-8, huruf seperti é akan tampil dengan benar apa adanya. Encode hanya untuk sistem lama atau email yang merusaknya.</p>
