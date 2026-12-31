{{-- html-entities page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML තුළ කේත සහ සංකේත ආරක්ෂිතව පෙන්වන්න</h2>
<p>බ්ලොග් සටහනක කේත උදාහරණයක් ඇතුළත් කිරීමට, නැතහොත් <code>&amp;amp;</code> සහ <code>&amp;#39;</code> වැනි කේත පිරුණු පෙළක් පිරිසිදු කිරීමට මෙම මෙවලම භාවිත කරන්න.</p>

<h2>උදාහරණය</h2>
<x-tool-example :tool="$tool" />

<h2>බහුලව භාවිත වන entities</h2>
<table>
    <thead>
        <tr><th>අක්ෂරය</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>බිඳිය නොහැකි හිස්තැන (Non-breaking space)</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>accents සංකේතනය කළ යුතුද?</h2>
<p>සාමාන්‍ය පිටුවක නම් අවශ්‍ය නැත. එය UTF-8 ලෙස සුරකින ලද්දේ නම්, é වැනි අකුරු ඒ ආකාරයෙන්ම නිවැරදිව පෙන්වයි. ඒවා නිවැරදිව පෙන්වීමට අපොහොසත් වන පැරණි පද්ධති හෝ විද්‍යුත් තැපැල් සඳහා පමණක් සංකේතනය කරන්න.</p>
