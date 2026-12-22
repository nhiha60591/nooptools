{{-- loan-calculator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kredit aslida qancha turadi</h2>
<p>Qancha qarz olayotganingizni, yillik foiz stavkasini va uni necha muddatda qaytarishingizni kiriting. Oylik to'lov, umumiy foiz, jami to'laydigan summa va kredit qachon tugashini ko'rasiz. Qo'shimcha oylik to'lov qo'shib, kreditni qanchalik erta yopishingizni va qancha foiz tejashingizni bilib oling.</p>

<h2>Qanday foydalaniladi</h2>
<ol>
    <li><strong>Kredit summasi</strong>ni kiriting.</li>
    <li>Kredit taklifingizdagi <strong>Yillik foiz stavkasi</strong>ni kiriting.</li>
    <li><strong>Sozlamalar</strong> bo'limida muddat yillarda yoki oylarda ekanini tanlang, so'ng <strong>Kredit muddati</strong>ni kiriting.</li>
    <li>Xohlasangiz, <strong>Qo'shimcha oylik to'lov</strong>ni kiriting.</li>
    <li>Natijani o'qing. U siz yozayotganingizda yangilanib boradi.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Natija</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Oylik stavka (r)</td><td>yillik stavka ÷ 12</td></tr>
        <tr><td>Oylik to'lov</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Jami to'langan summa</td><td>oylik to'lov × n</td></tr>
        <tr><td>Umumiy foiz</td><td>jami to'langan summa − P</td></tr>
    </tbody>
</table>
<p>P — kredit summasi, n — oylik to'lovlar soni. Qo'shimcha to'lovlar bo'lsa, kredit oyma-oy so'ndiriladi: har oyning foizi qolgan qoldiqqa hisoblanadi, to'lovning qolgan qismi esa qoldiqni kamaytiradi.</p>

<h2>Hisoblash namunasi</h2>
<p>Yillik 6,5% bilan 5 yilga olingan 20 000,00 kreditning oylik to'lovi 391,32 bo'ladi. 60 ta to'lov davomida siz 23 479,38 to'laysiz, shundan 3 479,38 foiz hisoblanadi.</p>
<x-calculator-example :tool="$tool" />

<h2>Foizni kamroq to'lash yo'llari</h2>
<ul>
    <li><strong>Har oy qo'shimcha to'lang.</strong> Yuqoridagi misolda oyiga 100,00 qo'shimcha to'lash kreditni 13 oy erta tugatadi va 823,87 foizni tejaydi.</li>
    <li><strong>Qisqaroq muddatni tanlang.</strong> Oylik to'lov kattaroq bo'ladi, lekin foiz yig'ilishga kamroq vaqt oladi.</li>
    <li><strong>Stavkalarni solishtiring.</strong> Yarim foiz farq ham katta yoki uzoq muddatli kreditda sezilarli ta'sir qiladi.</li>
</ul>
<p>Qo'shimcha to'lovlar asosiy qarzga yo'naltirilishini va muddatidan oldin to'lash uchun jarima yo'qligini kreditorda aniqlab oling.</p>
