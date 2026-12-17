{{-- javascript-validator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kontrola syntaxe JavaScriptu</h2>
<p>Chybějící závorka nebo čárka dokáže rozbít celou stránku. Vložte skript, úryvek z ticketu nebo konfigurační soubor napsaný v JavaScriptu a uvidíte přesné místo, kde se syntaxe pokazila.</p>

<h2>Co s ním můžete dělat?</h2>
<ul>
    <li>Kontrolovat moderní JavaScript, včetně tříd, async/await, volitelného řetězení a modulů.</li>
    <li>Automaticky rozpoznávat moduly (import/export), nebo si sami vybrat Modul či Skript.</li>
    <li>Zobrazit řádek, sloupec a ukazatel na chybu.</li>
    <li>Být v bezpečí: kód se pouze analyzuje, nikdy se nespouští.</li>
</ul>

<h2>Jak na to</h2>
<ol>
    <li>Vložte JavaScript do panelu Vstup, nebo otevřete soubor <code>.js</code>.</li>
    <li>Nechte Typ zdroje na Automaticky, nebo vyberte Modul či Skript.</li>
    <li>Opravte nahlášený řádek a zkontrolujte znovu.</li>
</ol>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
