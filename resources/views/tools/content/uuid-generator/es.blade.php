{{-- uuid-generator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Genera UUID y ULID</h2>
<p>Crea identificadores únicos para filas de bases de datos, recursos de API, archivos y datos de prueba. Genera hasta 500 a la vez y cópialos como lista, uno por línea.</p>

<h2>¿Qué puedes hacer con este generador?</h2>
<ul>
    <li>Generar UUID v4 aleatorios, UUID v7 ordenados por tiempo o ULID.</li>
    <li>Crear de 1 a 500 identificadores a la vez, en minúsculas o mayúsculas.</li>
    <li>Obtener identificadores del generador de números aleatorios seguro de tu navegador.</li>
</ul>

<h2>Cómo generar UUID</h2>
<ol>
    <li>Elige el tipo y cuántos necesitas.</li>
    <li>Haz clic en Generar para obtener un lote nuevo.</li>
    <li>Copia la lista o descárgala como archivo de texto.</li>
</ol>

<h2>¿UUID v4, UUID v7 o ULID?</h2>
<table>
    <thead><tr><th>Tipo</th><th>Ejemplo</th><th>Ideal para</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Uso general cuando el orden no importa</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Claves primarias: los identificadores nuevos se ordenan después de los antiguos, lo que mantiene rápidos los índices</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>Identificadores cortos y ordenables, fáciles de leer y de usar en URLs</td></tr>
    </tbody>
</table>
