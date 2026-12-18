{{-- qr-code-generator page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Crea un codice QR da qualsiasi testo</h2>
<p>Un codice QR è un codice a barre quadrato che la fotocamera dello smartphone sa leggere. Inquadrandolo si apre un sito web, ci si collega a una rete Wi-Fi, si salva un contatto o si legge un messaggio. Scrivi o incolla il contenuto e il codice QR compare subito, pronto da scaricare.</p>
<p>I codici sono statici: il contenuto è memorizzato nel disegno stesso. Non scadono mai, non hanno limiti di scansioni e non fanno passare le persone da un link di tracciamento. Tutto viene creato nel tuo browser, quindi nulla di ciò che scrivi viene inviato ai nostri server.</p>

<h2>Come si usa</h2>
<ol>
    <li>Incolla un link o scrivi il testo a sinistra. Per Wi-Fi, contatti e altro, usa uno dei formati qui sotto.</li>
    <li>Scegli <strong>SVG</strong> per la stampa e i programmi di grafica, oppure <strong>PNG</strong> per documenti, chat e siti web.</li>
    <li>Imposta le <strong>Dimensioni (px)</strong> e il <strong>Margine</strong> attorno al codice.</li>
    <li>Personalizzalo: scegli le forme di <strong>Punti</strong>, <strong>Angoli</strong> e <strong>Punti degli angoli</strong>, seleziona il <strong>Colore</strong> e lo <strong>Sfondo</strong> e, se vuoi, aggiungi il tuo <strong>Logo</strong>.</li>
    <li>Clicca su <strong>Scarica</strong> per salvare l'immagine, oppure su <strong>Copia</strong> per copiare il markup SVG o il data URL del PNG.</li>
    <li>Prima di stampare o condividere il codice, provalo con il tuo smartphone.</li>
</ol>

<h2>Cosa puoi inserire in un codice QR</h2>
<p>Gli smartphone riconoscono questi formati e propongono l'azione corrispondente, come collegarsi alla rete o chiamare il numero.</p>
<table>
    <thead>
        <tr><th>Tipo</th><th>Testo da inserire</th></tr>
    </thead>
    <tbody>
        <tr><td>Sito web</td><td><code>https://example.com</code></td></tr>
        <tr><td>Rete Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>Email</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Chiamata telefonica</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>SMS</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Posizione</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Biglietto da visita</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Testo semplice</td><td>Qualsiasi testo, in qualsiasi lingua</td></tr>
    </tbody>
</table>
<p>Per il Wi-Fi usa <code>T:WPA</code> per le reti WPA e WPA2, <code>T:WEP</code> per quelle più vecchie, oppure <code>T:nopass</code> per una rete aperta. Nel nome della rete o nella password, inserisci una barra rovesciata prima di ogni <code>;</code>, <code>,</code>, <code>:</code> o <code>\</code>.</p>

<h2>Personalizza il tuo codice QR</h2>
<table>
    <thead>
        <tr><th>Opzione</th><th>Possibilità</th></tr>
    </thead>
    <tbody>
        <tr><td>Punti</td><td>Quadrati, Arrotondati (i punti vicini si uniscono in forme morbide) o Punti (punti tondi)</td></tr>
        <tr><td>Angoli</td><td>Quadrati, Arrotondati o Cerchio per i tre grandi quadrati agli angoli</td></tr>
        <tr><td>Punti degli angoli</td><td>Quadrati, Arrotondati o Cerchio per il punto all'interno di ogni quadrato d'angolo</td></tr>
        <tr><td>Sfondo trasparente</td><td>Lascia lo sfondo vuoto, così puoi inserire il codice nel tuo progetto grafico</td></tr>
        <tr><td>Logo</td><td>Un'immagine dal tuo dispositivo, posizionata al centro su un piccolo riquadro; <strong>Dimensione del logo (%)</strong> ne imposta la larghezza</td></tr>
    </tbody>
</table>
<p>Quando aggiungi un logo, il codice usa sempre la correzione degli errori alta, così resta leggibile anche se il logo ne copre una parte. Il logo viene letto nel tuo browser e non viene mai caricato online.</p>

<h2>Livelli di correzione degli errori</h2>
<p>I codici QR contengono dati di ripristino aggiuntivi, per questo restano leggibili anche se una parte del codice è danneggiata o coperta. Un livello più alto è più robusto, ma rende il codice più fitto.</p>
<table>
    <thead>
        <tr><th>Livello</th><th>Può recuperare</th><th>Ideale per</th></tr>
    </thead>
    <tbody>
        <tr><td>Basso</td><td>Circa il 7%</td><td>Testi lunghi mostrati su schermo</td></tr>
        <tr><td>Medio</td><td>Circa il 15%</td><td>La maggior parte degli usi</td></tr>
        <tr><td>Quartile</td><td>Circa il 25%</td><td>Codici stampati che possono rovinarsi</td></tr>
        <tr><td>Alto</td><td>Circa il 30%</td><td>Stampe piccole, superfici ruvide o un logo sopra il codice</td></tr>
    </tbody>
</table>

<h2>Consigli per codici che si leggono sempre</h2>
<ul>
    <li>Mantieni un contrasto forte: codice scuro su sfondo chiaro. I codici invertiti o chiari non funzionano su molti smartphone.</li>
    <li>Con lo sfondo trasparente, posiziona il codice su un'area chiara e uniforme, non su una foto o su un colore scuro.</li>
    <li>Lascia un margine di almeno 4 moduli attorno al codice. I lettori hanno bisogno di questa zona di rispetto per individuarlo.</li>
    <li>Stampalo largo almeno 2 cm, e più grande se le persone lo inquadreranno da lontano.</li>
    <li>Un contenuto più breve produce un codice più semplice. Usa un link breve invece di un lungo URL con parametri di tracciamento.</li>
    <li>Usa SVG quando stampi in grande, così i bordi restano nitidi.</li>
</ul>
