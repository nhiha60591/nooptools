{{-- html-to-markdown page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converter HTML para Markdown</h2>
<p>Este conversor transforma HTML em Markdown legível. Cole uma página da web, um template de e-mail ou uma exportação de CMS e obtenha um Markdown pronto para usar em um README, em um gerador de sites estáticos como Hugo ou Jekyll, em uma wiki ou em um site de documentação.</p>

<h2>O que você pode fazer com este conversor?</h2>
<ul>
    <li>Converter títulos, parágrafos, negrito, itálico, links, imagens, citações e blocos de código.</li>
    <li>Manter listas com marcadores e numeradas aninhadas, com a indentação correta.</li>
    <li>Escolher entre CommonMark e GitHub Flavored Markdown (GFM). O GFM adiciona tabelas, texto tachado e listas de tarefas.</li>
    <li>Abrir um arquivo .html do seu computador e depois copiar o resultado ou baixá-lo como arquivo .md.</li>
    <li>Usar no Windows, macOS, Linux, Android e iOS em qualquer navegador moderno.</li>
</ul>

<h2>Como converter HTML para Markdown</h2>
<ol>
    <li>Cole seu HTML no painel Entrada ou clique em Abrir arquivo para carregar um arquivo .html.</li>
    <li>Escolha uma variante de Markdown: GitHub Flavored para tabelas e listas de tarefas, CommonMark para o padrão estrito.</li>
    <li>O Markdown aparece no painel Saída enquanto você digita.</li>
    <li>Clique em Copiar para copiá-lo ou em Baixar para salvá-lo como arquivo .md.</li>
</ol>

<h2>Como funciona?</h2>
<p>Seu HTML é analisado pelo próprio parser de HTML do navegador, o mesmo que exibe as páginas da web, então até um código bagunçado ou incompleto é lido do jeito que um navegador o leria. Scripts, estilos e formulários são ignorados, e nada é executado nem baixado.</p>
<p>A conversão acontece inteiramente no seu dispositivo. Seu HTML nunca é enviado para os nossos servidores.</p>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
