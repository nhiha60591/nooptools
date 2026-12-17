{{-- json-formatter page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON'ni formatlash, tekshirish va minifikatsiya qilish</h2>
<p>API javobidan, log qatoridan yoki konfiguratsiya faylidan JSON'ni joylang, u qulay o'qiladigan tarzda qayta indentlangan holda chiqadi. Formatlovchi JSON'ning to'g'riligini ham tekshiradi va u qayerda buzilganini aytib beradi.</p>

<h2>Bu JSON formatlovchi bilan nima qilish mumkin?</h2>
<ul>
    <li>JSON'ni 2 ta bo'shliq, 4 ta bo'shliq yoki tab bilan chiroyli formatlash.</li>
    <li>So'rovlar va saqlashda joy tejash uchun JSON'ni bitta qatorga minifikatsiya qilish.</li>
    <li>Obyekt kalitlarini alifbo tartibida saralash, bu ikki hujjatni solishtirishni osonlashtiradi.</li>
    <li>Sintaksis xatolarini tez topish: xabarda muammoning qatori va ustuni ko'rsatiladi.</li>
    <li>Kompyuteringizdagi <code>.json</code> faylini ochish va natijani yuklab olish.</li>
</ul>

<h2>JSON'ni qanday formatlash kerak</h2>
<ol>
    <li>JSON'ni Kiritish oynasiga joylang yoki Faylni ochish tugmasini bosing.</li>
    <li>Formatlash yoki Minifikatsiya qilishni va kerakli indentni tanlang.</li>
    <li>Kalitlar alifbo tartibida bo'lishini istasangiz, Kalitlarni saralash funksiyasini yoqing.</li>
    <li>Natijani nusxalang yoki <code>.json</code> fayl sifatida yuklab oling.</li>
</ol>

<h2>JSON'dagi keng tarqalgan xatolar</h2>
<table>
    <thead><tr><th>Xato</th><th>Tuzatish</th></tr></thead>
    <tbody>
        <tr><td>Oxirgi vergul: <code>[1, 2,]</code></td><td>Oxirgi elementdan keyingi vergulni olib tashlang.</td></tr>
        <tr><td>Bitta tirnoq: <code>{'a': 1}</code></td><td>Kalitlar va matnlar uchun qo'sh tirnoqdan foydalaning.</td></tr>
        <tr><td>Tirnoqsiz kalitlar: <code>{a: 1}</code></td><td>Har bir kalitni qo'sh tirnoq ichiga oling.</td></tr>
        <tr><td>Izohlar: <code>// eslatma</code></td><td>Ularni olib tashlang. JSON izohlarga ruxsat bermaydi.</td></tr>
    </tbody>
</table>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
