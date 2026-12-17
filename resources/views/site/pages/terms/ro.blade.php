{{-- terms page content (ro). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Acești termeni se aplică utilizării {{ config('app.name') }} („site-ul”) și a instrumentelor sale. Folosind site-ul, ești de acord cu ei. Dacă nu ești de acord, te rugăm să nu folosești site-ul.</p>

<h2>Utilizarea instrumentelor</h2>
<p>Instrumentele sunt gratuite pentru uz personal și comercial. Îți păstrezi toate drepturile asupra conținutului introdus într-un instrument și asupra rezultatelor. Deoarece instrumentele rulează în browser, ești responsabil pentru datele pe care alegi să le procesezi.</p>

<h2>Utilizare acceptabilă</h2>
<p>Te rugăm să nu:</p>
<ul>
    <li>folosești site-ul pentru a încălca legea sau drepturile altora;</li>
    <li>încerci să perturbi, să supraîncarci sau să accesezi neautorizat site-ul ori infrastructura sa;</li>
    <li>extragi sau copiezi site-ul la o scară care îi afectează disponibilitatea ori să prezinți paginile sale ca fiind ale tale.</li>
</ul>

<h2>Conturi</h2>
<p>Dacă îți creezi un cont, păstrează-ți datele de autentificare în siguranță și anunță-ne dacă bănuiești că altcineva l-a folosit. Ești responsabil pentru activitatea din contul tău. Putem suspenda sau închide conturile care încalcă acești termeni. Îți poți șterge contul oricând din setări.</p>

<h2>Rezultatele sunt oferite „ca atare”</h2>
<p>Ne străduim ca instrumentele să fie exacte, dar conversiile, calculele, valorile generate și alte rezultate pot conține erori. Verifică rezultatele importante înainte să te bazezi pe ele, mai ales pentru decizii financiare, juridice, medicale, de siguranță sau de securitate. Valorile generatoarelor, precum parolele și identificatorii, sunt produse de browserul tău; apreciază singur dacă îți îndeplinesc cerințele de securitate.</p>
<p>Site-ul și instrumentele sunt oferite „ca atare” și „în măsura disponibilității”, fără garanții de niciun fel, exprese sau implicite, inclusiv de exactitate, adecvare pentru un anumit scop și neîncălcare a drepturilor.</p>

<h2>Limitarea răspunderii</h2>
<p>În măsura maximă permisă de lege, {{ config('app.name') }} nu răspunde pentru daune indirecte, incidentale, speciale, consecutive sau punitive ori pentru pierderi de date, profit sau venituri rezultate din folosirea sau imposibilitatea folosirii site-ului ori a instrumentelor. Nimic din acești termeni nu limitează răspunderea care nu poate fi limitată conform legii aplicabile.</p>

<h2>Conținutul nostru</h2>
<p>Designul, textele, codul și marca site-ului aparțin {{ config('app.name') }} și licențiatorilor săi. Poți pune link către orice pagină a site-ului.</p>

<h2>Linkuri și servicii terțe</h2>
<p>Site-ul poate avea linkuri către alte site-uri și folosește servicii terțe descrise în <a href="{{ route('site.privacy') }}">Politica de confidențialitate</a>. Nu suntem responsabili pentru conținutul sau practicile altor site-uri.</p>

<h2>Modificări</h2>
<p>Putem modifica site-ul, adăuga sau elimina instrumente și actualiza acești termeni. Când îi actualizăm, schimbăm data „Ultimei actualizări” din partea de sus. Dacă folosești în continuare site-ul după o modificare, accepți termenii actualizați.</p>

<h2>Contact</h2>
<p>Ai întrebări despre acești termeni? Scrie la <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Dacă o traducere a acestor termeni diferă de versiunea în engleză, prevalează versiunea în engleză.</p>
