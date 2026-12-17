{{-- data-converter page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converter entre JSON, YAML, XML e CSV</h2>
<p>Passe dados de um formato para outro sem escrever nenhum script. Transforme uma resposta de API em JSON em YAML para um arquivo de configuração, uma exportação CSV em JSON para o seu app ou um feed XML em JSON fácil de manipular.</p>

<h2>O que você pode fazer com este conversor?</h2>
<ul>
    <li>Converter em qualquer direção entre JSON, YAML, XML e CSV.</li>
    <li>Clicar em Inverter para transformar a saída em entrada e inverter a direção.</li>
    <li>Receber números e valores true/false de CSV e XML como números e booleanos de verdade em JSON e YAML.</li>
    <li>Ver um erro claro, com o número da linha, quando um arquivo CSV está malformado.</li>
    <li>Baixar o resultado com a extensão correta.</li>
</ul>

<h2>Como converter dados</h2>
<ol>
    <li>Cole seus dados no painel Entrada ou clique em Abrir arquivo.</li>
    <li>Escolha os formatos De e Para.</li>
    <li>Copie o resultado ou baixe-o.</li>
</ol>

<h2>Qual formato devo usar?</h2>
<table>
    <thead><tr><th>Formato</th><th>Ideal para</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>APIs e aplicações web</td></tr>
        <tr><td>YAML</td><td>Arquivos de configuração editados por pessoas, como Docker Compose, Kubernetes e pipelines de CI</td></tr>
        <tr><td>XML</td><td>APIs mais antigas, feeds e documentos com atributos</td></tr>
        <tr><td>CSV</td><td>Tabelas para planilhas como Excel e Google Sheets</td></tr>
    </tbody>
</table>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
