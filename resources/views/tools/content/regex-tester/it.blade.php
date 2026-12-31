{{-- regex-tester page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Prova un pattern prima di usarlo</h2>
<p>Scrivi un'espressione regolare e un testo per vedere subito cosa trova. Ogni corrispondenza viene evidenziata ed elencata con la sua posizione e i suoi gruppi.</p>

<h2>Come si usa</h2>
<ol>
    <li>Scrivi il pattern senza barre e attiva i flag che ti servono.</li>
    <li>Incolla il testo in cui cercare.</li>
    <li>Se vuoi, compila <strong>Sostituisci con</strong> per vedere l'anteprima del testo dopo la sostituzione.</li>
</ol>

<h2>Riferimento rapido</h2>
<table>
    <thead>
        <tr><th>Pattern</th><th>Corrisponde a</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Una cifra</td></tr>
        <tr><td><code>\w</code></td><td>Una lettera da a a z, una cifra o un trattino basso</td></tr>
        <tr><td><code>\s</code></td><td>Uno spazio, una tabulazione o un a capo</td></tr>
        <tr><td><code>.</code></td><td>Qualsiasi carattere tranne l'a capo</td></tr>
        <tr><td><code>a*</code></td><td>Zero o più volte</td></tr>
        <tr><td><code>a+</code></td><td>Una o più volte</td></tr>
        <tr><td><code>a?</code></td><td>Zero o una volta</td></tr>
        <tr><td><code>[abc]</code></td><td>Uno di questi caratteri</td></tr>
        <tr><td><code>(abc)</code></td><td>Un gruppo che puoi riutilizzare come <code>$1</code></td></tr>
        <tr><td><code>^</code> e <code>$</code></td><td>L'inizio e la fine del testo, o di ogni riga con il flag m</td></tr>
    </tbody>
</table>
