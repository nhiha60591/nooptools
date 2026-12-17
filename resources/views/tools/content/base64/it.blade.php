{{-- base64 page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Codifica e decodifica Base64</h2>
<p>Base64 rappresenta qualsiasi dato usando solo lettere, cifre, <code>+</code> e <code>/</code>, così può viaggiare in sicurezza attraverso email, JSON, URL e intestazioni HTTP. Usa questo strumento per codificare un testo in Base64 o per decodificare una stringa Base64 e riportarla al testo originale.</p>

<h2>Cosa puoi fare con questo strumento?</h2>
<ul>
    <li>Codificare un testo in Base64 e decodificare Base64 in testo, con supporto completo a UTF-8 per accenti, emoji e alfabeti non latini.</li>
    <li>Usare la variante sicura per URL, che scrive <code>-</code> e <code>_</code> al posto di <code>+</code> e <code>/</code>, utile per URL e JWT.</li>
    <li>Fare clic su Scambia per decodificare ciò che hai appena codificato, o viceversa.</li>
</ul>

<h2>Come codificare o decodificare Base64</h2>
<ol>
    <li>Incolla il testo o la stringa Base64 nel riquadro Input.</li>
    <li>Scegli Codifica o Decodifica e attiva URL-safe se ti serve.</li>
    <li>Copia il risultato.</li>
</ol>

<h2>Base64 non è crittografia</h2>
<p>Chiunque può decodificare Base64, quindi non usarlo mai per nascondere password o segreti. Inoltre aumenta le dimensioni dei dati di circa un terzo: ogni 3 byte diventano 4 caratteri.</p>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
