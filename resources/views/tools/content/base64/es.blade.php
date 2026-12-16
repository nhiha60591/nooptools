{{-- base64 page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Codifica y decodifica Base64</h2>
<p>Base64 escribe cualquier dato usando solo letras, dígitos, <code>+</code> y <code>/</code>, para que viaje sin problemas por correo, JSON, URLs y cabeceras HTTP. Usa esta herramienta para codificar texto en Base64 o decodificar una cadena Base64 a texto.</p>

<h2>¿Qué puedes hacer con esta herramienta?</h2>
<ul>
    <li>Codificar texto a Base64 y decodificar Base64 a texto, con soporte UTF-8 completo para acentos, emojis y alfabetos no latinos.</li>
    <li>Usar la variante segura para URL, que escribe <code>-</code> y <code>_</code> en lugar de <code>+</code> y <code>/</code>, para URLs y JWT.</li>
    <li>Hacer clic en Intercambiar para decodificar lo que acabas de codificar, o al revés.</li>
</ul>

<h2>Cómo codificar o decodificar Base64</h2>
<ol>
    <li>Pega tu texto o cadena Base64 en el panel de entrada.</li>
    <li>Elige Codificar o Decodificar, y activa Seguro para URL si lo necesitas.</li>
    <li>Copia el resultado.</li>
</ol>

<h2>Base64 no es cifrado</h2>
<p>Cualquiera puede decodificar Base64, así que nunca lo uses para ocultar contraseñas o secretos. Además, aumenta el tamaño de los datos en un tercio: cada 3 bytes se convierten en 4 caracteres.</p>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
