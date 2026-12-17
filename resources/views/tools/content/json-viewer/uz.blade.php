{{-- json-viewer page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON'ni daraxt ko'rinishida o'rganing</h2>
<p>Uzun API javoblari va konfiguratsiya fayllarini oddiy matn ko'rinishida o'qish qiyin. Ularni shu yerga joylashtiring va ma'lumotlarni daraxt sifatida ko'rib chiqing: faqat kerakli qismlarni oching, kalit yoki qiymatni qidiring hamda istalgan maydonning aniq yo'lini nusxalang.</p>

<h2>Ushbu JSON ko'ruvchi bilan nimalar qilish mumkin?</h2>
<ul>
    <li>Obyekt va massivlarni oching hamda yoping, yoki hammasini bir vaqtning o'zida yoyib yig'ing.</li>
    <li>Har bir obyekt va massivda nechta element borligini ko'ring, masalan <code>{4}</code> yoki <code>[3]</code>.</li>
    <li>Kalit va qiymatlarni qidiring. Mos kelganlar ajratib ko'rsatiladi va daraxt ularni ko'rsatish uchun ochiladi.</li>
    <li>Qatorni bosing va kodda foydalanishga tayyor yo'lini oling, masalan <code>$.employees.employee[0].firstName</code>.</li>
    <li>Satr qiymatlaridagi havolalarni bir bosishda oching.</li>
    <li>Formatlangan JSON'ni nusxalang yoki yuklab oling, xohlasangiz kalitlarni saralangan holda.</li>
</ul>

<h2>JSON'ni qanday ko'rish mumkin</h2>
<ol>
    <li>JSON'ingizni Kiritish oynasiga joylashtiring yoki Faylni ochish tugmasini bosing.</li>
    <li>O'ngdagi daraxtni ko'rib chiqing. Tugunni ochish yoki yopish uchun strelkalarni bosing.</li>
    <li>Kalit yoki qiymatni topish uchun qidiruv maydoniga yozing.</li>
    <li>Qatorni bosing va hujjatdagi joyini nusxalash uchun Yo'lni nusxalash tugmasidan foydalaning.</li>
</ol>

<h2>Daraxtni o'qish</h2>
<table>
    <thead><tr><th>Ko'rinishi</th><th>Ma'nosi</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>3 ta kalitli obyekt.</td></tr>
        <tr><td><code>tags [2]</code></td><td>2 ta elementli massiv. Elementlar 0 dan raqamlanadi.</td></tr>
        <tr><td><code>"text"</code></td><td>Satr.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Son, mantiqiy qiymat va bo'sh qiymat.</td></tr>
    </tbody>
</table>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
