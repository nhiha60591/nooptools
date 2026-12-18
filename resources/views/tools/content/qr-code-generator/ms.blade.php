{{-- qr-code-generator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cipta kod QR daripada sebarang teks</h2>
<p>Kod QR ialah kod bar berbentuk segi empat sama yang boleh dibaca oleh kamera telefon. Mengimbasnya boleh membuka laman web, menyambung ke rangkaian Wi-Fi, menyimpan kenalan atau memaparkan mesej. Taip atau tampal kandungan anda dan kod QR akan muncul serta-merta, sedia untuk dimuat turun.</p>
<p>Kod ini bersifat statik: kandungan anda disimpan dalam coraknya sendiri. Kod ini tidak akan tamat tempoh, tiada had imbasan dan tidak menghantar pengguna melalui pautan penjejakan. Semuanya dijana dalam pelayar anda, jadi tiada apa yang anda taip dihantar ke pelayan kami.</p>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tampal pautan atau taip teks anda di sebelah kiri. Untuk Wi-Fi, kenalan dan lain-lain, gunakan salah satu format di bawah.</li>
    <li>Pilih <strong>SVG</strong> untuk alat cetakan dan reka bentuk, atau <strong>PNG</strong> untuk dokumen, sembang dan laman web.</li>
    <li>Tetapkan <strong>Saiz (px)</strong> dan <strong>Margin</strong> di sekeliling kod.</li>
    <li>Gayakan kod: pilih bentuk <strong>Titik</strong>, <strong>Sudut</strong> dan <strong>Titik sudut</strong>, pilih <strong>Warna</strong> dan <strong>Latar belakang</strong>, serta tambahkan <strong>Logo</strong> anda jika mahu.</li>
    <li>Klik <strong>Muat turun</strong> untuk menyimpan imej, atau <strong>Salin</strong> untuk menyalin markup SVG atau URL data PNG.</li>
    <li>Imbas kod dengan telefon anda sebelum mencetak atau berkongsinya.</li>
</ol>

<h2>Apa yang boleh dimasukkan dalam kod QR</h2>
<p>Telefon mengecam format ini dan menawarkan tindakan yang sepadan, seperti menyambung ke rangkaian atau menghubungi nombor tersebut.</p>
<table>
    <thead>
        <tr><th>Jenis</th><th>Teks untuk dimasukkan</th></tr>
    </thead>
    <tbody>
        <tr><td>Laman web</td><td><code>https://example.com</code></td></tr>
        <tr><td>Rangkaian Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-mel</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Panggilan telefon</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Mesej teks</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Lokasi</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Kad kenalan</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Teks biasa</td><td>Sebarang teks, dalam apa-apa bahasa</td></tr>
    </tbody>
</table>
<p>Untuk Wi-Fi, gunakan <code>T:WPA</code> untuk rangkaian WPA dan WPA2, <code>T:WEP</code> untuk yang lebih lama, atau <code>T:nopass</code> untuk rangkaian terbuka. Letakkan garis condong belakang sebelum sebarang <code>;</code>, <code>,</code>, <code>:</code> atau <code>\</code> dalam nama rangkaian atau kata laluan.</p>

<h2>Gayakan kod QR anda</h2>
<table>
    <thead>
        <tr><th>Pilihan</th><th>Pilihan yang ada</th></tr>
    </thead>
    <tbody>
        <tr><td>Titik</td><td>Segi empat sama, Bulat bucu (titik berjiran bercantum menjadi bentuk yang licin) atau Titik (titik bulat)</td></tr>
        <tr><td>Sudut</td><td>Segi empat sama, Bulat bucu atau Bulatan untuk tiga petak besar di sudut</td></tr>
        <tr><td>Titik sudut</td><td>Segi empat sama, Bulat bucu atau Bulatan untuk titik di dalam setiap petak sudut</td></tr>
        <tr><td>Latar belakang lutsinar</td><td>Membiarkan latar belakang kosong, supaya anda boleh meletakkan kod pada reka bentuk anda sendiri</td></tr>
        <tr><td>Logo</td><td>Imej dari peranti anda, diletakkan di tengah pada alas kecil; <strong>Saiz logo (%)</strong> menetapkan lebarnya</td></tr>
    </tbody>
</table>
<p>Apabila anda menambah logo, kod sentiasa menggunakan pembetulan ralat Tinggi, jadi ia masih boleh dibaca walaupun logo menutupi sebahagiannya. Logo anda dibaca dalam pelayar anda dan tidak pernah dimuat naik.</p>

<h2>Tahap pembetulan ralat</h2>
<p>Kod QR menyimpan data pemulihan tambahan, jadi ia masih boleh dibaca apabila sebahagian kod rosak atau tertutup. Tahap yang lebih tinggi lebih tahan lasak tetapi menjadikan kod lebih padat.</p>
<table>
    <thead>
        <tr><th>Tahap</th><th>Boleh dipulihkan</th><th>Terbaik untuk</th></tr>
    </thead>
    <tbody>
        <tr><td>Rendah</td><td>Kira-kira 7%</td><td>Teks panjang yang dipaparkan pada skrin</td></tr>
        <tr><td>Sederhana</td><td>Kira-kira 15%</td><td>Kebanyakan kegunaan</td></tr>
        <tr><td>Kuartil</td><td>Kira-kira 25%</td><td>Kod bercetak yang mungkin lusuh</td></tr>
        <tr><td>Tinggi</td><td>Kira-kira 30%</td><td>Cetakan kecil, permukaan kasar, atau logo di atasnya</td></tr>
    </tbody>
</table>

<h2>Petua untuk kod yang sentiasa boleh diimbas</h2>
<ul>
    <li>Kekalkan kontras yang kuat: kod gelap pada latar belakang cerah. Kod yang diterbalikkan atau pucat gagal diimbas pada banyak telefon.</li>
    <li>Dengan latar belakang lutsinar, letakkan kod pada kawasan cerah dan kosong, bukan pada foto atau warna gelap.</li>
    <li>Tinggalkan margin sekurang-kurangnya 4 modul di sekeliling kod. Pengimbas memerlukan zon senyap ini untuk mengesannya.</li>
    <li>Cetak dengan lebar sekurang-kurangnya 2 cm (0.8 in), dan lebih besar jika orang akan mengimbasnya dari jauh.</li>
    <li>Kandungan yang lebih pendek menghasilkan kod yang lebih ringkas. Gunakan pautan pendek dan bukannya URL panjang dengan parameter penjejakan.</li>
    <li>Gunakan SVG apabila mencetak saiz besar, supaya tepinya kekal tajam.</li>
</ul>
