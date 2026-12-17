{{-- xml-formatter page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML formázása és ellenőrzése</h2>
<p>Alakítsa az egysoros XML-t átlátható, behúzott fastruktúrává. Használja API-válaszokhoz, SOAP-üzenetekhez, oldaltérképekhez, RSS-hírcsatornákhoz, Android-elrendezésekhez vagy Maven-fájlokhoz.</p>

<h2>Mire használhatja ezt az XML formázót?</h2>
<ul>
    <li>A beágyazott elemek behúzása 2 szóközzel, 4 szóközzel vagy tabulátorral.</li>
    <li>A rövid elemek, például a <code>&lt;name&gt;Ada&lt;/name&gt;</code> egy sorban maradnak.</li>
    <li>A megjegyzések, a CDATA-szakaszok és az XML-deklaráció megmaradnak.</li>
    <li>Ellenőrzi, hogy az XML jól formált-e. A hibák a sort és az oszlopot is megjelölik.</li>
    <li>Az eredményt <code>.xml</code> fájlként töltheti le.</li>
</ul>

<h2>Hogyan formázhat XML-t?</h2>
<ol>
    <li>Illessze be az XML-t a Bemenet panelbe, vagy kattintson a Fájl megnyitása gombra.</li>
    <li>Válassza ki a behúzást.</li>
    <li>Másolja ki a formázott XML-t, vagy töltse le.</li>
</ol>

<h2>Röviden a jól formált XML-ről</h2>
<p>A jól formált XML pontosan egy gyökéreleműt tartalmaz, minden címkét lezár, a címkéket átfedés nélkül egymásba ágyazza, és az attribútumértékeket idézőjelbe teszi. A szövegben a <code>&lt;</code> és a <code>&amp;</code> karaktereket <code>&amp;lt;</code>, illetve <code>&amp;amp;</code> alakban kell írni.</p>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
