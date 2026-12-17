{{-- toml-validator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Valide arquivos de configuração TOML</h2>
<p>TOML é o formato de configuração usado pelo Cargo, pelo pyproject.toml, pelo Hugo e por muitas outras ferramentas. Uma aspa faltando ou uma chave duplicada pode interromper um build. Cole seu arquivo aqui para encontrar o problema rapidamente.</p>

<h2>O que você pode fazer com ele?</h2>
<ul>
    <li>Verificar a sintaxe com base no TOML 1.0.</li>
    <li>Ver a linha e a coluna exatas do primeiro erro.</li>
    <li>Detectar chaves duplicadas, datas inválidas e strings ou arrays não fechados.</li>
    <li>Obter a contagem de tabelas e chaves quando o arquivo é válido.</li>
</ul>

<h2>Como usar</h2>
<ol>
    <li>Cole o TOML no painel de entrada ou abra um arquivo <code>.toml</code>.</li>
    <li>Leia o resultado: válido ou o erro com a linha e a coluna.</li>
    <li>Corrija a linha e verifique novamente.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
