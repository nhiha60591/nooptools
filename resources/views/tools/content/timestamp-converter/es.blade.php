{{-- timestamp-converter page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte marcas de tiempo Unix y fechas</h2>
<p>Una marca de tiempo Unix cuenta los segundos desde el 1 de enero de 1970 a las 00:00 UTC. Los logs, las bases de datos y las APIs la usan porque es corta y no depende de la zona horaria. Esta herramienta convierte una marca de tiempo en una fecha legible, y una fecha en una marca de tiempo.</p>

<h2>¿Qué puedes hacer con este conversor?</h2>
<ul>
    <li>Pegar segundos Unix, milisegundos Unix o una fecha como <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Ver la hora en segundos, milisegundos, ISO 8601, UTC y tu propia zona horaria a la vez.</li>
    <li>Ver cuánto tiempo ha pasado desde ese momento, o cuánto falta.</li>
</ul>

<h2>Cómo convertir una marca de tiempo</h2>
<ol>
    <li>Pega una marca de tiempo o una fecha en el panel de entrada. Haz clic en Ejemplo para probar una.</li>
    <li>Lee todos los formatos en el panel de resultado y copia el que necesites.</li>
</ol>

<h2>Formatos de marca de tiempo</h2>
<table>
    <thead><tr><th>Formato</th><th>Ejemplo</th><th>Lo usan</th></tr></thead>
    <tbody>
        <tr><td>Segundos Unix (10 dígitos)</td><td><code>1767225600</code></td><td>La mayoría de bases de datos, PHP, Python, JWT</td></tr>
        <tr><td>Milisegundos Unix (13 dígitos)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>APIs JSON</td></tr>
    </tbody>
</table>
