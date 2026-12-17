{{-- privacy page content (es). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Esta política explica qué información recopila {{ config('app.name') }} (“nosotros”) cuando usas {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (el “sitio”), por qué la recopilamos y qué opciones tienes.</p>

<h2>En resumen</h2>
<ul>
    <li>Las herramientas funcionan en tu navegador. <strong>Lo que escribes, pegas o abres en una herramienta se procesa en tu dispositivo y nunca se envía a nuestros servidores.</strong></li>
    <li>Con tu consentimiento cuando la ley lo exige, usamos Google Analytics para contar visitas y ver qué herramientas se usan.</li>
    <li>Si creas una cuenta, guardamos los datos necesarios para gestionarla.</li>
    <li>No vendemos tu información personal.</li>
</ul>

<h2>Datos que introduces en las herramientas</h2>
<p>El texto, los archivos, las imágenes y los ajustes que introduces en una herramienta los procesa código que se ejecuta en tu navegador. No los subimos, almacenamos ni registramos. Algunas herramientas guardan tu entrada reciente o tus preferencias en el almacenamiento local del navegador para que sigan ahí cuando vuelvas; puedes borrarlos en cualquier momento desde los ajustes del navegador.</p>

<h2>Información que se recopila automáticamente</h2>
<h3>Registros del servidor</h3>
<p>Como la mayoría de los sitios web, nuestra infraestructura de alojamiento registra información básica de cada solicitud, como tu dirección IP, el tipo de navegador, la página solicitada y la hora. La usamos para mantener el sitio seguro y en funcionamiento, y la conservamos solo el tiempo necesario para esos fines.</p>

<h3>Analítica</h3>
<p>Usamos Google Analytics, cargado mediante Google Tag Manager, para entender cómo se usa el sitio: por ejemplo, qué páginas se visitan, de dónde vienen aproximadamente los visitantes y qué tipo de dispositivo usan. Esto nos ayuda a decidir qué herramientas mejorar. Google Analytics no recibe el contenido que introduces en las herramientas.</p>
<p>A los visitantes del Espacio Económico Europeo, el Reino Unido y Suiza no se les rastrea con cookies de analítica salvo que las acepten en nuestro aviso de cookies. Cualquier persona puede aceptar o rechazar las cookies de analítica en el aviso y cambiar su elección más tarde con el enlace “Configuración de cookies” del pie de página. Si se rechazan, Google puede seguir recibiendo señales básicas sin cookies que no te identifican. Más información sobre <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">cómo usa Google la información de los sitios que usan sus servicios</a>.</p>

<h2>Cookies y almacenamiento local</h2>
<table>
    <thead>
        <tr><th>Nombre</th><th>Finalidad</th><th>Tipo</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Recuerda el idioma que elegiste</td><td>Necesaria</td></tr>
        <tr><td>Sesión y <code>XSRF-TOKEN</code></td><td>Mantienen tu sesión iniciada y protegen los formularios contra falsificaciones</td><td>Necesaria</td></tr>
        <tr><td>Apariencia, elección de cookies y ajustes de herramientas (almacenamiento local)</td><td>Recuerdan el modo oscuro, tu elección de cookies y tus preferencias</td><td>Necesaria</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: distinguir visitantes y sesiones</td><td>Analítica, solo con consentimiento cuando se exige</td></tr>
    </tbody>
</table>

<h2>Cuentas</h2>
<p>Puedes usar todas las herramientas sin cuenta. Si te registras, guardamos tu nombre, tu correo electrónico, una contraseña cifrada de forma segura y, si los activas, los datos de autenticación en dos pasos y de llaves de acceso. Usamos esta información solo para ofrecerte la cuenta, mantenerla segura y enviarte mensajes sobre ella, como la verificación del correo o el restablecimiento de la contraseña. Puedes eliminar tu cuenta cuando quieras desde los ajustes de la cuenta, lo que borra esta información.</p>

<h2>Bases legales</h2>
<p>Cuando se aplica el RGPD u otras leyes similares, nos basamos en tu consentimiento para las cookies de analítica, en la ejecución de nuestro acuerdo contigo para las cuentas y en nuestro interés legítimo en mantener el sitio seguro y en funcionamiento para los registros del servidor y las cookies necesarias.</p>

<h2>Compartir información</h2>
<p>Solo compartimos información con proveedores que nos ayudan a gestionar el sitio, como nuestro proveedor de alojamiento, nuestro proveedor de envío de correo y Google para la analítica, y solo en la medida necesaria para que presten sus servicios. También podemos revelar información si la ley lo exige. No vendemos ni alquilamos información personal. Algunos proveedores pueden tratar datos fuera de tu país, con las garantías que exige la legislación aplicable.</p>

<h2>Conservación</h2>
<p>La información de la cuenta se conserva hasta que eliminas la cuenta. Los registros del servidor se conservan durante un periodo limitado por motivos de seguridad y resolución de problemas. Los datos de analítica se conservan según el periodo configurado en Google Analytics.</p>

<h2>Tus derechos</h2>
<p>Según dónde vivas, puedes tener derecho a acceder, rectificar, eliminar o exportar tu información personal, a oponerte a su uso o limitarlo y a retirar tu consentimiento en cualquier momento. También puedes presentar una reclamación ante tu autoridad de protección de datos. Para hacer una solicitud, escríbenos a <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Menores</h2>
<p>El sitio no está dirigido a menores de 13 años, o de 16 cuando la ley local fija una edad mayor, y no recopilamos a sabiendas su información personal. Las cuentas no están pensadas para ellos.</p>

<h2>Cambios en esta política</h2>
<p>Podemos actualizar esta política a medida que cambie el sitio. Cambiaremos la fecha de “Última actualización” de la parte superior y, si los cambios son importantes, haremos lo razonable para avisarte.</p>

<h2>Contacto</h2>
<p>¿Tienes preguntas sobre esta política? Escribe a <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Si una traducción de esta política difiere de la versión en inglés, prevalece la versión en inglés.</p>
