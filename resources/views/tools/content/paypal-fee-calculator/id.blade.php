{{-- paypal-fee-calculator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Hitung biaya PayPal dari dua arah</h2>
<p>Lihat berapa yang dipotong PayPal dari sebuah pembayaran, atau berapa yang perlu ditagih agar Anda menerima jumlah penuh setelah biaya.</p>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Di bagian <strong>Pengaturan</strong>, pilih <strong>Mode</strong>: "Biaya dari jumlah" atau "Jumlah yang diminta".</li>
    <li>Masukkan <strong>Jumlah pembayaran</strong>, atau <strong>Jumlah yang ingin Anda terima</strong>.</li>
    <li>Pilih <strong>Jenis pembayaran</strong>, lalu aktifkan <strong>Internasional</strong> untuk pembayaran dari negara lain.</li>
    <li>Lihat biaya dan jumlah yang Anda terima atau yang sebaiknya diminta.</li>
</ol>

<h2>Sekilas biaya PayPal (AS)</h2>
<table>
    <thead>
        <tr><th>Jenis pembayaran</th><th>Biaya</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49% + 0,49</td></tr>
        <tr><td>Pembayaran kartu</td><td>2,99% + 0,49</td></tr>
        <tr><td>Barang &amp; jasa</td><td>2,99%</td></tr>
        <tr><td>Pembayaran internasional</td><td>+1,5%</td></tr>
    </tbody>
</table>
<p>Biaya konversi mata uang tidak termasuk.</p>

<h2>Contoh perhitungan</h2>
<p>Seorang pelanggan membayar 100,00 melalui PayPal Checkout. PayPal memotong 3,98, sehingga 96,02 masuk ke akun Anda. Untuk menerima penuh 100,00, mintalah 104,12.</p>
<x-calculator-example :tool="$tool" />
