{{-- terms page content (es). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Estas condiciones se aplican al uso de {{ config('app.name') }} (el “sitio”) y sus herramientas. Al usar el sitio aceptas estas condiciones. Si no estás de acuerdo, no uses el sitio.</p>

<h2>Uso de las herramientas</h2>
<p>Las herramientas son gratuitas para uso personal y comercial. Conservas todos los derechos sobre el contenido que introduces en una herramienta y sobre los resultados que genera. Como las herramientas funcionan en tu navegador, eres responsable de los datos que decides procesar con ellas.</p>

<h2>Uso aceptable</h2>
<p>Te pedimos que no:</p>
<ul>
    <li>uses el sitio para infringir la ley o vulnerar los derechos de otras personas;</li>
    <li>intentes interrumpir, sobrecargar o acceder sin autorización al sitio o a su infraestructura;</li>
    <li>extraigas o copies el sitio a una escala que afecte a su disponibilidad, ni presentes sus páginas como propias.</li>
</ul>

<h2>Cuentas</h2>
<p>Si creas una cuenta, mantén seguros tus datos de acceso y avísanos si sospechas que otra persona la ha usado. Eres responsable de la actividad de tu cuenta. Podemos suspender o cerrar las cuentas que incumplan estas condiciones. Puedes eliminar tu cuenta cuando quieras desde los ajustes de la cuenta.</p>

<h2>Los resultados se ofrecen “tal cual”</h2>
<p>Nos esforzamos para que las herramientas sean precisas, pero las conversiones, los cálculos, los valores generados y otros resultados pueden contener errores. Comprueba los resultados importantes antes de confiar en ellos, sobre todo para decisiones financieras, legales, médicas, de seguridad física o de seguridad informática. Los valores de los generadores, como contraseñas e identificadores, los produce tu navegador; valora tú mismo si cumplen tus requisitos de seguridad.</p>
<p>El sitio y sus herramientas se ofrecen “tal cual” y “según disponibilidad”, sin garantías de ningún tipo, expresas o implícitas, incluidas las de exactitud, idoneidad para un fin concreto y no infracción.</p>

<h2>Limitación de responsabilidad</h2>
<p>En la máxima medida permitida por la ley, {{ config('app.name') }} no será responsable de daños indirectos, incidentales, especiales, consecuentes o punitivos, ni de pérdidas de datos, beneficios o ingresos derivados del uso del sitio o sus herramientas o de la imposibilidad de usarlos. Nada en estas condiciones limita la responsabilidad que no puede limitarse según la ley aplicable.</p>

<h2>Nuestro contenido</h2>
<p>El diseño, los textos, el código y la marca del sitio pertenecen a {{ config('app.name') }} y a sus licenciantes. Puedes enlazar a cualquier página del sitio.</p>

<h2>Enlaces y servicios de terceros</h2>
<p>El sitio puede enlazar a otros sitios web y usa servicios de terceros descritos en nuestra <a href="{{ route('site.privacy') }}">Política de privacidad</a>. No somos responsables del contenido ni de las prácticas de otros sitios web.</p>

<h2>Cambios</h2>
<p>Podemos modificar el sitio, añadir o retirar herramientas y actualizar estas condiciones. Cuando las actualicemos, cambiaremos la fecha de “Última actualización” de la parte superior. Si sigues usando el sitio después de un cambio, aceptas las condiciones actualizadas.</p>

<h2>Contacto</h2>
<p>¿Tienes preguntas sobre estas condiciones? Escribe a <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Si una traducción de estas condiciones difiere de la versión en inglés, prevalece la versión en inglés.</p>
