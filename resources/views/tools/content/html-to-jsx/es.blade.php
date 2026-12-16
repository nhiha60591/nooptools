{{-- html-to-jsx page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte HTML en JSX para React</h2>
<p>Copiar marcado de una plantilla, una herramienta de diseño o una página antigua a un componente React obliga a corregir decenas de atributos a mano. Pega el HTML aquí y obtén JSX listo para usar.</p>

<h2>¿Qué puedes hacer?</h2>
<ul>
    <li>Renombrar atributos: <code>class</code> a <code>className</code>, <code>for</code> a <code>htmlFor</code>, <code>tabindex</code> a <code>tabIndex</code> y más.</li>
    <li>Convertir estilos en línea en objetos de estilo.</li>
    <li>Autocerrar etiquetas vacías como <code>&lt;img /&gt;</code> e <code>&lt;input /&gt;</code>.</li>
    <li>Envolver varios elementos raíz en un fragmento, o en un componente completo.</li>
</ul>

<h2>Cómo usarlo</h2>
<ol>
    <li>Pega HTML en el panel de entrada.</li>
    <li>Activa Envolver en componente si quieres un componente listo.</li>
    <li>Copia el JSX en tu proyecto.</li>
</ol>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
