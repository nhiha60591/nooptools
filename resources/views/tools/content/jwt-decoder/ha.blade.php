{{-- jwt-decoder page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Buɗe JSON Web Token</h2>
<p>JWT tana da sassa uku guda uku na Base64URL da ake raba su da digo: kai (header), kaya (payload) mai ɗauke da bayanan lokaci, da sa hannu (signature). Liƙa token don karanta kai da kaya a matsayin JSON mai tsari, kuma duba lokacin da zai ƙare.</p>

<h2>Me za ka iya yi da wannan mai buɗe JWT?</h2>
<ul>
    <li>Karanta kai (algorithm da nau'in token) da kaya a matsayin JSON mai tsari.</li>
    <li>Ga lokacin da aka bayar, lokacin da ba a fara aiki ba tukuna, da lokacin ƙarewa a matsayin kwanan wata mai sauƙin karantawa, tare da bayyanannen matsayi na ya ƙare ko har yanzu yana aiki.</li>
    <li>Liƙa cikakken kan <code>Authorization</code>: an cire maka farkon <code>Bearer</code>.</li>
</ul>

<h2>Yadda ake buɗe JWT</h2>
<ol>
    <li>Liƙa token a cikin ɓangaren Shigarwa, ko danna Samfuri.</li>
    <li>Karanta kai, kaya da bayanan lokaci a ɓangaren Fitarwa.</li>
</ol>

<h2>Bayanan lokaci na JWT da aka saba gani</h2>
<table>
    <thead><tr><th>Bayani</th><th>Ma'ana</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Batun (subject): wanda token ɗin ya shafa, yawanci ID na mai amfani</td></tr>
        <tr><td><code>iss</code></td><td>Mai bayarwa (issuer): wanda ya ƙirƙiri token ɗin</td></tr>
        <tr><td><code>aud</code></td><td>Masu karɓa (audience): wanda token ɗin aka yi shi don shi</td></tr>
        <tr><td><code>iat</code></td><td>An bayar a (issued at): lokacin da aka ƙirƙiri token ɗin</td></tr>
        <tr><td><code>nbf</code></td><td>Ba a fara aiki ba tukuna (not before): token ɗin ba ya aiki kafin wannan lokaci</td></tr>
        <tr><td><code>exp</code></td><td>Yana ƙarewa a (expires at): token ɗin ba ya aiki bayan wannan lokaci</td></tr>
    </tbody>
</table>
