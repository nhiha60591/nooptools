{{-- cron-explainer page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Lee una programación cron de un vistazo</h2>
<p>Pega una línea de tu crontab, con o sin el comando. Verás qué significa cada campo y las próximas cinco ejecuciones. Añade más líneas para comprobar varias programaciones a la vez.</p>

<h2>Programaciones habituales</h2>
<table>
    <thead>
        <tr><th>Programación</th><th>Se ejecuta</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Cada 5 minutos</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Cada hora, en punto</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>A las 8:30, de lunes a viernes</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>A medianoche el primer día de cada mes</td></tr>
        <tr><td><code>@weekly</code></td><td>A medianoche todos los domingos</td></tr>
    </tbody>
</table>

<h2>Comprueba la zona horaria del servidor</h2>
<p>Las horas de ejecución que se muestran aquí usan tu propia zona horaria. Cron usa la del servidor, que suele ser UTC, así que la tarea puede ejecutarse a una hora distinta a la tuya.</p>
