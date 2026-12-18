{{-- qr-code-generator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Istalgan matndan QR kod yarating</h2>
<p>QR kod — telefon kamerasi o'qiy oladigan kvadrat shtrix-koddir. Uni skanerlash veb-saytni ochadi, Wi-Fi tarmog'iga ulaydi, kontaktni saqlaydi yoki xabarni ko'rsatadi. Kontentni yozing yoki joylashtiring — QR kod darhol paydo bo'ladi va yuklab olishga tayyor bo'ladi.</p>
<p>Kodlar statik: kontentingiz naqshning o'zida saqlanadi. Ularning amal qilish muddati tugamaydi, skanerlashlar soni cheklanmagan va odamlar kuzatuv havolasi orqali o'tkazilmaydi. Hammasi brauzeringizda yaratiladi, shuning uchun yozganlaringiz serverlarimizga yuborilmaydi.</p>

<h2>Qanday foydalanish kerak</h2>
<ol>
    <li>Chapda havolani joylashtiring yoki matnni yozing. Wi-Fi, kontaktlar va boshqalar uchun quyidagi formatlardan birini ishlating.</li>
    <li>Chop etish va dizayn vositalari uchun <strong>SVG</strong>, hujjatlar, chatlar va veb-saytlar uchun <strong>PNG</strong> formatini tanlang.</li>
    <li><strong>O'lcham (px)</strong> va kod atrofidagi <strong>Chekka</strong> qiymatini belgilang.</li>
    <li>Uslubini sozlang: <strong>Nuqtalar</strong>, <strong>Burchaklar</strong> va <strong>Burchak nuqtalari</strong> shaklini tanlang, <strong>Rang</strong> va <strong>Fon</strong>ni belgilang, xohlasangiz <strong>Logotip</strong> qo'shing.</li>
    <li>Rasmni saqlash uchun <strong>Yuklab olish</strong> tugmasini bosing, SVG kodini yoki PNG data URL manzilini nusxalash uchun <strong>Nusxalash</strong> tugmasini bosing.</li>
    <li>Chop etishdan yoki ulashishdan oldin kodni telefoningiz bilan skanerlab ko'ring.</li>
</ol>

<h2>QR kodga nimalarni joylash mumkin</h2>
<p>Telefonlar bu formatlarni taniydi va mos amalni taklif qiladi, masalan, tarmoqqa ulanish yoki raqamga qo'ng'iroq qilish.</p>
<table>
    <thead>
        <tr><th>Turi</th><th>Kiritiladigan matn</th></tr>
    </thead>
    <tbody>
        <tr><td>Veb-sayt</td><td><code>https://example.com</code></td></tr>
        <tr><td>Wi-Fi tarmog'i</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>Elektron pochta</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Telefon qo'ng'irog'i</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>SMS xabar</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Joylashuv</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Vizitka</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Oddiy matn</td><td>Istalgan tildagi istalgan matn</td></tr>
    </tbody>
</table>
<p>Wi-Fi uchun WPA va WPA2 tarmoqlarida <code>T:WPA</code>, eskirganlarida <code>T:WEP</code>, ochiq tarmoqda <code>T:nopass</code> dan foydalaning. Tarmoq nomi yoki parolidagi har bir <code>;</code>, <code>,</code>, <code>:</code> yoki <code>\</code> belgisidan oldin teskari chiziq qo'ying.</p>

<h2>QR kodingiz uslubini sozlang</h2>
<table>
    <thead>
        <tr><th>Parametr</th><th>Variantlar</th></tr>
    </thead>
    <tbody>
        <tr><td>Nuqtalar</td><td>Kvadrat, Yumaloqlangan (qo'shni nuqtalar silliq shaklga birlashadi) yoki Nuqtalar (dumaloq nuqtalar)</td></tr>
        <tr><td>Burchaklar</td><td>Burchaklardagi uchta katta kvadrat uchun Kvadrat, Yumaloqlangan yoki Doira</td></tr>
        <tr><td>Burchak nuqtalari</td><td>Har bir burchak kvadrati ichidagi nuqta uchun Kvadrat, Yumaloqlangan yoki Doira</td></tr>
        <tr><td>Shaffof fon</td><td>Fonni bo'sh qoldiradi, shunda kodni o'z dizayningiz ustiga qo'yishingiz mumkin</td></tr>
        <tr><td>Logotip</td><td>Qurilmangizdagi rasm, o'rtada kichik taglik ustiga joylanadi; <strong>Logotip o'lchami (%)</strong> uning kengligini belgilaydi</td></tr>
    </tbody>
</table>
<p>Logotip qo'shsangiz, kod har doim Yuqori xatolarni tuzatish darajasidan foydalanadi, shuning uchun logotip kodning bir qismini yopsa ham, u o'qiladi. Logotipingiz brauzeringizda o'qiladi va hech qachon yuklanmaydi.</p>

<h2>Xatolarni tuzatish darajalari</h2>
<p>QR kodlar qo'shimcha tiklash ma'lumotlarini saqlaydi, shuning uchun kodning bir qismi shikastlangan yoki yopilgan bo'lsa ham o'qilishi mumkin. Yuqoriroq daraja ishonchliroq, lekin kodni zichroq qiladi.</p>
<table>
    <thead>
        <tr><th>Daraja</th><th>Tiklay oladi</th><th>Eng mos holat</th></tr>
    </thead>
    <tbody>
        <tr><td>Past</td><td>Taxminan 7%</td><td>Ekranlarda ko'rsatiladigan uzun matn</td></tr>
        <tr><td>O'rta</td><td>Taxminan 15%</td><td>Ko'p hollarda</td></tr>
        <tr><td>Kvartil</td><td>Taxminan 25%</td><td>Eskirishi mumkin bo'lgan bosma kodlar</td></tr>
        <tr><td>Yuqori</td><td>Taxminan 30%</td><td>Kichik bosma, g'adir-budir sirtlar yoki ustiga logotip qo'yish</td></tr>
    </tbody>
</table>

<h2>Har safar skanerlanadigan kodlar uchun maslahatlar</h2>
<ul>
    <li>Kuchli kontrastni saqlang: och fonda to'q kod. Teskari yoki rangi o'chgan kodlar ko'p telefonlarda o'qilmaydi.</li>
    <li>Shaffof fonda kodni rasm yoki to'q rang ustiga emas, och va oddiy joyga qo'ying.</li>
    <li>Kod atrofida kamida 4 modul chekka qoldiring. Skanerlar kodni topishi uchun bu bo'sh zona kerak.</li>
    <li>Kamida 2 sm (0,8 dyuym) kenglikda chop eting, odamlar uzoqdan skanerlasa, kattaroq qiling.</li>
    <li>Kontent qisqa bo'lsa, kod oddiyroq bo'ladi. Kuzatuv parametrlari bor uzun URL o'rniga qisqa havoladan foydalaning.</li>
    <li>Katta o'lchamda chop etganda SVG dan foydalaning, shunda qirralar aniq qoladi.</li>
</ul>
