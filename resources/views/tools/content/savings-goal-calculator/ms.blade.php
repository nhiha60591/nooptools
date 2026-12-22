{{-- savings-goal-calculator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tukarkan matlamat kepada pelan bulanan</h2>
<p>Sama ada untuk deposit rumah, kereta atau dana kecemasan, masukkan jumlah yang anda perlukan, berapa yang telah anda simpan, kadar faedah dan bila wang itu diperlukan. Anda akan nampak berapa yang perlu diketepikan setiap bulan untuk mencapainya.</p>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Masukkan <strong>Matlamat simpanan</strong> dan <strong>Simpanan semasa</strong> anda.</li>
    <li>Masukkan <strong>Kadar faedah tahunan</strong> yang diperoleh simpanan anda. Gunakan 0% untuk wang tunai.</li>
    <li>Masukkan <strong>Tahun untuk mencapai matlamat</strong>.</li>
    <li>Baca deposit bulanan. Ia dikemas kini semasa anda menaip.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Hasil</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Pertumbuhan bulanan (g)</td><td>1 + kadar ÷ 12</td></tr>
        <tr><td>Masih diperlukan</td><td>matlamat − simpanan semasa × g<sup>n</sup></td></tr>
        <tr><td>Deposit bulanan</td><td>masih diperlukan × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n ialah bilangan bulan. Tanpa faedah, deposit bulanan ialah jumlah yang masih diperlukan ÷ n.</p>

<h2>Contoh pengiraan</h2>
<p>Untuk mencapai 50,000.00 dalam 5 tahun dengan simpanan 5,000.00 pada kadar 4%, anda perlu mendeposit 662.08 sebulan. Anda memasukkan 39,724.61, dan faedah menambah 5,275.39.</p>
<x-calculator-example :tool="$tool" />

<h2>Kekalkan disiplin menyimpan</h2>
<ul>
    <li><strong>Automatikkan.</strong> Tetapkan pindahan tetap pada hari gaji supaya wang itu disimpan sebelum sempat dibelanjakan.</li>
    <li><strong>Beri lebih masa.</strong> Setahun tambahan merendahkan deposit bulanan dan membolehkan faedah melakukan lebih banyak kerja.</li>
    <li><strong>Semak semula.</strong> Apabila kadar atau simpanan anda berubah, masukkan nombor baharu supaya pelan kekal di landasan.</li>
</ul>
