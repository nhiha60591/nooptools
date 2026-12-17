{{-- contact page content (ms). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Kami membaca setiap mesej. Cara terpantas untuk menghubungi kami ialah melalui e-mel:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Apa yang perlu disertakan</h2>
<ul>
    <li><strong>Laporan pepijat:</strong> alamat alat, apa yang anda masukkan, apa yang anda jangkakan dan apa yang berlaku. Jangan sertakan maklumat sensitif.</li>
    <li><strong>Pembetulan terjemahan:</strong> halaman, bahasa dan ayat yang anda cadangkan.</li>
    <li><strong>Idea alat:</strong> apa yang ingin anda lakukan dan bagaimana anda melakukannya sekarang.</li>
    <li><strong>Permintaan privasi:</strong> alamat e-mel akaun anda, jika ada, dan apa yang anda mahu kami lakukan. Lihat <a href="{{ route('site.privacy') }}">Dasar Privasi</a> untuk hak anda.</li>
</ul>

<p>Kami biasanya membalas dalam beberapa hari bekerja. Kami boleh membalas dalam bahasa Inggeris dan mungkin menggunakan alat terjemahan untuk membalas dalam bahasa lain.</p>
