{{-- case-converter page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converta texto entre padrões de nomenclatura</h2>
<p>Renomeie variáveis, colunas e chaves em segundos. Cole um nome por linha e converta todos para camelCase, snake_case, kebab-case ou outro padrão. O conversor separa as palavras corretamente mesmo em entradas mistas, como <code>getUserByID</code> ou <code>HTTP response</code>.</p>

<h2>O que você pode fazer com este conversor de maiúsculas e minúsculas?</h2>
<ul>
    <li>Converter para camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, minúsculas ou MAIÚSCULAS.</li>
    <li>Converter uma lista inteira de uma vez: cada linha é convertida separadamente.</li>
    <li>Usar qualquer idioma, inclusive letras acentuadas.</li>
</ul>

<h2>Como converter maiúsculas e minúsculas</h2>
<ol>
    <li>Cole seu texto no painel de entrada, um nome por linha.</li>
    <li>Escolha o padrão.</li>
    <li>Copie o resultado.</li>
</ol>

<h2>Padrões de nomenclatura em resumo</h2>
<table>
    <thead><tr><th>Padrão</th><th>Exemplo</th><th>Comum em</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Variáveis em JavaScript e Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Nomes de classes e componentes</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby e colunas de banco de dados</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URLs, classes CSS e nomes de arquivos</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Constantes e variáveis de ambiente</td></tr>
    </tbody>
</table>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
