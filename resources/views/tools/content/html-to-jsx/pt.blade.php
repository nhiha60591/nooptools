{{-- html-to-jsx page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Transforme HTML em JSX para React</h2>
<p>Copiar a marcação de um template, de uma ferramenta de design ou de uma página antiga para um componente React significa corrigir dezenas de atributos à mão. Cole o HTML aqui e receba um JSX que você pode colocar direto em um componente.</p>

<h2>O que dá para fazer com ele?</h2>
<ul>
    <li>Renomear atributos: <code>class</code> para <code>className</code>, <code>for</code> para <code>htmlFor</code>, <code>tabindex</code> para <code>tabIndex</code> e outros.</li>
    <li>Transformar estilos inline em objetos de estilo.</li>
    <li>Autofechar tags vazias como <code>&lt;img /&gt;</code> e <code>&lt;input /&gt;</code>.</li>
    <li>Envolver vários elementos raiz em um fragment ou em um componente completo.</li>
</ul>

<h2>Como usar</h2>
<ol>
    <li>Cole o HTML no painel de entrada.</li>
    <li>Ative a opção Envolver em componente se quiser um componente pronto.</li>
    <li>Copie o JSX para o seu projeto.</li>
</ol>

<h2>Exemplo</h2>
<x-tool-example :tool="$tool" />
