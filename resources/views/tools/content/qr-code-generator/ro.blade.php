{{-- qr-code-generator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Creează un cod QR din orice text</h2>
<p>Un cod QR este un cod de bare pătrat pe care îl pot citi camerele telefoanelor. Prin scanare se deschide un site web, te conectezi la o rețea Wi-Fi, salvezi un contact sau afișezi un mesaj. Scrie sau lipește conținutul și codul QR apare imediat, gata de descărcat.</p>
<p>Codurile sunt statice: conținutul tău este stocat chiar în model. Nu expiră niciodată, nu au limită de scanări și nu trimit oamenii printr-un link de urmărire. Totul se face în browser, așa că nimic din ce scrii nu este trimis pe serverele noastre.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>Lipește un link sau scrie textul în stânga. Pentru Wi-Fi, contacte și altele, folosește unul dintre formatele de mai jos.</li>
    <li>Alege <strong>SVG</strong> pentru tipar și programe de design sau <strong>PNG</strong> pentru documente, conversații și site-uri web.</li>
    <li>Setează <strong>Dimensiunea (px)</strong> și <strong>Marginea</strong> din jurul codului.</li>
    <li>Personalizează-l: alege formele pentru <strong>Puncte</strong>, <strong>Colțuri</strong> și <strong>Puncte din colțuri</strong>, selectează <strong>Culoarea</strong> și <strong>Fundalul</strong> și adaugă <strong>Logoul</strong>, dacă vrei.</li>
    <li>Apasă <strong>Descarcă</strong> pentru a salva imaginea sau <strong>Copiază</strong> pentru a copia codul SVG sau data URL-ul PNG.</li>
    <li>Scanează codul cu telefonul înainte să îl printezi sau să îl distribui.</li>
</ol>

<h2>Ce poți pune într-un cod QR</h2>
<p>Telefoanele recunosc aceste formate și oferă acțiunea potrivită, de exemplu conectarea la rețea sau apelarea numărului.</p>
<table>
    <thead>
        <tr><th>Tip</th><th>Text de introdus</th></tr>
    </thead>
    <tbody>
        <tr><td>Site web</td><td><code>https://example.com</code></td></tr>
        <tr><td>Rețea Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-mail</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Apel telefonic</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Mesaj text</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Locație</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Carte de vizită</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Text simplu</td><td>Orice text, în orice limbă</td></tr>
    </tbody>
</table>
<p>Pentru Wi-Fi, folosește <code>T:WPA</code> pentru rețelele WPA și WPA2, <code>T:WEP</code> pentru cele mai vechi sau <code>T:nopass</code> pentru o rețea deschisă. Pune o bară inversă înaintea oricărui <code>;</code>, <code>,</code>, <code>:</code> sau <code>\</code> din numele rețelei sau din parolă.</p>

<h2>Personalizează codul QR</h2>
<table>
    <thead>
        <tr><th>Opțiune</th><th>Variante</th></tr>
    </thead>
    <tbody>
        <tr><td>Puncte</td><td>Pătrat, Rotunjit (punctele vecine se unesc în forme netede) sau Puncte (puncte rotunde)</td></tr>
        <tr><td>Colțuri</td><td>Pătrat, Rotunjit sau Cerc pentru cele trei pătrate mari din colțuri</td></tr>
        <tr><td>Puncte din colțuri</td><td>Pătrat, Rotunjit sau Cerc pentru punctul din interiorul fiecărui pătrat din colț</td></tr>
        <tr><td>Fundal transparent</td><td>Lasă fundalul gol, astfel încât să poți plasa codul pe propriul design</td></tr>
        <tr><td>Logo</td><td>O imagine de pe dispozitivul tău, plasată în mijloc pe un mic fundal; <strong>Dimensiunea logoului (%)</strong> stabilește lățimea acestuia</td></tr>
    </tbody>
</table>
<p>Când adaugi un logo, codul folosește întotdeauna corecție de erori ridicată, astfel încât poate fi citit chiar dacă logoul acoperă o parte din el. Logoul tău este citit în browser și nu este încărcat nicăieri.</p>

<h2>Niveluri de corecție a erorilor</h2>
<p>Codurile QR stochează date suplimentare de recuperare, deci pot fi citite chiar dacă o parte din cod este deteriorată sau acoperită. Un nivel mai ridicat este mai robust, dar face codul mai dens.</p>
<table>
    <thead>
        <tr><th>Nivel</th><th>Poate recupera</th><th>Ideal pentru</th></tr>
    </thead>
    <tbody>
        <tr><td>Scăzut</td><td>Aproximativ 7%</td><td>Texte lungi afișate pe ecran</td></tr>
        <tr><td>Mediu</td><td>Aproximativ 15%</td><td>Majoritatea utilizărilor</td></tr>
        <tr><td>Quartile</td><td>Aproximativ 25%</td><td>Coduri tipărite care se pot uza</td></tr>
        <tr><td>Ridicat</td><td>Aproximativ 30%</td><td>Tipărituri mici, suprafețe rugoase sau un logo deasupra</td></tr>
    </tbody>
</table>

<h2>Sfaturi pentru coduri care se scanează de fiecare dată</h2>
<ul>
    <li>Păstrează un contrast puternic: cod închis la culoare pe fundal deschis. Codurile inversate sau palide nu funcționează pe multe telefoane.</li>
    <li>Cu fundal transparent, plasează codul pe o zonă deschisă și uniformă, nu pe o fotografie sau pe o culoare închisă.</li>
    <li>Lasă o margine de cel puțin 4 module în jurul codului. Scanerele au nevoie de această zonă liberă ca să îl găsească.</li>
    <li>Printează-l cu o lățime de cel puțin 2 cm și mai mare dacă oamenii îl vor scana de la distanță.</li>
    <li>Un conținut mai scurt produce un cod mai simplu. Folosește un link scurt în loc de un URL lung cu parametri de urmărire.</li>
    <li>Folosește SVG când printezi în format mare, ca marginile să rămână clare.</li>
</ul>
