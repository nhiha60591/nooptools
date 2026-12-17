{{-- hash-generator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Genera hash MD5, SHA-1, SHA-256 e SHA-512</h2>
<p>Una funzione di hash trasforma qualsiasi testo in un'impronta digitale di lunghezza fissa. Lo stesso input produce sempre lo stesso hash, e anche la modifica di una sola lettera ne genera uno completamente diverso. Usa gli hash per confrontare file e stringhe, verificare i download o creare chiavi di cache.</p>

<h2>Cosa puoi fare con questo generatore di hash?</h2>
<ul>
    <li>Ottieni MD5, SHA-1, SHA-256, SHA-384 e SHA-512 del tuo testo in una sola volta.</li>
    <li>Calcola l'hash di qualsiasi lingua ed emoji: il testo viene prima codificato in UTF-8, come fa la maggior parte dei linguaggi di programmazione.</li>
    <li>Mostra gli hash in esadecimale minuscolo o maiuscolo.</li>
</ul>

<h2>Come generare un hash</h2>
<ol>
    <li>Incolla il tuo testo nel riquadro Input, oppure fai clic su Apri file.</li>
    <li>Copia l'hash che ti serve dal riquadro Output.</li>
</ol>

<h2>Quale hash dovrei usare?</h2>
<p>Usa SHA-256 o un algoritmo più robusto per qualsiasi cosa legata alla sicurezza. MD5 e SHA-1 non sono più sicuri a fini di sicurezza, ma restano validi come checksum rapidi. Per memorizzare le password, non usare da solo nessuno di questi hash: utilizza un algoritmo lento pensato per le password, come bcrypt o Argon2.</p>

<h2>Esempio</h2>
<x-tool-example :tool="$tool" />
