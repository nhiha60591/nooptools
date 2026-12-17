{{-- binary-to-text page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ikkilik va ASCII kodlarini matnga aylantirish</h2>
<p>Kompyuterlar matnni raqamlar ko'rinishida saqlaydi. Ushbu vosita bu raqamlarni qayta o'qiladigan matnga aylantiradi yoki matnni topishmoqlar, darslar va xatolarni tuzatish uchun ikkilik, hex, sakkizlik yoki o'nlik kodlarga o'tkazadi.</p>

<h2>Bu konverterda nimalar qilish mumkin?</h2>
<ul>
    <li><code>01001000 01101001</code> kabi ikkilik kodni matnga o'qish.</li>
    <li><code>72 101 108 108 111</code> kabi ASCII kodlarini so'zlarga aylantirish.</li>
    <li>Matnni ikkilik, hex, sakkizlik yoki o'nlik ko'rinishga o'tkazish.</li>
    <li>Baytlarni bo'shliq, vergul bilan yoki ajratgichsiz kiritish.</li>
    <li>Istalgan tildagi matn va emojilardan foydalanish: baytlar UTF-8 sifatida o'qiladi.</li>
</ul>

<h2>Ikkilik kodni matnga qanday aylantirish</h2>
<ol>
    <li>Kodlarni Kiritish oynasiga joylashtiring.</li>
    <li>Formatni tanlang: Binary, Hex, Decimal yoki Octal.</li>
    <li>Matnni yana kodlarga aylantirish uchun Swap tugmasidan foydalaning.</li>
</ol>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
