{{-- mortgage-calculator page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Malipo yako kamili ya kila mwezi ya nyumba</h2>
<p>Malipo ya rehani ni zaidi ya mkopo wenyewe. Weka bei ya nyumba, malipo ya awali, kiwango cha riba na muda wa mkopo, kisha ongeza kodi ya mali, bima ya nyumba na ada za HOA ili uone kiasi utakacholipa kila mwezi.</p>

<h2>Jinsi ya kuitumia</h2>
<ol>
    <li>Weka <strong>Bei ya nyumba</strong> na <strong>Malipo ya awali</strong> kama asilimia ya bei hiyo.</li>
    <li>Weka <strong>Kiwango cha riba kwa mwaka</strong> na <strong>Muda wa mkopo</strong> kwa miaka.</li>
    <li>Weka <strong>Kodi ya mali</strong> na <strong>Bima ya nyumba</strong> za kila mwaka, pamoja na <strong>Ada za HOA</strong> za kila mwezi, ikiwa zipo. Ziache kwenye 0 ili uone mtaji na riba pekee.</li>
    <li>Soma matokeo. Husasishwa unapoandika.</li>
</ol>

<h2>Fomula</h2>
<table>
    <thead>
        <tr><th>Matokeo</th><th>Fomula</th></tr>
    </thead>
    <tbody>
        <tr><td>Kiasi cha mkopo (P)</td><td>bei ya nyumba − malipo ya awali</td></tr>
        <tr><td>Mtaji na riba</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Malipo ya kila mwezi</td><td>mtaji na riba + (kodi ya mali + bima) ÷ 12 + HOA</td></tr>
        <tr><td>Jumla ya riba</td><td>mtaji na riba × n − P</td></tr>
    </tbody>
</table>
<p>r ni kiwango cha riba cha kila mwezi (kiwango cha mwaka ÷ 12) na n ni idadi ya malipo ya kila mwezi (miaka × 12).</p>

<h2>Mfano uliotatuliwa</h2>
<p>Nyumba ya 400,000.00 yenye malipo ya awali ya 20% inaacha mkopo wa 320,000.00. Kwa riba ya 6.5% kwa miaka 30, mtaji na riba ni 2,022.62 kwa mwezi. Kukiwa na kodi ya mali ya 4,800.00 na bima ya 1,500.00 kwa mwaka, malipo kamili ni 2,547.62.</p>
<x-calculator-example :tool="$tool" />

<h2>Kabla ya kuomba mkopo</h2>
<ul>
    <li><strong>PMI.</strong> Ukilipa awali chini ya 20%, wakopeshaji mara nyingi huongeza bima ya rehani ya kibinafsi (PMI). Ongeza gharama yake ya mwaka kwenye sehemu ya bima.</li>
    <li><strong>Gharama za kufunga mkopo.</strong> Ada za wakati wa kusaini kwa kawaida ni 2–5% ya mkopo na hazihesabiwi kwenye malipo ya kila mwezi.</li>
    <li><strong>Muda.</strong> Mkopo wa miaka 15 una malipo ya juu zaidi kuliko wa miaka 30, lakini jumla ya riba ni ndogo zaidi.</li>
</ul>
