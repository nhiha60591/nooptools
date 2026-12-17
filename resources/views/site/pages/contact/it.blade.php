{{-- contact page content (it). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Leggiamo ogni messaggio. Il modo più rapido per contattarci è l’email:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Cosa includere</h2>
<ul>
    <li><strong>Segnalazioni di bug:</strong> l’indirizzo dello strumento, cosa hai inserito, cosa ti aspettavi e cosa è successo. Non includere dati sensibili.</li>
    <li><strong>Correzioni di traduzione:</strong> la pagina, la lingua e la formulazione che proponi.</li>
    <li><strong>Idee per strumenti:</strong> cosa vuoi fare e come lo fai oggi.</li>
    <li><strong>Richieste sulla privacy:</strong> l’email del tuo account, se ne hai uno, e cosa vuoi che facciamo. Consulta l’<a href="{{ route('site.privacy') }}">Informativa sulla privacy</a> per i tuoi diritti.</li>
</ul>

<p>Di solito rispondiamo entro pochi giorni lavorativi. Possiamo rispondere in inglese e usare strumenti di traduzione per rispondere in altre lingue.</p>
