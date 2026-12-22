{{-- loan-calculator page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mkopo unagharimu kiasi gani hasa</h2>
<p>Weka kiasi unachokopa, kiwango cha riba cha mwaka na muda ulio nao wa kukirudisha. Utaona malipo ya kila mwezi, jumla ya riba, jumla utakayolipa na mkopo utakapoisha. Ongeza malipo ya ziada ya kila mwezi ili uone utamaliza mapema kiasi gani na utaokoa riba kiasi gani.</p>

<h2>Jinsi ya kuitumia</h2>
<ol>
    <li>Weka <strong>Kiasi cha mkopo</strong>.</li>
    <li>Weka <strong>Kiwango cha riba cha mwaka</strong> kutoka kwenye ofa ya mkopo wako.</li>
    <li>Chini ya <strong>Mipangilio</strong>, chagua kama muda ni kwa miaka au miezi, kisha weka <strong>Muda wa mkopo</strong>.</li>
    <li>Ukipenda, weka <strong>Malipo ya ziada ya kila mwezi</strong>.</li>
    <li>Soma matokeo. Husasishwa unapoandika.</li>
</ol>

<h2>Fomula</h2>
<table>
    <thead>
        <tr><th>Matokeo</th><th>Fomula</th></tr>
    </thead>
    <tbody>
        <tr><td>Kiwango cha riba cha mwezi (r)</td><td>kiwango cha mwaka ÷ 12</td></tr>
        <tr><td>Malipo ya kila mwezi</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Jumla iliyolipwa</td><td>malipo ya kila mwezi × n</td></tr>
        <tr><td>Jumla ya riba</td><td>jumla iliyolipwa − P</td></tr>
    </tbody>
</table>
<p>P ni kiasi cha mkopo na n ni idadi ya malipo ya kila mwezi. Kukiwa na malipo ya ziada, mkopo hulipwa mwezi baada ya mwezi: riba ya kila mwezi hutozwa kwenye salio lililobaki, na sehemu nyingine ya malipo hupunguza salio.</p>

<h2>Mfano uliokokotolewa</h2>
<p>Mkopo wa 20,000.00 kwa riba ya 6.5% kwa mwaka kwa miaka 5 una malipo ya kila mwezi ya 391.32. Kwa malipo 60 unalipa 23,479.38, ambapo 3,479.38 ni riba.</p>
<x-calculator-example :tool="$tool" />

<h2>Njia za kulipa riba kidogo</h2>
<ul>
    <li><strong>Lipa ziada kila mwezi.</strong> Katika mfano ulio juu, ziada ya 100.00 kila mwezi humaliza mkopo miezi 13 mapema na kuokoa 823.87 za riba.</li>
    <li><strong>Chagua muda mfupi zaidi.</strong> Malipo ya kila mwezi huwa makubwa zaidi, lakini riba hupata muda mfupi wa kuongezeka.</li>
    <li><strong>Linganisha viwango vya riba.</strong> Hata nusu asilimia hufanya tofauti kubwa kwenye mkopo mkubwa au wa muda mrefu.</li>
</ul>
<p>Muulize mkopeshaji wako kama malipo ya ziada huenda kwenye kiasi cha mkopo (principal) na kama hakuna ada ya kulipa mapema.</p>
