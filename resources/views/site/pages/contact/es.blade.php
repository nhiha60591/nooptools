{{-- contact page content (es). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Leemos todos los mensajes. La forma más rápida de contactarnos es por correo electrónico:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Qué incluir</h2>
<ul>
    <li><strong>Informes de errores:</strong> la dirección de la herramienta, lo que introdujiste, lo que esperabas y lo que ocurrió. No incluyas información sensible.</li>
    <li><strong>Correcciones de traducción:</strong> la página, el idioma y el texto que propones.</li>
    <li><strong>Ideas de herramientas:</strong> qué intentas hacer y cómo lo haces ahora.</li>
    <li><strong>Solicitudes de privacidad:</strong> el correo de tu cuenta, si tienes una, y lo que quieres que hagamos. Consulta la <a href="{{ route('site.privacy') }}">Política de privacidad</a> para conocer tus derechos.</li>
</ul>

<p>Solemos responder en pocos días hábiles. Podemos responder en inglés y es posible que usemos herramientas de traducción para responder en otros idiomas.</p>
