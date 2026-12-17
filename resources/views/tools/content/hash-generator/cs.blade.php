{{-- hash-generator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Vygenerujte hashe MD5, SHA-1, SHA-256 a SHA-512</h2>
<p>Hashovací funkce převede libovolný text na otisk pevné délky. Stejný vstup vždy dá stejný hash a i změna jediného písmena vytvoří úplně jiný. Hashe slouží ke srovnávání souborů a řetězců, kontrole stažených souborů nebo vytváření klíčů pro cache.</p>

<h2>Co s tímto generátorem hashů můžete dělat?</h2>
<ul>
    <li>Získat najednou MD5, SHA-1, SHA-256, SHA-384 a SHA-512 vašeho textu.</li>
    <li>Hashovat text v libovolném jazyce i s emoji: text se nejprve zakóduje do UTF-8, stejně jako to dělá většina programovacích jazyků.</li>
    <li>Zobrazit hashe v malých nebo velkých písmenech v hexadecimálním zápisu.</li>
</ul>

<h2>Jak vygenerovat hash</h2>
<ol>
    <li>Vložte text do panelu Vstup, nebo klikněte na Otevřít soubor.</li>
    <li>Zkopírujte potřebný hash z panelu Výstup.</li>
</ol>

<h2>Který hash byste měli použít?</h2>
<p>Pro cokoli související s bezpečností používejte SHA-256 nebo silnější variantu. MD5 a SHA-1 jsou pro bezpečnostní účely prolomené, ale pro rychlé kontrolní součty stále vyhovují. Pro ukládání hesel nepoužívejte žádný z těchto hashů samostatně: použijte pomalou funkci pro hesla, například bcrypt nebo Argon2.</p>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
