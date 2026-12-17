{{-- jwt-decoder page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON Web Token එකක් විකේතනය කරන්න</h2>
<p>JWT එකක් තිත් (dot) මගින් වෙන් කරන ලද Base64URL කොටස් තුනකින් සමන්විත වේ: ශීර්ෂය, කාල තොරතුරු අඩංගු පේලෝඩය, සහ අත්සනය. ශීර්ෂය සහ පේලෝඩය ආකෘතිගත JSON ලෙස කියවීමට සහ එය කල් ඉකුත් වන වේලාව පරීක්ෂා කිරීමට ටෝකනය ඇතුළත් කරන්න.</p>

<h2>මෙම JWT විකේතකයෙන් ඔබට කළ හැකි දේ</h2>
<ul>
    <li>ශීර්ෂය (ඇල්ගොරිතමය සහ ටෝකන් වර්ගය) සහ පේලෝඩය ආකෘතිගත JSON ලෙස කියවන්න.</li>
    <li>නිකුත් කළ වේලාව, මෙතෙක් නොවන වේලාව සහ කල් ඉකුත් වන වේලාව කියවිය හැකි දින ලෙස බලන්න, පැහැදිලි කල් ඉකුත් වී ඇත හෝ තවමත් වලංගුයි තත්ත්වය සමඟ.</li>
    <li>සම්පූර්ණ <code>Authorization</code> ශීර්ෂයක් ඇතුළත් කරන්න: <code>Bearer</code> උපසර්ගය ඔබ වෙනුවෙන් ඉවත් කරනු ලැබේ.</li>
</ul>

<h2>JWT එකක් විකේතනය කරන ආකාරය</h2>
<ol>
    <li>ටෝකනය ආදාන කවුළුවට ඇලවන්න, හෝ නියැදිය (Sample) ක්ලික් කරන්න.</li>
    <li>ප්‍රතිදාන කවුළුවේ ශීර්ෂය, පේලෝඩය සහ කාල තොරතුරු කියවන්න.</li>
</ol>

<h2>පොදු JWT claims</h2>
<table>
    <thead><tr><th>Claim</th><th>අර්ථය</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: ටෝකනය කාටද යන්න, සාමාන්‍යයෙන් පරිශීලක ID එකක්</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: ටෝකනය නිර්මාණය කළේ කවුද</td></tr>
        <tr><td><code>aud</code></td><td>Audience: ටෝකනය අදහස් කරන්නේ කා සඳහාද</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: ටෝකනය නිර්මාණය කළ වේලාව</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: මෙම වේලාවට පෙර ටෝකනය වලංගු නොවේ</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: මෙම වේලාවෙන් පසු ටෝකනය වලංගු නොවේ</td></tr>
    </tbody>
</table>
