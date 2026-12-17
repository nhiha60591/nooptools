{{-- excel-to-html page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Transforme células de planilha em uma tabela HTML</h2>
<p>Copie um intervalo do Excel, do Google Sheets ou do Numbers e cole aqui. Você obtém uma tabela HTML limpa para inserir em uma página, um e-mail ou um CMS, com uma pré-visualização de como ela fica.</p>

<h2>O que você pode fazer com este conversor?</h2>
<ul>
    <li>Colar células direto de uma planilha (separadas por tabulação) ou usar CSV.</li>
    <li>Usar a primeira linha como cabeçalho com células <code>&lt;th&gt;</code>, ou desativar essa opção.</li>
    <li>Manter as quebras de linha dentro das células como <code>&lt;br&gt;</code>.</li>
    <li>Obter um resultado seguro: os caracteres especiais são escapados.</li>
</ul>

<h2>Como converter Excel para HTML</h2>
<ol>
    <li>Selecione as células na sua planilha e copie-as.</li>
    <li>Cole-as no painel Entrada.</li>
    <li>Escolha se a primeira linha é um cabeçalho.</li>
    <li>Copie o HTML ou baixe-o como arquivo.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
