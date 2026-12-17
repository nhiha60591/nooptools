{{-- data-converter page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON, YAML, XML va CSV o'rtasida konvertatsiya qiling</h2>
<p>Skript yozmasdan formatlar o'rtasida ma'lumotlarni ko'chiring. JSON API javobini konfiguratsiya fayli uchun YAML ga, CSV eksportini ilova uchun JSON ga yoki XML oqimini ishlatishingiz mumkin bo'lgan JSON ga aylantiring.</p>

<h2>Bu konvertor bilan nima qilish mumkin?</h2>
<ul>
    <li>JSON, YAML, XML va CSV o'rtasida istalgan yo'nalishda konvertatsiya qiling.</li>
    <li>Chiqishni qayta kiritishga aylantirish va yo'nalishni teskari qilish uchun Almashtirish tugmasini bosing.</li>
    <li>CSV va XML dagi raqamlar hamda true/false qiymatlarini JSON va YAML da haqiqiy raqamlar va mantiqiy qiymatlar sifatida oling.</li>
    <li>CSV fayl noto'g'ri tuzilgan bo'lsa, qator raqami ko'rsatilgan aniq xatolikni ko'ring.</li>
    <li>Natijani to'g'ri kengaytma bilan yuklab oling.</li>
</ul>

<h2>Ma'lumotlarni qanday konvertatsiya qilish mumkin</h2>
<ol>
    <li>Ma'lumotlaringizni Kiritish oynasiga joylashtiring yoki Faylni ochish tugmasini bosing.</li>
    <li>Qaysi formatdan va qaysi formatga konvertatsiya qilishni tanlang.</li>
    <li>Natijani nusxalang yoki yuklab oling.</li>
</ol>

<h2>Qaysi formatdan foydalanish kerak?</h2>
<table>
    <thead><tr><th>Format</th><th>Eng yaxshi qo'llanilishi</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API lar va veb ilovalar</td></tr>
        <tr><td>YAML</td><td>Odamlar tahrirlaydigan konfiguratsiya fayllari, masalan, Docker Compose, Kubernetes va CI quvurlari</td></tr>
        <tr><td>XML</td><td>Eski API lar, oqimlar va atributli hujjatlar</td></tr>
        <tr><td>CSV</td><td>Excel va Google Sheets kabi elektron jadvallar uchun jadvallar</td></tr>
    </tbody>
</table>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
