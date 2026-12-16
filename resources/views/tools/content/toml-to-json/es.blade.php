{{-- toml-to-json page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte TOML a JSON</h2>
<p>Lee una configuración TOML desde código que solo entiende JSON, o revisa un Cargo.toml o pyproject.toml como datos. Pega el TOML y obtén JSON formateado.</p>

<h2>¿Qué puedes hacer?</h2>
<ul>
    <li>Convertir tablas, tablas anidadas y arrays de tablas.</li>
    <li>Pasar fechas y horas de TOML a cadenas ISO 8601.</li>
    <li>Ver errores con línea y columna.</li>
    <li>Elegir 2 espacios, 4 espacios o tabuladores para el JSON.</li>
</ul>

<h2>Cómo usarlo</h2>
<ol>
    <li>Pega TOML en el panel de entrada o abre un archivo <code>.toml</code>.</li>
    <li>Elige la sangría.</li>
    <li>Copia el JSON o descárgalo.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
