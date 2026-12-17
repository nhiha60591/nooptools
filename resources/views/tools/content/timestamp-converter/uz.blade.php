{{-- timestamp-converter page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unix vaqt belgisini sanaga va sanani vaqt belgisiga aylantirish</h2>
<p>Unix vaqt belgisi 1970 yil 1 yanvar, soat 00:00 UTC dan boshlab o'tgan soniyalarni hisoblaydi. Loglar, ma'lumotlar bazalari va API'lar uni ishlatadi, chunki u qisqa va vaqt mintaqasiga bog'liq emas. Bu vosita vaqt belgisini o'qiladigan sanaga, sanani esa yana vaqt belgisiga aylantiradi.</p>

<h2>Bu konvertor bilan nimalar qilish mumkin?</h2>
<ul>
    <li>Unix soniyalari, Unix millisekundlari yoki <code>2026-01-31T09:00:00Z</code> kabi sanani joylashtiring.</li>
    <li>Vaqtni soniyalarda, millisekundlarda, ISO 8601, UTC va o'z vaqt mintaqangizda bir vaqtning o'zida ko'ring.</li>
    <li>Ushbu lahzadan qancha vaqt oldin yoki qancha vaqt keyin ekanini ko'ring.</li>
</ul>

<h2>Vaqt belgisini qanday aylantirish</h2>
<ol>
    <li>Kiritish oynasiga vaqt belgisi yoki sanani joylashtiring. Sinab ko'rish uchun Namuna tugmasini bosing.</li>
    <li>Chiqish oynasidagi har bir formatni o'qing va kerakli formatni nusxalang.</li>
</ol>

<h2>Vaqt belgisi formatlari</h2>
<table>
    <thead><tr><th>Format</th><th>Misol</th><th>Ishlatiladi</th></tr></thead>
    <tbody>
        <tr><td>Unix soniyalari (10 raqam)</td><td><code>1767225600</code></td><td>Ko'pchilik ma'lumotlar bazalari, PHP, Python, JWT</td></tr>
        <tr><td>Unix millisekundlari (13 raqam)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON API'lar</td></tr>
    </tbody>
</table>
