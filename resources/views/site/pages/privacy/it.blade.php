{{-- privacy page content (it). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Questa informativa spiega quali informazioni raccoglie {{ config('app.name') }} (“noi”) quando usi {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (il “sito”), perché le raccogliamo e quali scelte hai.</p>

<h2>In breve</h2>
<ul>
    <li>Gli strumenti funzionano nel tuo browser. <strong>Ciò che digiti, incolli o apri in uno strumento viene elaborato sul tuo dispositivo e non viene mai inviato ai nostri server.</strong></li>
    <li>Con il tuo consenso dove la legge lo richiede, usiamo Google Analytics per contare le visite e vedere quali strumenti vengono usati.</li>
    <li>Se crei un account, conserviamo i dati necessari per gestirlo.</li>
    <li>Non vendiamo le tue informazioni personali.</li>
</ul>

<h2>Dati che inserisci negli strumenti</h2>
<p>Testo, file, immagini e impostazioni che inserisci in uno strumento vengono elaborati da codice eseguito nel tuo browser. Non li carichiamo, non li conserviamo e non li registriamo. Alcuni strumenti salvano l’input recente o le preferenze nella memoria locale del browser, così li ritrovi quando torni; puoi cancellarli in qualsiasi momento dalle impostazioni del browser.</p>

<h2>Informazioni raccolte automaticamente</h2>
<h3>Log del server</h3>
<p>Come la maggior parte dei siti, la nostra infrastruttura di hosting registra informazioni di base sulle richieste, come l’indirizzo IP, il tipo di browser, la pagina richiesta e l’orario. Le usiamo per mantenere il sito sicuro e funzionante e le conserviamo solo per il tempo necessario a questi scopi.</p>

<h3>Statistiche</h3>
<p>Usiamo Google Analytics, caricato tramite Google Tag Manager, per capire come viene usato il sito: ad esempio quali pagine vengono visitate, da dove provengono approssimativamente i visitatori e che tipo di dispositivo usano. Questo ci aiuta a decidere quali strumenti migliorare. Google Analytics non riceve i contenuti che inserisci negli strumenti.</p>
<p>I visitatori dello Spazio economico europeo, del Regno Unito e della Svizzera non vengono tracciati con cookie analitici a meno che non li accettino nel nostro banner dei cookie. Chiunque può accettare o rifiutare i cookie analitici nel banner e cambiare scelta in seguito con il link “Impostazioni cookie” nel piè di pagina. Se i cookie analitici vengono rifiutati, Google può comunque ricevere segnali di base senza cookie che non ti identificano. Scopri di più su <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">come Google utilizza le informazioni dei siti che usano i suoi servizi</a>.</p>

<h2>Cookie e memoria locale</h2>
<table>
    <thead>
        <tr><th>Nome</th><th>Finalità</th><th>Tipo</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Ricorda la lingua che hai scelto</td><td>Necessario</td></tr>
        <tr><td>Sessione e <code>XSRF-TOKEN</code></td><td>Mantengono l’accesso e proteggono i moduli dalla contraffazione</td><td>Necessario</td></tr>
        <tr><td>Aspetto, scelta dei cookie e impostazioni degli strumenti (memoria locale)</td><td>Ricordano la modalità scura, la tua scelta sui cookie e le preferenze</td><td>Necessario</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: distinguere visitatori e sessioni</td><td>Statistiche, solo con consenso dove richiesto</td></tr>
    </tbody>
</table>

<h2>Account</h2>
<p>Puoi usare tutti gli strumenti senza account. Se ti registri, conserviamo nome, indirizzo email, una password protetta con hash sicuro e, se li attivi, i dati di autenticazione a due fattori e delle passkey. Usiamo queste informazioni solo per fornirti l’account, proteggerlo e inviarti messaggi che lo riguardano, come la verifica dell’email o il ripristino della password. Puoi eliminare l’account in qualsiasi momento dalle impostazioni, e queste informazioni verranno rimosse.</p>

<h2>Basi giuridiche</h2>
<p>Dove si applicano il GDPR o leggi simili, ci basiamo sul tuo consenso per i cookie analitici, sull’esecuzione del nostro accordo con te per gli account e sul nostro legittimo interesse a mantenere il sito sicuro e funzionante per i log del server e i cookie necessari.</p>

<h2>Condivisione</h2>
<p>Condividiamo informazioni solo con i fornitori che ci aiutano a gestire il sito, come il provider di hosting, il servizio di invio email e Google per le statistiche, e solo nella misura necessaria per i loro servizi. Possiamo anche divulgare informazioni se la legge lo richiede. Non vendiamo né affittiamo informazioni personali. Alcuni fornitori possono trattare dati fuori dal tuo paese, con le garanzie richieste dalla legge applicabile.</p>

<h2>Conservazione</h2>
<p>I dati dell’account vengono conservati finché non elimini l’account. I log del server vengono conservati per un periodo limitato per sicurezza e risoluzione dei problemi. I dati statistici vengono conservati secondo il periodo impostato in Google Analytics.</p>

<h2>I tuoi diritti</h2>
<p>A seconda di dove vivi, puoi avere il diritto di accedere, rettificare, cancellare o esportare le tue informazioni personali, di opporti al loro uso o limitarlo e di revocare il consenso in qualsiasi momento. Puoi anche presentare reclamo all’autorità per la protezione dei dati. Per una richiesta, scrivici a <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Minori</h2>
<p>Il sito non è rivolto a minori di 13 anni, o di 16 dove la legge locale prevede un’età superiore, e non raccogliamo consapevolmente le loro informazioni personali. Gli account non sono destinati a loro.</p>

<h2>Modifiche a questa informativa</h2>
<p>Possiamo aggiornare questa informativa man mano che il sito cambia. Modificheremo la data di “Ultimo aggiornamento” in alto e, per le modifiche importanti, faremo il possibile per avvisarti.</p>

<h2>Contatti</h2>
<p>Domande su questa informativa? Scrivi a <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Se una traduzione di questa informativa differisce dalla versione inglese, prevale la versione inglese.</p>
