{{-- regex-tester page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ቅጥን ከመጠቀምዎ በፊት ይሞክሩት</h2>
<p>መደበኛ አገላለጽና ጽሑፍ ይተይቡ፤ ምን ምን እንደሚመሳሰል ወዲያውኑ ያያሉ። እያንዳንዱ ተመሳሳይ ውጤት ተደምቆ ከቦታውና ከቡድኖቹ ጋር ይዘረዘራል።</p>

<h2>እንዴት እንደሚጠቀሙ</h2>
<ol>
    <li>ቅጡን ያለ ስላሽ ይተይቡ፤ የሚፈልጓቸውን ባንዲራዎች ያብሩ።</li>
    <li>የሚፈለገውን ጽሑፍ ይለጥፉ።</li>
    <li>ከተተካ በኋላ ያለውን ጽሑፍ ለማየት ከፈለጉ <strong>በዚህ ተካ</strong> የሚለውን መስክ ይሙሉ።</li>
</ol>

<h2>አጭር ማጣቀሻ</h2>
<table>
    <thead>
        <tr><th>ቅጥ</th><th>የሚመሳሰለው</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>አንድ አሃዝ</td></tr>
        <tr><td><code>\w</code></td><td>ከ a እስከ z ያለ ፊደል፣ አሃዝ ወይም underscore</td></tr>
        <tr><td><code>\s</code></td><td>ክፍት ቦታ፣ tab ወይም የመስመር መቁረጫ</td></tr>
        <tr><td><code>.</code></td><td>ከመስመር መቁረጫ በስተቀር ማንኛውም ቁምፊ</td></tr>
        <tr><td><code>a*</code></td><td>ዜሮ ወይም ከዚያ በላይ ጊዜ</td></tr>
        <tr><td><code>a+</code></td><td>አንድ ወይም ከዚያ በላይ ጊዜ</td></tr>
        <tr><td><code>a?</code></td><td>ዜሮ ወይም አንድ ጊዜ</td></tr>
        <tr><td><code>[abc]</code></td><td>ከእነዚህ ቁምፊዎች አንዱ</td></tr>
        <tr><td><code>(abc)</code></td><td>እንደ <code>$1</code> እንደገና መጠቀም የሚችሉት ቡድን</td></tr>
        <tr><td><code>^</code> እና <code>$</code></td><td>የጽሑፉ መጀመሪያና መጨረሻ፤ በ m ባንዲራ ደግሞ የእያንዳንዱ መስመር መጀመሪያና መጨረሻ</td></tr>
    </tbody>
</table>
