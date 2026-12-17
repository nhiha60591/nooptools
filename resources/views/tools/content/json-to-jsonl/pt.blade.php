{{-- json-to-jsonl page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converta entre JSON e JSON Lines</h2>
<p>Muitas ferramentas, do BigQuery e Elasticsearch ao fine-tuning da OpenAI, exigem um registro JSON por linha. Transforme um array JSON em JSONL ou converta JSONL de volta em um array legível.</p>

<h2>O que você pode fazer com ele?</h2>
<ul>
    <li>Converter um array JSON em JSONL, com um objeto compacto por linha.</li>
    <li>Converter JSONL de volta em um array JSON formatado.</li>
    <li>Encontrar a linha exata com JSON inválido em um arquivo JSONL.</li>
    <li>Baixar o resultado como <code>.jsonl</code> ou <code>.json</code>.</li>
</ul>

<h2>Como usar</h2>
<ol>
    <li>Cole um array JSON ou JSONL no painel de entrada.</li>
    <li>Escolha a direção da conversão ou clique em Inverter.</li>
    <li>Copie ou baixe o resultado.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
