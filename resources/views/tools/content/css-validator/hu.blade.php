{{-- css-validator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ellenőrizze a CSS-ét hibák szempontjából</h2>
<p>A tulajdonságnév elgépelése vagy egy hibás érték miatt a böngésző csendben kihagyja az adott sort. Ez az ellenőrző minden problémát sorszámmal együtt listáz, így még éles környezetbe kerülés előtt javíthatja őket.</p>

<h2>Mit ellenőriz a CSS-ellenőrző?</h2>
<ul>
    <li>Ismeretlen tulajdonságokat, például <code>colr</code> helyett <code>color</code>.</li>
    <li>Érvénytelen értékeket, például <code>width: 10 px</code>, vagy túl sok értéket a <code>margin</code> tulajdonsághoz.</li>
    <li>Érvénytelen szelektorokat és szelektor nélküli szabályokat.</li>
    <li>Hiányzó vagy felesleges kapcsos zárójeleket, valamint ismeretlen at-szabályokat.</li>
    <li>Modern CSS-t: egyéni tulajdonságokat, egymásba ágyazást, <code>@layer</code>-t, <code>@container</code>-t és egyebeket.</li>
</ul>

<h2>Hogyan ellenőrizzen CSS-t?</h2>
<ol>
    <li>Illessze be a stíluslapját a Bemenet panelbe, vagy nyisson meg egy <code>.css</code> fájlt.</li>
    <li>Olvassa el a jelentést: minden probléma mellett ott van a sorszáma.</li>
    <li>Javítsa a sorokat a szerkesztőjében, majd illessze be újra a megerősítéshez.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
