{{-- html-to-jsx page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Transformă HTML în JSX pentru React</h2>
<p>Copierea markup-ului dintr-un șablon, dintr-un instrument de design sau dintr-o pagină veche într-o componentă React înseamnă corectarea manuală a zecilor de atribute. Lipește HTML-ul aici și obții JSX pe care îl poți introduce direct într-o componentă.</p>

<h2>Ce poți face cu el?</h2>
<ul>
    <li>Redenumești atribute: <code>class</code> în <code>className</code>, <code>for</code> în <code>htmlFor</code>, <code>tabindex</code> în <code>tabIndex</code> și altele.</li>
    <li>Transformi stilurile inline în obiecte style.</li>
    <li>Închizi automat etichetele fără conținut, precum <code>&lt;img /&gt;</code> și <code>&lt;input /&gt;</code>.</li>
    <li>Încadrezi mai multe elemente rădăcină într-un fragment sau într-o componentă întreagă.</li>
</ul>

<h2>Cum se folosește</h2>
<ol>
    <li>Lipește HTML-ul în panoul de intrare (Input).</li>
    <li>Activează Wrap in component dacă vrei o componentă gata făcută.</li>
    <li>Copiază JSX-ul în proiectul tău.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />
