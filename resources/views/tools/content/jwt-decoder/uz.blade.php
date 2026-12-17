{{-- jwt-decoder page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JWT dekoderi bilan tokenni o'qing</h2>
<p>JWT nuqtalar bilan ajratilgan uchta Base64URL qismdan iborat: sarlavha, da'volarni o'z ichiga olgan yuk (payload) va imzo. Tokenni joylashtiring, shunda uning sarlavhasi va yuki formatlangan JSON ko'rinishida chiqadi hamda amal qilish muddati tekshiriladi.</p>

<h2>Bu JWT dekoderi bilan nima qila olasiz?</h2>
<ul>
    <li>Sarlavhani (algoritm va token turi) hamda yukni formatlangan JSON ko'rinishida o'qing.</li>
    <li>Berilgan vaqt, bundan oldin emas va amal qilish muddati tugash vaqtlarini o'qilishi oson sanalar sifatida ko'ring, muddati o'tganmi yoki hali amal qilayotganini aniq holat bilan bilib oling.</li>
    <li>Butun <code>Authorization</code> sarlavhasini joylashtirsangiz, <code>Bearer</code> prefiksi avtomatik olib tashlanadi.</li>
</ul>

<h2>JWT ni qanday dekodlash mumkin</h2>
<ol>
    <li>Tokenni Kiritish oynasiga joylashtiring yoki Namuna tugmasini bosing.</li>
    <li>Chiqish oynasida sarlavha, yuk va vaqt da'volarini o'qing.</li>
</ol>

<h2>Keng tarqalgan JWT da'volari</h2>
<table>
    <thead><tr><th>Da'vo</th><th>Ma'nosi</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Mavzu: token kimga tegishli, odatda foydalanuvchi ID si</td></tr>
        <tr><td><code>iss</code></td><td>Emitent: tokenni kim yaratgan</td></tr>
        <tr><td><code>aud</code></td><td>Auditoriya: token kimga mo'ljallangan</td></tr>
        <tr><td><code>iat</code></td><td>Berilgan vaqt: token qachon yaratilgan</td></tr>
        <tr><td><code>nbf</code></td><td>Bundan oldin emas: token bu vaqtdan oldin amal qilmaydi</td></tr>
        <tr><td><code>exp</code></td><td>Amal qilish muddati tugaydi: token bu vaqtdan keyin amal qilmaydi</td></tr>
    </tbody>
</table>
