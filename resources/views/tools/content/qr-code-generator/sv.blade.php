{{-- qr-code-generator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Skapa en QR-kod av valfri text</h2>
<p>En QR-kod är en kvadratisk streckkod som mobilkameror kan läsa. När du skannar den öppnas en webbplats, du ansluter till ett Wi-Fi-nätverk, sparar en kontakt eller visar ett meddelande. Skriv eller klistra in ditt innehåll så visas QR-koden direkt, redo att laddas ner.</p>
<p>Koderna är statiska: innehållet lagras i själva mönstret. De slutar aldrig att fungera, har ingen gräns för antal skanningar och skickar inte folk via en spårningslänk. Allt skapas i din webbläsare, så ingenting du skriver skickas till våra servrar.</p>

<h2>Så här använder du den</h2>
<ol>
    <li>Klistra in en länk eller skriv din text till vänster. För Wi-Fi, kontakter och mer kan du använda något av formaten nedan.</li>
    <li>Välj <strong>SVG</strong> för tryck och designverktyg, eller <strong>PNG</strong> för dokument, chattar och webbplatser.</li>
    <li>Ange <strong>Storlek (px)</strong> och <strong>Marginal</strong> runt koden.</li>
    <li>Anpassa utseendet: välj former för <strong>Punkter</strong>, <strong>Hörn</strong> och <strong>Hörnpunkter</strong>, välj <strong>Färg</strong> och <strong>Bakgrund</strong> och lägg till din <strong>Logotyp</strong> om du vill.</li>
    <li>Klicka på <strong>Ladda ner</strong> för att spara bilden, eller på <strong>Kopiera</strong> för att kopiera SVG-koden eller PNG-datawebbadressen.</li>
    <li>Skanna koden med mobilen innan du skriver ut eller delar den.</li>
</ol>

<h2>Vad kan du lägga i en QR-kod?</h2>
<p>Mobiler känner igen de här formaten och erbjuder rätt åtgärd, till exempel att ansluta till nätverket eller ringa numret.</p>
<table>
    <thead>
        <tr><th>Typ</th><th>Text att ange</th></tr>
    </thead>
    <tbody>
        <tr><td>Webbplats</td><td><code>https://example.com</code></td></tr>
        <tr><td>Wi-Fi-nätverk</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-post</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Telefonsamtal</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Sms</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Plats</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Kontaktkort</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Vanlig text</td><td>Valfri text, på valfritt språk</td></tr>
    </tbody>
</table>
<p>För Wi-Fi använder du <code>T:WPA</code> för WPA- och WPA2-nätverk, <code>T:WEP</code> för äldre nätverk eller <code>T:nopass</code> för ett öppet nätverk. Sätt ett omvänt snedstreck före varje <code>;</code>, <code>,</code>, <code>:</code> eller <code>\</code> i nätverksnamnet eller lösenordet.</p>

<h2>Anpassa din QR-kod</h2>
<table>
    <thead>
        <tr><th>Alternativ</th><th>Val</th></tr>
    </thead>
    <tbody>
        <tr><td>Punkter</td><td>Fyrkantiga, Rundade (intilliggande punkter smälter ihop till mjuka former) eller Punkter (runda punkter)</td></tr>
        <tr><td>Hörn</td><td>Fyrkantiga, Rundade eller Cirkel för de tre stora kvadraterna i hörnen</td></tr>
        <tr><td>Hörnpunkter</td><td>Fyrkantiga, Rundade eller Cirkel för punkten inuti varje hörnkvadrat</td></tr>
        <tr><td>Genomskinlig bakgrund</td><td>Lämnar bakgrunden tom, så att du kan placera koden på din egen design</td></tr>
        <tr><td>Logotyp</td><td>En bild från din enhet, placerad i mitten på en liten platta; med <strong>Logotypens storlek (%)</strong> anger du hur bred den är</td></tr>
    </tbody>
</table>
<p>När du lägger till en logotyp använder koden alltid hög felkorrigering, så att den går att läsa även om logotypen täcker en del av den. Din logotyp läses i webbläsaren och laddas aldrig upp.</p>

<h2>Nivåer av felkorrigering</h2>
<p>QR-koder lagrar extra återställningsdata, så att de går att läsa även när en del av koden är skadad eller övertäckt. En högre nivå är mer motståndskraftig men gör koden tätare.</p>
<table>
    <thead>
        <tr><th>Nivå</th><th>Kan återställa</th><th>Passar bäst för</th></tr>
    </thead>
    <tbody>
        <tr><td>Låg</td><td>Cirka 7 %</td><td>Lång text som visas på skärmar</td></tr>
        <tr><td>Medel</td><td>Cirka 15 %</td><td>De flesta användningsområden</td></tr>
        <tr><td>Kvartil</td><td>Cirka 25 %</td><td>Utskrivna koder som kan bli slitna</td></tr>
        <tr><td>Hög</td><td>Cirka 30 %</td><td>Små tryck, skrovliga ytor eller en logotyp ovanpå</td></tr>
    </tbody>
</table>

<h2>Tips för koder som alltid går att skanna</h2>
<ul>
    <li>Behåll stark kontrast: en mörk kod mot en ljus bakgrund. Inverterade eller bleka koder fungerar inte på många mobiler.</li>
    <li>Med genomskinlig bakgrund bör du placera koden på en ljus, enkel yta, inte på ett foto eller en mörk färg.</li>
    <li>Lämna en marginal på minst 4 moduler runt koden. Skannrar behöver den tysta zonen för att hitta koden.</li>
    <li>Skriv ut den minst 2 cm bred, och större om folk ska skanna den på avstånd.</li>
    <li>Kortare innehåll ger en enklare kod. Använd en kort länk i stället för en lång webbadress med spårningsparametrar.</li>
    <li>Använd SVG när du skriver ut stort, så att kanterna förblir skarpa.</li>
</ul>
