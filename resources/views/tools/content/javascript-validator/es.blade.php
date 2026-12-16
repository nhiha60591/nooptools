{{-- javascript-validator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Comprueba la sintaxis de JavaScript</h2>
<p>Un paréntesis o una coma que faltan pueden romper una página entera. Pega un script, un fragmento de un ticket o un archivo de configuración en JavaScript y mira dónde falla exactamente la sintaxis.</p>

<h2>¿Qué puedes hacer?</h2>
<ul>
    <li>Comprobar JavaScript moderno: clases, async/await, encadenamiento opcional y módulos.</li>
    <li>Detectar módulos (import/export) automáticamente o elegir Módulo o Script.</li>
    <li>Ver la línea, la columna y una marca en el error.</li>
    <li>Trabajar con seguridad: el código se analiza, nunca se ejecuta.</li>
</ul>

<h2>Cómo usarlo</h2>
<ol>
    <li>Pega JavaScript en el panel de entrada o abre un archivo <code>.js</code>.</li>
    <li>Deja el tipo de código en Detectar o elige Módulo o Script.</li>
    <li>Corrige la línea indicada y vuelve a comprobar.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
