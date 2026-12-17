{{-- json-viewer page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Duba JSON a matsayin bishiya</h2>
<p>Amsoshin API masu tsawo da fayilolin saiti suna da wahalar karantawa a matsayin rubutu kawai. Liƙa su a nan, sannan ka duba bayanan a matsayin bishiya: buɗe sassan da kake buƙata kawai, nemo maɓalli ko ƙima, kuma kwafi cikakkiyar hanya zuwa kowane filin.</p>

<h2>Me za ka iya yi da wannan JSON viewer?</h2>
<ul>
    <li>Buɗe da rufe abubuwa da jeri, ko faɗaɗa da naɗe duka a lokaci guda.</li>
    <li>Ga adadin abubuwan da kowane abu da jeri ke ɗauke da su, kamar <code>{4}</code> ko <code>[3]</code>.</li>
    <li>Nemo maɓalli da ƙima. Ana haskaka sakamakon kuma bishiyar tana buɗewa don nuna su.</li>
    <li>Danna layi don samun hanyarsa, kamar <code>$.employees.employee[0].firstName</code>, a shirye don amfani a cikin lamba.</li>
    <li>Buɗe hanyoyin haɗi a cikin ƙimar rubutu da danna ɗaya.</li>
    <li>Kwafa ko sauke JSON ɗin da aka tsara, tare da maɓallan da aka jera idan kana so.</li>
</ul>

<h2>Yadda ake duba JSON</h2>
<ol>
    <li>Liƙa JSON ɗinka a cikin akwatin Input, ko danna Open file.</li>
    <li>Duba bishiyar a dama. Danna kibiyoyi don buɗewa ko rufe wani sashe.</li>
    <li>Rubuta a akwatin bincike don nemo maɓalli ko ƙima.</li>
    <li>Danna layi, sannan yi amfani da Copy path don kwafa inda yake a cikin takardar.</li>
</ol>

<h2>Karanta bishiyar</h2>
<table>
    <thead><tr><th>Yadda ake nunawa</th><th>Ma'ana</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Abu mai maɓalli 3.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Jeri mai abubuwa 2. Ana lamba abubuwan daga 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Rubutu (string).</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Lamba, ƙimar boolean da kuma ƙima maras kome.</td></tr>
    </tbody>
</table>

<h2>Misali</h2>
<x-tool-example :tool="$tool" />
