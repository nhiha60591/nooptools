{{-- case-converter page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ጽሑፍን በስም አሰጣጥ ዘይቤዎች መካከል ቀይር</h2>
<p>ተለዋዋጮችን፣ አምዶችን እና ቁልፎችን በሰከንዶች ውስጥ እንደገና ሰይም። በእያንዳንዱ መስመር አንድ ስም ለጥፍ እና ሁሉንም ወደ camelCase፣ snake_case፣ kebab-case ወይም ሌላ ዘይቤ ቀይር። መለወጫው እንደ <code>getUserByID</code> ወይም <code>HTTP response</code> ባሉ ድብልቅ ግብዓቶችም ቃላትን በትክክል ይከፍላል።</p>

<h2>በዚህ የፊደል ቅያሪ መለወጫ ምን ማድረግ ትችላለህ?</h2>
<ul>
    <li>ወደ camelCase፣ PascalCase፣ snake_case፣ kebab-case፣ CONSTANT_CASE፣ Title Case፣ Sentence case፣ lowercase ወይም UPPERCASE ቀይር።</li>
    <li>ዝርዝር በሙሉ በአንድ ጊዜ ቀይር፡ እያንዳንዱ መስመር ለብቻው ይቀየራል።</li>
    <li>ማንኛውንም ቋንቋ ተጠቀም፣ የንባብ ምልክት ያላቸውን ፊደላትም ጨምሮ።</li>
</ul>

<h2>ፊደሎችን እንዴት መቀየር ይቻላል</h2>
<ol>
    <li>ጽሑፍህን በግብዓት ክፍሉ ውስጥለጥፍ፣ በእያንዳንዱ መስመር አንድ ስም።</li>
    <li>ዘይቤውን ምረጥ።</li>
    <li>ውጤቱን ቅዳ።</li>
</ol>

<h2>የስም አሰጣጥ ዘይቤዎች በጨረፍታ</h2>
<table>
    <thead><tr><th>ዘይቤ</th><th>ምሳሌ</th><th>የተለመደ አጠቃቀም</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>በJavaScript እና Java ተለዋዋጮች</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>የክፍል እና ኮምፖነንት ስሞች</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>በPython፣ Ruby እና የዳታቤዝ አምዶች</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>በURLs፣ CSS ክፍሎች እና የፋይል ስሞች</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>ቋሚዎች እና የአካባቢ ተለዋዋጮች</td></tr>
    </tbody>
</table>

<h2>ምሳሌ</h2>
<x-tool-example :tool="$tool" />
