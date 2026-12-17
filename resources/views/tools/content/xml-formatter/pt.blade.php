{{-- xml-formatter page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formate e valide XML</h2>
<p>Transforme uma única linha de XML em uma árvore bem indentada. Use para respostas de API, mensagens SOAP, sitemaps, feeds RSS, layouts Android ou arquivos Maven.</p>

<h2>O que você pode fazer com este formatador de XML?</h2>
<ul>
    <li>Indentar elementos aninhados com 2 espaços, 4 espaços ou tabulações.</li>
    <li>Manter elementos curtos, como <code>&lt;name&gt;Ada&lt;/name&gt;</code>, em uma só linha.</li>
    <li>Preservar comentários, seções CDATA e a declaração XML.</li>
    <li>Verificar se o XML está bem formado. Os erros mostram a linha e a coluna.</li>
    <li>Baixar o resultado como arquivo <code>.xml</code>.</li>
</ul>

<h2>Como formatar XML</h2>
<ol>
    <li>Cole seu XML no painel Entrada ou clique em Abrir arquivo.</li>
    <li>Escolha a indentação.</li>
    <li>Copie o XML formatado ou baixe-o.</li>
</ol>

<h2>XML bem formado em resumo</h2>
<p>Um XML bem formado tem exatamente um elemento raiz, fecha todas as tags, aninha as tags sem sobreposição e coloca os valores dos atributos entre aspas. Os caracteres <code>&lt;</code> e <code>&amp;</code> devem ser escritos como <code>&amp;lt;</code> e <code>&amp;amp;</code> dentro do texto.</p>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
