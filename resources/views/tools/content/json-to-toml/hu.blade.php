{{-- json-to-toml page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON átalakítása TOML formátumba</h2>
<p>Konfigurációs fájlra van szüksége TOML formátumban, de az adatai JSON-ban vannak? Illessze be ide. A beágyazott objektumokból TOML-táblázatok lesznek, az objektumokból álló listákból pedig táblázattömbök.</p>

<h2>Mire használhatja?</h2>
<ul>
    <li>A beágyazott objektumokat <code>[táblázatokká]</code> alakíthatja.</li>
    <li>Az objektumokból álló listákat <code>[[táblázattömbökké]]</code> alakíthatja.</li>
    <li>A null értékeket kihagyja, mert a TOML nem támogatja őket.</li>
    <li>Az eredményt <code>.toml</code> fájlként töltheti le.</li>
</ul>

<h2>Használat</h2>
<ol>
    <li>Illesszen be egy JSON objektumot a Bemenet panelbe.</li>
    <li>Ellenőrizze a TOML kimenetet.</li>
    <li>Másolja ki, vagy töltse le.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
