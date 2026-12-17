{{-- timestamp-converter page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converta timestamps Unix e datas</h2>
<p>Um timestamp Unix conta os segundos desde 1º de janeiro de 1970, às 00:00 UTC. Logs, bancos de dados e APIs usam esse formato porque ele é curto e não tem fuso horário. Esta ferramenta transforma um timestamp em uma data legível e uma data de volta em timestamp.</p>

<h2>O que você pode fazer com este conversor?</h2>
<ul>
    <li>Cole segundos Unix, milissegundos Unix ou uma data como <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Veja o horário em segundos, milissegundos, ISO 8601, UTC e no seu fuso horário, tudo de uma vez.</li>
    <li>Veja há quanto tempo o momento ocorreu ou quanto falta para ele.</li>
</ul>

<h2>Como converter um timestamp</h2>
<ol>
    <li>Cole um timestamp ou uma data no painel de entrada. Clique em Exemplo para testar um.</li>
    <li>Confira todos os formatos no painel de saída e copie o que precisar.</li>
</ol>

<h2>Formatos de timestamp</h2>
<table>
    <thead><tr><th>Formato</th><th>Exemplo</th><th>Usado por</th></tr></thead>
    <tbody>
        <tr><td>Segundos Unix (10 dígitos)</td><td><code>1767225600</code></td><td>A maioria dos bancos de dados, PHP, Python, JWT</td></tr>
        <tr><td>Unix em milissegundos (13 dígitos)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>APIs JSON</td></tr>
    </tbody>
</table>
