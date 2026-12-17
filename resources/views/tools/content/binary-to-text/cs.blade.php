{{-- binary-to-text page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převod binárních a ASCII kódů na text</h2>
<p>Počítače ukládají text jako čísla. Tento nástroj tato čísla převede zpět na čitelný text, nebo text převede na binární, hexadecimální, osmičkové či desítkové kódy pro hádanky, výuku a ladění.</p>

<h2>Co s tímto převodníkem můžete dělat?</h2>
<ul>
    <li>Dekódovat binární kód, například <code>01001000 01101001</code>, na text.</li>
    <li>Převést ASCII kódy, jako je <code>72 101 108 108 111</code>, na slova.</li>
    <li>Zakódovat text jako binární, hexadecimální, osmičkový nebo desítkový kód.</li>
    <li>Vložit bajty oddělené mezerami, čárkami, nebo bez oddělovače.</li>
    <li>Používat libovolný jazyk i emotikony: bajty se čtou jako UTF-8.</li>
</ul>

<h2>Jak převést binární kód na text</h2>
<ol>
    <li>Vložte kódy do vstupního pole.</li>
    <li>Zvolte formát: Binární, Hex, Desítkový nebo Osmičkový.</li>
    <li>Tlačítkem Prohodit převedete text zpět na kódy.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
