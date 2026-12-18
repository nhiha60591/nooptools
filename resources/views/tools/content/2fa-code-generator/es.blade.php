{{-- 2fa-code-generator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Obtén un código 2FA a partir de tu clave secreta</h2>
<p>La autenticación en dos pasos (2FA) pide un código de 6 dígitos que cambia cada 30 segundos. Las aplicaciones de autenticación generan ese código a partir de una clave secreta, y esta herramienta hace lo mismo. Pega la clave y verás el código actual, con una cuenta atrás para el siguiente.</p>
<p>Todo se ejecuta en tu navegador. Tu secreto nunca se envía a nuestros servidores ni se guarda.</p>

<h2>Cómo se usa</h2>
<ol>
    <li>Copia la clave secreta 2FA del sitio que estás configurando o de tu copia de seguridad.</li>
    <li>Pégala a la izquierda. También puedes pegar un enlace <code>otpauth://</code> o varias claves, una por línea.</li>
    <li>Copia el código antes de que termine la cuenta atrás. Un código nuevo aparece automáticamente.</li>
    <li>Cambia <strong>Dígitos</strong>, <strong>Periodo (segundos)</strong> o <strong>Algoritmo</strong> solo si el sitio pide ajustes no estándar.</li>
</ol>

<h2>Qué puedes pegar</h2>
<table>
    <thead>
        <tr><th>Entrada</th><th>Ejemplo</th></tr>
    </thead>
    <tbody>
        <tr><td>Clave secreta</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Clave secreta con espacios</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Enlace otpauth:// de un código QR</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Los ajustes incluidos en un enlace <code>otpauth://</code>, como los dígitos o el periodo, tienen prioridad sobre las opciones.</p>

<h2>Cómo funcionan los códigos 2FA</h2>
<p>Los códigos siguen el estándar TOTP (RFC 6238), que usan Google Authenticator, Microsoft Authenticator, Authy y la mayoría de los sitios web.</p>
<ol>
    <li>La clave secreta se decodifica de Base32 a bytes que compartís tú y el sitio web.</li>
    <li>La hora actual se divide en intervalos de 30 segundos, de modo que todos obtienen el mismo número de intervalo.</li>
    <li>Un HMAC-SHA1 del número de intervalo, con el secreto como clave, se reduce a un número de 6 dígitos.</li>
    <li>El sitio web hace el mismo cálculo. Si los números coinciden, accedes a tu cuenta.</li>
</ol>
<p>Como solo se necesitan la hora y el secreto, los códigos funcionan sin conexión. Eso sí, el reloj de tu dispositivo debe estar en hora.</p>

<h2>Mantén tu secreto a salvo</h2>
<ul>
    <li>Un secreto 2FA es tan delicado como una contraseña. Quien lo tenga puede generar tus códigos.</li>
    <li>Guarda las copias de seguridad en un gestor de contraseñas o en una nota cifrada, nunca en un correo o chat sin cifrar.</li>
    <li>Pega secretos solo en herramientas que se ejecuten en tu navegador, como esta.</li>
</ul>
