{{-- xml-viewer page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Terokai XML sebagai pokok</h2>
<p>Fail XML yang besar, seperti suapan, respons SOAP dan fail konfigurasi, sukar dibaca sebagai teks. Tampal di sini untuk melayari elemen sebagai pokok, mencari mana-mana tag, atribut atau nilai, dan menyalin laluan ke sesuatu nod.</p>

<h2>Apakah yang boleh anda lakukan dengan pemapar XML ini?</h2>
<ul>
    <li>Buka dan tutup elemen, atau kembangkan dan lipat semuanya sekaligus.</li>
    <li>Lihat atribut sebagai kunci <code>@name</code> di sebelah elemen anak.</li>
    <li>Cari tag, atribut dan teks. Padanan diserlahkan dan didedahkan.</li>
    <li>Klik nod untuk menyalin laluannya, seperti <code>$.catalog.book[0].title</code>.</li>
    <li>Salin atau muat turun XML, yang diinden dengan kemas. Ralat menunjukkan baris dan lajur.</li>
</ul>

<h2>Cara melihat XML</h2>
<ol>
    <li>Tampal XML ke dalam anak tetingkap Input, atau klik Buka fail.</li>
    <li>Layari pokok di sebelah kanan dan buka nod yang anda perlukan.</li>
    <li>Cari tag atau nilai, atau klik satu baris untuk melihat laluannya.</li>
    <li>Salin atau muat turun XML yang telah diformatkan.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />
