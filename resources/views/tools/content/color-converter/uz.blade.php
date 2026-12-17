{{-- color-converter page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HEX, RGB, HSL va OKLCH o'rtasida ranglarni konvertatsiya qilish</h2>
<p>Istalgan umumiy CSS formatidagi rangni kiriting va uni boshqa barcha formatlarda oling, tekshirish uchun namunasi bilan birga. Dizayn fayli, brend qo'llanmasi va CSS turli formatlardan foydalanganda juda qulay.</p>

<h2>Bu rang konvertori bilan nima qilish mumkin?</h2>
<ul>
    <li>HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL yoki OKLCH kiriting.</li>
    <li>Shaffoflikni saqlang: <code>#3b82f680</code> kabi alfa kanalli ranglar har bir formatda o'z shaffofligini saqlaydi.</li>
    <li>Natijani zamonaviy CSS rang sintaksisida nusxalang.</li>
</ul>

<h2>Rangni qanday konvertatsiya qilish mumkin</h2>
<ol>
    <li>Rangni Kiritish oynasiga joylashtiring.</li>
    <li>Namunani tekshiring, so'ng Natija oynasidan kerakli formatni nusxalang.</li>
</ol>

<h2>Qaysi rang formatidan foydalanish kerak?</h2>
<table>
    <thead><tr><th>Format</th><th>Qulay bo'lgan holat</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Eng qisqa shakl, hamma joyda qo'llab-quvvatlanadi</td></tr>
        <tr><td>RGB</td><td>Qizil, yashil va ko'k kanallari bilan to'g'ridan-to'g'ri ishlash</td></tr>
        <tr><td>HSL</td><td>Rangni qo'lda ochroq, to'qroq yoki kamroq to'yingan qilish</td></tr>
        <tr><td>OKLCH</td><td>Yorqinlik bosqichlari ko'zga teng ko'rinadigan rang palitralari</td></tr>
    </tbody>
</table>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
