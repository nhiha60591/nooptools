{{-- data-converter page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON, YAML, XML සහ CSV අතර පරිවර්තනය කරන්න</h2>
<p>ස්ක්‍රිප්ට් එකක් ලියන්නේ නැතිව ආකෘති අතර දත්ත ගෙනයන්න. config ගොනුවක් සඳහා JSON API ප්‍රතිචාරයක් YAML බවටත්, ඔබේ යෙදුම සඳහා CSV අපනයනයක් JSON බවටත්, හෝ ඔබට භාවිතා කළ හැකි XML feed එකක් JSON බවටත් පරිවර්තනය කරන්න.</p>

<h2>මෙම පරිවර්තකයෙන් ඔබට කළ හැක්කේ කුමක්ද?</h2>
<ul>
    <li>JSON, YAML, XML සහ CSV අතර ඕනෑම දිශාවකට පරිවර්තනය කරන්න.</li>
    <li>ප්‍රතිදානය නැවත ආදානය බවට හරවා දිශාව ප්‍රතිලෝම කිරීමට Swap ක්ලික් කරන්න.</li>
    <li>CSV සහ XML වලින් ලැබෙන සංඛ්‍යා සහ true/false අගයන් JSON සහ YAML හි සැබෑ සංඛ්‍යා සහ boolean ලෙස ලබා ගන්න.</li>
    <li>CSV ගොනුවක් වැරදි ලෙස සකසා ඇති විට පේළි අංකය සහිත පැහැදිලි දෝෂ පණිවිඩයක් බලන්න.</li>
    <li>නිවැරදි extension එක සහිතව ප්‍රතිඵලය බාගන්න.</li>
</ul>

<h2>දත්ත පරිවර්තනය කරන ආකාරය</h2>
<ol>
    <li>ඔබේ දත්ත Input කොටුවට ඇලවන්න, නැතහොත් Open file ක්ලික් කරන්න.</li>
    <li>From සහ To ආකෘති තෝරන්න.</li>
    <li>ප්‍රතිඵලය පිටපත් කරන්න හෝ බාගන්න.</li>
</ol>

<h2>මම කුමන ආකෘතිය භාවිතා කළ යුතුද?</h2>
<table>
    <thead><tr><th>ආකෘතිය</th><th>වඩාත් සුදුසු</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API සහ වෙබ් යෙදුම්</td></tr>
        <tr><td>YAML</td><td>මිනිසුන් සංස්කරණය කරන config ගොනු, උදාහරණයක් ලෙස Docker Compose, Kubernetes සහ CI pipelines</td></tr>
        <tr><td>XML</td><td>පැරණි API, feeds සහ attributes සහිත ලේඛන</td></tr>
        <tr><td>CSV</td><td>Excel සහ Google Sheets වැනි spreadsheets සඳහා වගු</td></tr>
    </tbody>
</table>

<h2>උදාහරණය</h2>
<x-tool-example :tool="$tool" />
