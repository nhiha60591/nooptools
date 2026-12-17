{{-- hash-generator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>MD5, SHA-1, SHA-256 va SHA-512 hashlarini yarating</h2>
<p>Hash funksiyasi istalgan matnni belgilangan uzunlikdagi barmoq iziga aylantiradi. Bir xil kiritma har doim bir xil hashni beradi, hatto bitta harfni o‘zgartirsangiz ham, hash butunlay boshqacha bo‘ladi. Hashlardan fayllar va satrlarni solishtirish, yuklab olingan fayllarni tekshirish yoki kesh kalitlarini yaratish uchun foydalaning.</p>

<h2>Ushbu hash generatori bilan nima qila olasiz?</h2>
<ul>
    <li>Matningizning MD5, SHA-1, SHA-256, SHA-384 va SHA-512 hashlarini bir vaqtning o‘zida oling.</li>
    <li>Istalgan tildagi matn va emojilarni hashlang: matn avval ko‘pchilik dasturlash tillari kabi UTF-8 kodlashiga o‘tkaziladi.</li>
    <li>Hashlarni kichik yoki katta harflardagi o‘n oltilik (hexadecimal) ko‘rinishda ko‘rsating.</li>
</ul>

<h2>Hashni qanday yaratish mumkin</h2>
<ol>
    <li>Matningizni Kiritish oynasiga joylashtiring yoki Faylni ochish tugmasini bosing.</li>
    <li>Kerakli hashni Chiqish oynasidan nusxalang.</li>
</ol>

<h2>Qaysi hashdan foydalanish kerak?</h2>
<p>Xavfsizlikka oid har qanday vazifada SHA-256 yoki undan kuchliroq hashdan foydalaning. MD5 va SHA-1 xavfsizlik maqsadlari uchun yaroqsiz hisoblanadi, lekin tezkor nazorat yig‘indisi (checksum) sifatida hali ham yaroqli. Parollarni saqlash uchun bu hashlardan birortasini o‘zi bilan ishlatmang: bcrypt yoki Argon2 kabi sekin parol hash funksiyasidan foydalaning.</p>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
