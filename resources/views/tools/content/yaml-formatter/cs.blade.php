{{-- yaml-formatter page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Přehledné YAML, kterému můžete věřit</h2>
<p>YAML stojí na odsazení, takže jedna špatná mezera může rozbít celý konfigurační soubor. Tento nástroj soubor zkontroluje a zapíše ho zpět s jednotným odsazením, aniž by změnil jedinou hodnotu.</p>

<h2>Jak naformátovat YAML</h2>
<ol>
    <li>Vložte svůj YAML nebo otevřete soubor.</li>
    <li>Zvolte 2 nebo 4 mezery.</li>
    <li>Pokud chcete klíče seřadit abecedně, zapněte volbu <strong>Řadit klíče</strong>.</li>
    <li>Výsledek zkopírujte nebo stáhněte. Pokud soubor obsahuje chybu, uvidíte její řádek a sloupec.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />

<h2>Časté chyby v YAML</h2>
<ul>
    <li>Použití tabulátorů místo mezer</li>
    <li>Vynechání mezery za dvojtečkou, například <code>name:Demo</code></li>
    <li>Zápis verze, například <code>1.10</code>, bez uvozovek, který mnoho programů přečte jako číslo 1,1</li>
</ul>
