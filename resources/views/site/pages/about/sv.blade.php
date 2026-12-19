{{-- about page content (sv). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} är en samling små, gratis verktyg för vardagliga uppgifter: formatera och validera kod, omvandla enheter, färger och datum, koda och avkoda data, skapa testvärden och städa upp text.</p>
<p>{{ config('app.name') }} (skrivs även Noop Tools) är ett oberoende projekt och har ingen koppling till nopTools eller nopCommerce.</p>

<h2>Byggda för att inte stå i vägen</h2>
<ul>
    <li><strong>Snabba.</strong> Varje verktyg öppnas direkt och uppdateras medan du skriver. Inget att installera och inget konto att skapa.</li>
    <li><strong>Gratis.</strong> Alla verktyg är gratis, utan gräns för hur ofta du använder dem.</li>
    <li><strong>På många språk.</strong> Webbplatsen är översatt till {{ count(config('app.supported_locales')) }} språk så att fler kan använda den på sitt eget språk.</li>
</ul>

<h2>Integritet från grunden</h2>
<p>Verktygen körs helt i din webbläsare. Text, filer och värden du anger behandlas på din egen enhet och laddas aldrig upp till våra servrar. Därför kan du tryggt använda dem med kod, loggar och annan data du helst inte delar.</p>
<p>Vi använder Google Analytics, endast med ditt samtycke där lagen kräver det, för att se vilka verktyg som är användbara. <a href="{{ route('site.privacy') }}">Integritetspolicyn</a> förklarar exakt vad som samlas in.</p>

<h2>Hör av dig</h2>
<p>Hittat en bugg, en dålig översättning eller har du en idé på ett nytt verktyg? Berätta för oss via <a href="{{ route('site.contact') }}">kontaktsidan</a>.</p>
