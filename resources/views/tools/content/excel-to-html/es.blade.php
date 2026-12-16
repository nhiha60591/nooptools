{{-- excel-to-html page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte celdas en una tabla HTML</h2>
<p>Copia un rango de Excel, Google Sheets o Numbers y pégalo aquí. Obtendrás una tabla HTML limpia para una página, un correo o un CMS, con vista previa.</p>

<h2>¿Qué puedes hacer con este conversor?</h2>
<ul>
    <li>Pegar celdas directamente desde una hoja de cálculo (separadas por tabulador) o usar CSV.</li>
    <li>Usar la primera fila como encabezado con celdas <code>&lt;th&gt;</code>, o desactivarlo.</li>
    <li>Mantener los saltos de línea de las celdas como <code>&lt;br&gt;</code>.</li>
    <li>Obtener un resultado seguro: los caracteres especiales se escapan.</li>
</ul>

<h2>Cómo convertir Excel a HTML</h2>
<ol>
    <li>Selecciona las celdas en tu hoja de cálculo y cópialas.</li>
    <li>Pégalas en el panel de entrada.</li>
    <li>Elige si la primera fila es un encabezado.</li>
    <li>Copia el HTML o descárgalo como archivo.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
