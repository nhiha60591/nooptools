{{-- toml-validator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Valida archivos de configuración TOML</h2>
<p>TOML es el formato de configuración de Cargo, pyproject.toml, Hugo y muchas otras herramientas. Una comilla que falta o una clave duplicada puede romper una compilación. Pega tu archivo aquí para encontrar el problema rápido.</p>

<h2>¿Qué puedes hacer?</h2>
<ul>
    <li>Comprobar la sintaxis según TOML 1.0.</li>
    <li>Ver la línea y columna exactas del primer error.</li>
    <li>Detectar claves duplicadas, fechas incorrectas y cadenas o arrays sin cerrar.</li>
    <li>Contar tablas y claves cuando el archivo es válido.</li>
</ul>

<h2>Cómo usarlo</h2>
<ol>
    <li>Pega TOML en el panel de entrada o abre un archivo <code>.toml</code>.</li>
    <li>Lee el resultado: válido, o el error con su línea y columna.</li>
    <li>Corrige la línea y vuelve a comprobar.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
