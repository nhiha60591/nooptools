{{-- yaml-formatter page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Un YAML ordenado en el que puedes confiar</h2>
<p>YAML depende de la sangría, así que un solo espacio mal puesto puede romper un archivo de configuración. Esta herramienta comprueba el archivo y lo vuelve a escribir con una sangría uniforme, sin cambiar ningún valor.</p>

<h2>Cómo formatear YAML</h2>
<ol>
    <li>Pega tu YAML o abre un archivo.</li>
    <li>Elige 2 o 4 espacios.</li>
    <li>Activa <strong>Ordenar claves</strong> si quieres las claves en orden alfabético.</li>
    <li>Copia o descarga el resultado. Si el archivo tiene un error, verás su línea y su columna.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />

<h2>Errores habituales en YAML</h2>
<ul>
    <li>Usar tabulaciones en lugar de espacios</li>
    <li>Olvidar el espacio después de los dos puntos, como en <code>name:Demo</code></li>
    <li>Escribir una versión como <code>1.10</code> sin comillas, que muchos programas leen como el número 1,1</li>
</ul>
