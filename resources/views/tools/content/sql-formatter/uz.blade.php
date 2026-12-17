{{-- sql-formatter page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>SQL so'rovlarini formatlash</h2>
<p>Kodingizdan, ORM logidan yoki sekin so'rovlar hisobotidan uzun, bir qatorli so'rovni joylashtiring va har bir bandi alohida qatorda joylashgan toza SQL oling. O'qilishi oson SQL'ni tekshirish, xatolarni topish va pull request'ga qo'yish ancha qulay.</p>

<h2>Bu SQL formatlovchi bilan nima qilish mumkin?</h2>
<ul>
    <li>Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server yoki Oracle PL/SQL uchun formatlash.</li>
    <li>Kalit so'zlarni KATTA yoki kichik harflarda yozish yoki kiritilgan holatida qoldirish.</li>
    <li>2 ta bo'shliq, 4 ta bo'shliq yoki tab bilan chekinish.</li>
    <li>Nuqta-vergul bilan ajratilgan bir nechta so'rovni bir vaqtda formatlash.</li>
</ul>

<h2>SQL'ni qanday formatlash kerak</h2>
<ol>
    <li>SQL'ingizni Input oynasiga joylashtiring yoki <code>.sql</code> faylni yuklash uchun Open file tugmasini bosing.</li>
    <li>Ma'lumotlar bazangiz ishlatadigan dialektni, kalit so'zlar holatini va chekinishni tanlang.</li>
    <li>Natijani nusxalang yoki <code>.sql</code> fayl sifatida yuklab oling.</li>
</ol>

<h2>Bilib qo'yish foydali</h2>
<p>Formatlovchi faqat bo'shliqlarni va kalit so'zlar holatini o'zgartiradi. U so'rovingizni ishga tushirmaydi va hech qanday ma'lumotlar bazasiga ulanmaydi, shuning uchun jadvallar yoki ustunlar mavjudligini aniqlay olmaydi.</p>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
