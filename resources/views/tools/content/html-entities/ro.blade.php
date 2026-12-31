{{-- html-entities page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Afișează în siguranță cod și simboluri în HTML</h2>
<p>Folosește acest instrument pentru a include un exemplu de cod într-o postare de blog sau pentru a curăța textul plin de coduri precum <code>&amp;amp;</code> și <code>&amp;#39;</code>.</p>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />

<h2>Entități frecvente</h2>
<table>
    <thead>
        <tr><th>Caracter</th><th>Entitate</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Spațiu neîntrerupt</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Trebuie să codific literele cu diacritice?</h2>
<p>Nu, pe o pagină obișnuită. Dacă este salvată ca UTF-8, litere precum é, ă sau ș se afișează corect așa cum sunt. Codifică-le doar pentru sisteme vechi sau e-mailuri care le afișează greșit.</p>
