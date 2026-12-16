{{-- json-formatter page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatea, valida y minifica JSON</h2>
<p>Pega JSON de una respuesta de API, una línea de log o un archivo de configuración y recíbelo con sangría y fácil de leer. El formateador también comprueba que el JSON sea válido y te dice dónde falla.</p>

<h2>¿Qué puedes hacer con este formateador JSON?</h2>
<ul>
    <li>Dar formato al JSON con 2 espacios, 4 espacios o tabuladores.</li>
    <li>Minificar el JSON en una sola línea para ahorrar espacio en peticiones y almacenamiento.</li>
    <li>Ordenar las claves alfabéticamente, lo que facilita comparar dos documentos.</li>
    <li>Encontrar errores de sintaxis rápido: el mensaje indica la línea y la columna del problema.</li>
    <li>Abrir un archivo <code>.json</code> de tu equipo y descargar el resultado.</li>
</ul>

<h2>Cómo formatear JSON</h2>
<ol>
    <li>Pega tu JSON en el panel de entrada o haz clic en Abrir archivo.</li>
    <li>Elige Formatear o Minificar y la sangría que quieras.</li>
    <li>Activa Ordenar claves si quieres las claves en orden alfabético.</li>
    <li>Copia el resultado o descárgalo como archivo <code>.json</code>.</li>
</ol>

<h2>Errores comunes de JSON</h2>
<table>
    <thead><tr><th>Error</th><th>Solución</th></tr></thead>
    <tbody>
        <tr><td>Coma final: <code>[1, 2,]</code></td><td>Quita la coma después del último elemento.</td></tr>
        <tr><td>Comillas simples: <code>{'a': 1}</code></td><td>Usa comillas dobles en claves y cadenas.</td></tr>
        <tr><td>Claves sin comillas: <code>{a: 1}</code></td><td>Pon cada clave entre comillas dobles.</td></tr>
        <tr><td>Comentarios: <code>// nota</code></td><td>Elimínalos. JSON no admite comentarios.</td></tr>
    </tbody>
</table>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
