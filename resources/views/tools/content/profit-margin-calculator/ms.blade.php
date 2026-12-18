{{-- profit-margin-calculator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margin, markup dan harga di satu tempat</h2>
<p>Masukkan kos item dan harga jualan anda untuk melihat keuntungan, margin dan markup. Atau mulakan dengan sasaran margin atau markup untuk mencari harga yang sesuai.</p>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Di bawah <strong>Tetapan</strong>, pilih satu <strong>Mod</strong>.</li>
    <li>Masukkan <strong>Kos</strong> item tersebut.</li>
    <li>Masukkan <strong>Harga jualan</strong>, <strong>Sasaran margin</strong> atau <strong>Sasaran markup</strong>, bergantung pada mod.</li>
    <li>Lihat hasilnya. Hasil dikemas kini semasa anda menaip.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Hasil</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Keuntungan</td><td>harga − kos</td></tr>
        <tr><td>Margin</td><td>(harga − kos) ÷ harga</td></tr>
        <tr><td>Markup</td><td>(harga − kos) ÷ kos</td></tr>
        <tr><td>Harga daripada margin</td><td>kos ÷ (1 − margin)</td></tr>
        <tr><td>Harga daripada markup</td><td>kos × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>Contoh pengiraan</h2>
<p>Sesuatu item berkos 40.00 dan dijual pada harga 100.00. Keuntungannya ialah 60.00, iaitu margin 60% dan markup 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Margin atau markup?</h2>
<p>Margin sentiasa lebih rendah daripada markup untuk harga yang sama. Markup 50% hanyalah margin 33.33%, jadi pastikan anda tahu yang mana satu dimaksudkan oleh sasaran harga.</p>
