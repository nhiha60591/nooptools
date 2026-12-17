{{-- url-encoder page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>URL kódolás és dekódolás</h2>
<p>Az URL-ek csak korlátozott karakterkészletet tartalmazhatnak. A szóközöket, ékezetes betűket és az olyan jeleket, mint a <code>&amp;</code> vagy a <code>=</code>, százalékos kódolással kell megadni, például a szóköz <code>%20</code> lesz. Használd ezt az eszközt lekérdezési sztringekben szereplő értékek kódolásához, vagy kódolt URL dekódolásához, hogy olvasható legyen.</p>

<h2>Mire használhatod ezt az eszközt?</h2>
<ul>
    <li>Egyetlen érték (URL-összetevő) vagy egy teljes URL kódolása.</li>
    <li>Százalékos kódolású szöveg dekódolása, beleértve az űrlapadatokban szóközként használt <code>+</code> jelet is.</li>
    <li>Lista kódolása vagy dekódolása: minden sort külön dolgoz fel.</li>
    <li>Kattints a Csere gombra, hogy visszafordítsd az éppen elvégzett műveletet.</li>
</ul>

<h2>Hogyan kódolhatsz vagy dekódolhatsz URL-t?</h2>
<ol>
    <li>Illeszd be a szöveget vagy az URL-t a Bemenet panelbe.</li>
    <li>Válaszd a Kódolás vagy a Dekódolás lehetőséget, majd az URL-összetevő vagy a Teljes URL lehetőséget.</li>
    <li>Másold ki az eredményt.</li>
</ol>

<h2>URL-összetevő vagy teljes URL?</h2>
<p>Válaszd az <strong>URL-összetevő</strong> lehetőséget egy URL-be illesztendő értékhez, például keresőkifejezéshez: ez minden speciális karaktert kódol, beleértve a <code>/</code>, a <code>?</code> és az <code>&amp;</code> jeleket is. A <strong>Teljes URL</strong> lehetőséget egy teljes címhez válaszd: ez megtartja azokat a karaktereket, amelyek az URL szerkezetét adják, így a link továbbra is működik.</p>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
