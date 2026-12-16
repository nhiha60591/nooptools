{{-- markdown-to-html page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte Markdown en HTML</h2>
<p>Escribe en Markdown y obtén HTML limpio para pegar en un CMS, una plantilla de correo o una página web. Una vista previa en vivo muestra cómo quedará el resultado mientras escribes.</p>

<h2>¿Qué puedes hacer con este conversor?</h2>
<ul>
    <li>Convertir Markdown al estilo GitHub: encabezados, listas, enlaces, imágenes, tablas, listas de tareas y bloques de código.</li>
    <li>Ver una vista previa en vivo del HTML bajo el editor.</li>
    <li>Abrir un archivo <code>.md</code> y descargar el resultado como archivo <code>.html</code>.</li>
</ul>

<h2>Cómo convertir Markdown a HTML</h2>
<ol>
    <li>Escribe o pega Markdown en el panel de entrada, o haz clic en Abrir archivo.</li>
    <li>Revisa el resultado en la vista previa.</li>
    <li>Copia el HTML o descárgalo.</li>
</ol>

<h2>Guía rápida de Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Título</code></td><td><code>&lt;h1&gt;Título&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**negrita**</code></td><td><code>&lt;strong&gt;negrita&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*cursiva*</code></td><td><code>&lt;em&gt;cursiva&lt;/em&gt;</code></td></tr>
        <tr><td><code>[texto](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;texto&lt;/a&gt;</code></td></tr>
        <tr><td><code>- elemento</code></td><td><code>&lt;ul&gt;&lt;li&gt;elemento&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`código`</code></td><td><code>&lt;code&gt;código&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>¿Necesitas la dirección contraria? Usa el <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">conversor de HTML a Markdown</a>.</p>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
