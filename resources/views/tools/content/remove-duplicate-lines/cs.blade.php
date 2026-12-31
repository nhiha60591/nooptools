{{-- remove-duplicate-lines page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Vyčistěte jakýkoli seznam během pár sekund</h2>
<p>Vložte e-maily, klíčová slova, jména nebo řádky logu a každý z nich zůstane jen jednou. Pořadí se nezmění.</p>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />

<h2>Které možnosti použít?</h2>
<ul>
    <li><strong>Ignorovat velikost písmen</strong> považuje Anna a ANNA za stejný řádek.</li>
    <li><strong>Oříznout řádky</strong> odstraní mezery na začátku a na konci, které v zkopírovaných seznamech často skrývají duplicity.</li>
    <li><strong>Odstranit prázdné řádky</strong> smaže i prázdné řádky. Jinak se ponechají.</li>
</ul>
