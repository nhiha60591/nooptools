{{-- terms page content (it). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Queste condizioni si applicano all’uso di {{ config('app.name') }} (il “sito”) e dei suoi strumenti. Usando il sito le accetti. Se non sei d’accordo, non usare il sito.</p>

<h2>Uso degli strumenti</h2>
<p>Gli strumenti sono gratuiti per uso personale e commerciale. Mantieni tutti i diritti sui contenuti che inserisci in uno strumento e sui risultati che produce. Poiché gli strumenti funzionano nel tuo browser, sei responsabile dei dati che scegli di elaborare.</p>

<h2>Uso consentito</h2>
<p>Ti chiediamo di non:</p>
<ul>
    <li>usare il sito per violare la legge o i diritti altrui;</li>
    <li>tentare di interrompere, sovraccaricare o accedere senza autorizzazione al sito o alla sua infrastruttura;</li>
    <li>estrarre o copiare il sito in misura tale da comprometterne la disponibilità, o presentare le sue pagine come tue.</li>
</ul>

<h2>Account</h2>
<p>Se crei un account, proteggi le tue credenziali e avvisaci se sospetti che qualcun altro lo abbia usato. Sei responsabile delle attività svolte con il tuo account. Possiamo sospendere o chiudere gli account che violano queste condizioni. Puoi eliminare l’account in qualsiasi momento dalle impostazioni.</p>

<h2>Risultati forniti “così come sono”</h2>
<p>Ci impegniamo perché gli strumenti siano accurati, ma conversioni, calcoli, valori generati e altri risultati possono contenere errori. Verifica i risultati importanti prima di farvi affidamento, soprattutto per decisioni finanziarie, legali, mediche, di sicurezza o di sicurezza informatica. I valori dei generatori, come password e identificatori, sono prodotti dal tuo browser; valuta tu se soddisfano i tuoi requisiti di sicurezza.</p>
<p>Il sito e i suoi strumenti sono forniti “così come sono” e “come disponibili”, senza garanzie di alcun tipo, esplicite o implicite, comprese quelle di accuratezza, idoneità a uno scopo specifico e non violazione.</p>

<h2>Limitazione di responsabilità</h2>
<p>Nella misura massima consentita dalla legge, {{ config('app.name') }} non sarà responsabile di danni indiretti, incidentali, speciali, consequenziali o punitivi, né di perdite di dati, profitti o ricavi derivanti dall’uso o dall’impossibilità di usare il sito o i suoi strumenti. Nulla in queste condizioni limita responsabilità che non possono essere limitate per legge.</p>

<h2>I nostri contenuti</h2>
<p>Il design, i testi, il codice e il marchio del sito appartengono a {{ config('app.name') }} e ai suoi licenzianti. Puoi inserire link a qualsiasi pagina del sito.</p>

<h2>Link e servizi di terzi</h2>
<p>Il sito può contenere link ad altri siti e usa servizi di terzi descritti nella nostra <a href="{{ route('site.privacy') }}">Informativa sulla privacy</a>. Non siamo responsabili dei contenuti o delle pratiche di altri siti.</p>

<h2>Modifiche</h2>
<p>Possiamo modificare il sito, aggiungere o rimuovere strumenti e aggiornare queste condizioni. In tal caso modificheremo la data di “Ultimo aggiornamento” in alto. Continuare a usare il sito dopo una modifica significa accettare le condizioni aggiornate.</p>

<h2>Contatti</h2>
<p>Domande su queste condizioni? Scrivi a <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Se una traduzione di queste condizioni differisce dalla versione inglese, prevale la versione inglese.</p>
