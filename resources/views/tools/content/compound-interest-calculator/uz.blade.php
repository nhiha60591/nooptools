{{-- compound-interest-calculator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Pulingiz qanday o'sishini kuzating</h2>
<p>Boshlang'ich summani, har oy qo'shadigan badalni, foiz stavkasini va necha yil jamg'arishingizni kiriting. Siz yakuniy qoldiqni, uning qancha qismi foiz ekanini va tanlangan hisoblash usuli uchun samarali yillik foiz stavkasini ko'rasiz.</p>

<h2>Qanday foydalanish kerak</h2>
<ol>
    <li><strong>Boshlang'ich summa</strong> va <strong>Oylik badal</strong> maydonlarini to'ldiring.</li>
    <li><strong>Yillik foiz stavkasi</strong>ni va <strong>Yillar</strong> sonini kiriting.</li>
    <li><strong>Sozlamalar</strong> bo'limida foiz qanchalik tez-tez qo'shilishini tanlang.</li>
    <li>Natijani o'qing. U siz yozgan sari yangilanib turadi.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Natija</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Oylik o'sish (g)</td><td>(1 + stavka ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Yakuniy qoldiq</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Samarali yillik foiz stavkasi</td><td>(1 + stavka ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Olingan foiz</td><td>yakuniy qoldiq − P − C × n</td></tr>
    </tbody>
</table>
<p>P — boshlang'ich summa, C — oylik badal, n — oylar soni, k — foiz yil davomida necha marta qo'shilishi (1, 4, 12 yoki 365).</p>

<h2>Hisoblash misoli</h2>
<p>10 000,00 dan boshlab, har oy 200,00 qo'shsangiz va stavka oylik hisoblash bilan 7% bo'lsa, 10 yildan keyin 54 713,58 ga ega bo'lasiz. Siz 34 000,00 kiritdingiz, demak 20 713,58 foizdir.</p>
<x-calculator-example :tool="$tool" />

<h2>Asosiy ishni vaqt bajaradi</h2>
<p>Foiz ustiga foiz tushadi, shuning uchun qancha uzoq kutsangiz, o'sish shuncha tezlashadi. Yuqoridagi raqamlar bilan 10 yil o'rniga 20 yil jamg'arsangiz, natija ikki baravardan ko'proq oshadi, holbuki qo'shimcha badal atigi 24 000,00 bo'ladi. Erta boshlash hisoblash chastotasidan ko'ra muhimroq.</p>
