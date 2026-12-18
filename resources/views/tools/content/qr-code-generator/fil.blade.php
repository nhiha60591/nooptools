{{-- qr-code-generator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gumawa ng QR code mula sa anumang text</h2>
<p>Ang QR code ay parisukat na barcode na kayang basahin ng camera ng telepono. Kapag na-scan ito, maaari itong magbukas ng website, kumonekta sa Wi-Fi network, mag-save ng contact o magpakita ng mensahe. I-type o i-paste ang iyong content at agad lalabas ang QR code, handa nang i-download.</p>
<p>Static ang mga code: nakaimbak mismo sa pattern ang iyong content. Hindi sila nag-e-expire, walang limitasyon sa dami ng scan, at hindi dinadaan ang mga tao sa tracking link. Ginagawa ang lahat sa iyong browser, kaya walang anumang itina-type mo ang ipinapadala sa aming mga server.</p>

<h2>Paano gamitin</h2>
<ol>
    <li>Mag-paste ng link o mag-type ng text sa kaliwa. Para sa Wi-Fi, mga contact at iba pa, gamitin ang isa sa mga format sa ibaba.</li>
    <li>Piliin ang <strong>SVG</strong> para sa print at mga design tool, o ang <strong>PNG</strong> para sa mga dokumento, chat at website.</li>
    <li>Itakda ang <strong>Size (px)</strong> at ang <strong>Margin</strong> sa paligid ng code.</li>
    <li>I-istilo ito: piliin ang hugis ng <strong>Dots</strong>, <strong>Corners</strong> at <strong>Corner dots</strong>, piliin ang <strong>Color</strong> at <strong>Background</strong>, at idagdag ang iyong <strong>Logo</strong> kung gusto mo.</li>
    <li>I-click ang <strong>Download</strong> para i-save ang image, o ang <strong>Copy</strong> para kopyahin ang SVG markup o PNG data URL.</li>
    <li>I-scan ang code gamit ang telepono mo bago ito i-print o i-share.</li>
</ol>

<h2>Ano ang puwedeng ilagay sa QR code</h2>
<p>Nakikilala ng mga telepono ang mga format na ito at nag-aalok sila ng angkop na aksyon, tulad ng pagkonekta sa network o pagtawag sa numero.</p>
<table>
    <thead>
        <tr><th>Uri</th><th>Text na ilalagay</th></tr>
    </thead>
    <tbody>
        <tr><td>Website</td><td><code>https://example.com</code></td></tr>
        <tr><td>Wi-Fi network</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>Email</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Tawag sa telepono</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Text message</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Lokasyon</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Contact card</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Plain text</td><td>Anumang text, sa anumang wika</td></tr>
    </tbody>
</table>
<p>Para sa Wi-Fi, gamitin ang <code>T:WPA</code> para sa mga WPA at WPA2 network, <code>T:WEP</code> para sa mas luma, o <code>T:nopass</code> para sa bukas na network. Maglagay ng backslash bago ang anumang <code>;</code>, <code>,</code>, <code>:</code> o <code>\</code> sa pangalan o password ng network.</p>

<h2>I-istilo ang iyong QR code</h2>
<table>
    <thead>
        <tr><th>Opsyon</th><th>Mga pagpipilian</th></tr>
    </thead>
    <tbody>
        <tr><td>Dots</td><td>Square, Rounded (nagdidikit ang magkakatabing tuldok para maging makinis na hugis) o Dots (bilog na tuldok)</td></tr>
        <tr><td>Corners</td><td>Square, Rounded o Circle para sa tatlong malalaking parisukat sa mga sulok</td></tr>
        <tr><td>Corner dots</td><td>Square, Rounded o Circle para sa tuldok sa loob ng bawat parisukat sa sulok</td></tr>
        <tr><td>Transparent background</td><td>Iniiwang walang laman ang background, para mailagay mo ang code sa sarili mong disenyo</td></tr>
        <tr><td>Logo</td><td>Isang image mula sa iyong device, inilalagay sa gitna sa maliit na pad; itinatakda ng <strong>Logo size (%)</strong> ang lapad nito</td></tr>
    </tbody>
</table>
<p>Kapag nagdagdag ka ng logo, laging gumagamit ang code ng High error correction, kaya nababasa pa rin ito kahit natatakpan ng logo ang bahagi nito. Binabasa ang iyong logo sa iyong browser at hindi ito ina-upload.</p>

<h2>Mga level ng error correction</h2>
<p>Nag-iimbak ang mga QR code ng dagdag na recovery data, kaya nababasa pa rin ang mga ito kahit may nasira o natakpang bahagi. Mas matibay ang mas mataas na level, pero mas siksik ang code.</p>
<table>
    <thead>
        <tr><th>Level</th><th>Kayang bawiin</th><th>Pinakamainam para sa</th></tr>
    </thead>
    <tbody>
        <tr><td>Low</td><td>Humigit-kumulang 7%</td><td>Mahabang text na ipinapakita sa screen</td></tr>
        <tr><td>Medium</td><td>Humigit-kumulang 15%</td><td>Karamihan ng gamit</td></tr>
        <tr><td>Quartile</td><td>Humigit-kumulang 25%</td><td>Mga naka-print na code na maaaring masira sa paglipas ng panahon</td></tr>
        <tr><td>High</td><td>Humigit-kumulang 30%</td><td>Maliliit na print, magaspang na surface, o may logo sa ibabaw</td></tr>
    </tbody>
</table>

<h2>Mga tip para laging nase-scan ang code</h2>
<ul>
    <li>Panatilihin ang matinding contrast: madilim na code sa maliwanag na background. Pumapalya sa maraming telepono ang baligtad o maputlang code.</li>
    <li>Kung transparent ang background, ilagay ang code sa maliwanag at simpleng bahagi, hindi sa litrato o madilim na kulay.</li>
    <li>Mag-iwan ng margin na hindi bababa sa 4 na module sa paligid ng code. Kailangan ng mga scanner ang quiet zone na ito para mahanap ito.</li>
    <li>I-print ito nang hindi bababa sa 2 cm (0.8 in) ang lapad, at mas malaki kung mula sa malayo ito i-scan ng mga tao.</li>
    <li>Mas simple ang code kapag mas maikli ang content. Gumamit ng maikling link sa halip na mahabang URL na may mga tracking parameter.</li>
    <li>Gumamit ng SVG kapag malaki ang ipi-print, para manatiling matalas ang mga gilid.</li>
</ul>
