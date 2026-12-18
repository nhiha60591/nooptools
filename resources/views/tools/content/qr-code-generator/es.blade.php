{{-- qr-code-generator page content (es). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Crea un código QR a partir de cualquier texto</h2>
<p>Un código QR es un código de barras cuadrado que pueden leer las cámaras de los móviles. Al escanearlo se abre una página web, te conectas a una red Wi-Fi, guardas un contacto o ves un mensaje. Escribe o pega tu contenido y el código QR aparece al instante, listo para descargar.</p>
<p>Los códigos son estáticos: tu contenido se guarda en el propio patrón. Nunca caducan, no tienen límite de escaneos y no redirigen a las personas a través de un enlace de seguimiento. Todo se genera en tu navegador, así que nada de lo que escribes se envía a nuestros servidores.</p>

<h2>Cómo se usa</h2>
<ol>
    <li>Pega un enlace o escribe tu texto a la izquierda. Para Wi-Fi, contactos y más, usa uno de los formatos que verás a continuación.</li>
    <li>Elige <strong>SVG</strong> para impresión y herramientas de diseño, o <strong>PNG</strong> para documentos, chats y páginas web.</li>
    <li>Define el <strong>Tamaño (px)</strong> y el <strong>Margen</strong> alrededor del código.</li>
    <li>Dale estilo: elige las formas de los <strong>Puntos</strong>, las <strong>Esquinas</strong> y los <strong>Puntos de las esquinas</strong>, selecciona el <strong>Color</strong> y el <strong>Fondo</strong> y, si quieres, añade tu <strong>Logotipo</strong>.</li>
    <li>Haz clic en <strong>Descargar</strong> para guardar la imagen, o en <strong>Copiar</strong> para copiar el código SVG o la URL de datos del PNG.</li>
    <li>Escanea el código con tu móvil antes de imprimirlo o compartirlo.</li>
</ol>

<h2>Qué puedes poner en un código QR</h2>
<p>Los móviles reconocen estos formatos y ofrecen la acción correspondiente, como conectarse a la red o llamar al número.</p>
<table>
    <thead>
        <tr><th>Tipo</th><th>Texto que debes introducir</th></tr>
    </thead>
    <tbody>
        <tr><td>Sitio web</td><td><code>https://example.com</code></td></tr>
        <tr><td>Red Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>Correo electrónico</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Llamada telefónica</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Mensaje de texto</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Ubicación</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Tarjeta de contacto</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Texto sin formato</td><td>Cualquier texto, en cualquier idioma</td></tr>
    </tbody>
</table>
<p>Para Wi-Fi, usa <code>T:WPA</code> para redes WPA y WPA2, <code>T:WEP</code> para las más antiguas o <code>T:nopass</code> para una red abierta. Pon una barra invertida delante de cualquier <code>;</code>, <code>,</code>, <code>:</code> o <code>\</code> en el nombre o la contraseña de la red.</p>

<h2>Personaliza el estilo de tu código QR</h2>
<table>
    <thead>
        <tr><th>Opción</th><th>Posibilidades</th></tr>
    </thead>
    <tbody>
        <tr><td>Puntos</td><td>Cuadrados, Redondeados (los puntos vecinos se unen en formas suaves) o Puntos (puntos redondos)</td></tr>
        <tr><td>Esquinas</td><td>Cuadradas, Redondeadas o Círculo para los tres cuadrados grandes de las esquinas</td></tr>
        <tr><td>Puntos de las esquinas</td><td>Cuadrado, Redondeado o Círculo para el punto del interior de cada cuadrado de esquina</td></tr>
        <tr><td>Fondo transparente</td><td>Deja el fondo vacío, para que puedas colocar el código sobre tu propio diseño</td></tr>
        <tr><td>Logotipo</td><td>Una imagen de tu dispositivo, colocada en el centro sobre una pequeña base; <strong>Tamaño del logotipo (%)</strong> define su anchura</td></tr>
    </tbody>
</table>
<p>Cuando añades un logotipo, el código usa siempre corrección de errores alta, de modo que se pueda leer aunque el logotipo cubra una parte. Tu logotipo se lee en tu navegador y nunca se sube a ningún servidor.</p>

<h2>Niveles de corrección de errores</h2>
<p>Los códigos QR almacenan datos adicionales de recuperación, por lo que se pueden leer aunque una parte del código esté dañada o tapada. Un nivel más alto es más robusto, pero hace que el código sea más denso.</p>
<table>
    <thead>
        <tr><th>Nivel</th><th>Puede recuperar</th><th>Ideal para</th></tr>
    </thead>
    <tbody>
        <tr><td>Bajo</td><td>Alrededor del 7 %</td><td>Texto largo que se muestra en pantallas</td></tr>
        <tr><td>Medio</td><td>Alrededor del 15 %</td><td>La mayoría de los usos</td></tr>
        <tr><td>Cuartil</td><td>Alrededor del 25 %</td><td>Códigos impresos que pueden desgastarse</td></tr>
        <tr><td>Alto</td><td>Alrededor del 30 %</td><td>Impresiones pequeñas, superficies rugosas o un logotipo encima</td></tr>
    </tbody>
</table>

<h2>Consejos para códigos que se escanean siempre</h2>
<ul>
    <li>Mantén un contraste fuerte: un código oscuro sobre un fondo claro. Los códigos invertidos o pálidos fallan en muchos móviles.</li>
    <li>Con un fondo transparente, coloca el código sobre una zona clara y lisa, no sobre una foto ni un color oscuro.</li>
    <li>Deja un margen de al menos 4 módulos alrededor del código. Los lectores necesitan esta zona de silencio para localizarlo.</li>
    <li>Imprímelo con un ancho mínimo de 2 cm, y más grande si se va a escanear desde lejos.</li>
    <li>Cuanto más corto es el contenido, más simple es el código. Usa un enlace corto en lugar de una URL larga con parámetros de seguimiento.</li>
    <li>Usa SVG cuando imprimas en tamaño grande, para que los bordes se mantengan nítidos.</li>
</ul>
