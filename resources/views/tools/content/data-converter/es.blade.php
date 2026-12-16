{{-- data-converter page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte entre JSON, YAML, XML y CSV</h2>
<p>Pasa datos de un formato a otro sin escribir un script. Convierte una respuesta JSON de una API en YAML para un archivo de configuración, una exportación CSV en JSON para tu aplicación o un feed XML en JSON con el que puedas trabajar.</p>

<h2>¿Qué puedes hacer con este conversor?</h2>
<ul>
    <li>Convertir en cualquier dirección entre JSON, YAML, XML y CSV.</li>
    <li>Hacer clic en Intercambiar para usar el resultado como entrada e invertir la dirección.</li>
    <li>Obtener los números y los valores true/false de CSV y XML como números y booleanos reales en JSON y YAML.</li>
    <li>Ver un error claro con el número de fila cuando un CSV está mal formado.</li>
    <li>Descargar el resultado con la extensión correcta.</li>
</ul>

<h2>Cómo convertir datos</h2>
<ol>
    <li>Pega tus datos en el panel de entrada o haz clic en Abrir archivo.</li>
    <li>Elige los formatos De y A.</li>
    <li>Copia el resultado o descárgalo.</li>
</ol>

<h2>¿Qué formato conviene usar?</h2>
<table>
    <thead><tr><th>Formato</th><th>Ideal para</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>APIs y aplicaciones web</td></tr>
        <tr><td>YAML</td><td>Archivos de configuración que editan personas, como Docker Compose, Kubernetes y pipelines de CI</td></tr>
        <tr><td>XML</td><td>APIs antiguas, feeds y documentos con atributos</td></tr>
        <tr><td>CSV</td><td>Tablas para hojas de cálculo como Excel y Google Sheets</td></tr>
    </tbody>
</table>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
