{{-- timestamp-converter page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unix timestamp ወደ ቀን መቀየሪያ</h2>
<p>Unix timestamp ከ1 ጃንዋሪ 1970 ከቀኑ 00:00 UTC ጀምሮ ያሉትን ሰከንዶች ይቆጥራል። ምዝግቦች፣ ዳታቤዞች እና APIዎች አጭር ስለሆነ እና የሰዓት ዞን ስለሌለው ይጠቀሙበታል። ይህ መሳሪያ timestampን ወደ ሊነበብ የሚችል ቀን፣ እና ቀንን ወደ timestamp ይቀይራል።</p>

<h2>በዚህ መቀየሪያ ምን ማድረግ ይችላሉ?</h2>
<ul>
    <li>Unix ሰከንዶችን፣ Unix ሚሊሰከንዶችን ወይም እንደ <code>2026-01-31T09:00:00Z</code> ያለ ቀን ይለጥፉ።</li>
    <li>ሰዓቱን በሰከንዶች፣ በሚሊሰከንዶች፣ በISO 8601፣ በUTC እና በራስዎ የሰዓት ዞን በአንድ ጊዜ ይመልከቱ።</li>
    <li>ጊዜው ምን ያህል ጊዜ በፊት እንደነበረ ወይም ከምን ያህል ጊዜ በኋላ እንደሚሆን ይመልከቱ።</li>
</ul>

<h2>timestampን እንዴት መቀየር ይቻላል</h2>
<ol>
    <li>timestamp ወይም ቀን በግቤት ክፍሉ ውስጥ ይለጥፉ። ለመሞከር ናሙናን ጠቅ ያድርጉ።</li>
    <li>በውጤት ክፍሉ ውስጥ ያሉትን ቅርጸቶች ሁሉ ያንብቡ፣ የሚፈልጉትንም ይቅዱ።</li>
</ol>

<h2>የtimestamp ቅርጸቶች</h2>
<table>
    <thead><tr><th>ቅርጸት</th><th>ምሳሌ</th><th>ጥቅም ላይ የሚውለው</th></tr></thead>
    <tbody>
        <tr><td>Unix ሰከንዶች (10 አሃዞች)</td><td><code>1767225600</code></td><td>አብዛኞቹ ዳታቤዞች፣ PHP፣ Python፣ JWT</td></tr>
        <tr><td>Unix ሚሊሰከንዶች (13 አሃዞች)</td><td><code>1767225600000</code></td><td>JavaScript፣ Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON APIዎች</td></tr>
    </tbody>
</table>
