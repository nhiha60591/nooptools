{{-- hash-generator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Genera hashes MD5, SHA-1, SHA-256 y SHA-512</h2>
<p>Una función hash convierte cualquier texto en una huella de longitud fija. La misma entrada siempre da el mismo hash, y cambiar una sola letra da uno totalmente distinto. Usa los hashes para comparar archivos y cadenas, verificar descargas o crear claves de caché.</p>

<h2>¿Qué puedes hacer con este generador de hash?</h2>
<ul>
    <li>Obtener a la vez el MD5, SHA-1, SHA-256, SHA-384 y SHA-512 de tu texto.</li>
    <li>Calcular el hash de cualquier idioma y de emojis: el texto se codifica primero en UTF-8, como hacen la mayoría de lenguajes de programación.</li>
    <li>Mostrar los hashes en hexadecimal en minúsculas o mayúsculas.</li>
</ul>

<h2>Cómo generar un hash</h2>
<ol>
    <li>Pega tu texto en el panel de entrada o haz clic en Abrir archivo.</li>
    <li>Copia el hash que necesites del panel de resultado.</li>
</ol>

<h2>¿Qué hash conviene usar?</h2>
<p>Usa SHA-256 o uno más fuerte para cualquier cosa relacionada con la seguridad. MD5 y SHA-1 ya no son seguros, aunque siguen sirviendo como sumas de comprobación rápidas. Para guardar contraseñas no uses ninguno de estos hashes por sí solo: usa un hash de contraseñas lento como bcrypt o Argon2.</p>

<h2>Ejemplo</h2>
<x-tool-example :tool="$tool" />
