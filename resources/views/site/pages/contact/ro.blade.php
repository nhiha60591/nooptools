{{-- contact page content (ro). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Citim fiecare mesaj. Cel mai rapid ne găsești prin e-mail:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Ce să incluzi</h2>
<ul>
    <li><strong>Raportări de erori:</strong> adresa instrumentului, ce ai introdus, ce te așteptai și ce s-a întâmplat. Te rugăm să nu incluzi date sensibile.</li>
    <li><strong>Corecturi de traducere:</strong> pagina, limba și formularea propusă.</li>
    <li><strong>Idei de instrumente:</strong> ce încerci să faci și cum o faci în prezent.</li>
    <li><strong>Solicitări privind confidențialitatea:</strong> adresa de e-mail a contului, dacă ai unul, și ce vrei să facem. Vezi <a href="{{ route('site.privacy') }}">Politica de confidențialitate</a> pentru drepturile tale.</li>
</ul>

<p>De obicei răspundem în câteva zile lucrătoare. Putem răspunde în engleză și e posibil să folosim instrumente de traducere pentru a răspunde în alte limbi.</p>
