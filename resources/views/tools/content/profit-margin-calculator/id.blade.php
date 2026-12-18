{{-- profit-margin-calculator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margin, markup, dan harga dalam satu tempat</h2>
<p>Masukkan modal barang dan harga jualnya untuk melihat keuntungan, margin, dan markup. Atau mulai dari target margin atau markup untuk menemukan harga jual yang tepat.</p>

<h2>Cara menggunakan</h2>
<ol>
    <li>Di bagian <strong>Pengaturan</strong>, pilih <strong>Mode</strong>.</li>
    <li>Masukkan <strong>Modal</strong> barang.</li>
    <li>Masukkan <strong>Harga jual</strong>, <strong>Target margin</strong>, atau <strong>Target markup</strong>, tergantung mode yang dipilih.</li>
    <li>Lihat hasilnya. Hasil diperbarui otomatis saat Anda mengetik.</li>
</ol>

<h2>Rumus yang digunakan</h2>
<table>
    <thead>
        <tr><th>Hasil</th><th>Rumus</th></tr>
    </thead>
    <tbody>
        <tr><td>Keuntungan</td><td>harga − modal</td></tr>
        <tr><td>Margin</td><td>(harga − modal) ÷ harga</td></tr>
        <tr><td>Markup</td><td>(harga − modal) ÷ modal</td></tr>
        <tr><td>Harga dari margin</td><td>modal ÷ (1 − margin)</td></tr>
        <tr><td>Harga dari markup</td><td>modal × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>Contoh perhitungan</h2>
<p>Sebuah barang bermodal 40,00 dan dijual seharga 100,00. Keuntungannya 60,00, dengan margin 60% dan markup 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Margin atau markup?</h2>
<p>Untuk harga yang sama, margin selalu lebih rendah daripada markup. Markup 50% hanya setara dengan margin 33,33%, jadi pastikan Anda tahu target harga tersebut mengacu pada yang mana.</p>
