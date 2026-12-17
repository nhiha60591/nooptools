{{-- uuid-generator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gere UUIDs e ULIDs</h2>
<p>Crie IDs únicos para linhas de banco de dados, recursos de API, arquivos e dados de teste. Gere até 500 de uma vez e copie-os como uma lista, um por linha.</p>

<h2>O que você pode fazer com este gerador?</h2>
<ul>
    <li>Gerar valores UUID v4 aleatórios, UUID v7 ordenados por tempo ou ULID.</li>
    <li>Criar de 1 a 500 IDs de uma vez, em letras minúsculas ou maiúsculas.</li>
    <li>Obter IDs a partir do gerador seguro de números aleatórios do seu navegador.</li>
</ul>

<h2>Como gerar UUIDs</h2>
<ol>
    <li>Escolha o tipo e a quantidade de que você precisa.</li>
    <li>Clique em Gerar para obter um novo lote.</li>
    <li>Copie a lista ou baixe-a como arquivo de texto.</li>
</ol>

<h2>UUID v4, UUID v7 ou ULID?</h2>
<table>
    <thead><tr><th>Tipo</th><th>Exemplo</th><th>Ideal para</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Uso geral, quando a ordem não importa</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Chaves primárias de banco de dados: os IDs novos ficam depois dos mais antigos na ordenação, o que mantém os índices rápidos</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>IDs curtos e ordenáveis, fáceis de ler e de usar em URLs</td></tr>
    </tbody>
</table>
