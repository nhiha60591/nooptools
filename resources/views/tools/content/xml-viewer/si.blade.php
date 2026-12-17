{{-- xml-viewer page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML ගසක් ලෙස ගවේෂණය කරන්න</h2>
<p>feeds, SOAP responses සහ config files වැනි විශාල XML ගොනු පෙළ ලෙස කියවීම අපහසුය. ඒවා මෙහි ඇලවීමෙන් elements ගසක් ලෙස පිරික්සන්න, ඕනෑම tag, attribute හෝ value සොයන්න, සහ නෝඩයක මාර්ගය පිටපත් කරන්න.</p>

<h2>මෙම XML දර්ශකයෙන් ඔබට කළ හැකි දේ මොනවාද?</h2>
<ul>
    <li>Elements විවෘත හෝ වසන්න, නැතහොත් සියල්ල එකවර දිගහරින්න හෝ හකුළන්න.</li>
    <li>Attributes child elements අසල <code>@name</code> keys ලෙස බලන්න.</li>
    <li>Tags, attributes සහ text සොයන්න. ගැලපීම් උද්දීපනය වී පෙන්වයි.</li>
    <li>නෝඩයක් ක්ලික් කර එහි මාර්ගය පිටපත් කරන්න, උදා: <code>$.catalog.book[0].title</code>.</li>
    <li>XML, පිළිවෙළට indent කර, පිටපත් කරන්න හෝ බාගන්න. දෝෂ නම් පේළිය සහ තීරුව පෙන්වයි.</li>
</ul>

<h2>XML බලන ආකාරය</h2>
<ol>
    <li>Input කොටුවට XML ඇලවන්න, හෝ Open file ක්ලික් කරන්න.</li>
    <li>දකුණු පසේ ගස පිරික්සා ඔබට අවශ්‍ය නෝඩ විවෘත කරන්න.</li>
    <li>tag හෝ value සොයන්න, නැතහොත් පේළියක් ක්ලික් කර එහි මාර්ගය බලන්න.</li>
    <li>ආකෘතිගත XML පිටපත් කරන්න හෝ බාගන්න.</li>
</ol>

<h2>උදාහරණය</h2>
<x-tool-example :tool="$tool" />
