{{-- xml-viewer page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Explore XML em árvore</h2>
<p>Arquivos XML grandes, como feeds, respostas SOAP e arquivos de configuração, são difíceis de ler como texto. Cole-os aqui para navegar pelos elementos em árvore, buscar qualquer tag, atributo ou valor e copiar o caminho de um nó.</p>

<h2>O que você pode fazer com este visualizador de XML?</h2>
<ul>
    <li>Abrir e fechar elementos, ou expandir e recolher tudo de uma vez.</li>
    <li>Ver os atributos como chaves <code>@name</code> ao lado dos elementos filhos.</li>
    <li>Buscar tags, atributos e texto. Os resultados são destacados e exibidos.</li>
    <li>Clicar em um nó para copiar o caminho dele, como <code>$.catalog.book[0].title</code>.</li>
    <li>Copiar ou baixar o XML com indentação organizada. Os erros mostram a linha e a coluna.</li>
</ul>

<h2>Como visualizar XML</h2>
<ol>
    <li>Cole o XML no painel Entrada ou clique em Abrir arquivo.</li>
    <li>Navegue pela árvore à direita e abra os nós de que precisar.</li>
    <li>Busque uma tag ou valor, ou clique em uma linha para ver o caminho dela.</li>
    <li>Copie ou baixe o XML formatado.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
