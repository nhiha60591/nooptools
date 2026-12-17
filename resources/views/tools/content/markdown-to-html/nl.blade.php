{{-- markdown-to-html page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown omzetten naar HTML</h2>
<p>Schrijf in Markdown en krijg schone HTML die je kunt plakken in een CMS, een e-mailtemplate of een webpagina. Een live voorbeeld laat terwijl je typt zien hoe het resultaat eruitziet.</p>

<h2>Wat kun je met deze converter doen?</h2>
<ul>
    <li>GitHub-flavored Markdown omzetten: koppen, lijsten, links, afbeeldingen, tabellen, takenlijsten en codeblokken met backticks.</li>
    <li>Onder de editor een live voorbeeld zien van de gerenderde HTML.</li>
    <li>Een <code>.md</code>-bestand openen en het resultaat downloaden als <code>.html</code>-bestand.</li>
</ul>

<h2>Zo zet je Markdown om naar HTML</h2>
<ol>
    <li>Typ of plak Markdown in het invoerveld, of klik op Bestand openen.</li>
    <li>Controleer het resultaat in het voorbeeld.</li>
    <li>Kopieer de HTML of download deze.</li>
</ol>

<h2>Markdown-spiekbriefje</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Titel</code></td><td><code>&lt;h1&gt;Titel&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**vet**</code></td><td><code>&lt;strong&gt;vet&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*cursief*</code></td><td><code>&lt;em&gt;cursief&lt;/em&gt;</code></td></tr>
        <tr><td><code>[tekst](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;tekst&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Wil je de andere kant op? Gebruik dan de <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML naar Markdown-converter</a>.</p>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
