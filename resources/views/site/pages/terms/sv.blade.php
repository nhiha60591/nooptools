{{-- terms page content (sv). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Dessa villkor gäller din användning av {{ config('app.name') }} (”webbplatsen”) och dess verktyg. Genom att använda webbplatsen godkänner du dem. Om du inte godkänner dem, använd inte webbplatsen.</p>

<h2>Använda verktygen</h2>
<p>Verktygen är gratis för privat och kommersiellt bruk. Du behåller alla rättigheter till innehållet du anger i ett verktyg och till resultaten. Eftersom verktygen körs i din webbläsare ansvarar du för de data du väljer att behandla med dem.</p>

<h2>Godtagbar användning</h2>
<p>Du får inte:</p>
<ul>
    <li>använda webbplatsen för att bryta mot lagen eller kränka andras rättigheter;</li>
    <li>försöka störa, överbelasta eller obehörigen komma åt webbplatsen eller dess infrastruktur;</li>
    <li>skrapa eller kopiera webbplatsen i en omfattning som påverkar dess tillgänglighet, eller utge dess sidor för att vara dina egna.</li>
</ul>

<h2>Konton</h2>
<p>Om du skapar ett konto ska du skydda dina inloggningsuppgifter och meddela oss om du misstänker att någon annan har använt det. Du ansvarar för aktivitet på ditt konto. Vi kan stänga av eller avsluta konton som bryter mot dessa villkor. Du kan radera ditt konto när som helst i kontoinställningarna.</p>

<h2>Resultaten tillhandahålls i befintligt skick</h2>
<p>Vi anstränger oss för att verktygen ska vara korrekta, men omvandlingar, beräkningar, genererade värden och andra resultat kan innehålla fel. Kontrollera viktiga resultat innan du förlitar dig på dem, särskilt vid ekonomiska, juridiska, medicinska, säkerhets- eller IT-säkerhetsbeslut. Värden från generatorer, som lösenord och id:n, skapas av din webbläsare; bedöm själv om de uppfyller dina säkerhetskrav.</p>
<p>Webbplatsen och verktygen tillhandahålls ”i befintligt skick” och ”i mån av tillgänglighet”, utan några uttryckliga eller underförstådda garantier, inklusive garantier om riktighet, lämplighet för ett visst ändamål och icke-intrång.</p>

<h2>Ansvarsbegränsning</h2>
<p>I den utsträckning lagen tillåter ansvarar {{ config('app.name') }} inte för indirekta, tillfälliga, särskilda eller följdskador eller skadestånd i straffsyfte, eller för förlust av data, vinst eller intäkter som uppstår av att du använder, eller inte kan använda, webbplatsen eller verktygen. Inget i dessa villkor begränsar ansvar som inte kan begränsas enligt gällande lag.</p>

<h2>Vårt innehåll</h2>
<p>Webbplatsens design, texter, kod och varumärke tillhör {{ config('app.name') }} och dess licensgivare. Du får länka till vilken sida som helst på webbplatsen.</p>

<h2>Länkar och tjänster från tredje part</h2>
<p>Webbplatsen kan länka till andra webbplatser och använder tredjepartstjänster som beskrivs i vår <a href="{{ route('site.privacy') }}">Integritetspolicy</a>. Vi ansvarar inte för innehållet eller hanteringen på andra webbplatser.</p>

<h2>Ändringar</h2>
<p>Vi kan ändra webbplatsen, lägga till eller ta bort verktyg och uppdatera dessa villkor. Då ändrar vi datumet ”Senast uppdaterad” högst upp. Om du fortsätter att använda webbplatsen efter en ändring godkänner du de uppdaterade villkoren.</p>

<h2>Kontakt</h2>
<p>Frågor om villkoren? Mejla <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Om en översättning av villkoren skiljer sig från den engelska versionen gäller den engelska versionen.</p>
