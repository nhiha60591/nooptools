{{-- toml-validator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML fájlok validálása</h2>
<p>A TOML a Cargo, a pyproject.toml, a Hugo és sok más eszköz mögötti konfigurációs formátum. Egyetlen hiányzó idézőjel vagy egy duplikált kulcs is megakaszthatja a buildet. Illessze be ide a fájlt, és gyorsan megtalálhatja a hibát.</p>

<h2>Mire használhatja?</h2>
<ul>
    <li>A szintaxis ellenőrzése a TOML 1.0 szerint.</li>
    <li>Az első hiba pontos sorának és oszlopának megjelenítése.</li>
    <li>Duplikált kulcsok, hibás dátumok, valamint le nem zárt sztringek vagy tömbök felismerése.</li>
    <li>Érvényes fájl esetén a táblák és kulcsok számának megjelenítése.</li>
</ul>

<h2>Használat</h2>
<ol>
    <li>Illessze be a TOML-t a Bemenet panelbe, vagy nyisson meg egy <code>.toml</code> fájlt.</li>
    <li>Olvassa el az eredményt: érvényes, vagy a hiba a sorával és oszlopával.</li>
    <li>Javítsa a sort, majd ellenőrizze újra.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
