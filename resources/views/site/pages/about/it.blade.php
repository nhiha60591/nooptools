{{-- about page content (it). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} è una raccolta di piccoli strumenti gratuiti per le attività di tutti i giorni: formattare e validare codice, convertire unità, colori e date, codificare e decodificare dati, generare valori di prova e ripulire testi.</p>
<p>{{ config('app.name') }} (scritto anche Noop Tools) è un progetto indipendente. Non è affiliato a nopTools né a nopCommerce.</p>

<h2>Pensati per non intralciarti</h2>
<ul>
    <li><strong>Veloci.</strong> Ogni strumento si apre all’istante e si aggiorna mentre scrivi. Niente da installare, nessun account da creare.</li>
    <li><strong>Gratuiti.</strong> Tutti gli strumenti sono gratuiti, senza limiti di utilizzo.</li>
    <li><strong>In tante lingue.</strong> Il sito è tradotto in {{ count(config('app.supported_locales')) }} lingue, così più persone possono usarlo nella propria lingua.</li>
</ul>

<h2>Privacy fin dalla progettazione</h2>
<p>Gli strumenti funzionano interamente nel tuo browser. Il testo, i file e i valori che inserisci vengono elaborati sul tuo dispositivo e non vengono mai caricati sui nostri server. Per questo puoi usarli in sicurezza con codice, log e altri dati che preferisci non condividere.</p>
<p>Usiamo Google Analytics, solo con il tuo consenso dove la legge lo richiede, per capire quali strumenti sono utili. L’<a href="{{ route('site.privacy') }}">Informativa sulla privacy</a> spiega esattamente cosa viene raccolto.</p>

<h2>Contattaci</h2>
<p>Hai trovato un bug, una traduzione da migliorare o hai un’idea per un nuovo strumento? Scrivici dalla <a href="{{ route('site.contact') }}">pagina dei contatti</a>.</p>
