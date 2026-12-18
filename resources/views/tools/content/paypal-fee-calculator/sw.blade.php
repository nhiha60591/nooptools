{{-- paypal-fee-calculator page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kokotoa ada za PayPal kwa pande zote mbili</h2>
<p>Jua PayPal huchukua kiasi gani kwenye malipo, au ni kiasi gani cha kuomba ili upokee kiasi kamili baada ya ada.</p>

<h2>Jinsi ya kuitumia</h2>
<ol>
    <li>Chini ya <strong>Mipangilio</strong>, chagua <strong>Hali</strong>: "Ada kwenye kiasi" au "Kiasi cha kuomba".</li>
    <li>Weka <strong>Kiasi cha malipo</strong>, au <strong>Kiasi unachotaka kupokea</strong>.</li>
    <li>Chagua <strong>Aina ya malipo</strong>, kisha washa <strong>Kimataifa</strong> kwa malipo kutoka nchi nyingine.</li>
    <li>Soma ada na kiasi unachopokea au unachopaswa kuomba.</li>
</ol>

<h2>Ada za PayPal kwa muhtasari (Marekani)</h2>
<table>
    <thead>
        <tr><th>Aina ya malipo</th><th>Ada</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>Malipo ya kadi</td><td>2.99% + 0.49</td></tr>
        <tr><td>Bidhaa na huduma</td><td>2.99%</td></tr>
        <tr><td>Malipo ya kimataifa</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>Ada za kubadilisha sarafu hazijajumuishwa.</p>

<h2>Mfano halisi</h2>
<p>Mteja analipa 100.00 kupitia PayPal Checkout. PayPal huchukua 3.98, hivyo 96.02 huingia kwenye akaunti yako. Ili upokee 100.00 kamili, omba 104.12 badala yake.</p>
<x-calculator-example :tool="$tool" />
