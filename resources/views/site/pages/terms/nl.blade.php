{{-- terms page content (nl). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Deze voorwaarden gelden voor je gebruik van {{ config('app.name') }} (de „site”) en de tools. Door de site te gebruiken, ga je ermee akkoord. Ben je het er niet mee eens, gebruik de site dan niet.</p>

<h2>De tools gebruiken</h2>
<p>De tools zijn gratis voor persoonlijk en commercieel gebruik. Je behoudt alle rechten op de inhoud die je in een tool invoert en op de resultaten. Omdat de tools in je browser draaien, ben je zelf verantwoordelijk voor de gegevens die je ermee verwerkt.</p>

<h2>Aanvaardbaar gebruik</h2>
<p>Gebruik de site niet om:</p>
<ul>
    <li>de wet te overtreden of inbreuk te maken op de rechten van anderen;</li>
    <li>de site of de infrastructuur te verstoren, te overbelasten of er zonder toestemming toegang toe te krijgen;</li>
    <li>de site te scrapen of te kopiëren op een schaal die de beschikbaarheid aantast, of de pagina’s als die van jezelf te presenteren.</li>
</ul>

<h2>Accounts</h2>
<p>Als je een account aanmaakt, houd je inloggegevens dan veilig en laat het ons weten als je vermoedt dat iemand anders het heeft gebruikt. Je bent verantwoordelijk voor activiteit op je account. We kunnen accounts die deze voorwaarden schenden opschorten of sluiten. Je kunt je account op elk moment verwijderen in de accountinstellingen.</p>

<h2>Resultaten worden geleverd zoals ze zijn</h2>
<p>We doen ons best om de tools nauwkeurig te maken, maar omrekeningen, berekeningen, gegenereerde waarden en andere resultaten kunnen fouten bevatten. Controleer belangrijke resultaten voordat je erop vertrouwt, vooral bij financiële, juridische, medische, veiligheids- of beveiligingsbeslissingen. Waarden uit generatoren, zoals wachtwoorden en ID’s, worden door je browser gemaakt; beoordeel zelf of ze aan je beveiligingseisen voldoen.</p>
<p>De site en de tools worden geleverd „zoals ze zijn” en „zoals beschikbaar”, zonder enige uitdrukkelijke of stilzwijgende garantie, waaronder garanties van juistheid, geschiktheid voor een bepaald doel en niet-inbreuk.</p>

<h2>Beperking van aansprakelijkheid</h2>
<p>Voor zover de wet dat toestaat, is {{ config('app.name') }} niet aansprakelijk voor indirecte, incidentele, bijzondere, gevolg- of punitieve schade, of voor verlies van gegevens, winst of inkomsten door je gebruik van, of het niet kunnen gebruiken van, de site of de tools. Niets in deze voorwaarden beperkt aansprakelijkheid die volgens de toepasselijke wet niet kan worden beperkt.</p>

<h2>Onze inhoud</h2>
<p>Het ontwerp, de teksten, de code en het merk van de site zijn van {{ config('app.name') }} en zijn licentiegevers. Je mag naar elke pagina van de site linken.</p>

<h2>Links en diensten van derden</h2>
<p>De site kan naar andere websites linken en gebruikt diensten van derden die in ons <a href="{{ route('site.privacy') }}">Privacybeleid</a> worden beschreven. We zijn niet verantwoordelijk voor de inhoud of werkwijze van andere websites.</p>

<h2>Wijzigingen</h2>
<p>We kunnen de site wijzigen, tools toevoegen of verwijderen en deze voorwaarden bijwerken. Dan passen we de datum „Laatst bijgewerkt” bovenaan aan. Als je de site na een wijziging blijft gebruiken, accepteer je de bijgewerkte voorwaarden.</p>

<h2>Contact</h2>
<p>Vragen over deze voorwaarden? Mail naar <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Als een vertaling van deze voorwaarden afwijkt van de Engelse versie, geldt de Engelse versie.</p>
