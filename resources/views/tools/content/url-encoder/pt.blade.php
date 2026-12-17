{{-- url-encoder page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Codificar e decodificar URLs</h2>
<p>URLs só podem conter um conjunto limitado de caracteres. Espaços, acentos e símbolos como <code>&amp;</code> ou <code>=</code> precisam passar por codificação percentual; por exemplo, um espaço vira <code>%20</code>. Use esta ferramenta para codificar valores de query strings ou decodificar uma URL codificada para conseguir lê-la.</p>

<h2>O que você pode fazer com esta ferramenta?</h2>
<ul>
    <li>Codificar um único valor (componente de URL) ou uma URL completa.</li>
    <li>Decodificar texto com codificação percentual, incluindo o <code>+</code> usado para espaços em dados de formulário.</li>
    <li>Codificar ou decodificar uma lista: cada linha é processada separadamente.</li>
    <li>Clicar em Inverter para desfazer o que você acabou de fazer.</li>
</ul>

<h2>Como codificar ou decodificar uma URL</h2>
<ol>
    <li>Cole seu texto ou URL no painel Entrada.</li>
    <li>Escolha Codificar ou Decodificar, e Componente de URL ou URL completa.</li>
    <li>Copie o resultado.</li>
</ol>

<h2>Componente de URL ou URL completa?</h2>
<p>Escolha <strong>Componente de URL</strong> para um valor que vai dentro de uma URL, como um termo de busca: ele codifica todos os caracteres especiais, incluindo <code>/</code>, <code>?</code> e <code>&amp;</code>. Escolha <strong>URL completa</strong> para um endereço inteiro: ele mantém os caracteres que dão estrutura à URL, para que o link continue funcionando.</p>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
