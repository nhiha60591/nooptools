{{-- toml-to-json page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML සිට JSON වෙත පරිවර්තනය කරන්න</h2>
<p>JSON පමණක් තේරෙන කේතයකින් TOML config කියවන්න, නැතහොත් Cargo.toml හෝ pyproject.toml සාමාන්‍ය දත්ත ලෙස පරීක්ෂා කරන්න. TOML ඇතුළත් කරන්න, ආකෘතිගත JSON ලබා ගන්න.</p>

<h2>මෙහි ඔබට කළ හැක්කේ මොනවාද?</h2>
<ul>
    <li>tables, nested tables සහ tables array පරිවර්තනය කරන්න.</li>
    <li>TOML දින සහ වේලා ISO 8601 තන්තු බවට හරවන්න.</li>
    <li>දෝෂ පේළිය සහ තීරුව සමඟ බලන්න.</li>
    <li>JSON සඳහා ඉඩ 2ක්, ඉඩ 4ක් හෝ tabs තෝරන්න.</li>
</ul>

<h2>භාවිතා කරන ආකාරය</h2>
<ol>
    <li>TOML ආදාන කවුළුවට ඇතුළත් කරන්න, නැතහොත් <code>.toml</code> ගොනුවක් විවෘත කරන්න.</li>
    <li>ඉර කැඩීම (indent) තෝරන්න.</li>
    <li>JSON පිටපත් කරන්න හෝ බාගන්න.</li>
</ol>

<h2>උදාහරණය</h2>
<x-tool-example :tool="$tool" />
