{{-- privacy page content (nl). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Dit beleid legt uit welke informatie {{ config('app.name') }} („wij”) verzamelt wanneer je {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (de „site”) gebruikt, waarom we dat doen en welke keuzes je hebt.</p>

<h2>In het kort</h2>
<ul>
    <li>De tools draaien in je browser. <strong>Wat je in een tool typt, plakt of opent, wordt op je apparaat verwerkt en nooit naar onze servers gestuurd.</strong></li>
    <li>Met je toestemming waar de wet dat vereist, gebruiken we Google Analytics om bezoeken te tellen en te zien welke tools worden gebruikt.</li>
    <li>Als je een account aanmaakt, bewaren we de gegevens die nodig zijn om het te beheren.</li>
    <li>We verkopen je persoonsgegevens niet.</li>
</ul>

<h2>Gegevens die je in tools invoert</h2>
<p>Tekst, bestanden, afbeeldingen en instellingen die je in een tool invoert, worden verwerkt door code die in je browser draait. We uploaden, bewaren of loggen ze niet. Sommige tools bewaren je recente invoer of voorkeuren in de lokale opslag van je browser, zodat ze er nog zijn als je terugkomt; je kunt dit op elk moment wissen in je browserinstellingen.</p>

<h2>Automatisch verzamelde informatie</h2>
<h3>Serverlogs</h3>
<p>Zoals de meeste websites registreert onze hostinginfrastructuur basisgegevens over verzoeken, zoals je IP-adres, browsertype, de opgevraagde pagina en het tijdstip. We gebruiken dit om de site veilig en werkend te houden en bewaren het niet langer dan daarvoor nodig is.</p>

<h3>Analyse</h3>
<p>We gebruiken Google Analytics, geladen via Google Tag Manager, om te begrijpen hoe de site wordt gebruikt: bijvoorbeeld welke pagina’s worden bezocht, waar bezoekers ongeveer vandaan komen en welk type apparaat ze gebruiken. Zo bepalen we welke tools we verbeteren. Google Analytics ontvangt niet de inhoud die je in tools invoert.</p>
<p>Bezoekers in de Europese Economische Ruimte, het Verenigd Koninkrijk en Zwitserland worden niet gevolgd met analytische cookies, tenzij ze die accepteren in onze cookiebanner. Iedereen kan analytische cookies in de banner accepteren of weigeren en die keuze later wijzigen via de link „Cookie-instellingen” in de footer. Als analytische cookies worden geweigerd, kan Google nog steeds eenvoudige, cookieloze signalen ontvangen die jou niet identificeren. Lees meer over <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">hoe Google informatie gebruikt van sites die zijn diensten gebruiken</a>.</p>

<h2>Cookies en lokale opslag</h2>
<table>
    <thead>
        <tr><th>Naam</th><th>Doel</th><th>Soort</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Onthoudt de taal die je koos</td><td>Noodzakelijk</td></tr>
        <tr><td>Sessie en <code>XSRF-TOKEN</code></td><td>Houden je ingelogd en beschermen formulieren tegen vervalsing</td><td>Noodzakelijk</td></tr>
        <tr><td>Weergave, cookiekeuze en toolinstellingen (lokale opslag)</td><td>Onthouden de donkere modus, je cookiekeuze en je voorkeuren</td><td>Noodzakelijk</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: bezoekers en sessies onderscheiden</td><td>Analyse, alleen met toestemming waar vereist</td></tr>
    </tbody>
</table>

<h2>Accounts</h2>
<p>Je kunt alle tools zonder account gebruiken. Als je je registreert, bewaren we je naam, e-mailadres, een veilig gehasht wachtwoord en, als je ze inschakelt, gegevens voor tweestapsverificatie en passkeys. We gebruiken deze gegevens alleen om je account te leveren, te beveiligen en je berichten erover te sturen, zoals e-mailverificatie en wachtwoordherstel. Je kunt je account op elk moment verwijderen in de accountinstellingen; daarmee worden deze gegevens gewist.</p>

<h2>Rechtsgronden</h2>
<p>Waar de AVG of vergelijkbare wetten gelden, baseren we analytische cookies op je toestemming, accounts op de uitvoering van onze overeenkomst met jou, en serverlogs en noodzakelijke cookies op ons gerechtvaardigd belang om de site veilig en werkend te houden.</p>

<h2>Delen</h2>
<p>We delen gegevens alleen met dienstverleners die ons helpen de site te laten draaien, zoals onze hostingprovider, onze e-maildienst en Google voor analyse, en alleen voor zover nodig voor hun diensten. We kunnen gegevens ook verstrekken als de wet dat vereist. We verkopen of verhuren geen persoonsgegevens. Sommige dienstverleners verwerken gegevens mogelijk buiten jouw land, met de waarborgen die de toepasselijke wet vereist.</p>

<h2>Bewaartermijn</h2>
<p>Accountgegevens bewaren we tot je je account verwijdert. Serverlogs bewaren we een beperkte tijd voor beveiliging en probleemoplossing. Analysegegevens worden bewaard volgens de bewaartermijn die in Google Analytics is ingesteld.</p>

<h2>Je rechten</h2>
<p>Afhankelijk van waar je woont, heb je mogelijk het recht om je persoonsgegevens in te zien, te corrigeren, te verwijderen of te exporteren, bezwaar te maken tegen of beperking te vragen van het gebruik ervan, en je toestemming op elk moment in te trekken. Je kunt ook een klacht indienen bij je toezichthouder voor gegevensbescherming. Stuur voor een verzoek een e-mail naar <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Kinderen</h2>
<p>De site is niet bedoeld voor kinderen jonger dan 13 jaar, of 16 jaar waar de lokale wet een hogere leeftijd hanteert, en we verzamelen niet bewust hun persoonsgegevens. Accounts zijn niet voor hen bedoeld.</p>

<h2>Wijzigingen in dit beleid</h2>
<p>We kunnen dit beleid bijwerken als de site verandert. We passen dan de datum „Laatst bijgewerkt” bovenaan aan en doen bij belangrijke wijzigingen redelijke moeite om je te informeren.</p>

<h2>Contact</h2>
<p>Vragen over dit beleid? Mail naar <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Als een vertaling van dit beleid afwijkt van de Engelse versie, geldt de Engelse versie.</p>
