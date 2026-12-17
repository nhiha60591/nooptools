{{-- sql-formatter page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formate consultas SQL</h2>
<p>Cole uma consulta longa, em uma única linha, vinda do seu código, de um log de ORM ou de um relatório de consultas lentas e obtenha um SQL limpo, com uma cláusula por linha. SQL legível é mais fácil de revisar, depurar e colar em um pull request.</p>

<h2>O que você pode fazer com este formatador de SQL?</h2>
<ul>
    <li>Formatar para SQL padrão, MySQL, PostgreSQL, SQLite, SQL Server ou Oracle PL/SQL.</li>
    <li>Escrever as palavras-chave em MAIÚSCULAS ou minúsculas, ou mantê-las como foram digitadas.</li>
    <li>Indentar com 2 espaços, 4 espaços ou tabulações.</li>
    <li>Formatar várias instruções de uma só vez, separadas por ponto e vírgula.</li>
</ul>

<h2>Como formatar SQL</h2>
<ol>
    <li>Cole seu SQL no painel Entrada ou clique em Abrir arquivo para carregar um arquivo <code>.sql</code>.</li>
    <li>Escolha o dialeto usado pelo seu banco de dados, o formato das palavras-chave e a indentação.</li>
    <li>Copie o resultado ou baixe-o como um arquivo <code>.sql</code>.</li>
</ol>

<h2>Bom saber</h2>
<p>O formatador altera apenas os espaços em branco e a caixa das palavras-chave. Ele nunca executa sua consulta e não se conecta a nenhum banco de dados, por isso não consegue saber se as tabelas ou colunas existem.</p>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
