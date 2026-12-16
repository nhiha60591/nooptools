{{-- json-multiline-string page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mete texto de varias líneas en JSON</h2>
<p>Plantillas, consultas SQL, cuerpos de correo y prompts suelen ir dentro de un valor JSON. JSON no permite saltos de línea en las cadenas, así que hay que escaparlos. Pega el texto y obtén una cadena JSON válida.</p>

<h2>¿Qué puedes hacer?</h2>
<ul>
    <li>Escapar saltos de línea, tabuladores, comillas y barras invertidas.</li>
    <li>Elegir si envolver el resultado entre comillas.</li>
    <li>Decodificar una cadena JSON a texto legible.</li>
    <li>Mantener cualquier idioma y emoji.</li>
</ul>

<h2>Cómo usarlo</h2>
<ol>
    <li>Pega el texto en el panel de entrada.</li>
    <li>Elige Codificar o Decodificar.</li>
    <li>Copia el resultado en tu JSON.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
