{{-- toml-to-json page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML konvertálása JSON-né</h2>
<p>Olvasson be TOML konfigurációt olyan kódból, amely csak JSON-t ért, vagy vizsgáljon meg egy Cargo.toml vagy pyproject.toml fájlt egyszerű adatként. Illessze be a TOML-t, és formázott JSON-t kap.</p>

<h2>Mire használhatja?</h2>
<ul>
    <li>Táblázatok, egymásba ágyazott táblázatok és táblázattömbök konvertálása.</li>
    <li>A TOML dátumainak és időpontjainak átalakítása ISO 8601 szöveges formátumra.</li>
    <li>Hibák megjelenítése a sorral és az oszloppal együtt.</li>
    <li>2 szóköz, 4 szóköz vagy tabulátor választása a JSON behúzásához.</li>
</ul>

<h2>Használat</h2>
<ol>
    <li>Illessze be a TOML-t a Bemenet panelbe, vagy nyisson meg egy <code>.toml</code> fájlt.</li>
    <li>Válassza ki a behúzást.</li>
    <li>Másolja ki a JSON-t, vagy töltse le.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
