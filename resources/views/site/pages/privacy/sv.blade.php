{{-- privacy page content (sv). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Den här policyn förklarar vilken information {{ config('app.name') }} (”vi”) samlar in när du använder {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (”webbplatsen”), varför vi gör det och vilka val du har.</p>

<h2>Kortfattat</h2>
<ul>
    <li>Verktygen körs i din webbläsare. <strong>Det du skriver, klistrar in eller öppnar i ett verktyg behandlas på din enhet och skickas aldrig till våra servrar.</strong></li>
    <li>Med ditt samtycke där lagen kräver det använder vi Google Analytics för att räkna besök och se vilka verktyg som används.</li>
    <li>Om du skapar ett konto sparar vi de uppgifter som behövs för att driva det.</li>
    <li>Vi säljer inte dina personuppgifter.</li>
</ul>

<h2>Data du anger i verktyg</h2>
<p>Text, filer, bilder och inställningar du anger i ett verktyg behandlas av kod som körs i din webbläsare. Vi laddar inte upp, lagrar eller loggar dem. Vissa verktyg sparar din senaste inmatning eller dina inställningar i webbläsarens lokala lagring så att de finns kvar när du kommer tillbaka; du kan rensa detta när som helst i webbläsarens inställningar.</p>

<h2>Information som samlas in automatiskt</h2>
<h3>Serverloggar</h3>
<p>Som de flesta webbplatser registrerar vår hostinginfrastruktur grundläggande uppgifter om förfrågningar, till exempel din IP-adress, webbläsartyp, begärd sida och tidpunkt. Vi använder dem för att hålla webbplatsen säker och fungerande och sparar dem bara så länge som behövs för detta.</p>

<h3>Analys</h3>
<p>Vi använder Google Analytics, som laddas via Google Tag Manager, för att förstå hur webbplatsen används: till exempel vilka sidor som besöks, ungefär var besökarna kommer ifrån och vilken typ av enhet de använder. Det hjälper oss att välja vilka verktyg vi ska förbättra. Google Analytics får inte det innehåll du anger i verktygen.</p>
<p>Besökare i Europeiska ekonomiska samarbetsområdet, Storbritannien och Schweiz spåras inte med analyscookies om de inte godkänner dem i vår cookiebanner. Alla kan godkänna eller avböja analyscookies i bannern och ändra sitt val senare via länken ”Cookie-inställningar” i sidfoten. När analyscookies avböjs kan Google ändå få grundläggande, cookiefria signaler som inte identifierar dig. Läs mer om <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">hur Google använder information från webbplatser som använder Googles tjänster</a>.</p>

<h2>Cookies och lokal lagring</h2>
<table>
    <thead>
        <tr><th>Namn</th><th>Syfte</th><th>Typ</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Kommer ihåg språket du valde</td><td>Nödvändig</td></tr>
        <tr><td>Session och <code>XSRF-TOKEN</code></td><td>Håller dig inloggad och skyddar formulär mot förfalskning</td><td>Nödvändig</td></tr>
        <tr><td>Utseende, cookieval och verktygsinställningar (lokal lagring)</td><td>Kommer ihåg mörkt läge, ditt cookieval och dina inställningar</td><td>Nödvändig</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: skiljer besökare och sessioner åt</td><td>Analys, endast med samtycke där det krävs</td></tr>
    </tbody>
</table>

<h2>Konton</h2>
<p>Du kan använda alla verktyg utan konto. Om du registrerar dig sparar vi ditt namn, din e-postadress, ett säkert hashat lösenord och, om du aktiverar dem, uppgifter för tvåstegsverifiering och passkeys. Vi använder uppgifterna bara för att tillhandahålla ditt konto, skydda det och skicka meddelanden om det, till exempel e-postverifiering och lösenordsåterställning. Du kan radera ditt konto när som helst i kontoinställningarna, vilket tar bort uppgifterna.</p>

<h2>Rättsliga grunder</h2>
<p>Där GDPR eller liknande lagar gäller stöder vi oss på ditt samtycke för analyscookies, på fullgörandet av vårt avtal med dig för konton och på vårt berättigade intresse av att hålla webbplatsen säker och fungerande för serverloggar och nödvändiga cookies.</p>

<h2>Delning</h2>
<p>Vi delar uppgifter endast med tjänsteleverantörer som hjälper oss att driva webbplatsen, till exempel vår hostingleverantör, vår e-posttjänst och Google för analys, och bara i den mån det behövs för deras tjänster. Vi kan också lämna ut uppgifter om lagen kräver det. Vi säljer eller hyr inte ut personuppgifter. Vissa leverantörer kan behandla data utanför ditt land, med de skyddsåtgärder som gällande lag kräver.</p>

<h2>Lagringstid</h2>
<p>Kontouppgifter sparas tills du raderar ditt konto. Serverloggar sparas under en begränsad tid för säkerhet och felsökning. Analysdata sparas enligt den lagringstid som är inställd i Google Analytics.</p>

<h2>Dina rättigheter</h2>
<p>Beroende på var du bor kan du ha rätt att få tillgång till, rätta, radera eller exportera dina personuppgifter, invända mot eller begränsa hur vi använder dem och när som helst återkalla ditt samtycke. Du kan också klaga hos din dataskyddsmyndighet. Skicka din begäran till <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Barn</h2>
<p>Webbplatsen riktar sig inte till barn under 13 år, eller under 16 år där lokal lag anger en högre ålder, och vi samlar inte medvetet in deras personuppgifter. Konton är inte avsedda för dem.</p>

<h2>Ändringar i policyn</h2>
<p>Vi kan uppdatera policyn när webbplatsen förändras. Vi ändrar då datumet ”Senast uppdaterad” högst upp och gör vid större ändringar rimliga ansträngningar för att informera dig.</p>

<h2>Kontakt</h2>
<p>Frågor om policyn? Mejla <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Om en översättning av policyn skiljer sig från den engelska versionen gäller den engelska versionen.</p>
