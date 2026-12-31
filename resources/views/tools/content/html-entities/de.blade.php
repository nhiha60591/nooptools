{{-- html-entities page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Code und Sonderzeichen sicher in HTML anzeigen</h2>
<p>Mit diesem Tool binden Sie ein Codebeispiel in einen Blogbeitrag ein oder bereinigen Text voller Codes wie <code>&amp;amp;</code> und <code>&amp;#39;</code>.</p>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

<h2>Häufige Entities</h2>
<table>
    <thead>
        <tr><th>Zeichen</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Geschütztes Leerzeichen</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Müssen Akzente und Umlaute kodiert werden?</h2>
<p>Auf einer normalen Seite nicht. Wird sie als UTF-8 gespeichert, werden Buchstaben wie é oder ä unverändert korrekt angezeigt. Kodieren Sie sie nur für alte Systeme oder E-Mails, in denen sie fehlerhaft dargestellt werden.</p>
