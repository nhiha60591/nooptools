{{-- url-encoder page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kódování a dekódování URL adres</h2>
<p>URL adresy mohou obsahovat jen omezenou sadu znaků. Mezery, diakritika a symboly jako <code>&amp;</code> nebo <code>=</code> se musí zapsat procentuálním kódováním, například mezera se změní na <code>%20</code>. Tento nástroj použijte k zakódování hodnot pro řetězec dotazu nebo k dekódování zakódované URL adresy, abyste ji mohli přečíst.</p>

<h2>Co s tímto nástrojem můžete dělat?</h2>
<ul>
    <li>Zakódovat jednu hodnotu (komponentu URL) nebo celou URL adresu.</li>
    <li>Dekódovat text s procentuálním kódováním, včetně znaku <code>+</code> používaného pro mezery ve formulářových datech.</li>
    <li>Zakódovat nebo dekódovat seznam: každý řádek se zpracuje zvlášť.</li>
    <li>Kliknutím na Prohodit vrátíte zpět to, co jste právě udělali.</li>
</ul>

<h2>Jak zakódovat nebo dekódovat URL adresu</h2>
<ol>
    <li>Vložte text nebo URL adresu do panelu Vstup.</li>
    <li>Zvolte Kódovat nebo Dekódovat a poté Komponenta URL, nebo Celá URL.</li>
    <li>Zkopírujte výsledek.</li>
</ol>

<h2>Komponenta URL, nebo celá URL?</h2>
<p>Zvolte <strong>Komponenta URL</strong> pro hodnotu, kterou vkládáte do URL adresy, například vyhledávaný výraz: zakóduje se každý speciální znak, včetně <code>/</code>, <code>?</code> a <code>&amp;</code>. Zvolte <strong>Celá URL</strong> pro celou adresu: zachová znaky, které dávají URL adrese strukturu, takže odkaz zůstane funkční.</p>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
