{{-- roi-calculator page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Je, ilikuwa na thamani?</h2>
<p>Faida ya uwekezaji (ROI) inaonyesha uwekezaji ulipata kiasi gani ikilinganishwa na gharama yake. Weka kiasi ulichowekeza na kiasi kilichorudi ili kuona faida, ROI na kigezo cha ukuaji wa pesa. Ongeza muda uliowekeza ili kuona ROI ya mwaka, ili uweze kulinganisha uwekezaji wa muda tofauti.</p>

<h2>Jinsi ya kuitumia</h2>
<ol>
    <li>Weka <strong>Kiasi kilichowekezwa</strong>, pamoja na ada.</li>
    <li>Weka <strong>Kiasi kilichorudi</strong>: bei ya kuuza au thamani ya sasa, pamoja na mapato yoyote uliyolipwa.</li>
    <li>Kama unataka, weka <strong>Miaka ya umiliki</strong>.</li>
    <li>Soma matokeo. Husasishwa unapoandika.</li>
</ol>

<h2>Fomula</h2>
<table>
    <thead>
        <tr><th>Matokeo</th><th>Fomula</th></tr>
    </thead>
    <tbody>
        <tr><td>Faida</td><td>kilichorudi − kilichowekezwa</td></tr>
        <tr><td>ROI</td><td>(kilichorudi − kilichowekezwa) ÷ kilichowekezwa</td></tr>
        <tr><td>ROI ya mwaka</td><td>(kilichorudi ÷ kilichowekezwa)<sup>1 ÷ miaka</sup> − 1</td></tr>
        <tr><td>Kigezo cha ukuaji wa pesa</td><td>kilichorudi ÷ kilichowekezwa</td></tr>
    </tbody>
</table>

<h2>Mfano halisi</h2>
<p>Unawekeza 10,000.00 na unapata 15,000.00 baada ya miaka 3. Faida ni 5,000.00, yaani ROI ya 50%, ambayo ni 14.47% kwa mwaka kwa ROI ya mwaka.</p>
<x-calculator-example :tool="$tool" />

<h2>Kwa nini ROI ya mwaka ni muhimu</h2>
<p>Faida ya 50% inaonekana bora kuliko 30%, lakini sivyo ikiwa ilichukua miaka kumi badala ya miwili. ROI ya mwaka huweka zote mbili kwenye kipimo kimoja cha kila mwaka: 50% kwa miaka 10 ni takriban 4.1% kwa mwaka, wakati 30% kwa miaka 2 ni takriban 14% kwa mwaka.</p>
