{{-- html-to-jsx page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML átalakítása JSX-re React-hez</h2>
<p>Ha sablonból, tervezőeszközből vagy egy régi oldalról másolt jelölést React-komponensbe illesztesz, rengeteg attribútumot kell kézzel javítanod. Illeszd be ide a HTML-t, és olyan JSX-et kapsz, amelyet azonnal beilleszthetsz egy komponensbe.</p>

<h2>Mire használhatod?</h2>
<ul>
    <li>Attribútumok átnevezése: <code>class</code> helyett <code>className</code>, <code>for</code> helyett <code>htmlFor</code>, <code>tabindex</code> helyett <code>tabIndex</code> és továbbiak.</li>
    <li>Soron belüli stílusok átalakítása style objektumokká.</li>
    <li>Az olyan önzáró elemek lezárása, mint az <code>&lt;img /&gt;</code> és az <code>&lt;input /&gt;</code>.</li>
    <li>Több gyökérelem becsomagolása fragmentbe, vagy teljes komponensbe.</li>
</ul>

<h2>Használat</h2>
<ol>
    <li>Illeszd be a HTML-t a Bemenet panelbe.</li>
    <li>Kapcsold be a Becsomagolás komponensbe opciót, ha kész komponensre van szükséged.</li>
    <li>Másold a JSX-et a projектedbe.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
