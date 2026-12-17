{{-- json-multiline-string page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Vložte víceřádkový text do JSON</h2>
<p>Šablony, SQL dotazy, těla e-mailů a prompty se často potřebují vložit do hodnoty JSON. JSON neumožňuje zalomení řádků uvnitř řetězců, proto je nutné je escapovat. Vložte text a získáte platný řetězec JSON.</p>

<h2>K čemu se dá použít?</h2>
<ul>
    <li>Escapování zalomení řádků, tabulátorů, uvozovek a zpětných lomítek.</li>
    <li>Volba, zda výsledek obalit do uvozovek.</li>
    <li>Převod řetězce JSON zpět na čitelný text.</li>
    <li>Jazyk i emoji zůstanou zachovány beze změny.</li>
</ul>

<h2>Jak na to</h2>
<ol>
    <li>Vložte text do panelu Vstup.</li>
    <li>Zvolte Kódovat nebo Dekódovat.</li>
    <li>Zkopírujte výsledek do svého JSONu.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
