{{-- roi-calculator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>A meritat?</h2>
<p>Rentabilitatea investiției (ROI) arată cât a câștigat o investiție în comparație cu cât a costat. Introdu suma pe care ai investit-o și suma pe care ai recuperat-o ca să vezi câștigul, ROI-ul și multiplul banilor. Adaugă perioada de deținere ca să vezi ROI-ul anualizat și să poți compara investiții de durate diferite.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>Introdu <strong>Suma investită</strong>, inclusiv comisioanele.</li>
    <li>Introdu <strong>Suma recuperată</strong>: prețul de vânzare sau valoarea curentă, plus eventualele venituri încasate.</li>
    <li>Opțional, introdu <strong>Ani de deținere</strong>.</li>
    <li>Citește rezultatul. Se actualizează pe măsură ce tastezi.</li>
</ol>

<h2>Formulele</h2>
<table>
    <thead>
        <tr><th>Rezultat</th><th>Formulă</th></tr>
    </thead>
    <tbody>
        <tr><td>Câștig</td><td>recuperat − investit</td></tr>
        <tr><td>ROI</td><td>(recuperat − investit) ÷ investit</td></tr>
        <tr><td>ROI anualizat</td><td>(recuperat ÷ investit)<sup>1 ÷ ani</sup> − 1</td></tr>
        <tr><td>Multiplu al banilor</td><td>recuperat ÷ investit</td></tr>
    </tbody>
</table>

<h2>Exemplu concret</h2>
<p>Investești 10.000,00 și primești înapoi 15.000,00 după 3 ani. Câștigul este de 5.000,00, adică un ROI de 50%, care înseamnă 14,47% pe an în formă anualizată.</p>
<x-calculator-example :tool="$tool" />

<h2>De ce contează ROI-ul anualizat</h2>
<p>Un randament de 50% sună mai bine decât unul de 30%, dar nu și dacă a durat zece ani în loc de doi. ROI-ul anualizat le aduce pe amândouă la aceeași scară anuală: 50% în 10 ani înseamnă aproximativ 4,1% pe an, în timp ce 30% în 2 ani înseamnă aproximativ 14% pe an.</p>
