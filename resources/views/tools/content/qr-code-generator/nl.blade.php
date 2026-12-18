{{-- qr-code-generator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Maak een QR-code van elke tekst</h2>
<p>Een QR-code is een vierkante barcode die cameraʼs van telefoons kunnen lezen. Door hem te scannen open je een website, maak je verbinding met een wifi-netwerk, sla je een contact op of toon je een bericht. Typ of plak je inhoud en de QR-code verschijnt meteen, klaar om te downloaden.</p>
<p>De codes zijn statisch: je inhoud staat in het patroon zelf. Ze verlopen nooit, hebben geen scanlimiet en sturen mensen niet via een trackinglink. Alles wordt in je browser gemaakt, dus wat je typt wordt niet naar onze servers gestuurd.</p>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Plak links een link of typ je tekst. Voor wifi, contactpersonen en meer gebruik je een van de onderstaande formaten.</li>
    <li>Kies <strong>SVG</strong> voor druk- en ontwerptools, of <strong>PNG</strong> voor documenten, chats en websites.</li>
    <li>Stel de <strong>Grootte (px)</strong> en de <strong>Marge</strong> rond de code in.</li>
    <li>Geef de code een stijl: kies de vormen van de <strong>Stippen</strong>, <strong>Hoeken</strong> en <strong>Hoekstippen</strong>, kies de <strong>Kleur</strong> en de <strong>Achtergrond</strong> en voeg desgewenst je <strong>Logo</strong> toe.</li>
    <li>Klik op <strong>Downloaden</strong> om de afbeelding op te slaan, of op <strong>Kopiëren</strong> om de SVG-code of de PNG-data-URL te kopiëren.</li>
    <li>Scan de code met je telefoon voordat je hem afdrukt of deelt.</li>
</ol>

<h2>Wat je in een QR-code kunt zetten</h2>
<p>Telefoons herkennen deze formaten en bieden de bijbehorende actie aan, zoals verbinden met het netwerk of het nummer bellen.</p>
<table>
    <thead>
        <tr><th>Type</th><th>In te voeren tekst</th></tr>
    </thead>
    <tbody>
        <tr><td>Website</td><td><code>https://example.com</code></td></tr>
        <tr><td>Wifi-netwerk</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-mail</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Telefoongesprek</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Sms</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Locatie</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Contactkaart</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Gewone tekst</td><td>Elke tekst, in elke taal</td></tr>
    </tbody>
</table>
<p>Gebruik voor wifi <code>T:WPA</code> voor WPA- en WPA2-netwerken, <code>T:WEP</code> voor oudere netwerken of <code>T:nopass</code> voor een open netwerk. Zet een backslash voor elke <code>;</code>, <code>,</code>, <code>:</code> of <code>\</code> in de netwerknaam of het wachtwoord.</p>

<h2>Geef je QR-code een eigen stijl</h2>
<table>
    <thead>
        <tr><th>Optie</th><th>Keuzes</th></tr>
    </thead>
    <tbody>
        <tr><td>Stippen</td><td>Vierkant, Afgerond (naburige stippen vloeien samen tot zachte vormen) of Stippen (ronde stippen)</td></tr>
        <tr><td>Hoeken</td><td>Vierkant, Afgerond of Cirkel voor de drie grote vierkanten in de hoeken</td></tr>
        <tr><td>Hoekstippen</td><td>Vierkant, Afgerond of Cirkel voor de stip in elk hoekvierkant</td></tr>
        <tr><td>Transparante achtergrond</td><td>Laat de achtergrond leeg, zodat je de code op je eigen ontwerp kunt plaatsen</td></tr>
        <tr><td>Logo</td><td>Een afbeelding van je apparaat, in het midden geplaatst op een klein vlak; met <strong>Logogrootte (%)</strong> bepaal je hoe breed het is</td></tr>
    </tbody>
</table>
<p>Als je een logo toevoegt, gebruikt de code altijd hoge foutcorrectie, zodat hij leesbaar blijft, ook al bedekt het logo een deel ervan. Je logo wordt in je browser gelezen en nooit geüpload.</p>

<h2>Foutcorrectieniveaus</h2>
<p>QR-codes bevatten extra herstelgegevens, zodat ze nog te lezen zijn als een deel van de code beschadigd of bedekt is. Een hoger niveau is robuuster, maar maakt de code dichter.</p>
<table>
    <thead>
        <tr><th>Niveau</th><th>Kan herstellen</th><th>Het best voor</th></tr>
    </thead>
    <tbody>
        <tr><td>Laag</td><td>Ongeveer 7%</td><td>Lange tekst die op schermen wordt getoond</td></tr>
        <tr><td>Gemiddeld</td><td>Ongeveer 15%</td><td>Meeste toepassingen</td></tr>
        <tr><td>Kwartiel</td><td>Ongeveer 25%</td><td>Afgedrukte codes die kunnen slijten</td></tr>
        <tr><td>Hoog</td><td>Ongeveer 30%</td><td>Kleine afdrukken, ruwe oppervlakken of een logo erbovenop</td></tr>
    </tbody>
</table>

<h2>Tips voor codes die altijd scannen</h2>
<ul>
    <li>Zorg voor een sterk contrast: een donkere code op een lichte achtergrond. Omgekeerde of lichte codes werken op veel telefoons niet.</li>
    <li>Plaats de code bij een transparante achtergrond op een lichte, effen ondergrond, niet op een foto of een donkere kleur.</li>
    <li>Laat een marge van minimaal 4 modules rond de code. Scanners hebben deze stille zone nodig om de code te vinden.</li>
    <li>Druk hem af op minstens 2 cm breed, en groter als mensen hem van een afstand scannen.</li>
    <li>Kortere inhoud geeft een eenvoudigere code. Gebruik een korte link in plaats van een lange URL met trackingparameters.</li>
    <li>Gebruik SVG als je groot afdrukt, zodat de randen scherp blijven.</li>
</ul>
