{{-- url-encoder page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Codifica y decodifica URLs</h2>
<p>Las URLs solo admiten un conjunto limitado de caracteres. Los espacios, los acentos y símbolos como <code>&amp;</code> o <code>=</code> se codifican con porcentaje: por ejemplo, un espacio se convierte en <code>%20</code>. Usa esta herramienta para codificar valores de query strings o decodificar una URL para leerla.</p>

<h2>¿Qué puedes hacer con esta herramienta?</h2>
<ul>
    <li>Codificar un solo valor (componente de URL) o una URL completa.</li>
    <li>Decodificar texto con codificación porcentual, incluido el <code>+</code> que representa espacios en datos de formularios.</li>
    <li>Codificar o decodificar una lista: cada línea se procesa por separado.</li>
    <li>Hacer clic en Intercambiar para deshacer lo que acabas de hacer.</li>
</ul>

<h2>Cómo codificar o decodificar una URL</h2>
<ol>
    <li>Pega tu texto o URL en el panel de entrada.</li>
    <li>Elige Codificar o Decodificar, y Componente de URL o URL completa.</li>
    <li>Copia el resultado.</li>
</ol>

<h2>¿Componente de URL o URL completa?</h2>
<p>Elige <strong>Componente de URL</strong> para un valor que va dentro de una URL, como un término de búsqueda: codifica todos los caracteres especiales, incluidos <code>/</code>, <code>?</code> y <code>&amp;</code>. Elige <strong>URL completa</strong> para una dirección entera: conserva los caracteres que dan estructura a la URL, así que el enlace sigue funcionando.</p>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
