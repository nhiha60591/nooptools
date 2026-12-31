{{-- html-entities page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Paparkan kod dan simbol dengan selamat dalam HTML</h2>
<p>Gunakan alat ini untuk meletakkan contoh kod dalam catatan blog, atau untuk membersihkan teks yang penuh dengan kod seperti <code>&amp;amp;</code> dan <code>&amp;#39;</code>.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

<h2>Entiti biasa</h2>
<table>
    <thead>
        <tr><th>Aksara</th><th>Entiti</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Ruang tanpa pemisah baris</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Adakah anda perlu mengekod aksara beraksen?</h2>
<p>Tidak untuk halaman biasa. Jika disimpan sebagai UTF-8, huruf seperti é dipaparkan dengan betul seadanya. Kodkan huruf tersebut hanya untuk sistem lama atau e-mel yang merosakkannya.</p>
