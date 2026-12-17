{{-- hash-generator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>MD5, SHA-1, SHA-256 en SHA-512 hashes genereren</h2>
<p>Een hashfunctie zet elke tekst om in een vingerafdruk met een vaste lengte. Dezelfde invoer geeft altijd dezelfde hash, en zelfs een wijziging van één letter geeft een heel andere hash. Gebruik hashes om bestanden en tekst te vergelijken, downloads te controleren of cache-sleutels te maken.</p>

<h2>Wat kun je met deze hashgenerator doen?</h2>
<ul>
    <li>Krijg in één keer de MD5, SHA-1, SHA-256, SHA-384 en SHA-512 van je tekst.</li>
    <li>Hash elke taal en emoji: de tekst wordt eerst gecodeerd als UTF-8, zoals in de meeste programmeertalen.</li>
    <li>Toon de hashes in hexadecimale notatie met kleine of hoofdletters.</li>
</ul>

<h2>Hoe genereer je een hash</h2>
<ol>
    <li>Plak je tekst in het invoerveld, of klik op Bestand openen.</li>
    <li>Kopieer de hash die je nodig hebt uit het uitvoerveld.</li>
</ol>

<h2>Welke hash moet ik gebruiken?</h2>
<p>Gebruik SHA-256 of sterker voor alles wat met beveiliging te maken heeft. MD5 en SHA-1 zijn voor beveiligingsdoeleinden gebroken, maar ze zijn nog prima als snelle checksums. Gebruik om wachtwoorden op te slaan geen van deze hashes op zichzelf: gebruik een trage wachtwoordhash zoals bcrypt of Argon2.</p>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
