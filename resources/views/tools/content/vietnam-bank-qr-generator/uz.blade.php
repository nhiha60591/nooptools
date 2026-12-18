{{-- vietnam-bank-qr-generator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>QR kod orqali bank o'tkazmasi bilan to'lov oling</h2>
<p>VietQR — Vietnamda bank o'tkazmalari uchun milliy QR standarti bo'lib, uni NAPAS boshqaradi. To'lovchi kodingizni bank ilovasida skanerlaydi, bank, hisob raqami va ismingiz avtomatik to'ldirilganini ko'radi va o'tkazmani tasdiqlaydi. Xato terish yo'q, QR kod uchun hech qanday komissiya ham yo'q.</p>
<p>Bu vosita VietQR kodlarini brauzeringizning o'zida yaratadi. Hisob raqamingiz va summalar hech qachon serverlarimizga yuborilmaydi, kodlarning amal qilish muddati ham tugamaydi.</p>

<h2>Qanday foydalanish kerak</h2>
<ol>
    <li><strong>Bank</strong>ni tanlang va <strong>Hisob raqami</strong>ni kiriting.</li>
    <li><strong>Tur</strong>ni tanlang: summani to'lovchi kiritishi uchun <strong>Statik</strong>, summani kodga kiritish uchun <strong>Dinamik</strong>.</li>
    <li>Dinamik kod uchun <strong>Summa (VND)</strong>ni kiriting.</li>
    <li>Xohlasangiz, <strong>Tranzaksiya ID</strong> (masalan, buyurtma yoki hisob-faktura raqami) va <strong>O'tkazma izohi</strong>ni qo'shing.</li>
    <li><strong>Nuqtalar</strong> va <strong>Burchaklar</strong> uslubini, <strong>Rang</strong>ni hamda rasm <strong>Format</strong>ini tanlang.</li>
    <li><strong>Yuklab olish</strong> tugmasini bosing, so'ng ulashishdan oldin kodni o'z bank ilovangizda skanerlab, ma'lumotlarni tekshiring.</li>
</ol>

<h2>Statik yoki dinamik?</h2>
<table>
    <thead>
        <tr><th></th><th>Statik</th><th>Dinamik</th></tr>
    </thead>
    <tbody>
        <tr><td>Nimalarni o'z ichiga oladi</td><td>Bank va hisob raqami</td><td>Bank, hisob raqami va summa</td></tr>
        <tr><td>Summa</td><td>To'lovchi o'zi kiritadi</td><td>To'lovchi uchun to'ldirilgan bo'ladi</td></tr>
        <tr><td>Eng mos holatlar</td><td>Do'kon peshtaxtasidagi lavha, peshtaxta yoki choychaqa idishi</td><td>Hisob-fakturalar, onlayn buyurtmalar, ijara va umumiy hisoblar</td></tr>
        <tr><td>Qayta ishlatish</td><td>Bir marta chop eting, har bir to'lov uchun ishlating</td><td>Har bir summa uchun yangi kod yarating</td></tr>
    </tbody>
</table>
<p>Ikkala turga ham tranzaksiya ID va o'tkazma izohini qo'shish mumkin. Tranzaksiya ID izohning boshiga qo'shiladi, shuning uchun u bank ko'chirmasida ko'rinadi va har bir to'lovni buyurtmasi bilan solishtira olasiz.</p>

<h2>VietQR kodining ichida nima bor</h2>
<p>Kodda banklar butun dunyoda ishlatadigan EMVCo formatidagi matn saqlanadi. U quyidagi maydonlardan iborat:</p>
<ul>
    <li>VietQR sxemasi ID'si va bankning 6 xonali bank identifikatsiya raqami (BIN), masalan, Vietcombank uchun <code>970436</code>.</li>
    <li>Hisob raqamingiz va hisobga o'tkazma uchun xizmat kodi.</li>
    <li>Valyuta (Vyetnam dongi) va mamlakat (Vyetnam).</li>
    <li>Dinamik kod uchun summa.</li>
    <li>Qo'shgan bo'lsangiz, havola maydonida tranzaksiya ID va o'tkazma izohi.</li>
    <li>Nazorat yig'indisi, shunda bank ilovalari kod shikastlangan yoki o'zgartirilganini aniqlay oladi.</li>
</ul>

<h2>Maslahatlar</h2>
<ul>
    <li>Yangi kodni avval doim o'z bank ilovangizda skanerlang va ko'rsatilgan hisob egasining ismini tekshiring.</li>
    <li>Karta raqamini emas, bank ilovasidagi hisob raqamidan foydalaning.</li>
    <li>O'tkazma izohlarini qisqa va diakritik belgilarsiz yozing. Diakritik belgilar avtomatik olib tashlanadi.</li>
    <li>Statik kodni peshtaxta uchun chop etsangiz, uni kamida 3 sm kenglikda qiling, tekis va toza saqlang.</li>
</ul>
