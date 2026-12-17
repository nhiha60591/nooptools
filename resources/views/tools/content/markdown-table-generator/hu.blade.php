{{-- markdown-table-generator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown táblázatok készítése táblázatkezelőből</h2>
<p>A Markdown-táblázatok kézi írása lassú, és könnyű hibázni benne. Másolja ki a cellákat Excelből vagy Google Táblázatokból, illessze be ide, és olyan táblázatot kap, amely egyenesen sorakozik egyszerű szövegként, és a GitHubon is megfelelően jelenik meg.</p>

<h2>Mire használhatja?</h2>
<ul>
    <li>Táblázatkezelő cellákat vagy CSV-t illeszthet be.</li>
    <li>Oszlopokat tölthet ki szóközökkel, hogy a táblázat egyszerű szövegként is olvasható legyen.</li>
    <li>Az oszlopokat balra, középre vagy jobbra igazíthatja.</li>
    <li>A cellákon belüli <code>|</code> karaktereket escape-elheti.</li>
</ul>

<h2>Használat</h2>
<ol>
    <li>Másolja ki a cellákat a táblázatkezelőből, és illessze be a Bemenet panelbe.</li>
    <li>Válassza ki az igazítást, és hogy az első sor fejléc-e.</li>
    <li>Másolja a Markdownt a README-be, a hibajegybe vagy a jegyzetekbe.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
