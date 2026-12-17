{{-- base64 page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Base64 coderen en decoderen</h2>
<p>Base64 schrijft elke data uitsluitend met letters, cijfers, <code>+</code> en <code>/</code>, zodat die veilig kan reizen via e-mail, JSON, URL's en HTTP-headers. Gebruik deze tool om tekst naar Base64 te coderen of een Base64-string terug naar tekst te decoderen.</p>

<h2>Wat kun je met deze tool doen?</h2>
<ul>
    <li>Tekst naar Base64 coderen en Base64 naar tekst decoderen, met volledige UTF-8-ondersteuning voor accenten, emoji en niet-Latijnse schriften.</li>
    <li>Gebruik de URL-veilige variant, die <code>-</code> en <code>_</code> schrijft in plaats van <code>+</code> en <code>/</code>, voor URL's en JWT's.</li>
    <li>Klik op Wisselen om te decoderen wat je net hebt gecodeerd, of andersom.</li>
</ul>

<h2>Zo codeer of decodeer je Base64</h2>
<ol>
    <li>Plak je tekst of Base64-string in het invoerveld.</li>
    <li>Kies Coderen of Decoderen, en zet URL-veilig aan als je dat nodig hebt.</li>
    <li>Kopieer het resultaat.</li>
</ol>

<h2>Base64 is geen versleuteling</h2>
<p>Iedereen kan Base64 decoderen, gebruik het dus nooit om wachtwoorden of geheimen te verbergen. Bovendien wordt de data ongeveer een derde groter: elke 3 bytes worden 4 tekens.</p>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
