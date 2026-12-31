{{-- regex-tester page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Teste um padrão antes de usá-lo</h2>
<p>Digite uma expressão regular e um texto para ver de imediato o que ela encontra. Cada correspondência é destacada e listada com sua posição e seus grupos.</p>

<h2>Como usar</h2>
<ol>
    <li>Digite o padrão sem barras e ative as flags de que precisar.</li>
    <li>Cole o texto a ser pesquisado.</li>
    <li>Se quiser, preencha <strong>Substituir por</strong> para visualizar o texto após a substituição.</li>
</ol>

<h2>Referência rápida</h2>
<table>
    <thead>
        <tr><th>Padrão</th><th>Corresponde a</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Um dígito</td></tr>
        <tr><td><code>\w</code></td><td>Uma letra de a a z, um dígito ou um sublinhado</td></tr>
        <tr><td><code>\s</code></td><td>Um espaço, tabulação ou quebra de linha</td></tr>
        <tr><td><code>.</code></td><td>Qualquer caractere, exceto quebra de linha</td></tr>
        <tr><td><code>a*</code></td><td>Zero ou mais vezes</td></tr>
        <tr><td><code>a+</code></td><td>Uma ou mais vezes</td></tr>
        <tr><td><code>a?</code></td><td>Zero ou uma vez</td></tr>
        <tr><td><code>[abc]</code></td><td>Um destes caracteres</td></tr>
        <tr><td><code>(abc)</code></td><td>Um grupo que você pode reutilizar como <code>$1</code></td></tr>
        <tr><td><code>^</code> e <code>$</code></td><td>O início e o fim do texto, ou de cada linha com a flag m</td></tr>
    </tbody>
</table>
