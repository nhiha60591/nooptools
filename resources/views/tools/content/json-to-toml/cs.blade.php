{{-- json-to-toml page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převod JSON na TOML</h2>
<p>Potřebujete konfigurační soubor v TOML, ale data máte v JSONu? Vložte je sem. Vnořené objekty se změní na tabulky TOML a seznamy objektů na pole tabulek.</p>

<h2>Co s ním můžete dělat?</h2>
<ul>
    <li>Změnit vnořené objekty na <code>[tabulky]</code>.</li>
    <li>Změnit seznamy objektů na <code>[[pole tabulek]]</code>.</li>
    <li>Přeskočit hodnoty null, které TOML nepodporuje.</li>
    <li>Stáhnout výsledek jako soubor <code>.toml</code>.</li>
</ul>

<h2>Jak na to</h2>
<ol>
    <li>Vložte objekt JSON do panelu Vstup.</li>
    <li>Zkontrolujte výstup v TOML.</li>
    <li>Zkopírujte jej nebo stáhněte.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
