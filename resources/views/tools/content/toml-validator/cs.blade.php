{{-- toml-validator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ověřte konfigurační soubory TOML</h2>
<p>TOML je formát konfigurace, na kterém stojí Cargo, pyproject.toml, Hugo a řada dalších nástrojů. Jediná chybějící uvozovka nebo duplicitní klíč dokáže zastavit sestavení. Vložte svůj soubor sem a problém rychle najdete.</p>

<h2>Co s ním můžete dělat?</h2>
<ul>
    <li>Zkontrolovat syntaxi podle TOML 1.0.</li>
    <li>Zjistit přesný řádek a sloupec první chyby.</li>
    <li>Odhalit duplicitní klíče, chybná data a neuzavřené řetězce nebo pole.</li>
    <li>Po ověření platného souboru získat počet tabulek a klíčů.</li>
</ul>

<h2>Jak na to</h2>
<ol>
    <li>Vložte TOML do panelu Vstup, nebo otevřete soubor <code>.toml</code>.</li>
    <li>Přečtěte si výsledek: buď je soubor platný, nebo se zobrazí chyba s řádkem a sloupcem.</li>
    <li>Opravte řádek a znovu zkontrolujte.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
