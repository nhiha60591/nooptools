{{-- encrypt-decrypt page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cifra y descifra texto con contraseña</h2>
<p>¿Necesitas enviar una nota, una clave o un mensaje privado por un canal poco fiable? Cífralo aquí con una contraseña, envía el resultado y comparte la contraseña por otra vía. La otra persona lo descifra en esta página.</p>

<h2>¿Cómo funciona?</h2>
<ul>
    <li>El texto se cifra con AES-256-GCM, un estándar moderno que además detecta alteraciones.</li>
    <li>La clave se obtiene de tu contraseña con PBKDF2-SHA-256 y 250.000 rondas.</li>
    <li>Cada vez se añaden una sal y un IV aleatorios, así que el mismo texto da un resultado distinto.</li>
    <li>Todo ocurre en tu navegador: ni el texto ni la contraseña se envían a ningún sitio.</li>
</ul>

<h2>Cómo cifrar texto</h2>
<ol>
    <li>Elige Cifrar y escribe una contraseña segura.</li>
    <li>Pega tu texto en el panel de entrada.</li>
    <li>Copia el texto cifrado. Para leerlo, elige Descifrar, escribe la misma contraseña y pégalo.</li>
</ol>
