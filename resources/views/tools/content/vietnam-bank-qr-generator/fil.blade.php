{{-- vietnam-bank-qr-generator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tumanggap ng bayad sa bank transfer gamit ang QR code</h2>
<p>Iisang pamantayan ng QR code para sa mga transfer ang ginagamit ng mga bangko sa Vietnam, na pinapatakbo ng NAPAS, ang pambansang payment network. Ini-scan ng nagbabayad ang code mo sa kanilang banking app, makikita nilang nakalagay na ang bangko, account at pangalan mo, at kokumpirmahin na lang nila ang transfer. Walang pagkakamali sa pag-type at walang bayad para sa QR code.</p>
<p>Ginagawa ng tool na ito ang mga QR code para sa bank transfer sa mismong browser mo. Hindi kailanman ipinapadala sa aming mga server ang account number at mga halaga mo, at hindi nag-e-expire ang mga code.</p>

<h2>Paano gamitin</h2>
<ol>
    <li>Piliin ang iyong <strong>Bangko</strong> at ilagay ang iyong <strong>Account number</strong>.</li>
    <li>Piliin ang <strong>Uri</strong>: <strong>Static</strong> para ang nagbabayad ang maglagay ng halaga, o <strong>Dynamic</strong> para isama ang halaga.</li>
    <li>Para sa dynamic na code, ilagay ang <strong>Halaga (VND)</strong>.</li>
    <li>Opsyonal, magdagdag ng <strong>Transaction ID</strong>, tulad ng numero ng order o invoice, at <strong>Tala ng transfer</strong>.</li>
    <li>Piliin ang istilo ng <strong>Tuldok</strong> at <strong>Sulok</strong>, ang <strong>Kulay</strong>, at ang <strong>Format</strong> ng larawan.</li>
    <li>I-click ang <strong>I-download</strong>, pagkatapos ay i-scan ang code gamit ang sarili mong banking app para suriin ang mga detalye bago mo ito ibahagi.</li>
</ol>

<h2>Static o dynamic?</h2>
<table>
    <thead>
        <tr><th></th><th>Static</th><th>Dynamic</th></tr>
    </thead>
    <tbody>
        <tr><td>Laman</td><td>Bangko at account number</td><td>Bangko, account number at halaga</td></tr>
        <tr><td>Halaga</td><td>Tina-type ng nagbabayad</td><td>Nakalagay na para sa nagbabayad</td></tr>
        <tr><td>Pinakaangkop para sa</td><td>Karatula sa counter ng tindahan, puwesto o tip jar</td><td>Mga invoice, online order, renta at hatian sa bayarin</td></tr>
        <tr><td>Muling paggamit</td><td>I-print nang isang beses, gamitin sa bawat bayad</td><td>Gumawa ng bagong code para sa bawat halaga</td></tr>
    </tbody>
</table>
<p>Parehong puwedeng maglagay ng transaction ID at tala ng transfer ang dalawang uri. Idinadagdag ang transaction ID sa simula ng tala, kaya lumalabas ito sa bank statement mo at matutugma mo ang bawat bayad sa order nito.</p>

<h2>Ano ang laman ng QR code para sa bank transfer</h2>
<p>Naglalaman ang code ng teksto sa format na EMVCo na ginagamit ng mga bangko sa buong mundo, na may mga sumusunod na field:</p>
<ul>
    <li>Ang NAPAS scheme ID at ang 6-digit na bank identification number (BIN) ng bangko, tulad ng <code>970436</code> para sa Vietcombank.</li>
    <li>Ang account number mo at ang service code para sa transfer papunta sa account.</li>
    <li>Ang currency (Vietnamese dong) at ang bansa (Vietnam).</li>
    <li>Para sa dynamic na code, ang halaga.</li>
    <li>Ang transaction ID sa reference field, at ang tala ng transfer, kung idinagdag mo ang mga ito.</li>
    <li>Isang checksum, para malaman ng mga banking app kung nasira o binago ang code.</li>
</ul>

<h2>Mga tip</h2>
<ul>
    <li>Palaging i-scan muna ang bagong code gamit ang sarili mong banking app at tingnan ang pangalan ng account na lalabas.</li>
    <li>Gamitin ang account number mula sa banking app mo, hindi ang card number.</li>
    <li>Panatilihing maikli ang mga tala ng transfer at walang accent. Awtomatikong inaalis ang mga accent.</li>
    <li>Kapag magpi-print ka ng static code para sa counter, gawin itong hindi bababa sa 3 cm ang lapad at panatilihing patag at malinis.</li>
</ul>
