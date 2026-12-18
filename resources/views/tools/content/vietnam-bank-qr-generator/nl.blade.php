{{-- vietnam-bank-qr-generator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Betaald worden via bankoverschrijving met een QR-code</h2>
<p>Banken in Vietnam gebruiken één gedeelde QR-codestandaard voor overschrijvingen, beheerd door NAPAS, het nationale betaalnetwerk. De betaler scant jouw code in zijn bankapp, ziet jouw bank, rekening en naam al ingevuld en bevestigt de overschrijving. Zo maak je geen typefouten en betaal je niets voor de QR-code.</p>
<p>Deze tool maakt deze QR-codes voor bankoverschrijving in je browser. Je rekeningnummer en bedragen worden nooit naar onze servers gestuurd, en de codes verlopen niet.</p>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Kies je <strong>Bank</strong> en voer je <strong>Rekeningnummer</strong> in.</li>
    <li>Kies het <strong>Type</strong>: <strong>Statisch</strong> als de betaler het bedrag zelf invoert, of <strong>Dynamisch</strong> om het bedrag op te nemen.</li>
    <li>Voer bij een dynamische code het <strong>Bedrag (VND)</strong> in.</li>
    <li>Voeg eventueel een <strong>Transactie-ID</strong> toe, zoals een bestel- of factuurnummer, en een <strong>Omschrijving</strong>.</li>
    <li>Kies de stijl van de <strong>Stippen</strong> en <strong>Hoeken</strong>, de <strong>Kleur</strong> en het afbeelding<strong>sformaat</strong>.</li>
    <li>Klik op <strong>Downloaden</strong> en scan de code met je eigen bankapp om de gegevens te controleren voordat je hem deelt.</li>
</ol>

<h2>Statisch of dynamisch?</h2>
<table>
    <thead>
        <tr><th></th><th>Statisch</th><th>Dynamisch</th></tr>
    </thead>
    <tbody>
        <tr><td>Bevat</td><td>Bank en rekeningnummer</td><td>Bank, rekeningnummer en bedrag</td></tr>
        <tr><td>Bedrag</td><td>De betaler typt het in</td><td>Ingevuld voor de betaler</td></tr>
        <tr><td>Het meest geschikt voor</td><td>Een bordje bij de kassa, een kraampje of een fooienpot</td><td>Facturen, online bestellingen, huur en gedeelde rekeningen</td></tr>
        <tr><td>Hergebruik</td><td>Eén keer printen, voor elke betaling gebruiken</td><td>Voor elk bedrag een nieuwe code maken</td></tr>
    </tbody>
</table>
<p>Beide typen kunnen een transactie-ID en een omschrijving bevatten. Het transactie-ID wordt vooraan de omschrijving toegevoegd, zodat het op je bankafschrift staat en je elke betaling aan de juiste bestelling kunt koppelen.</p>

<h2>Wat zit er in een QR-code voor bankoverschrijving</h2>
<p>De code bevat tekst in het EMVCo-formaat dat banken wereldwijd gebruiken, met deze velden:</p>
<ul>
    <li>De NAPAS-schema-ID en het 6-cijferige bankidentificatienummer (BIN) van de bank, zoals <code>970436</code> voor Vietcombank.</li>
    <li>Je rekeningnummer en de servicecode voor een overschrijving naar een rekening.</li>
    <li>De valuta (Vietnamese dong) en het land (Vietnam).</li>
    <li>Bij een dynamische code het bedrag.</li>
    <li>Het transactie-ID in het referentieveld en de omschrijving, als je die toevoegt.</li>
    <li>Een controlesom, zodat bankapps kunnen zien of de code beschadigd of gewijzigd is.</li>
</ul>

<h2>Tips</h2>
<ul>
    <li>Scan een nieuwe code altijd eerst met je eigen bankapp en controleer de rekeninghouder die wordt getoond.</li>
    <li>Gebruik het rekeningnummer uit je bankapp, niet je kaartnummer.</li>
    <li>Houd omschrijvingen kort en zonder accenten. Accenten worden automatisch verwijderd.</li>
    <li>Als je een statische code print voor bij de kassa, maak hem dan minstens 3 cm breed en houd hem vlak en schoon.</li>
</ul>
