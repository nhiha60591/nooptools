{{-- qr-code-generator page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ƙirƙiri QR code daga kowane rubutu</h2>
<p>QR code wani barcode ne mai siffar murabba'i wanda kyamarar waya za ta iya karantawa. Duba shi yana buɗe shafin yanar gizo, yana shigar da kai cikin hanyar sadarwar Wi-Fi, yana adana lambar tuntuɓa ko yana nuna saƙo. Rubuta ko liƙa abin da kake so, QR code ɗin zai bayyana nan take, a shirye don saukewa.</p>
<p>Waɗannan code ɗin na tsaye ne (static): ana adana abin da ka shigar a cikin tsarin code ɗin kansa. Ba sa ƙarewa, ba su da iyaka na dubawa, kuma ba sa tura mutane ta hanyar haɗin bin diddigi. Ana yin komai a cikin burauzarka, don haka babu abin da ka rubuta da ake aika wa sabar mu.</p>

<h2>Yadda ake amfani da shi</h2>
<ol>
    <li>Liƙa hanyar haɗi ko rubuta rubutunka a hagu. Don Wi-Fi, katin tuntuɓa da sauransu, yi amfani da ɗaya daga cikin tsare-tsaren da ke ƙasa.</li>
    <li>Zaɓi <strong>SVG</strong> don bugu da kayan zane, ko <strong>PNG</strong> don takardu, hira da shafukan yanar gizo.</li>
    <li>Saita <strong>Girma (px)</strong> da <strong>Gefe</strong> kewaye da code ɗin.</li>
    <li>Ƙawata shi: zaɓi siffofin <strong>Dige</strong>, <strong>Kusurwoyi</strong> da <strong>Digen kusurwa</strong>, zaɓi <strong>Launi</strong> da <strong>Bango</strong>, sannan ƙara <strong>Logo</strong> ɗinka idan kana so.</li>
    <li>Danna <strong>Sauke</strong> don adana hoton, ko <strong>Kwafa</strong> don kwafar SVG markup ko PNG data URL.</li>
    <li>Duba code ɗin da wayarka kafin ka buga ko ka raba shi.</li>
</ol>

<h2>Abin da za ka iya sa a cikin QR code</h2>
<p>Wayoyi suna gane waɗannan tsare-tsare kuma suna ba da aikin da ya dace, kamar shiga hanyar sadarwa ko kiran lambar.</p>
<table>
    <thead>
        <tr><th>Nau'i</th><th>Rubutun da za a shigar</th></tr>
    </thead>
    <tbody>
        <tr><td>Shafin yanar gizo</td><td><code>https://example.com</code></td></tr>
        <tr><td>Hanyar sadarwar Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>Imel</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Kiran waya</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Saƙon text</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Wuri</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Katin tuntuɓa</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Rubutu kawai</td><td>Kowane rubutu, a kowane harshe</td></tr>
    </tbody>
</table>
<p>Don Wi-Fi, yi amfani da <code>T:WPA</code> don hanyoyin sadarwar WPA da WPA2, <code>T:WEP</code> don tsofaffi, ko <code>T:nopass</code> don buɗaɗɗiyar hanyar sadarwa. Sanya backslash kafin kowane <code>;</code>, <code>,</code>, <code>:</code> ko <code>\</code> a cikin sunan hanyar sadarwa ko kalmar sirri.</p>

<h2>Ƙawata QR code ɗinka</h2>
<table>
    <thead>
        <tr><th>Zaɓi</th><th>Zaɓuɓɓuka</th></tr>
    </thead>
    <tbody>
        <tr><td>Dige</td><td>Murabba'i, Zagayayye (dige maƙwabta suna haɗuwa su zama siffofi masu santsi) ko Dige (dige masu zagaye)</td></tr>
        <tr><td>Kusurwoyi</td><td>Murabba'i, Zagayayye ko Da'ira don manyan murabba'ai uku da ke kusurwoyi</td></tr>
        <tr><td>Digen kusurwa</td><td>Murabba'i, Zagayayye ko Da'ira don digen da ke cikin kowane murabba'in kusurwa</td></tr>
        <tr><td>Bango mai haske</td><td>Yana barin bango fanko, don ka sanya code ɗin a kan zanenka</td></tr>
        <tr><td>Logo</td><td>Hoto daga na'urarka, ana sanya shi a tsakiya a kan ƙaramin shimfiɗa; <strong>Girman logo (%)</strong> yana saita faɗinsa</td></tr>
    </tbody>
</table>
<p>Idan ka ƙara logo, code ɗin kullum yana amfani da gyaran kuskure na Babba, don haka za a iya karanta shi duk da logo ya rufe wani sashe. Ana karanta logo ɗinka a cikin burauzarka kuma ba a taɓa lodawa da shi ba.</p>

<h2>Matakan gyaran kuskure</h2>
<p>QR code suna adana ƙarin bayanan murmurewa, don haka ana iya karanta su ko da wani sashe ya lalace ko an rufe shi. Matakin da ya fi girma yana da ƙarfi amma yana sa code ya cunkushe.</p>
<table>
    <thead>
        <tr><th>Mataki</th><th>Yana iya murmurewa</th><th>Ya fi dacewa da</th></tr>
    </thead>
    <tbody>
        <tr><td>Ƙasa</td><td>Kusan 7%</td><td>Dogon rubutu da ake nunawa a allo</td></tr>
        <tr><td>Matsakaici</td><td>Kusan 15%</td><td>Yawancin amfani</td></tr>
        <tr><td>Quartile</td><td>Kusan 25%</td><td>Code ɗin da aka buga waɗanda za su iya lalacewa</td></tr>
        <tr><td>Babba</td><td>Kusan 30%</td><td>Ƙananan bugu, saman da bai yi santsi ba, ko logo a samansa</td></tr>
    </tbody>
</table>

<h2>Shawarwari don code ɗin da ake duba wa kowane lokaci</h2>
<ul>
    <li>Ka tabbatar da bambancin launi mai ƙarfi: code mai duhu a kan bango mai haske. Code ɗin da aka juya launi ko masu launi marar ƙarfi suna kasa a wayoyi da yawa.</li>
    <li>Idan bango mai haske ne, sanya code a wuri mai haske kuma shimfiɗaɗɗe, ba a kan hoto ko launi mai duhu ba.</li>
    <li>Bar gefe na akalla modules 4 kewaye da code. Na'urar dubawa tana buƙatar wannan wuri mai natsuwa don gano shi.</li>
    <li>Buga shi da faɗin akalla 2 cm (0.8 in), kuma ya fi haka idan mutane za su duba shi daga nesa.</li>
    <li>Gajeren abun ciki yana ba da code mafi sauƙi. Yi amfani da gajeriyar hanyar haɗi maimakon doguwar URL mai sigogin bin diddigi.</li>
    <li>Yi amfani da SVG idan za ka buga babba, don gefuna su kasance masu kaifi.</li>
</ul>
