{{-- savings-goal-calculator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Transformă un obiectiv într-un plan lunar</h2>
<p>Fie că este avansul pentru o casă, o mașină sau un fond de urgență, introdu cât ai nevoie, cât ai economisit deja, rata dobânzii și când îți trebuie banii. Vezi cât trebuie să pui deoparte în fiecare lună ca să ajungi acolo.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>Introdu <strong>Obiectivul de economisire</strong> și <strong>Economiile actuale</strong>.</li>
    <li>Introdu <strong>Rata anuală a dobânzii</strong> pe care o obțin economiile tale. Folosește 0% pentru bani în numerar.</li>
    <li>Introdu <strong>Anii pentru atingerea obiectivului</strong>.</li>
    <li>Citește depunerea lunară. Se actualizează pe măsură ce scrii.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Rezultat</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Creștere lunară (g)</td><td>1 + rata ÷ 12</td></tr>
        <tr><td>Încă necesar</td><td>obiectiv − economii actuale × g<sup>n</sup></td></tr>
        <tr><td>Depunere lunară</td><td>încă necesar × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n este numărul de luni. Fără dobândă, depunerea lunară este pur și simplu suma încă necesară ÷ n.</p>

<h2>Exemplu rezolvat</h2>
<p>Pentru a ajunge la 50.000,00 în 5 ani, cu 5.000,00 economisiți la o dobândă de 4%, trebuie să depui 662,08 pe lună. Depui în total 39.724,61, iar dobânda adaugă 5.275,39.</p>
<x-calculator-example :tool="$tool" />

<h2>Ține-te de plan</h2>
<ul>
    <li><strong>Automatizează.</strong> Setează un transfer permanent în ziua salariului, astfel încât banii să fie puși deoparte înainte să îi poți cheltui.</li>
    <li><strong>Acordă-i mai mult timp.</strong> Un an în plus reduce depunerea lunară și lasă dobânda să facă mai mult din muncă.</li>
    <li><strong>Verifică din nou.</strong> Când se schimbă rata sau economiile, introdu noile valori pentru a păstra planul pe drumul cel bun.</li>
</ul>
