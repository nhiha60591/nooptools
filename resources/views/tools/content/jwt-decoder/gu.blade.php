{{-- jwt-decoder page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JWT ડીકોડ કરો</h2>
<p>JWT એ ડોટ વડે અલગ પડેલા ત્રણ Base64URL ભાગ છે: એક હેડર, ક્લેમ ધરાવતો પેલોડ અને એક સહી. ટોકન પેસ્ટ કરો અને તેનું હેડર તથા પેલોડ ફોર્મેટ કરેલા JSON તરીકે વાંચો, અને તે ક્યારે સમાપ્ત થાય છે તે તપાસો.</p>

<h2>આ JWT ડીકોડર વડે તમે શું કરી શકો?</h2>
<ul>
    <li>હેડર (અલ્ગોરિધમ અને ટોકન પ્રકાર) અને પેલોડ ફોર્મેટ કરેલા JSON તરીકે વાંચો.</li>
    <li>ક્યારે જારી થયું, આ પહેલાં નહીં અને ક્યારે સમાપ્ત થશે એ સમય વાંચી શકાય તેવી તારીખો તરીકે જુઓ, સાથે સ્પષ્ટ સમાપ્ત થઈ ગયું અથવા હજુ માન્ય છે એવી સ્થિતિ સાથે.</li>
    <li>આખું <code>Authorization</code> હેડર પેસ્ટ કરો: <code>Bearer</code> ઉપસર્ગ તમારા માટે આપોઆપ કાઢી નાખવામાં આવે છે.</li>
</ul>

<h2>JWT કેવી રીતે ડીકોડ કરવો</h2>
<ol>
    <li>ઇનપુટ પેનમાં ટોકન પેસ્ટ કરો, અથવા Sample પર ક્લિક કરો.</li>
    <li>આઉટપુટ પેનમાં હેડર, પેલોડ અને સમય સંબંધિત ક્લેમ વાંચો.</li>
</ol>

<h2>સામાન્ય JWT ક્લેમ</h2>
<table>
    <thead><tr><th>ક્લેમ</th><th>અર્થ</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: ટોકન કોના વિશે છે, સામાન્ય રીતે યુઝર ID</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: ટોકન કોણે બનાવ્યું</td></tr>
        <tr><td><code>aud</code></td><td>Audience: ટોકન કોના માટે છે</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: ટોકન ક્યારે બનાવવામાં આવ્યું</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: આ સમય પહેલાં ટોકન માન્ય નથી</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: આ સમય પછી ટોકન માન્ય નથી</td></tr>
    </tbody>
</table>
