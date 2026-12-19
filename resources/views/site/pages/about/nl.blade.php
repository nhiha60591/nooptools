{{-- about page content (nl). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} is een verzameling kleine, gratis tools voor dagelijkse taken: code opmaken en valideren, eenheden, kleuren en datums omrekenen, gegevens coderen en decoderen, testwaarden genereren en tekst opschonen.</p>
<p>{{ config('app.name') }} (ook geschreven als Noop Tools) is een onafhankelijk project en is niet verbonden aan nopTools of nopCommerce.</p>

<h2>Gemaakt om je niet in de weg te zitten</h2>
<ul>
    <li><strong>Snel.</strong> Elke tool opent direct en werkt bij terwijl je typt. Niets te installeren en geen account nodig.</li>
    <li><strong>Gratis.</strong> Alle tools zijn gratis, zonder limiet op hoe vaak je ze gebruikt.</li>
    <li><strong>In veel talen.</strong> De site is vertaald in {{ count(config('app.supported_locales')) }} talen, zodat meer mensen hem in hun eigen taal kunnen gebruiken.</li>
</ul>

<h2>Privacy als uitgangspunt</h2>
<p>De tools draaien volledig in je browser. De tekst, bestanden en waarden die je invoert, worden op je eigen apparaat verwerkt en nooit naar onze servers geüpload. Daardoor kun je ze veilig gebruiken met code, logs en andere gegevens die je liever niet deelt.</p>
<p>We gebruiken Google Analytics, alleen met je toestemming waar de wet dat vereist, om te zien welke tools nuttig zijn. Het <a href="{{ route('site.privacy') }}">Privacybeleid</a> legt precies uit wat er wordt verzameld.</p>

<h2>Neem contact op</h2>
<p>Een bug gevonden, een slechte vertaling gezien of een idee voor een nieuwe tool? Laat het ons weten via de <a href="{{ route('site.contact') }}">contactpagina</a>.</p>
