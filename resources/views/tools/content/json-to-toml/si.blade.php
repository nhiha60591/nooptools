{{-- json-to-toml page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON සිට TOML වෙත පරිවර්තනය කරන්න</h2>
<p>config ගොනුවක් TOML ආකාරයෙන් අවශ්‍ය වුනත් දත්ත JSON ආකාරයෙන් ඇත්ද? ඒවා මෙහි ඇලවන්න. කැදලි වූ objects TOML tables බවට පත්වන අතර objects ලැයිස්තු arrays of tables බවට පත්වේ.</p>

<h2>මෙයින් කළ හැක්කේ මොනවාද?</h2>
<ul>
    <li>කැදලි වූ objects <code>[tables]</code> බවට හරවන්න.</li>
    <li>objects ලැයිස්තු <code>[[arrays of tables]]</code> බවට හරවන්න.</li>
    <li>TOML විසින් සහාය නොදක්වන null අගයන් මඟ හරින්න.</li>
    <li>ප්‍රතිඵලය <code>.toml</code> ගොනුවක් ලෙස බාගත කරන්න.</li>
</ul>

<h2>භාවිත කරන ආකාරය</h2>
<ol>
    <li>JSON object එකක් Input කොටුවට ඇලවන්න.</li>
    <li>TOML ප්‍රතිදානය පරීක්ෂා කරන්න.</li>
    <li>එය පිටපත් කරන්න හෝ බාගත කරන්න.</li>
</ol>

<h2>උදාහරණය</h2>
<x-tool-example :tool="$tool" />
