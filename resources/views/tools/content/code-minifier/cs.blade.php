{{-- code-minifier page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Menší soubory, rychlejší stránky</h2>
<p>Komentáře a odsazení lidem usnadňují čtení kódu, prohlížeče je ale nepotřebují. Když je odstraníte, soubory se zmenší a stahuje se méně dat.</p>

<h2>Jak zmenšit kód</h2>
<ol>
    <li>Vyberte HTML, CSS nebo JavaScript.</li>
    <li>Vložte svůj kód nebo otevřete soubor.</li>
    <li>Výsledek zkopírujte nebo stáhněte. Velikosti se zobrazují pod každým panelem.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />

<h2>Co zůstane zachováno</h2>
<ul>
    <li>Text uvnitř <code>&lt;pre&gt;</code> a <code>&lt;textarea&gt;</code>, kde jsou mezery viditelné</li>
    <li>Licenční komentáře, které začínají <code>/*!</code></li>
    <li>Styly a skripty uvnitř stránky HTML, které se také zmenší</li>
</ul>
