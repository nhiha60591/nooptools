{{-- terms page content (id). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Ketentuan ini berlaku untuk penggunaan {{ config('app.name') }} (“situs”) dan alat-alatnya. Dengan menggunakan situs, Anda menyetujuinya. Jika tidak setuju, mohon jangan gunakan situs ini.</p>

<h2>Menggunakan alat</h2>
<p>Alat dapat digunakan gratis untuk keperluan pribadi maupun komersial. Anda tetap memiliki semua hak atas konten yang Anda masukkan ke alat dan hasil yang dihasilkannya. Karena alat berjalan di browser Anda, Anda bertanggung jawab atas data yang Anda proses dengannya.</p>

<h2>Penggunaan yang dapat diterima</h2>
<p>Mohon jangan:</p>
<ul>
    <li>menggunakan situs untuk melanggar hukum atau hak orang lain;</li>
    <li>mencoba mengganggu, membebani, atau mengakses tanpa izin situs atau infrastrukturnya;</li>
    <li>mengambil atau menyalin situs dalam skala yang memengaruhi ketersediaannya, atau mengakui halaman situs sebagai milik Anda.</li>
</ul>

<h2>Akun</h2>
<p>Jika Anda membuat akun, jaga keamanan data masuk Anda dan beri tahu kami jika Anda curiga orang lain telah menggunakannya. Anda bertanggung jawab atas aktivitas di akun Anda. Kami dapat menangguhkan atau menutup akun yang melanggar ketentuan ini. Anda dapat menghapus akun kapan saja dari pengaturan akun.</p>

<h2>Hasil disediakan apa adanya</h2>
<p>Kami berupaya agar alat akurat, tetapi konversi, perhitungan, nilai yang dihasilkan, dan hasil lainnya dapat mengandung kesalahan. Periksa hasil penting sebelum mengandalkannya, terutama untuk keputusan keuangan, hukum, medis, keselamatan, atau keamanan. Nilai dari generator seperti kata sandi dan ID dibuat oleh browser Anda; nilailah sendiri apakah nilai tersebut memenuhi kebutuhan keamanan Anda.</p>
<p>Situs dan alatnya disediakan “apa adanya” dan “sebagaimana tersedia”, tanpa jaminan apa pun, baik tersurat maupun tersirat, termasuk jaminan akurasi, kesesuaian untuk tujuan tertentu, dan tidak adanya pelanggaran.</p>

<h2>Batasan tanggung jawab</h2>
<p>Sejauh diizinkan oleh hukum, {{ config('app.name') }} tidak bertanggung jawab atas kerugian tidak langsung, insidental, khusus, konsekuensial, atau hukuman, maupun kehilangan data, keuntungan, atau pendapatan yang timbul dari penggunaan atau ketidakmampuan menggunakan situs atau alatnya. Tidak ada dalam ketentuan ini yang membatasi tanggung jawab yang tidak dapat dibatasi menurut hukum yang berlaku.</p>

<h2>Konten kami</h2>
<p>Desain, teks, kode, dan merek situs adalah milik {{ config('app.name') }} dan pemberi lisensinya. Anda boleh menautkan ke halaman mana pun di situs ini.</p>

<h2>Tautan dan layanan pihak ketiga</h2>
<p>Situs dapat menautkan ke situs web lain dan menggunakan layanan pihak ketiga yang dijelaskan dalam <a href="{{ route('site.privacy') }}">Kebijakan Privasi</a> kami. Kami tidak bertanggung jawab atas konten atau praktik situs web lain.</p>

<h2>Perubahan</h2>
<p>Kami dapat mengubah situs, menambah atau menghapus alat, dan memperbarui ketentuan ini. Saat memperbarui, kami akan mengubah tanggal “Terakhir diperbarui” di bagian atas. Dengan terus menggunakan situs setelah perubahan, Anda menerima ketentuan yang diperbarui.</p>

<h2>Kontak</h2>
<p>Ada pertanyaan tentang ketentuan ini? Kirim email ke <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Jika terjemahan ketentuan ini berbeda dari versi bahasa Inggris, versi bahasa Inggris yang berlaku.</p>
