{{-- savings-goal-calculator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Maqsadni oylik rejaga aylantiring</h2>
<p>Uy uchun boshlang'ich badal, avtomobil yoki favqulodda holatlar uchun zaxira bo'lsin, kerakli summani, hozirgacha yig'gan mablag'ingizni, foiz stavkasini va pul qachon kerakligini kiriting. Maqsadga yetish uchun har oy qancha jamg'arish kerakligini ko'rasiz.</p>

<h2>Qanday foydalaniladi</h2>
<ol>
    <li><strong>Jamg'arma maqsadi</strong> va <strong>Mavjud jamg'arma</strong> maydonlarini to'ldiring.</li>
    <li>Jamg'armangiz keltiradigan <strong>Yillik foiz stavkasi</strong>ni kiriting. Naqd pul uchun 0% kiriting.</li>
    <li><strong>Maqsadga erishish uchun yillar soni</strong>ni kiriting.</li>
    <li>Oylik badalni ko'ring. U siz yozayotganingizda yangilanib boradi.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Natija</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Oylik o'sish (g)</td><td>1 + stavka ÷ 12</td></tr>
        <tr><td>Hali kerak bo'ladigan summa</td><td>maqsad − mavjud jamg'arma × g<sup>n</sup></td></tr>
        <tr><td>Oylik badal</td><td>hali kerak bo'ladigan summa × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n — oylar soni. Foiz bo'lmasa, oylik badal shunchaki hali kerak bo'ladigan summa ÷ n ga teng.</p>

<h2>Hisoblash namunasi</h2>
<p>5 yilda 50 000,00 ga yetish uchun, agar 5 000,00 jamg'armangiz bo'lsa va stavka 4% bo'lsa, har oy 662,08 dan badal kiritishingiz kerak. Siz jami 39 724,61 kiritasiz, foiz esa 5 275,39 qo'shadi.</p>
<x-calculator-example :tool="$tool" />

<h2>Rejani izchil bajaring</h2>
<ul>
    <li><strong>Avtomatlashtiring.</strong> Oylik tushgan kuni doimiy o'tkazma o'rnating, shunda pul xarajat qilishdan oldin jamg'ariladi.</li>
    <li><strong>Ko'proq vaqt bering.</strong> Bir yil qo'shimcha muddat oylik badalni kamaytiradi va foizga ko'proq ish qilish imkonini beradi.</li>
    <li><strong>Qayta tekshiring.</strong> Stavka yoki jamg'armangiz o'zgarsa, rejani izchil saqlash uchun yangi raqamlarni kiriting.</li>
</ul>
