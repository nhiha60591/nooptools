{{-- about page content (es). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} es una colección de herramientas pequeñas y gratuitas para tareas cotidianas: formatear y validar código, convertir unidades, colores y fechas, codificar y decodificar datos, generar valores de prueba y limpiar texto.</p>
<p>{{ config('app.name') }} (también escrito Noop Tools) es un proyecto independiente. No está afiliado a nopTools ni a nopCommerce.</p>

<h2>Pensadas para no estorbar</h2>
<ul>
    <li><strong>Rápidas.</strong> Cada herramienta se abre al instante y se actualiza mientras escribes. No hay nada que instalar ni cuenta que crear.</li>
    <li><strong>Gratuitas.</strong> Todas las herramientas son gratuitas y puedes usarlas tantas veces como quieras.</li>
    <li><strong>En muchos idiomas.</strong> El sitio está traducido a {{ count(config('app.supported_locales')) }} idiomas para que más personas puedan usarlo en su propia lengua.</li>
</ul>

<h2>Privacidad desde el diseño</h2>
<p>Las herramientas funcionan íntegramente en tu navegador. El texto, los archivos y los valores que introduces se procesan en tu propio dispositivo y nunca se suben a nuestros servidores. Por eso puedes usarlas con seguridad con código, registros y otros datos que prefieres no compartir.</p>
<p>Usamos Google Analytics, solo con tu consentimiento cuando la ley lo exige, para saber qué herramientas resultan útiles. La <a href="{{ route('site.privacy') }}">Política de privacidad</a> explica exactamente qué se recopila.</p>

<h2>Ponte en contacto</h2>
<p>¿Has encontrado un error, una traducción mejorable o tienes una idea para una nueva herramienta? Nos encantará saberlo a través de la <a href="{{ route('site.contact') }}">página de contacto</a>.</p>
