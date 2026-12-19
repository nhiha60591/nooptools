{{-- about page content (ro). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} este o colecție de instrumente mici și gratuite pentru sarcini de zi cu zi: formatarea și validarea codului, conversia unităților, culorilor și datelor, codificarea și decodificarea datelor, generarea de valori de test și curățarea textului.</p>
<p>{{ config('app.name') }} (scris și Noop Tools) este un proiect independent. Nu este afiliat cu nopTools sau nopCommerce.</p>

<h2>Gândite să nu te încurce</h2>
<ul>
    <li><strong>Rapide.</strong> Fiecare instrument se deschide instantaneu și se actualizează pe măsură ce scrii. Nimic de instalat, niciun cont de creat.</li>
    <li><strong>Gratuite.</strong> Toate instrumentele sunt gratuite, fără limită de utilizare.</li>
    <li><strong>În multe limbi.</strong> Site-ul este tradus în {{ count(config('app.supported_locales')) }} de limbi, ca mai mulți oameni să-l poată folosi în limba lor.</li>
</ul>

<h2>Confidențialitate încă din proiectare</h2>
<p>Instrumentele rulează în întregime în browserul tău. Textul, fișierele și valorile pe care le introduci sunt procesate pe propriul dispozitiv și nu sunt niciodată încărcate pe serverele noastre. Așa că le poți folosi în siguranță cu cod, jurnale și alte date pe care preferi să nu le împarți.</p>
<p>Folosim Google Analytics, doar cu acordul tău acolo unde legea o cere, ca să aflăm ce instrumente sunt utile. <a href="{{ route('site.privacy') }}">Politica de confidențialitate</a> explică exact ce se colectează.</p>

<h2>Ia legătura cu noi</h2>
<p>Ai găsit o eroare, o traducere stângace sau ai o idee pentru un instrument nou? Scrie-ne pe <a href="{{ route('site.contact') }}">pagina de contact</a>.</p>
