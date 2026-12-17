{{-- binary-to-text page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converti codici binari e ASCII in testo</h2>
<p>I computer memorizzano il testo sotto forma di numeri. Questo strumento riporta quei numeri a testo leggibile, oppure trasforma il testo in codici binari, esadecimali, ottali o decimali, utili per enigmi, lezioni e debug.</p>

<h2>Cosa puoi fare con questo convertitore?</h2>
<ul>
    <li>Decodificare il binario come <code>01001000 01101001</code> in testo.</li>
    <li>Trasformare codici ASCII come <code>72 101 108 108 111</code> in parole.</li>
    <li>Codificare il testo come binario, esadecimale, ottale o decimale.</li>
    <li>Incollare byte separati da spazi, virgole o senza alcun separatore.</li>
    <li>Usare qualsiasi lingua ed emoji: i byte vengono letti come UTF-8.</li>
</ul>

<h2>Come convertire il binario in testo</h2>
<ol>
    <li>Incolla i codici nel riquadro Input.</li>
    <li>Scegli il formato: Binario, Esadecimale, Decimale o Ottale.</li>
    <li>Usa Scambia per trasformare il testo di nuovo in codici.</li>
</ol>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
