{{-- jwt-decoder page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON Web Token ዲኮድ ያድርጉ</h2>
<p>JWT በነጥቦች የተለዩሦስት Base64URL ክፍሎች ነው፦ ርዕስ (header)፣ የጊዜ ይዘቶችን የያዘ ክፍያ (payload) እና ፊርማ (signature)። ቶከኑን ይለጥፉ፤ ርዕሱንና ክፍያውን እንደተስተካከለ JSON ያያሉ፣ እንዲሁም መቼ እንደሚያልቅ ያረጋግጣሉ።</p>

<h2>በዚህ JWT ዲኮደር ምን ማድረግ ይችላሉ?</h2>
<ul>
    <li>ርዕሱን (algorithm እና የቶከን ዓይነት) እና ክፍያውን እንደተስተካከለ JSON ያንብቡ።</li>
    <li>የተሰጠበት፣ ከዚህ ጊዜ በፊት የማይሰራበት እና የሚያልቅበት ጊዜ በሚነበብ ቀን ሆኖ ይታያል፤ ጊዜው ማለፉ ወይም አሁንም መስራቱ ግልጽ ሆኖ ይታያል።</li>
    <li>ሙሉውን <code>Authorization</code> ራስጌ መለጠፍ ይችላሉ፦ <code>Bearer</code> ቅድመ ቅጥያው ለእርስዎ ይወገዳል።</li>
</ul>

<h2>JWTን እንዴት ዲኮድ ማድረግ ይቻላል</h2>
<ol>
    <li>ቶከኑን በግቤት ክፍሉ ውስጥ ይለጥፉ፤ ወይም Sample የሚለውን ይጫኑ።</li>
    <li>በውጤት ክፍሉ ውስጥ ርዕሱን፣ ክፍያውን እና የጊዜ ይዘቶችን ያንብቡ።</li>
</ol>

<h2>የተለመዱ የJWT ይዘቶች</h2>
<table>
    <thead><tr><th>ይዘት</th><th>ትርጉም</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject፦ ቶከኑ የማን እንደሆነ፤ ብዙውን ጊዜ የተጠቃሚ መለያ</td></tr>
        <tr><td><code>iss</code></td><td>Issuer፦ ቶከኑን የፈጠረው ማን እንደሆነ</td></tr>
        <tr><td><code>aud</code></td><td>Audience፦ ቶከኑ ለማን እንደተዘጋጀ</td></tr>
        <tr><td><code>iat</code></td><td>Issued at፦ ቶከኑ መቼ እንደተፈጠረ</td></tr>
        <tr><td><code>nbf</code></td><td>Not before፦ ቶከኑ ከዚህ ጊዜ በፊት አይሰራም</td></tr>
        <tr><td><code>exp</code></td><td>Expires at፦ ቶከኑ ከዚህ ጊዜ በኋላ አይሰራም</td></tr>
    </tbody>
</table>
