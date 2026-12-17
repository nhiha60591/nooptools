{{-- encrypt-decrypt page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tekst versleutelen en ontsleutelen met een wachtwoord</h2>
<p>Wilt u een notitie, een sleutel of een privébericht versturen via een onbeveiligd kanaal? Versleutel het hier met een wachtwoord, verstuur het resultaat en deel het wachtwoord via een andere weg. De ander ontsleutelt het op deze pagina.</p>

<h2>Hoe werkt het?</h2>
<ul>
    <li>De tekst wordt versleuteld met AES-256-GCM, een moderne standaard die ook詞 knoeien detecteert.</li>
    <li>De sleutel wordt uit uw wachtwoord gemaakt met PBKDF2-SHA-256 en 250.000 rondes.</li>
    <li>Bij elke keer wordt een willekeurige salt en IV toegevoegd, zodat dezelfde tekst telkens een ander resultaat geeft.</li>
    <li>Alles draait in uw browser: noch de tekst, noch het wachtwoord wordt ergens naartoe gestuurd.</li>
</ul>

<h2>Zo versleutelt u tekst</h2>
<ol>
    <li>Kies Versleutelen en typ een sterk wachtwoord.</li>
    <li>Plak uw tekst in het invoerveld.</li>
    <li>Kopieer de versleutelde tekst. Om die te lezen, kiest u Ontsleutelen, voert u hetzelfde wachtwoord in en plakt u de tekst erin.</li>
</ol>
