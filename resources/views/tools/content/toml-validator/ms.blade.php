{{-- toml-validator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sahkan fail konfigurasi TOML</h2>
<p>TOML ialah format konfigurasi di sebalik Cargo, pyproject.toml, Hugo dan banyak alat lain. Satu tanda petik yang hilang atau kunci pendua boleh menghentikan pembinaan. Tampal fail anda di sini untuk mengesan masalahnya dengan pantas.</p>

<h2>Apa yang boleh anda lakukan dengannya?</h2>
<ul>
    <li>Semak sintaks mengikut TOML 1.0.</li>
    <li>Lihat baris dan lajur tepat bagi ralat pertama.</li>
    <li>Kesan kunci pendua, tarikh yang tidak sah serta rentetan atau tatasusunan yang tidak ditutup.</li>
    <li>Dapatkan bilangan jadual dan kunci apabila fail itu sah.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tampal TOML ke dalam anak tetingkap Input, atau buka fail <code>.toml</code>.</li>
    <li>Baca keputusannya: sah, atau ralat beserta baris dan lajurnya.</li>
    <li>Betulkan baris tersebut dan semak semula.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />
