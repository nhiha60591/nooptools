{{-- encrypt-decrypt page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cifra e decifra testo con una password</h2>
<p>Devi inviare un appunto, una chiave o un messaggio privato su un canale non sicuro? Cifralo qui con una password, invia il risultato e condividi la password con un altro mezzo. L'altra persona lo decifra in questa pagina.</p>

<h2>Come funziona?</h2>
<ul>
    <li>Il testo viene cifrato con AES-256-GCM, uno standard moderno che rileva anche le manomissioni.</li>
    <li>La chiave viene generata dalla tua password con PBKDF2-SHA-256 e 250.000 iterazioni.</li>
    <li>Ogni volta vengono aggiunti un salt e un IV casuali, quindi lo stesso testo produce un risultato diverso.</li>
    <li>Tutto avviene nel tuo browser: né il testo né la password vengono inviati a nessun server.</li>
</ul>

<h2>Come cifrare un testo</h2>
<ol>
    <li>Scegli Cifra e inserisci una password robusta.</li>
    <li>Incolla il testo nel riquadro Input.</li>
    <li>Copia il testo cifrato. Per leggerlo, scegli Decifra, inserisci la stessa password e incollalo.</li>
</ol>
