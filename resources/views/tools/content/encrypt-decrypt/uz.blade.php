{{-- encrypt-decrypt page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Matnni parol bilan shifrlash va deshifrlash</h2>
<p>Matnni, kalitni yoki shaxsiy xabarni ishonchsiz kanal orqali yuborish kerakmi? Uni bu yerda parol bilan shifrlang, natijani yuboring, parolni esa boshqa yo'l bilan ulashing. Boshqa odam uni shu sahifada deshifrlaydi.</p>

<h2>U qanday ishlaydi?</h2>
<ul>
    <li>Matn AES-256-GCM yordamida shifrlanadi — bu zamonaviy standart bo'lib, o'zgartirishlarni ham aniqlaydi.</li>
    <li>Kalit parolingizdan PBKDF2-SHA-256 yordamida, 250 000 ta takrorlash bilan yaratiladi.</li>
    <li>Har safar tasodifiy salt va IV qo'shiladi, shuning uchun bir xil matn turli natija beradi.</li>
    <li>Hammasi brauzeringizda bajariladi: na matn, na parol biror joyga yuborilmaydi.</li>
</ul>

<h2>Matnni qanday shifrlash mumkin</h2>
<ol>
    <li>Shifrlash tugmasini tanlang va kuchli parol kiriting.</li>
    <li>Matnni Kiritish oynasiga joylashtiring.</li>
    <li>Shifrlangan matnni nusxalang. Uni o'qish uchun Deshifrlash tugmasini tanlang, xuddi shu parolni kiriting va matnni joylashtiring.</li>
</ol>
