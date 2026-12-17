{{-- html-to-jsx page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Trasforma HTML in JSX per React</h2>
<p>Copiare markup da un template, da uno strumento di design o da una vecchia pagina in un componente React significa correggere a mano decine di attributi. Incolla qui l'HTML e ottieni JSX pronto da inserire direttamente in un componente.</p>

<h2>Cosa puoi fare?</h2>
<ul>
    <li>Rinominare gli attributi: <code>class</code> in <code>className</code>, <code>for</code> in <code>htmlFor</code>, <code>tabindex</code> in <code>tabIndex</code> e altri ancora.</li>
    <li>Trasformare gli stili inline in oggetti style.</li>
    <li>Chiudere automaticamente i tag void come <code>&lt;img /&gt;</code> e <code>&lt;input /&gt;</code>.</li>
    <li>Racchiudere più elementi radice in un fragment, oppure in un intero componente.</li>
</ul>

<h2>Come si usa</h2>
<ol>
    <li>Incolla l'HTML nel riquadro Input.</li>
    <li>Attiva Racchiudi in componente se vuoi un componente già pronto.</li>
    <li>Copia il JSX nel tuo progetto.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
