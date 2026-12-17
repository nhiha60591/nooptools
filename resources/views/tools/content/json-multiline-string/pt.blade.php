{{-- json-multiline-string page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Coloque texto com várias linhas dentro de um JSON</h2>
<p>Templates, consultas SQL, corpos de e-mail e prompts muitas vezes precisam ir dentro de um valor JSON. O JSON não permite quebras de linha em strings, então elas precisam ser escapadas. Cole o texto e obtenha uma string JSON válida.</p>

<h2>O que você pode fazer com ela?</h2>
<ul>
    <li>Escapar quebras de linha, tabulações, aspas e barras invertidas.</li>
    <li>Escolher se o resultado deve ficar entre aspas.</li>
    <li>Decodificar uma string JSON de volta para texto legível.</li>
    <li>Manter qualquer idioma e emoji como estão.</li>
</ul>

<h2>Como usar</h2>
<ol>
    <li>Cole seu texto no painel de entrada.</li>
    <li>Escolha Codificar ou Decodificar.</li>
    <li>Copie o resultado para o seu JSON.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
