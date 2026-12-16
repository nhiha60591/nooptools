{{-- case-converter page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convierte texto entre estilos de nombres</h2>
<p>Renombra variables, columnas y claves en segundos. Pega un nombre por línea y conviértelos todos a camelCase, snake_case, kebab-case u otro estilo. El conversor separa bien las palabras incluso en textos mezclados como <code>getUserByID</code> o <code>HTTP response</code>.</p>

<h2>¿Qué puedes hacer con este conversor?</h2>
<ul>
    <li>Convertir a camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Tipo Título, Tipo oración, minúsculas o MAYÚSCULAS.</li>
    <li>Convertir una lista completa: cada línea se convierte por separado.</li>
    <li>Usar cualquier idioma, incluidas las letras con acentos.</li>
</ul>

<h2>Cómo convertir el formato</h2>
<ol>
    <li>Pega tu texto en el panel de entrada, un nombre por línea.</li>
    <li>Elige el formato.</li>
    <li>Copia el resultado.</li>
</ol>

<h2>Estilos de nombres de un vistazo</h2>
<table>
    <thead><tr><th>Estilo</th><th>Ejemplo</th><th>Habitual en</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Variables de JavaScript y Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Nombres de clases y componentes</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby y columnas de bases de datos</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URLs, clases CSS y nombres de archivo</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Constantes y variables de entorno</td></tr>
    </tbody>
</table>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
