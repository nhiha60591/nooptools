{{-- vietnam-bank-qr-generator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>QR kod orqali bank o'tkazmasi bilan to'lov oling</h2>
<p>Vietnamdagi banklar o'tkazmalar uchun yagona QR kod standartidan foydalanadi, uni milliy to'lov tarmog'i NAPAS boshqaradi. To'lovchi kodingizni bank ilovasida skanerlaydi, bankingiz, hisob raqamingiz va ismingiz avtomatik to'ldirilganini ko'radi va o'tkazmani tasdiqlaydi. Xato yozish xavfi yo'q, QR kod uchun hech qanday komissiya olinmaydi.</p>
<p>Ushbu vosita bank o'tkazmasi uchun QR kodlarni brauzeringizning o'zida yaratadi. Hisob raqamingiz va summalar hech qachon serverlarimizga yuborilmaydi, kodlarning amal qilish muddati esa tugamaydi.</p>

<h2>Qanday foydalaniladi</h2>
<ol>
    <li><strong>Bank</strong>ni tanlang va <strong>Hisob raqami</strong>ni kiriting.</li>
    <li><strong>Turi</strong>ni tanlang: summani to'lovchi o'zi kiritishi uchun <strong>Statik</strong>, summani kodga qo'shish uchun <strong>Dinamik</strong>.</li>
    <li>Dinamik kod uchun <strong>Summa (VND)</strong>ni kiriting.</li>
    <li>Xohlasangiz, <strong>Tranzaksiya ID</strong> (masalan, buyurtma yoki hisob-faktura raqami) va <strong>O'tkazma izohi</strong>ni qo'shing.</li>
    <li><strong>Nuqtalar</strong> va <strong>Burchaklar</strong> uslubini, <strong>Rang</strong>ni hamda rasm <strong>Format</strong>ini tanlang.</li>
    <li><strong>Yuklab olish</strong> tugmasini bosing, so'ng kodni ulashishdan oldin o'z bank ilovangizda skanerlab, ma'lumotlarni tekshiring.</li>
</ol>

<h2>Statik yoki dinamik?</h2>
<table>
    <thead>
        <tr><th></th><th>Statik</th><th>Dinamik</th></tr>
    </thead>
    <tbody>
        <tr><td>Tarkibi</td><td>Bank va hisob raqami</td><td>Bank, hisob raqami va summa</td></tr>
        <tr><td>Summa</td><td>To'lovchi o'zi kiritadi</td><td>To'lovchi uchun avtomatik to'ldiriladi</td></tr>
        <tr><td>Qachon qulay</td><td>Do'kon peshtaxtasidagi yozuv, rasta yoki choychaqa qutisi uchun</td><td>Hisob-fakturalar, onlayn buyurtmalar, ijara va umumiy to'lovlar uchun</td></tr>
        <tr><td>Qayta ishlatish</td><td>Bir marta chop eting, har bir to'lov uchun foydalaning</td><td>Har bir summa uchun yangi kod yarating</td></tr>
    </tbody>
</table>
<p>Ikkala turga ham tranzaksiya ID va o'tkazma izohini qo'shish mumkin. Tranzaksiya ID izohning boshiga qo'shiladi, shuning uchun u bank ko'chirmasida ko'rinadi va har bir to'lovni buyurtmasi bilan solishtirishingiz mumkin.</p>

<h2>Bank o'tkazmasi QR kodi ichida nima bor</h2>
<p>Kod banklar butun dunyoda ishlatadigan EMVCo formatidagi matnni saqlaydi. Unda quyidagi maydonlar bor:</p>
<ul>
    <li>NAPAS sxemasi identifikatori va bankning 6 xonali bank identifikatsiya raqami (BIN), masalan, Vietcombank uchun <code>970436</code>.</li>
    <li>Hisob raqamingiz va hisobga o'tkazma xizmati kodi.</li>
    <li>Valyuta (Vetnam dongi) va mamlakat (Vietnam).</li>
    <li>Dinamik kod uchun summa.</li>
    <li>Agar qo'shsangiz, havola maydonidagi tranzaksiya ID va o'tkazma izohi.</li>
    <li>Nazorat yig'indisi: bank ilovalari kod shikastlangani yoki o'zgartirilganini shu orqali aniqlaydi.</li>
</ul>

<h2>Maslahatlar</h2>
<ul>
    <li>Yangi kodni avval doim o'z bank ilovangizda skanerlang va ko'rsatilgan hisob egasi ismini tekshiring.</li>
    <li>Karta raqamini emas, bank ilovangizdagi hisob raqamidan foydalaning.</li>
    <li>O'tkazma izohlarini qisqa va urg'u belgilarisiz yozing. Urg'u belgilari avtomatik olib tashlanadi.</li>
    <li>Statik kodni peshtaxta uchun chop etsangiz, uning kengligi kamida 3 sm bo'lsin, tekis va toza turishiga e'tibor bering.</li>
</ul>
