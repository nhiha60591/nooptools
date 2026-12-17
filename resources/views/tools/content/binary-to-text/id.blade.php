{{-- binary-to-text page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ubah kode biner dan ASCII menjadi teks</h2>
<p>Komputer menyimpan teks sebagai angka. Alat ini mengubah angka-angka tersebut kembali menjadi teks yang dapat dibaca, atau mengubah teks menjadi kode biner, heksadesimal, oktal, atau desimal untuk teka-teki, pelajaran, dan debugging.</p>

<h2>Apa saja yang bisa dilakukan dengan konverter ini?</h2>
<ul>
    <li>Menerjemahkan biner seperti <code>01001000 01101001</code> menjadi teks.</li>
    <li>Mengubah kode ASCII seperti <code>72 101 108 108 111</code> menjadi kata.</li>
    <li>Mengonversi teks menjadi biner, heksadesimal, oktal, atau desimal.</li>
    <li>Menempelkan byte yang dipisahkan spasi, koma, atau tanpa pemisah sama sekali.</li>
    <li>Menggunakan bahasa apa pun dan emoji: byte dibaca sebagai UTF-8.</li>
</ul>

<h2>Cara mengubah biner ke teks</h2>
<ol>
    <li>Tempelkan kode ke panel Input.</li>
    <li>Pilih formatnya: Biner, Heksadesimal, Desimal, atau Oktal.</li>
    <li>Gunakan Tukar untuk mengubah teks kembali menjadi kode.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />
