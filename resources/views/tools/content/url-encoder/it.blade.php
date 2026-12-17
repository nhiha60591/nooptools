{{-- url-encoder page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Codifica e decodifica URL</h2>
<p>Gli URL possono contenere solo un insieme limitato di caratteri. Spazi, lettere accentate e simboli come <code>&amp;</code> o <code>=</code> devono essere codificati in percent-encoding: per esempio uno spazio diventa <code>%20</code>. Usa questo strumento per codificare valori da inserire nelle stringhe di query, oppure per decodificare un URL codificato e leggerlo.</p>

<h2>Cosa puoi fare con questo strumento?</h2>
<ul>
    <li>Codificare un singolo valore (componente di un URL) oppure un URL completo.</li>
    <li>Decodificare un testo in percent-encoding, incluso il <code>+</code> usato per gli spazi nei dati dei moduli.</li>
    <li>Codificare o decodificare un elenco: ogni riga viene elaborata separatamente.</li>
    <li>Fai clic su Scambia per annullare l'operazione appena eseguita.</li>
</ul>

<h2>Come codificare o decodificare un URL</h2>
<ol>
    <li>Incolla il testo o l'URL nel riquadro Input.</li>
    <li>Scegli Codifica o Decodifica, e Componente URL oppure URL completo.</li>
    <li>Copia il risultato.</li>
</ol>

<h2>Componente URL o URL completo?</h2>
<p>Scegli <strong>Componente URL</strong> per un valore da inserire all'interno di un URL, come un termine di ricerca: codifica ogni carattere speciale, incluso <code>/</code>, <code>?</code> e <code>&amp;</code>. Scegli <strong>URL completo</strong> per un intero indirizzo: mantiene i caratteri che danno struttura a un URL, così il link continua a funzionare.</p>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
