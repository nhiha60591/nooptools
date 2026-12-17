{{-- data-converter page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Canza tsakanin JSON, YAML, XML da CSV</h2>
<p>Matsar da bayanai tsakanin tsare-tsare ba tare da rubuta rubutun shirin ba. Mayar da amsar API ta JSON zuwa YAML don fayil ɗin saiti, fitar da CSV zuwa JSON don aikace-aikacenka, ko mayar da abincin XML zuwa JSON da za ka iya amfani da shi.</p>

<h2>Me za ka iya yi da wannan mai canzawa?</h2>
<ul>
    <li>Canza ta kowace hanya tsakanin JSON, YAML, XML da CSV.</li>
    <li>Danna Musanya don mayar da fitarwa ta zama shigarwa da juya hanyar canzawa.</li>
    <li>Samu lambobi da ƙimar gaskiya/ƙarya daga CSV da XML a matsayin lambobi da boolean na gaske a JSON da YAML.</li>
    <li>Ga kuskure bayyananne tare da lambar layi idan fayil ɗin CSV ba shi da tsari daidai.</li>
    <li>Sauke sakamakon tare da tsawaitawa daidai.</li>
</ul>

<h2>Yadda ake canza bayanai</h2>
<ol>
    <li>Liƙa bayananka a cikin rukunin Shigarwa, ko danna Buɗe fayil.</li>
    <li>Zaɓi tsarin Daga da Zuwa.</li>
    <li>Kwafi sakamakon ko sauke shi.</li>
</ol>

<h2>Wane tsari ya kamata in yi amfani da shi?</h2>
<table>
    <thead><tr><th>Tsari</th><th>Ya fi dacewa da</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>APIs da aikace-aikacen yanar gizo</td></tr>
        <tr><td>YAML</td><td>Fayilolin saiti da mutane ke gyarawa, kamar Docker Compose, Kubernetes da hanyoyin CI</td></tr>
        <tr><td>XML</td><td>Tsofaffin APIs, abinci da takardu masu sifofi</td></tr>
        <tr><td>CSV</td><td>Teburori don maƙunsar bayanai kamar Excel da Google Sheets</td></tr>
    </tbody>
</table>

<h2>Misali</h2>
<x-tool-example :tool="$tool" />
