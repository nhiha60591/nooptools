{{-- 2fa-code-generator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>2FA maxfiy kalitidan 2FA kodini olish</h2>
<p>Ikki bosqichli autentifikatsiya (2FA) har 30 soniyada o‘zgaradigan 6 xonali kodni so‘raydi. Autentifikator ilovalari bu kodni maxfiy kalitdan hosil qiladi, bu vosita ham shunday qiladi. Kalitni qo‘ying, joriy kod va keyingisigacha qolgan vaqt hisobi paydo bo‘ladi.</p>
<p>Hammasi brauzeringizda bajariladi. Maxfiy kalitingiz serverlarimizga yuborilmaydi va saqlanmaydi.</p>

<h2>Qanday foydalaniladi</h2>
<ol>
    <li>2FA maxfiy kalitini sozlayotgan saytingizdan yoki zaxira nusxangizdan nusxalang.</li>
    <li>Uni chapga qo‘ying. Shuningdek, <code>otpauth://</code> havolasini yoki bir nechta kalitni (har bir qatorga bittadan) qo‘yishingiz mumkin.</li>
    <li>Hisob tugamasidan oldin kodni nusxalang. Yangi kod avtomatik paydo bo‘ladi.</li>
    <li><strong>Xonalar</strong>, <strong>Davr (soniya)</strong> yoki <strong>Algoritm</strong> sozlamalarini faqat sayt nostandart qiymatlarni talab qilsagina o‘zgartiring.</li>
</ol>

<h2>Nimani qo‘yish mumkin</h2>
<table>
    <thead>
        <tr><th>Kiritma</th><th>Misol</th></tr>
    </thead>
    <tbody>
        <tr><td>Maxfiy kalit</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Bo‘shliqli maxfiy kalit</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>QR koddagi otpauth:// havolasi</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p><code>otpauth://</code> havolasidagi sozlamalar, masalan xonalar soni yoki davr, parametrlardan ustun turadi.</p>

<h2>2FA kodlari qanday ishlaydi</h2>
<p>Kodlar TOTP standartiga (RFC 6238) amal qiladi. Uni Google Authenticator, Microsoft Authenticator, Authy va ko‘pchilik saytlar ishlatadi.</p>
<ol>
    <li>Maxfiy kalit Base32 formatidan baytlarga o‘giriladi, bu baytlar siz va sayt uchun umumiy bo‘ladi.</li>
    <li>Joriy vaqt 30 soniyalik qadamlarga bo‘linadi, shuning uchun hamma bir xil qadam raqamini oladi.</li>
    <li>Qadam raqamining maxfiy kalit bilan olingan HMAC-SHA1 qiymati 6 xonali songacha qisqartiriladi.</li>
    <li>Sayt ham xuddi shu hisobni bajaradi. Raqamlar mos kelsa, tizimga kirasiz.</li>
</ol>
<p>Faqat vaqt va maxfiy kalit kerak bo‘lgani uchun kodlar internetsiz ham ishlaydi. Biroq qurilmangiz soati to‘g‘ri bo‘lishi shart.</p>

<h2>Maxfiy kalitingizni xavfsiz saqlang</h2>
<ul>
    <li>2FA maxfiy kaliti parol kabi muhim. Uni qo‘lga kiritgan har kim sizning kodlaringizni yarata oladi.</li>
    <li>Zaxira nusxalarni parol menejerida yoki shifrlangan eslatmada saqlang, oddiy elektron pochta yoki chatda hech qachon saqlamang.</li>
    <li>Maxfiy kalitlarni faqat brauzeringizda ishlaydigan, masalan shu kabi vositalarga qo‘ying.</li>
</ul>
