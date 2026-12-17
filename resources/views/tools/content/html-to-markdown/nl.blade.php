{{-- html-to-markdown page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML naar Markdown converteren</h2>
<p>Deze converter zet HTML om in leesbare Markdown. Plak een webpagina, een e-mailsjabloon of een export uit een CMS en krijg Markdown die je direct kunt gebruiken in een README, een statische site-generator zoals Hugo of Jekyll, een wiki of een documentatiesite.</p>

<h2>Wat kun je met deze converter doen?</h2>
<ul>
    <li>Koppen, alinea's, vet, cursief, links, afbeeldingen, citaten en codeblokken omzetten.</li>
    <li>Geneste ongeordende en geordende lijsten behouden, met de juiste inspringing.</li>
    <li>Kiezen tussen CommonMark of GitHub Flavored Markdown (GFM). GFM voegt tabellen, doorhalen en takenlijsten toe.</li>
    <li>Een .html-bestand van je computer openen en daarna het resultaat kopiëren of downloaden als .md-bestand.</li>
    <li>Gebruiken op Windows, macOS, Linux, Android en iOS in elke moderne browser.</li>
</ul>

<h2>Zo zet je HTML om naar Markdown</h2>
<ol>
    <li>Plak je HTML in het invoerveld, of klik op Bestand openen om een .html-bestand te laden.</li>
    <li>Kies een Markdown-variant: GitHub Flavored voor tabellen en takenlijsten, CommonMark voor de strikte standaard.</li>
    <li>De Markdown verschijnt terwijl je typt in het uitvoerveld.</li>
    <li>Klik op Kopiëren om het te kopiëren, of op Downloaden om het op te slaan als .md-bestand.</li>
</ol>

<h2>Hoe werkt het?</h2>
<p>Je HTML wordt verwerkt door de eigen HTML-parser van je browser, dezelfde die webpagina's weergeeft. Zelfs rommelige of onvolledige code wordt daardoor gelezen zoals een browser dat zou doen. Scripts, stijlen en formulieren worden genegeerd, en er wordt nooit iets uitgevoerd of gedownload.</p>
<p>De conversie gebeurt volledig op je eigen apparaat. Je HTML wordt nooit naar onze servers geüpload.</p>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />
