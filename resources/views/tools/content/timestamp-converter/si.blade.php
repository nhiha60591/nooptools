{{-- timestamp-converter page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unix timestamp සහ දින පරිවර්තනය කරන්න</h2>
<p>Unix timestamp එකක් 1970 ජනවාරි 1 වන දින 00:00 UTC සිට ගෙවී ගිය තත්පර ගණන ගණනය කරයි. ලොග්, දත්ත සමුදාය සහ API මගින් මෙය භාවිත කරන්නේ එය කෙටි වන අතර කාල කලාපයක් නොමැති නිසාය. මෙම මෙවලම timestamp එකක් කියවිය හැකි දිනයක් බවටත්, දිනයක් නැවත timestamp එකක් බවටත් පරිවර්තනය කරයි.</p>

<h2>මෙම පරිවර්තකයෙන් ඔබට කළ හැක්කේ කුමක්ද?</h2>
<ul>
    <li>Unix තත්පර, Unix මිලිතත්පර, හෝ <code>2026-01-31T09:00:00Z</code> වැනි දිනයක් ඇලවන්න.</li>
    <li>වේලාව තත්පර, මිලිතත්පර, ISO 8601, UTC සහ ඔබේ කාල කලාපයෙන් එකවර බලන්න.</li>
    <li>එම මොහොත කොපමණ කලකට පෙර හෝ කොපමණ කලකින් අනාගතයේ ද යන්න බලන්න.</li>
</ul>

<h2>timestamp එකක් පරිවර්තනය කරන ආකාරය</h2>
<ol>
    <li>ආදාන කොටසට timestamp එකක් හෝ දිනයක් ඇලවන්න. එකක් උත්සාහ කිරීමට Sample ක්ලික් කරන්න.</li>
    <li>ප්‍රතිදාන කොටසේ සෑම ආකෘතියක්ම කියවා, ඔබට අවශ්‍ය එක පිටපත් කරන්න.</li>
</ol>

<h2>Timestamp ආකෘති</h2>
<table>
    <thead><tr><th>ආකෘතිය</th><th>උදාහරණය</th><th>භාවිත කරන්නේ</th></tr></thead>
    <tbody>
        <tr><td>Unix තත්පර (ඉලක්කම් 10)</td><td><code>1767225600</code></td><td>බොහෝ දත්ත සමුදා, PHP, Python, JWT</td></tr>
        <tr><td>Unix මිලිතත්පර (ඉලක්කම් 13)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON API</td></tr>
    </tbody>
</table>
