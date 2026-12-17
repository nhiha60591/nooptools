{{-- contact page content (id). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Kami membaca setiap pesan. Cara tercepat menghubungi kami adalah melalui email:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Yang perlu disertakan</h2>
<ul>
    <li><strong>Laporan bug:</strong> alamat alat, apa yang Anda masukkan, hasil yang Anda harapkan, dan apa yang terjadi. Jangan sertakan data sensitif.</li>
    <li><strong>Perbaikan terjemahan:</strong> halaman, bahasa, dan kalimat yang Anda usulkan.</li>
    <li><strong>Ide alat:</strong> apa yang ingin Anda lakukan dan bagaimana Anda melakukannya sekarang.</li>
    <li><strong>Permintaan privasi:</strong> alamat email akun Anda, jika ada, dan apa yang Anda ingin kami lakukan. Lihat <a href="{{ route('site.privacy') }}">Kebijakan Privasi</a> untuk mengetahui hak Anda.</li>
</ul>

<p>Kami biasanya membalas dalam beberapa hari kerja. Kami dapat membalas dalam bahasa Inggris dan mungkin menggunakan alat terjemahan untuk membalas dalam bahasa lain.</p>
