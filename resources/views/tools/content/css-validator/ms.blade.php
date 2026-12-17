{{-- css-validator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Semak CSS anda untuk ralat</h2>
<p>Satu salah taip dalam nama sifat atau nilai yang salah menyebabkan pelayar melangkau baris itu tanpa amaran. Pengesah ini menyenaraikan setiap masalah beserta nombor barisnya, supaya anda boleh membetulkannya sebelum ia sampai ke produksi.</p>

<h2>Apakah yang disemak oleh pengesah CSS?</h2>
<ul>
    <li>Sifat yang tidak diketahui, seperti <code>colr</code> dan bukannya <code>color</code>.</li>
    <li>Nilai yang tidak sah, seperti <code>width: 10 px</code> atau terlalu banyak nilai untuk <code>margin</code>.</li>
    <li>Pemilih yang tidak sah dan peraturan tanpa pemilih.</li>
    <li>Kurungan kerinting yang hilang atau berlebihan, dan peraturan at-rule yang tidak diketahui.</li>
    <li>CSS moden: sifat tersuai, bersarang, <code>@layer</code>, <code>@container</code> dan lain-lain.</li>
</ul>

<h2>Cara mengesahkan CSS</h2>
<ol>
    <li>Tampal helaian gaya anda ke dalam anak tetingkap Input, atau buka fail <code>.css</code>.</li>
    <li>Baca laporan: setiap masalah menunjukkan nombor barisnya.</li>
    <li>Betulkan baris-baris tersebut dalam editor anda, kemudian tampal semula untuk mengesahkan.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />
