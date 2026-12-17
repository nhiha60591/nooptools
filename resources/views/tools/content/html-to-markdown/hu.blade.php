{{-- html-to-markdown page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML konvertálása Markdownra</h2>
<p>Ez a konverter az HTML-t olvasható Markdownra alakítja. Illessz be egy weboldalt, egy e-mail-sablont vagy egy CMS-exportot, és olyan Markdownt kapsz, amelyet beillesztheted egy README-be, egy statikus oldalgenerátorba, például Hugóba vagy Jekyllbe, egy wikibe vagy egy dokumentációs oldalra.</p>

<h2>Mire használhatod ezt a konvertert?</h2>
<ul>
    <li>Címsorok, bekezdések, félkövér és dőlt szöveg, linkek, képek, idézetek és kódblokkok konvertálása.</li>
    <li>Egymásba ágyazott felsorolások és számozott listák megtartása, a helyes behúzással.</li>
    <li>Választhatsz CommonMark vagy GitHub Flavored Markdown (GFM) formátum között. A GFM táblázatokat, áthúzott szöveget és feladatlistákat is támogat.</li>
    <li>Nyiss meg egy .html fájlt a számítógépedről, majd másold ki az eredményt, vagy töltsd le .md fájlként.</li>
    <li>Használd Windows, macOS, Linux, Android és iOS rendszeren, bármely modern böngészőben.</li>
</ul>

<h2>Hogyan konvertálj HTML-t Markdownra?</h2>
<ol>
    <li>Illeszd be az HTML-t a Bemenet panelbe, vagy kattints a Fájl megnyitása gombra egy .html fájl betöltéséhez.</li>
    <li>Válassz Markdown változatot: a GitHub Flavored változat táblázatokhoz és feladatlistákhoz, a CommonMark a szigorú szabványhoz ajánlott.</li>
    <li>A Markdown gépelés közben megjelenik a Kimenet panelben.</li>
    <li>Kattints a Másolás gombra a másoláshoz, vagy a Letöltés gombra a .md fájlként történő mentéshez.</li>
</ol>

<h2>Hogyan működik?</h2>
<p>Az HTML-t a böngésződ saját HTML-elemzője dolgozza fel, ugyanaz, amelyik a weboldalakat megjeleníti, így a rendezetlen vagy hiányos jelölést is úgy értelmezi, ahogy a böngésző tenné. A szkripteket, stílusokat és űrlapokat a rendszer figyelmen kívül hagyja, és semmit sem futtat le vagy tölt le.</p>
<p>A konvertálás teljes egészében az eszközödön történik. Az HTML-edet soha nem töltjük fel a szervereinkre.</p>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
