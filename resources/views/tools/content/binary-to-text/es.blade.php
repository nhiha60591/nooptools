{{-- binary-to-text page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte binario y códigos ASCII a texto</h2>
<p>Los ordenadores guardan el texto como números. Esta herramienta convierte esos números en texto legible, o el texto en códigos binarios, hexadecimales, octales o decimales para acertijos, clases y depuración.</p>

<h2>¿Qué puedes hacer con este conversor?</h2>
<ul>
    <li>Decodificar binario como <code>01001000 01101001</code> a texto.</li>
    <li>Convertir códigos ASCII como <code>72 101 108 108 111</code> en palabras.</li>
    <li>Codificar texto en binario, hexadecimal, octal o decimal.</li>
    <li>Pegar bytes con espacios, comas o sin separador.</li>
    <li>Usar cualquier idioma y emoji: los bytes se leen como UTF-8.</li>
</ul>

<h2>Cómo convertir binario a texto</h2>
<ol>
    <li>Pega los códigos en el panel de entrada.</li>
    <li>Elige el formato: Binario, Hexadecimal, Decimal u Octal.</li>
    <li>Usa Intercambiar para volver a convertir el texto en códigos.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
