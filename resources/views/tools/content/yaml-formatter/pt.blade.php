{{-- yaml-formatter page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>YAML organizado e confiável</h2>
<p>O YAML depende da indentação, então um único espaço errado pode quebrar um arquivo de configuração. Esta ferramenta verifica o arquivo e o reescreve com indentação uniforme, sem alterar nenhum valor.</p>

<h2>Como formatar YAML</h2>
<ol>
    <li>Cole seu YAML ou abra um arquivo.</li>
    <li>Escolha 2 ou 4 espaços.</li>
    <li>Ative <strong>Ordenar chaves</strong> se quiser as chaves em ordem alfabética.</li>
    <li>Copie ou baixe o resultado. Se o arquivo tiver um erro, você verá a linha e a coluna dele.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />

<h2>Erros comuns em YAML</h2>
<ul>
    <li>Usar tabulações em vez de espaços</li>
    <li>Esquecer o espaço depois dos dois-pontos, como em <code>name:Demo</code></li>
    <li>Escrever uma versão como <code>1.10</code> sem aspas, que muitos programas leem como o número 1,1</li>
</ul>
