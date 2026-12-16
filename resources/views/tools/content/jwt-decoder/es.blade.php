{{-- jwt-decoder page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Decodifica un JSON Web Token</h2>
<p>Un JWT son tres partes en Base64URL separadas por puntos: una cabecera, un payload con los claims y una firma. Pega un token para leer su cabecera y su payload como JSON formateado y comprobar cuándo caduca.</p>

<h2>¿Qué puedes hacer con este decodificador JWT?</h2>
<ul>
    <li>Leer la cabecera (algoritmo y tipo de token) y el payload como JSON formateado.</li>
    <li>Ver las fechas de emisión, inicio de validez y caducidad en formato legible, con un estado claro de caducado o válido.</li>
    <li>Pegar una cabecera <code>Authorization</code> completa: el prefijo <code>Bearer</code> se quita automáticamente.</li>
</ul>

<h2>Cómo decodificar un JWT</h2>
<ol>
    <li>Pega el token en el panel de entrada o haz clic en Ejemplo.</li>
    <li>Lee la cabecera, el payload y los claims de tiempo en el panel de resultado.</li>
</ol>

<h2>Claims habituales de un JWT</h2>
<table>
    <thead><tr><th>Claim</th><th>Significado</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Sujeto: a quién se refiere el token, normalmente un ID de usuario</td></tr>
        <tr><td><code>iss</code></td><td>Emisor: quién creó el token</td></tr>
        <tr><td><code>aud</code></td><td>Audiencia: para quién es el token</td></tr>
        <tr><td><code>iat</code></td><td>Emitido: cuándo se creó el token</td></tr>
        <tr><td><code>nbf</code></td><td>No antes de: el token no es válido antes de esta hora</td></tr>
        <tr><td><code>exp</code></td><td>Caduca: el token no es válido después de esta hora</td></tr>
    </tbody>
</table>
