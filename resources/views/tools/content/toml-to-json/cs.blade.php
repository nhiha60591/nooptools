{{-- toml-to-json page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převod TOML na JSON</h2>
<p>Načtěte konfiguraci TOML v kódu, který umí jen JSON, nebo si prohlédněte Cargo.toml či pyproject.toml jako prostá data. Vložte TOML a získáte naformátovaný JSON.</p>

<h2>Co s nástrojem můžete dělat?</h2>
<ul>
    <li>Převádět tabulky, vnořené tabulky a pole tabulek.</li>
    <li>Měnit data a časy v TOML na řetězce ve formátu ISO 8601.</li>
    <li>Zobrazit chyby včetně řádku a sloupce.</li>
    <li>Zvolit pro JSON odsazení 2 mezery, 4 mezery nebo tabulátory.</li>
</ul>

<h2>Jak nástroj použít</h2>
<ol>
    <li>Vložte TOML do panelu Vstup, nebo otevřete soubor <code>.toml</code>.</li>
    <li>Zvolte odsazení.</li>
    <li>Zkopírujte JSON, nebo jej stáhněte.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
