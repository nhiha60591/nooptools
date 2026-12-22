{{-- mortgage-calculator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Oylik uy-joy to'lovingiz to'liq summasi</h2>
<p>Ipoteka to'lovi kreditning o'zidan ko'proq narsani o'z ichiga oladi. Uy narxi, dastlabki badal, foiz stavkasi va muddatni kiriting, so'ng ko'chmas mulk solig'i, uy sug'urtasi va HOA to'lovlarini qo'shib, har oy aslida qancha to'lashingizni ko'ring.</p>

<h2>Qanday foydalanish kerak</h2>
<ol>
    <li><strong>Uy narxi</strong>ni va uning foizi sifatida <strong>Dastlabki badal</strong>ni kiriting.</li>
    <li><strong>Yillik foiz stavkasi</strong>ni va <strong>Kredit muddati</strong>ni yillarda kiriting.</li>
    <li>Yillik <strong>ko'chmas mulk solig'i</strong> va <strong>uy sug'urtasi</strong>ni hamda oylik <strong>HOA to'lovlari</strong>ni kiriting. Faqat asosiy qarz va foizni ko'rish uchun ularni 0 qoldiring.</li>
    <li>Natijani ko'ring. U siz yozgan sari yangilanadi.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Natija</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Kredit summasi (P)</td><td>uy narxi − dastlabki badal</td></tr>
        <tr><td>Asosiy qarz va foiz</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Oylik to'lov</td><td>asosiy qarz va foiz + (ko'chmas mulk solig'i + sug'urta) ÷ 12 + HOA</td></tr>
        <tr><td>Jami foiz</td><td>asosiy qarz va foiz × n − P</td></tr>
    </tbody>
</table>
<p>r — oylik stavka (yillik stavka ÷ 12), n — oylik to'lovlar soni (yillar × 12).</p>

<h2>Hisoblash misoli</h2>
<p>400 000,00 turadigan uyga 20% dastlabki badal qo'yilsa, kredit summasi 320 000,00 bo'ladi. 30 yil muddatga 6,5% stavkada asosiy qarz va foiz oyiga 2 022,62 ni tashkil qiladi. Yiliga 4 800,00 ko'chmas mulk solig'i va 1 500,00 sug'urta bilan to'liq to'lov 2 547,62 bo'ladi.</p>
<x-calculator-example :tool="$tool" />

<h2>Ariza topshirishdan oldin</h2>
<ul>
    <li><strong>PMI.</strong> Dastlabki badal 20% dan kam bo'lsa, banklar ko'pincha xususiy ipoteka sug'urtasini (PMI) qo'shadi. Uning yillik narxini sug'urta maydoniga qo'shing.</li>
    <li><strong>Bitim xarajatlari.</strong> Imzolash paytidagi to'lovlar odatda kreditning 2–5% ini tashkil qiladi va oylik to'lovga kirmaydi.</li>
    <li><strong>Muddat.</strong> 15 yillik kreditning oylik to'lovi 30 yillikidan yuqori, lekin jami foiz ancha kam bo'ladi.</li>
</ul>
