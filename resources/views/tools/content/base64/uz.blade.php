{{-- base64 page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Base64 ni kodlash va dekodlash</h2>
<p>Base64 istalgan ma'lumotni faqat harflar, raqamlar, <code>+</code> va <code>/</code> belgilari yordamida yozadi, shuning uchun u elektron pochta, JSON, URL manzillari va HTTP sarlavhalari orqali xavfsiz uzatilishi mumkin. Matnni Base64 ga kodlash yoki Base64 satrini yana matnga dekodlash uchun ushbu vositadan foydalaning.</p>

<h2>Bu vosita bilan nimalar qilish mumkin?</h2>
<ul>
    <li>Matnni Base64 ga kodlash va Base64 ni matnga dekodlash; urg'uli harflar, emoji va lotin bo'lmagan yozuvlar uchun to'liq UTF-8 qo'llab-quvvatlashi bilan.</li>
    <li>URL uchun xavfsiz variantdan foydalanish: u <code>+</code> va <code>/</code> o'rniga <code>-</code> va <code>_</code> belgilarini yozadi, bu URL manzillar va JWT lar uchun qulay.</li>
    <li>Almashtirish (Swap) tugmasini bosib, endigina kodlangan natijani dekodlash yoki teskarisini qilish mumkin.</li>
</ul>

<h2>Base64 ni qanday kodlash yoki dekodlash</h2>
<ol>
    <li>Matningizni yoki Base64 satrini Kiritish (Input) oynasiga joylashtiring.</li>
    <li>Kodlash yoki Dekodlash ni tanlang, kerak bo'lsa URL uchun xavfsiz rejimni yoqing.</li>
    <li>Natijani nusxalang.</li>
</ol>

<h2>Base64 shifrlash emas</h2>
<p>Base64 ni istalgan kishi dekodlashi mumkin, shuning uchun uni parollar yoki maxfiy ma'lumotlarni yashirish uchun hech qachon ishlatmang. Shuningdek, u ma'lumot hajmini taxminan uchdan bir qismga oshiradi: har 3 bayt 4 ta belgiga aylanadi.</p>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
