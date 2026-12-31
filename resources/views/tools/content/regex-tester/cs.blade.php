{{-- regex-tester page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Vyzkoušejte vzor dřív, než ho použijete</h2>
<p>Zadejte regulární výraz a text a okamžitě uvidíte, co se shoduje. Každá shoda je zvýrazněná a uvedená se svou pozicí a skupinami.</p>

<h2>Jak to použít</h2>
<ol>
    <li>Zadejte vzor bez lomítek a zapněte příznaky, které potřebujete.</li>
    <li>Vložte text, který chcete prohledat.</li>
    <li>Volitelně vyplňte pole <strong>Nahradit za</strong>, abyste viděli text po nahrazení.</li>
</ol>

<h2>Rychlý přehled</h2>
<table>
    <thead>
        <tr><th>Vzor</th><th>Shoduje se s</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Číslicí</td></tr>
        <tr><td><code>\w</code></td><td>Písmenem od a do z, číslicí nebo podtržítkem</td></tr>
        <tr><td><code>\s</code></td><td>Mezerou, tabulátorem nebo koncem řádku</td></tr>
        <tr><td><code>.</code></td><td>Libovolným znakem kromě konce řádku</td></tr>
        <tr><td><code>a*</code></td><td>Nula nebo více opakování</td></tr>
        <tr><td><code>a+</code></td><td>Jedno nebo více opakování</td></tr>
        <tr><td><code>a?</code></td><td>Nula nebo jedno opakování</td></tr>
        <tr><td><code>[abc]</code></td><td>Jedním z těchto znaků</td></tr>
        <tr><td><code>(abc)</code></td><td>Skupinou, kterou můžete znovu použít jako <code>$1</code></td></tr>
        <tr><td><code>^</code> a <code>$</code></td><td>Začátkem a koncem textu, nebo každého řádku s příznakem m</td></tr>
    </tbody>
</table>
