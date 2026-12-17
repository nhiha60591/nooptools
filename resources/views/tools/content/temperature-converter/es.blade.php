{{-- temperature-converter page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte temperaturas</h2>
<p>Consulta el tiempo de otro país, ajusta el horno de una receta extranjera o trabaja en Kelvin para clase de ciencias.</p>

<h2>¿Qué puedes hacer?</h2>
<ul>
    <li>Admite Celsius, Fahrenheit, Kelvin y Rankine, también valores negativos.</li>
    <li>Convertir muchos valores a la vez, uno por línea.</li>
    <li>Añadir una unidad tras el número, como <code>300 K</code>, para convertir esa línea desde ella.</li>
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
