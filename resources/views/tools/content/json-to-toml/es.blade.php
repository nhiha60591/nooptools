{{-- json-to-toml page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte JSON a TOML</h2>
<p>¿Necesitas un archivo de configuración TOML pero tienes los datos en JSON? Pégalos aquí. Los objetos anidados se convierten en tablas TOML y las listas de objetos en arrays de tablas.</p>

<h2>¿Qué puedes hacer?</h2>
<ul>
    <li>Convertir objetos anidados en <code>[tablas]</code>.</li>
    <li>Convertir listas de objetos en <code>[[arrays de tablas]]</code>.</li>
    <li>Omitir valores null, que TOML no admite.</li>
    <li>Descargar el resultado como archivo <code>.toml</code>.</li>
</ul>

<h2>Cómo usarlo</h2>
<ol>
    <li>Pega un objeto JSON en el panel de entrada.</li>
    <li>Revisa la salida TOML.</li>
    <li>Cópiala o descárgala.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
