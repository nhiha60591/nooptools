{{-- time-converter page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte unidades de tiempo</h2>
<p>¿Cuántos minutos son 1,5 horas? ¿Cuántos segundos tiene un año? Convierte duraciones de nanosegundos a siglos.</p>

<h2>¿Qué puedes hacer?</h2>
<ul>
    <li>Usa un año gregoriano medio (365,2425 días) para meses y años.</li>
    <li>Convertir muchos valores a la vez, uno por línea.</li>
    <li>Añadir una unidad tras el número, como <code>3 d</code>, para convertir esa línea desde ella.</li>
    <li>Elegir <em>Todas las unidades</em> para ver un valor en todas ellas.</li>
</ul>

<h2>Cómo usarlo</h2>
<ol>
    <li>Elige las unidades de origen y destino.</li>
    <li>Escribe los valores, uno por línea.</li>
    <li>Copia el resultado o usa Intercambiar para convertir al revés.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
