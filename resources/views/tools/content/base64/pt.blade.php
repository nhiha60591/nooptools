{{-- base64 page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Codificar e decodificar Base64</h2>
<p>O Base64 representa qualquer dado usando apenas letras, dígitos, <code>+</code> e <code>/</code>, para que ele possa trafegar com segurança por e-mail, JSON, URLs e cabeçalhos HTTP. Use esta ferramenta para codificar texto em Base64 ou decodificar uma string Base64 de volta para texto.</p>

<h2>O que você pode fazer com esta ferramenta?</h2>
<ul>
    <li>Codificar texto em Base64 e decodificar Base64 para texto, com suporte completo a UTF-8 para acentos, emojis e alfabetos não latinos.</li>
    <li>Usar a variante segura para URL, que usa <code>-</code> e <code>_</code> no lugar de <code>+</code> e <code>/</code>, para URLs e JWTs.</li>
    <li>Clicar em Inverter para decodificar o que você acabou de codificar, ou vice-versa.</li>
</ul>

<h2>Como codificar ou decodificar Base64</h2>
<ol>
    <li>Cole seu texto ou sua string Base64 no painel Entrada.</li>
    <li>Escolha Codificar ou Decodificar e ative a opção segura para URL, se precisar.</li>
    <li>Copie o resultado.</li>
</ol>

<h2>Base64 não é criptografia</h2>
<p>Qualquer pessoa pode decodificar Base64, então nunca o use para esconder senhas ou segredos. Ele também deixa os dados cerca de um terço maiores: cada 3 bytes viram 4 caracteres.</p>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
