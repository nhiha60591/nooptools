{{-- vietqr-generator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tumanggap ng bayad sa pamamagitan ng bank transfer gamit ang QR code</h2>
<p>Ang VietQR ay ang pambansang pamantayan ng QR para sa mga bank transfer sa Vietnam, na pinapatakbo ng NAPAS. Ini-scan ng magbabayad ang iyong code sa kanyang banking app, makikita niyang nakalagay na ang iyong bangko, account at pangalan, at kokumpirmahin na lang niya ang paglilipat. Walang pagkakamali sa pag-type at walang bayad para sa QR code.</p>
<p>Gumagawa ang tool na ito ng mga VietQR code sa iyong browser. Hindi kailanman ipinapadala sa aming mga server ang iyong account number at mga halaga, at hindi nag-e-expire ang mga code.</p>

<h2>Paano gamitin</h2>
<ol>
    <li>Piliin ang iyong <strong>Bangko</strong> at ilagay ang iyong <strong>Account number</strong>.</li>
    <li>Piliin ang <strong>Uri</strong>: <strong>Static</strong> para ang magbabayad ang maglagay ng halaga, o <strong>Dynamic</strong> para isama ang halaga.</li>
    <li>Para sa dynamic na code, ilagay ang <strong>Halaga (VND)</strong>.</li>
    <li>Opsyonal, magdagdag ng <strong>Transaction ID</strong>, tulad ng numero ng order o invoice, at ng <strong>Tala ng paglilipat</strong>.</li>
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
        <tr><td>Halaga</td><td>Itina-type ng magbabayad</td><td>Nakalagay na para sa magbabayad</td></tr>
        <tr><td>Pinakaangkop para sa</td><td>Karatula sa counter ng tindahan, isang puwesto o isang tip jar</td><td>Mga invoice, online order, upa at pinaghahatiang bayarin</td></tr>
        <tr><td>Muling paggamit</td><td>I-print nang minsan, gamitin sa bawat bayad</td><td>Gumawa ng bagong code para sa bawat halaga</td></tr>
    </tbody>
</table>
<p>Maaaring maglaman ang dalawang uri ng transaction ID at tala ng paglilipat. Idinaragdag ang transaction ID sa simula ng tala, kaya lalabas ito sa iyong bank statement at maitutugma mo ang bawat bayad sa order nito.</p>

<h2>Ano ang laman ng isang VietQR code</h2>
<p>Ang code ay may teksto sa EMVCo format na ginagamit ng mga bangko sa buong mundo, na may mga sumusunod na field:</p>
<ul>
    <li>Ang VietQR scheme ID at ang 6-digit na bank identification number (BIN) ng bangko, tulad ng <code>970436</code> para sa Vietcombank.</li>
    <li>Ang iyong account number at ang service code para sa paglilipat sa isang account.</li>
    <li>Ang currency (Vietnamese dong) at ang bansa (Vietnam).</li>
    <li>Para sa dynamic na code, ang halaga.</li>
    <li>Ang transaction ID sa reference field, at ang tala ng paglilipat, kung idinagdag mo ang mga ito.</li>
    <li>Isang checksum, para malaman ng mga banking app kung nasira o binago ang code.</li>
</ul>

<h2>Mga tip</h2>
<ul>
    <li>Laging i-scan muna ang bagong code gamit ang sarili mong banking app at tingnan ang pangalan ng account na lalabas.</li>
    <li>Gamitin ang account number mula sa iyong banking app, hindi ang numero ng iyong card.</li>
    <li>Panatilihing maikli ang mga tala ng paglilipat at walang accent. Awtomatikong inaalis ang mga accent.</li>
    <li>Kapag magpi-print ka ng static code para sa counter, gawin itong hindi bababa sa 3 cm ang lapad at panatilihing patag at malinis.</li>
</ul>
