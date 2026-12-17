{{-- hash-generator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gere hashes MD5, SHA-1, SHA-256 e SHA-512</h2>
<p>Uma função de hash transforma qualquer texto em uma impressão digital de tamanho fixo. A mesma entrada sempre gera o mesmo hash, e até a mudança de uma única letra gera um hash completamente diferente. Use hashes para comparar arquivos e strings, verificar downloads ou criar chaves de cache.</p>

<h2>O que você pode fazer com este gerador de hash?</h2>
<ul>
    <li>Obter o MD5, SHA-1, SHA-256, SHA-384 e SHA-512 do seu texto de uma só vez.</li>
    <li>Gerar hash de textos em qualquer idioma e de emojis: o texto é codificado primeiro em UTF-8, como faz a maioria das linguagens de programação.</li>
    <li>Exibir os hashes em hexadecimal minúsculo ou maiúsculo.</li>
</ul>

<h2>Como gerar um hash</h2>
<ol>
    <li>Cole seu texto no painel Entrada ou clique em Abrir arquivo.</li>
    <li>Copie o hash de que você precisa no painel Saída.</li>
</ol>

<h2>Qual hash devo usar?</h2>
<p>Use SHA-256 ou um algoritmo mais forte para qualquer coisa relacionada à segurança. O MD5 e o SHA-1 estão quebrados para fins de segurança, mas ainda servem bem como checksums rápidos. Para armazenar senhas, não use nenhum desses hashes sozinho: use um hash de senha lento, como bcrypt ou Argon2.</p>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
