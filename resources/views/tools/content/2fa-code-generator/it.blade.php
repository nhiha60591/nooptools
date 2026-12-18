{{-- 2fa-code-generator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ottieni un codice 2FA dalla tua chiave segreta</h2>
<p>L'autenticazione a due fattori (2FA) richiede un codice di 6 cifre che cambia ogni 30 secondi. Le app di autenticazione generano questo codice a partire da una chiave segreta, e lo stesso fa questo strumento. Incolla la chiave e comparirà il codice attuale, con il conto alla rovescia per il successivo.</p>
<p>Tutto avviene nel tuo browser. Il tuo segreto non viene mai inviato ai nostri server né salvato.</p>

<h2>Come si usa</h2>
<ol>
    <li>Copia la chiave segreta 2FA dal sito che stai configurando, oppure dal tuo backup.</li>
    <li>Incollala a sinistra. Puoi incollare anche un link <code>otpauth://</code>, oppure più chiavi, una per riga.</li>
    <li>Copia il codice prima che il conto alla rovescia termini. Un nuovo codice compare automaticamente.</li>
    <li>Modifica <strong>Cifre</strong>, <strong>Periodo (secondi)</strong> o <strong>Algoritmo</strong> solo se il sito richiede impostazioni non standard.</li>
</ol>

<h2>Cosa puoi incollare</h2>
<table>
    <thead>
        <tr><th>Input</th><th>Esempio</th></tr>
    </thead>
    <tbody>
        <tr><td>Chiave segreta</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Chiave segreta con spazi</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Link otpauth:// da un codice QR</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Le impostazioni contenute in un link <code>otpauth://</code>, come le cifre o il periodo, hanno la precedenza sulle opzioni.</p>

<h2>Come funzionano i codici 2FA</h2>
<p>I codici seguono lo standard TOTP (RFC 6238), usato da Google Authenticator, Microsoft Authenticator, Authy e dalla maggior parte dei siti web.</p>
<ol>
    <li>La chiave segreta viene decodificata da Base32 in byte, condivisi tra te e il sito web.</li>
    <li>L'ora attuale viene divisa in intervalli di 30 secondi, così tutti ottengono lo stesso numero di intervallo.</li>
    <li>Un HMAC-SHA1 del numero di intervallo, calcolato con il segreto come chiave, viene ridotto a un numero di 6 cifre.</li>
    <li>Il sito web esegue lo stesso calcolo. Se i numeri coincidono, accedi.</li>
</ol>
<p>Poiché servono solo l'ora e il segreto, i codici funzionano anche offline. L'orologio del tuo dispositivo però deve essere corretto.</p>

<h2>Proteggi il tuo segreto</h2>
<ul>
    <li>Un segreto 2FA è delicato quanto una password. Chiunque lo possieda può generare i tuoi codici.</li>
    <li>Conserva i backup in un gestore di password o in una nota cifrata, mai in email o chat in chiaro.</li>
    <li>Incolla i segreti solo in strumenti che funzionano nel tuo browser, come questo.</li>
</ul>
