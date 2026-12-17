{{-- markdown-to-html page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Převod Markdownu do HTML</h2>
<p>Napište text v Markdownu a získejte čisté HTML, které můžete vložit do CMS, šablony e-mailu nebo webové stránky. Živý náhled během psaní ukazuje, jak bude výsledek vypadat.</p>

<h2>Co s tímto převodníkem můžete dělat?</h2>
<ul>
    <li>Převádět Markdown s příchutí GitHub: nadpisy, seznamy, odkazy, obrázky, tabulky, seznamy úkolů a bloky kódu ohraničené ploty.</li>
    <li>Zobrazit živý náhled vykresleného HTML pod editorem.</li>
    <li>Otevřít soubor <code>.md</code> a výsledek stáhnout jako soubor <code>.html</code>.</li>
</ul>

<h2>Jak převést Markdown do HTML</h2>
<ol>
    <li>Napište nebo vložte Markdown do panelu Vstup, případně klikněte na Otevřít soubor.</li>
    <li>Zkontrolujte výsledek v náhledu.</li>
    <li>Zkopírujte HTML nebo ho stáhněte.</li>
</ol>

<h2>Přehled syntaxe Markdownu</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Potřebujete opačný směr? Použijte <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">převodník HTML na Markdown</a>.</p>

<h2>Příklad</h2>
<x-tool-example :tool="$tool" />
