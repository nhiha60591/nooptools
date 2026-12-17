{{-- contact page content (nl). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>We lezen elk bericht. Je bereikt ons het snelst per e-mail:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Wat je kunt meesturen</h2>
<ul>
    <li><strong>Bugmeldingen:</strong> het adres van de tool, wat je invoerde, wat je verwachtte en wat er in plaats daarvan gebeurde. Stuur geen gevoelige gegevens mee.</li>
    <li><strong>Vertaalcorrecties:</strong> de pagina, de taal en de formulering die je voorstelt.</li>
    <li><strong>Ideeën voor tools:</strong> wat je wilt doen en hoe je het nu doet.</li>
    <li><strong>Privacyverzoeken:</strong> het e-mailadres van je account, als je er een hebt, en wat je wilt dat we doen. Zie het <a href="{{ route('site.privacy') }}">Privacybeleid</a> voor je rechten.</li>
</ul>

<p>We reageren meestal binnen een paar werkdagen. We kunnen in het Engels antwoorden en gebruiken soms vertaaltools om in andere talen te antwoorden.</p>
