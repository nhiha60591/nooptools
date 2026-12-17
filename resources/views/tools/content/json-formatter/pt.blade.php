{{-- json-formatter page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatar, validar e minificar JSON</h2>
<p>Cole o JSON de uma resposta de API, de uma linha de log ou de um arquivo de configuração e receba-o de volta indentado e fácil de ler. O formatador também verifica se o JSON é válido e mostra onde está o erro.</p>

<h2>O que você pode fazer com este formatador de JSON?</h2>
<ul>
    <li>Formatar JSON com 2 espaços, 4 espaços ou tabulações.</li>
    <li>Minificar JSON em uma única linha para economizar espaço em requisições e no armazenamento.</li>
    <li>Ordenar as chaves dos objetos em ordem alfabética, o que facilita comparar dois documentos.</li>
    <li>Encontrar erros de sintaxe rapidamente: a mensagem mostra a linha e a coluna do problema.</li>
    <li>Abrir um arquivo <code>.json</code> do seu computador e baixar o resultado.</li>
</ul>

<h2>Como formatar JSON</h2>
<ol>
    <li>Cole seu JSON no painel Entrada ou clique em Abrir arquivo.</li>
    <li>Escolha Formatar ou Minificar e a indentação desejada.</li>
    <li>Ative Ordenar chaves se quiser as chaves em ordem alfabética.</li>
    <li>Copie o resultado ou baixe-o como arquivo <code>.json</code>.</li>
</ol>

<h2>Erros comuns de JSON</h2>
<table>
    <thead><tr><th>Erro</th><th>Solução</th></tr></thead>
    <tbody>
        <tr><td>Vírgula sobrando no final: <code>[1, 2,]</code></td><td>Remova a vírgula depois do último item.</td></tr>
        <tr><td>Aspas simples: <code>{'a': 1}</code></td><td>Use aspas duplas em chaves e strings.</td></tr>
        <tr><td>Chaves sem aspas: <code>{a: 1}</code></td><td>Coloque todas as chaves entre aspas duplas.</td></tr>
        <tr><td>Comentários: <code>// note</code></td><td>Remova-os. O JSON não permite comentários.</td></tr>
    </tbody>
</table>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
