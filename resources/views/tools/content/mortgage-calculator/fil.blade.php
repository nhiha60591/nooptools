{{-- mortgage-calculator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ang iyong kabuuang buwanang bayad sa pabahay</h2>
<p>Higit pa sa mismong loan ang bayad sa mortgage. Ilagay ang presyo ng bahay, ang iyong down payment, ang interest rate at ang termino, pagkatapos ay idagdag ang buwis sa ari-arian, insurance ng bahay at HOA dues para makita kung magkano talaga ang babayaran mo kada buwan.</p>

<h2>Paano gamitin</h2>
<ol>
    <li>Ilagay ang <strong>Presyo ng bahay</strong> at ang iyong <strong>Paunang bayad (down payment)</strong> bilang porsyento nito.</li>
    <li>Ilagay ang <strong>Taunang interest rate</strong> at ang <strong>Termino ng loan (taon)</strong> sa taon.</li>
    <li>Ilagay ang taunang <strong>Buwis sa ari-arian</strong> at <strong>Insurance ng bahay</strong>, pati ang anumang buwanang <strong>HOA dues</strong>. Iwanan sa 0 kung principal at interest lang ang gusto mong makita.</li>
    <li>Basahin ang resulta. Nag-a-update ito habang nagta-type ka.</li>
</ol>

<h2>Ang formula</h2>
<table>
    <thead>
        <tr><th>Resulta</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Halaga ng loan (P)</td><td>presyo ng bahay − down payment</td></tr>
        <tr><td>Principal &amp; interest</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Buwanang bayad</td><td>principal &amp; interest + (buwis sa ari-arian + insurance) ÷ 12 + HOA</td></tr>
        <tr><td>Kabuuang interest</td><td>principal &amp; interest × n − P</td></tr>
    </tbody>
</table>
<p>Ang r ay ang buwanang rate (taunang rate ÷ 12) at ang n ay ang bilang ng buwanang bayad (taon × 12).</p>

<h2>Halimbawa ng kalkulasyon</h2>
<p>Ang bahay na nagkakahalaga ng 400,000.00 na may 20% down payment ay mag-iiwan ng loan na 320,000.00. Sa 6.5% sa loob ng 30 taon, ang principal at interest ay 2,022.62 kada buwan. Kung may buwis sa ari-arian na 4,800.00 at insurance na 1,500.00 kada taon, ang kabuuang bayad ay 2,547.62.</p>
<x-calculator-example :tool="$tool" />

<h2>Bago ka mag-apply</h2>
<ul>
    <li><strong>PMI.</strong> Kapag mas mababa sa 20% ang down payment, kadalasang nagdaragdag ang mga nagpapautang ng private mortgage insurance. Idagdag ang taunang halaga nito sa field ng insurance.</li>
    <li><strong>Closing costs.</strong> Ang mga bayarin sa paglagda ay karaniwang 2–5% ng loan at hindi kasama sa buwanang bayad.</li>
    <li><strong>Termino.</strong> Mas mataas ang bayad sa 15-taong loan kaysa sa 30-taon, pero mas kaunti ang kabuuang interest.</li>
</ul>
