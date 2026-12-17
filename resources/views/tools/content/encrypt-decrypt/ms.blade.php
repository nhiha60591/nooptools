{{-- encrypt-decrypt page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sulitkan dan nyahsulitkan teks dengan kata laluan</h2>
<p>Perlu hantar nota, kunci atau mesej peribadi melalui saluran yang tidak dipercayai? Sulitkan di sini dengan kata laluan, hantar hasilnya, dan kongsi kata laluan melalui cara lain. Orang lain itu boleh menyahsulitkannya di halaman ini.</p>

<h2>Bagaimana ia berfungsi?</h2>
<ul>
    <li>Teks disulitkan dengan AES-256-GCM, piawaian moden yang juga mengesan pengubahsuaian.</li>
    <li>Kunci dijana daripada kata laluan anda dengan PBKDF2-SHA-256 dan 250,000 pusingan.</li>
    <li>Garam dan IV rawak ditambah setiap kali, jadi teks yang sama memberikan hasil yang berbeza.</li>
    <li>Semuanya berjalan dalam pelayar anda: sama ada teks mahupun kata laluan tidak dihantar ke mana-mana.</li>
</ul>

<h2>Cara menyulitkan teks</h2>
<ol>
    <li>Pilih Sulitkan dan taip kata laluan yang kukuh.</li>
    <li>Tampal teks anda ke dalam anak tetingkap Input.</li>
    <li>Salin teks yang disulitkan. Untuk membacanya, pilih Nyahsulitkan, masukkan kata laluan yang sama dan tampalkannya.</li>
</ol>
