{{-- json-viewer page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Explore JSON em árvore</h2>
<p>Respostas longas de APIs e arquivos de configuração são difíceis de ler como texto puro. Cole-os aqui e navegue pelos dados em forma de árvore: abra só as partes que interessam, pesquise uma chave ou um valor e copie o caminho exato de qualquer campo.</p>

<h2>O que dá para fazer com este visualizador de JSON?</h2>
<ul>
    <li>Abrir e fechar objetos e arrays, ou expandir e recolher tudo de uma vez.</li>
    <li>Ver quantos itens cada objeto e array contém, como <code>{4}</code> ou <code>[3]</code>.</li>
    <li>Pesquisar chaves e valores. Os resultados ficam destacados e a árvore se abre para mostrá-los.</li>
    <li>Clicar em uma linha para obter o caminho dela, como <code>$.employees.employee[0].firstName</code>, pronto para usar no código.</li>
    <li>Abrir links em valores de string com um clique.</li>
    <li>Copiar ou baixar o JSON formatado, com as chaves ordenadas se preferir.</li>
</ul>

<h2>Como visualizar JSON</h2>
<ol>
    <li>Cole seu JSON no painel Entrada ou clique em Abrir arquivo.</li>
    <li>Navegue pela árvore à direita. Clique nas setas para abrir ou fechar um nó.</li>
    <li>Digite na caixa de pesquisa para encontrar uma chave ou um valor.</li>
    <li>Clique em uma linha e use Copiar caminho para copiar a localização dela no documento.</li>
</ol>

<h2>Como ler a árvore</h2>
<table>
    <thead><tr><th>Exibido como</th><th>Significado</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Um objeto com 3 chaves.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Um array com 2 itens. Os itens são numerados a partir de 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Uma string.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Um número, um booleano e um valor vazio.</td></tr>
    </tbody>
</table>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
