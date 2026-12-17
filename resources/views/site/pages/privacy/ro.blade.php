{{-- privacy page content (ro). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Această politică explică ce informații colectează {{ config('app.name') }} („noi”) când folosești {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} („site-ul”), de ce le colectăm și ce opțiuni ai.</p>

<h2>Pe scurt</h2>
<ul>
    <li>Instrumentele rulează în browserul tău. <strong>Ce scrii, lipești sau deschizi într-un instrument este procesat pe dispozitivul tău și nu este trimis niciodată la serverele noastre.</strong></li>
    <li>Cu acordul tău acolo unde legea o cere, folosim Google Analytics pentru a număra vizitele și a vedea ce instrumente sunt folosite.</li>
    <li>Dacă îți creezi un cont, păstrăm datele necesare pentru a-l administra.</li>
    <li>Nu vindem informațiile tale personale.</li>
</ul>

<h2>Datele introduse în instrumente</h2>
<p>Textul, fișierele, imaginile și setările introduse într-un instrument sunt procesate de cod care rulează în browserul tău. Nu le încărcăm, nu le stocăm și nu le înregistrăm. Unele instrumente păstrează intrarea recentă sau preferințele în stocarea locală a browserului, ca să le regăsești când revii; le poți șterge oricând din setările browserului.</p>

<h2>Informații colectate automat</h2>
<h3>Jurnalele serverului</h3>
<p>Ca majoritatea site-urilor, infrastructura noastră de găzduire înregistrează informații de bază despre cereri, precum adresa IP, tipul de browser, pagina solicitată și ora cererii. Le folosim pentru a menține site-ul sigur și funcțional și le păstrăm doar cât este necesar în aceste scopuri.</p>

<h3>Statistici</h3>
<p>Folosim Google Analytics, încărcat prin Google Tag Manager, pentru a înțelege cum este folosit site-ul: de exemplu, ce pagini sunt vizitate, de unde vin aproximativ vizitatorii și ce tip de dispozitiv folosesc. Asta ne ajută să decidem ce instrumente să îmbunătățim. Google Analytics nu primește conținutul introdus în instrumente.</p>
<p>Vizitatorii din Spațiul Economic European, Regatul Unit și Elveția nu sunt urmăriți cu cookie-uri de analiză decât dacă le acceptă în bannerul nostru de cookie-uri. Oricine poate accepta sau refuza cookie-urile de analiză în banner și își poate schimba alegerea ulterior prin linkul „Setări cookie” din subsolul paginii. Dacă sunt refuzate, Google poate primi în continuare semnale de bază, fără cookie-uri, care nu te identifică. Află mai multe despre <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">modul în care Google folosește informațiile de pe site-urile care îi folosesc serviciile</a>.</p>

<h2>Cookie-uri și stocare locală</h2>
<table>
    <thead>
        <tr><th>Nume</th><th>Scop</th><th>Tip</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Reține limba aleasă</td><td>Necesar</td></tr>
        <tr><td>Sesiune și <code>XSRF-TOKEN</code></td><td>Te mențin autentificat și protejează formularele împotriva falsificării</td><td>Necesar</td></tr>
        <tr><td>Aspect, alegerea privind cookie-urile și setările instrumentelor (stocare locală)</td><td>Rețin modul întunecat, alegerea privind cookie-urile și preferințele</td><td>Necesar</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: distinge vizitatorii și sesiunile</td><td>Analiză, doar cu acord acolo unde este necesar</td></tr>
    </tbody>
</table>

<h2>Conturi</h2>
<p>Poți folosi toate instrumentele fără cont. Dacă te înregistrezi, păstrăm numele, adresa de e-mail, o parolă protejată prin hash securizat și, dacă le activezi, datele pentru autentificarea în doi pași și cheile de acces. Folosim aceste informații doar pentru a-ți oferi contul, a-l proteja și a-ți trimite mesaje despre el, precum verificarea e-mailului și resetarea parolei. Îți poți șterge contul oricând din setări, iar aceste informații vor fi eliminate.</p>

<h2>Temeiuri legale</h2>
<p>Acolo unde se aplică GDPR sau legi similare, ne bazăm pe consimțământul tău pentru cookie-urile de analiză, pe executarea acordului cu tine pentru conturi și pe interesul nostru legitim de a menține site-ul sigur și funcțional pentru jurnalele serverului și cookie-urile necesare.</p>

<h2>Partajare</h2>
<p>Partajăm informații doar cu furnizorii care ne ajută să administrăm site-ul, precum furnizorul de găzduire, serviciul de trimitere e-mail și Google pentru statistici, și doar în măsura necesară serviciilor lor. Putem dezvălui informații și dacă legea o cere. Nu vindem și nu închiriem informații personale. Unii furnizori pot prelucra date în afara țării tale, cu garanțiile cerute de legea aplicabilă.</p>

<h2>Păstrare</h2>
<p>Informațiile contului sunt păstrate până când îți ștergi contul. Jurnalele serverului sunt păstrate o perioadă limitată pentru securitate și depanare. Datele statistice sunt păstrate conform perioadei setate în Google Analytics.</p>

<h2>Drepturile tale</h2>
<p>În funcție de locul în care trăiești, poți avea dreptul să accesezi, să rectifici, să ștergi sau să exporți informațiile personale, să te opui utilizării lor sau să o restricționezi și să îți retragi oricând consimțământul. Poți depune și o plângere la autoritatea locală de protecție a datelor. Pentru o solicitare, scrie-ne la <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Copii</h2>
<p>Site-ul nu se adresează copiilor sub 13 ani, sau sub 16 ani acolo unde legea locală stabilește o vârstă mai mare, și nu colectăm cu bună știință informațiile lor personale. Conturile nu le sunt destinate.</p>

<h2>Modificări ale acestei politici</h2>
<p>Putem actualiza această politică pe măsură ce site-ul se schimbă. Vom modifica data „Ultimei actualizări” din partea de sus și, pentru schimbări importante, vom depune eforturi rezonabile să te anunțăm.</p>

<h2>Contact</h2>
<p>Ai întrebări despre această politică? Scrie la <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Dacă o traducere a acestei politici diferă de versiunea în engleză, prevalează versiunea în engleză.</p>
