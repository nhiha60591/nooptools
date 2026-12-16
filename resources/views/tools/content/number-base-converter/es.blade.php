{{-- number-base-converter page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte entre hexadecimal, decimal, binario y octal</h2>
<p>Escribe un número en cualquier base y velo en las cuatro a la vez. Es útil para códigos de color, banderas de bits, direcciones de memoria y permisos de archivos.</p>

<h2>¿Qué puedes hacer con este conversor?</h2>
<ul>
    <li>Convertir hexadecimal a decimal, decimal a hexadecimal, binario a decimal y más en un paso.</li>
    <li>Usar prefijos como <code>0x</code>, <code>0b</code> y <code>0o</code>, o elegir tú la base de entrada.</li>
    <li>Convertir muchos números a la vez, uno por línea.</li>
    <li>Trabajar con números muy grandes y negativos sin perder dígitos.</li>
    <li>Leer el binario con facilidad: se agrupa en bloques de cuatro bits.</li>
</ul>

<h2>Cómo convertir un número</h2>
<ol>
    <li>Escribe o pega números en el panel de entrada, uno por línea.</li>
    <li>Deja Desde en Detectar o elige la base que escribiste.</li>
    <li>Copia el resultado en la base que necesites.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
