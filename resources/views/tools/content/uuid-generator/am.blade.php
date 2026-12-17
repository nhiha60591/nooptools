{{-- uuid-generator page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>UUID እና ULID ማመንጫ</h2>
<p>ለዳታቤዝ ረድፎች፣ ለኤፒአይ ሀብቶች፣ ለፋይሎች እና ለሙከራ ዳታ ልዩ መለያዎችን ይፍጠሩ። በአንድ ጊዜ እስከ 500 ማመንጨት እና በአንድ መስመር አንድ በመስመር ዝርዝር አድርገው መቅዳት ይችላሉ።</p>

<h2>ይህ ማመንጫ ምን ማድረግ ይችላል?</h2>
<ul>
    <li>በዘፈቀደ የUUID v4፣ በጊዜ የተደረደረ UUID v7 ወይም ULID እሴቶችን ማመንጨት።</li>
    <li>ከ1 እስከ 500 መለያዎችን በአንድ ጊዜ በትንሽ ወይም በትልቅ ሆሄያት መፍጠር።</li>
    <li>ከአሳሽዎ አስተማማኝ የዘፈቀደ ቁጥር ማመንጫ መለያዎችን ማግኘት።</li>
</ul>

<h2>UUID እንዴት ማመንጨት ይቻላል</h2>
<ol>
    <li>ዓይነቱንና የሚፈልጉትን ብዛት ይምረጡ።</li>
    <li>አዲስ ስብስብ ለማግኘት «አመንጭ» የሚለውን ይጫኑ።</li>
    <li>ዝርዝሩን ይቅዱ ወይም እንደ ጽሑፍ ፋይል ያውርዱት።</li>
</ol>

<h2>UUID v4፣ UUID v7 ወይስ ULID?</h2>
<table>
    <thead><tr><th>ዓይነት</th><th>ምሳሌ</th><th>ለምን ተስማሚ ነው</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>ቅደም ተከተል ምንም ለማይሆንበት አጠቃላይ አገልግሎት</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>ለዳታቤዝ ዋና ቁልፎች፡ አዳዲስ መለያዎች ከቆዩት በኋላ ይደረደራሉ፣ ይህም ኢንዴክሶችን ፈጣን ያደርጋል</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>አጭር፣ ለማንበብ ቀላል እና በURLs ውስጥ ለመጠቀም ምቹ የሆኑ ሊደረደሩ የሚችሉ መለያዎች</td></tr>
    </tbody>
</table>
