{{-- profit-margin-calculator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Marja, ustama va narx bir joyda</h2>
<p>Mahsulot sizga qanchaga tushishini va uni qanchaga sotishingizni kiriting, shunda foyda, marja va ustamani ko'rasiz. Yoki to'g'ri narxni topish uchun maqsadli marja yoki ustamadan boshlang.</p>

<h2>Qanday foydalanish kerak</h2>
<ol>
    <li><strong>Sozlamalar</strong> bo'limida <strong>Rejim</strong>ni tanlang.</li>
    <li>Mahsulotning <strong>Tannarx</strong>ini kiriting.</li>
    <li>Rejimga qarab <strong>Sotuv narxi</strong>, <strong>Maqsadli marja</strong> yoki <strong>Maqsadli ustama</strong>ni kiriting.</li>
    <li>Natijani ko'ring. U siz yozayotganingizda yangilanib boradi.</li>
</ol>

<h2>Formulalar</h2>
<table>
    <thead>
        <tr><th>Natija</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Foyda</td><td>narx − tannarx</td></tr>
        <tr><td>Marja</td><td>(narx − tannarx) ÷ narx</td></tr>
        <tr><td>Ustama</td><td>(narx − tannarx) ÷ tannarx</td></tr>
        <tr><td>Marjadan narx</td><td>tannarx ÷ (1 − marja)</td></tr>
        <tr><td>Ustamadan narx</td><td>tannarx × (1 + ustama)</td></tr>
    </tbody>
</table>

<h2>Hisoblash namunasi</h2>
<p>Mahsulot tannarxi 40,00, sotuv narxi esa 100,00. Foyda 60,00 ni, marja 60% ni, ustama esa 150% ni tashkil qiladi.</p>
<x-calculator-example :tool="$tool" />

<h2>Marja yoki ustama?</h2>
<p>Bir xil narx uchun marja har doim ustamadan past bo'ladi. 50% ustama atigi 33,33% marjaga teng, shuning uchun narx maqsadi aynan qaysi birini bildirishini aniq bilib oling.</p>
