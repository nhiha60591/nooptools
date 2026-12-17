{{-- html-to-markdown page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML ni Markdown ga aylantirish</h2>
<p>Bu konvertor HTML ni o'qish oson Markdown ga aylantiradi. Veb-sahifa, elektron pochta shablони yoki CMS eksportini joylashtiring va natijani README, Hugo yoki Jekyll kabi statik sayt generatorlari, vikilar yoki hujjat saytlari uchun Markdown ko'rinishida oling.</p>

<h2>Bu konvertor bilan nima qila olasiz?</h2>
<ul>
    <li>Sarlavhalar, abzaslar, qalin va kursiv matn, havolalar, rasmlar, iqtiboslar hamda kod bloklarini aylantiring.</li>
    <li>To'g'ri chekinishlar bilan ichma-ich joylashgan marker va raqamlangan ro'yxatlarni saqlang.</li>
    <li>CommonMark yoki GitHub Flavored Markdown (GFM) ni tanlang. GFM jadvallar, chizilgan matn va vazifalar ro'yxatini qo'shadi.</li>
    <li>Kompyuteringizdagi .html faylni oching, so'ngra natijani nusxalang yoki .md fayl sifatida yuklab oling.</li>
    <li>Windows, macOS, Linux, Android va iOS’da istalgan zamonaviy brauzerda ishlating.</li>
</ul>

<h2>HTML ni Markdown ga qanday aylantirish mumkin</h2>
<ol>
    <li>HTML ni Kiritish oynasiga joylashtiring yoki .html faylni yuklash uchun Faylni ochish tugmasini bosing.</li>
    <li>Markdown uslubini tanlang: jadvallar va vazifalar ro'yxati uchun GitHub Flavored, qat'iy standart uchun CommonMark.</li>
    <li>Yozganingizda Markdown Chiqish oynasida paydo bo'ladi.</li>
    <li>Nusxalash uchun Nusxalash tugmasini, .md fayl sifatida saqlash uchun Yuklab olish tugmasini bosing.</li>
</ol>

<h2>U qanday ishlaydi?</h2>
<p>HTML brauzeringizning o'z HTML tahlilchisi orqali o'qiladi, ya'ni veb-sahifalarni ko'rsatadigan o'sha tahlilchi. Shu sababli hatto tartibsiz yoki to'liq bo'lmagan belgilash ham brauzer o'qiganidek o'qiladi. Skriptlar, uslublar va shakllar e'tiborga olinmaydi, hech narsa ishga tushirilmaydi va yuklab olinmaydi.</p>
<p>Konvertatsiya butunlay qurilmangizda amalga oshiriladi. HTML matningiz serverlarimizga hech qachon yuklanmaydi.</p>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
