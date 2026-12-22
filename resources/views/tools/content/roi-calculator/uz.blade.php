{{-- roi-calculator page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Arziydimi?</h2>
<p>Investitsiya daromadliligi (ROI) investitsiya o‘zining qiymatiga nisbatan qancha daromad keltirganini ko‘rsatadi. Qancha mablag‘ kiritganingiz va qancha qaytib olganingizni kiriting, shunda foyda, ROI va pul ko‘paytmasini ko‘rasiz. Ushlab turish muddatini ham kiriting, shunda yillik ROI hisoblanadi va turli muddatli investitsiyalarni solishtirish mumkin bo‘ladi.</p>

<h2>Qanday foydalanish kerak</h2>
<ol>
    <li>Komissiyalarni ham hisobga olib, <strong>Investitsiya summasi</strong>ni kiriting.</li>
    <li><strong>Qaytgan summa</strong>ni kiriting: sotish narxi yoki joriy qiymat, shuningdek u keltirgan har qanday daromad.</li>
    <li>Xohlasangiz, <strong>Ushlab turilgan yillar</strong>ni kiriting.</li>
    <li>Natijani ko‘ring. U siz yozayotganingizda yangilanib boradi.</li>
</ol>

<h2>Formulalar</h2>
<table>
    <thead>
        <tr><th>Natija</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Foyda</td><td>qaytgan − investitsiya</td></tr>
        <tr><td>ROI</td><td>(qaytgan − investitsiya) ÷ investitsiya</td></tr>
        <tr><td>Yillik ROI</td><td>(qaytgan ÷ investitsiya)<sup>1 ÷ yillar</sup> − 1</td></tr>
        <tr><td>Pul ko‘paytmasi</td><td>qaytgan ÷ investitsiya</td></tr>
    </tbody>
</table>

<h2>Hisoblash namunasi</h2>
<p>Siz 10 000,00 investitsiya qilasiz va 3 yildan keyin 15 000,00 qaytarib olasiz. Foyda 5 000,00, ya’ni ROI 50%, yillik ko‘rsatkichda esa yiliga 14,47%.</p>
<x-calculator-example :tool="$tool" />

<h2>Yillik ROI nima uchun muhim</h2>
<p>50% daromad 30% dan yaxshiroq tuyuladi, lekin agar u ikki yil emas, o‘n yil ichida olingan bo‘lsa, unday emas. Yillik ROI ikkalasini ham bir xil yillik o‘lchovga keltiradi: 10 yilda 50% taxminan yiliga 4,1%, 2 yilda 30% esa taxminan yiliga 14%.</p>
