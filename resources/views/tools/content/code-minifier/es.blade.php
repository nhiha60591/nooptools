{{-- code-minifier page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Archivos más pequeños, páginas más rápidas</h2>
<p>Los comentarios y la sangría ayudan a las personas a leer el código, pero los navegadores no los necesitan. Al eliminarlos, los archivos pesan menos y hay menos que descargar.</p>

<h2>Cómo minificar código</h2>
<ol>
    <li>Elige HTML, CSS o JavaScript.</li>
    <li>Pega tu código o abre un archivo.</li>
    <li>Copia o descarga el resultado. Los tamaños se muestran debajo de cada panel.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />

<h2>Qué se conserva</h2>
<ul>
    <li>El texto dentro de <code>&lt;pre&gt;</code> y <code>&lt;textarea&gt;</code>, donde los espacios son visibles</li>
    <li>Los comentarios de licencia que empiezan por <code>/*!</code></li>
    <li>Los estilos y scripts dentro de una página HTML, que también se minifican</li>
</ul>
