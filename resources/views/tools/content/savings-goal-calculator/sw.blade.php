{{-- savings-goal-calculator page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Geuza lengo kuwa mpango wa kila mwezi</h2>
<p>Iwe ni amana ya nyumba, gari au akiba ya dharura, weka kiasi unachohitaji, ulicho nacho tayari, kiwango cha riba na wakati unaohitaji pesa hizo. Utaona kiasi cha kuweka akiba kila mwezi ili kufika huko.</p>

<h2>Jinsi ya kuitumia</h2>
<ol>
    <li>Weka <strong>Lengo la akiba</strong> na <strong>Akiba ya sasa</strong>.</li>
    <li>Weka <strong>Kiwango cha riba cha mwaka</strong> ambacho akiba yako hupata. Tumia 0% kwa pesa taslimu.</li>
    <li>Weka <strong>Miaka ya kufikia lengo</strong>.</li>
    <li>Soma amana ya kila mwezi. Husasishwa unapoandika.</li>
</ol>

<h2>Fomula</h2>
<table>
    <thead>
        <tr><th>Matokeo</th><th>Fomula</th></tr>
    </thead>
    <tbody>
        <tr><td>Ukuaji wa kila mwezi (g)</td><td>1 + riba ÷ 12</td></tr>
        <tr><td>Kinachohitajika bado</td><td>lengo − akiba ya sasa × g<sup>n</sup></td></tr>
        <tr><td>Amana ya kila mwezi</td><td>kinachohitajika bado × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n ni idadi ya miezi. Bila riba, amana ya kila mwezi ni kile kinachohitajika bado ÷ n tu.</p>

<h2>Mfano uliotatuliwa</h2>
<p>Ili kufikia 50,000.00 ndani ya miaka 5 ukiwa na 5,000.00 zilizowekwa akiba kwa riba ya 4%, unahitaji kuweka 662.08 kila mwezi. Utaweka jumla ya 39,724.61, na riba itaongeza 5,275.39.</p>
<x-calculator-example :tool="$tool" />

<h2>Ifanye iwe tabia</h2>
<ul>
    <li><strong>Iweke kiotomatiki.</strong> Weka uhamishaji wa kudumu siku ya mshahara ili pesa ziwekwe akiba kabla hujaweza kuzitumia.</li>
    <li><strong>Jipe muda zaidi.</strong> Mwaka mmoja wa ziada hupunguza amana ya kila mwezi na huacha riba ifanye kazi zaidi.</li>
    <li><strong>Angalia tena.</strong> Kiwango chako cha riba au akiba yako inapobadilika, weka namba mpya ili mpango uendelee kwenda sawa.</li>
</ul>
