{{-- regex-tester page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Testa ett mönster innan du använder det</h2>
<p>Skriv ett reguljärt uttryck och en text så ser du direkt vad uttrycket matchar. Varje träff markeras och listas med position och grupper.</p>

<h2>Så här använder du verktyget</h2>
<ol>
    <li>Skriv mönstret utan snedstreck och aktivera de flaggor du behöver.</li>
    <li>Klistra in texten som ska sökas igenom.</li>
    <li>Fyll i <strong>Ersätt med</strong> om du vill förhandsgranska texten efter ersättning.</li>
</ol>

<h2>Snabbreferens</h2>
<table>
    <thead>
        <tr><th>Mönster</th><th>Matchar</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>En siffra</td></tr>
        <tr><td><code>\w</code></td><td>En bokstav från a till z, en siffra eller ett understreck</td></tr>
        <tr><td><code>\s</code></td><td>Ett mellanslag, en tabb eller ett radbrott</td></tr>
        <tr><td><code>.</code></td><td>Valfritt tecken utom radbrott</td></tr>
        <tr><td><code>a*</code></td><td>Noll eller fler gånger</td></tr>
        <tr><td><code>a+</code></td><td>En eller fler gånger</td></tr>
        <tr><td><code>a?</code></td><td>Noll eller en gång</td></tr>
        <tr><td><code>[abc]</code></td><td>Ett av dessa tecken</td></tr>
        <tr><td><code>(abc)</code></td><td>En grupp som du kan återanvända som <code>$1</code></td></tr>
        <tr><td><code>^</code> och <code>$</code></td><td>Början och slutet av texten, eller av varje rad med flaggan m</td></tr>
    </tbody>
</table>
