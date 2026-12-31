{{-- vat-calculator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tambah atau hapus PPN</h2>
<p>Buat faktur dari harga tanpa PPN, atau cari tahu berapa pajak yang ada di struk. Perhitungan yang sama berlaku untuk GST dan pajak penjualan lain yang berupa persentase dari harga.</p>

<h2>Rumusnya</h2>
<table>
    <thead>
        <tr><th>Yang diketahui</th><th>Yang dicari</th><th>Rumus</th></tr>
    </thead>
    <tbody>
        <tr><td>Harga tanpa PPN</td><td>Harga dengan PPN</td><td>Harga bersih × (1 + tarif ÷ 100)</td></tr>
        <tr><td>Harga dengan PPN</td><td>Harga tanpa PPN</td><td>Total ÷ (1 + tarif ÷ 100)</td></tr>
        <tr><td>Harga dengan PPN</td><td>PPN</td><td>Total − harga bersih</td></tr>
    </tbody>
</table>

<h2>Soal pembulatan</h2>
<p>PPN dibulatkan ke dua angka desimal. Pada faktur dengan banyak baris, membulatkan setiap baris bisa menghasilkan total yang selisih satu atau dua sen dibandingkan membulatkan sekali di akhir. Ikuti aturan yang berlaku di negara Anda.</p>
