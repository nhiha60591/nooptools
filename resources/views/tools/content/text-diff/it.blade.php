{{-- text-diff page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Trova cosa è cambiato tra due testi</h2>
<p>Confronta due versioni di un contratto, un articolo, un elenco o un pezzo di codice. Le righe aggiunte e rimosse sono colorate e le parole esatte che sono cambiate risaltano.</p>

<h2>Come confrontare due testi</h2>
<ol>
    <li>Incolla la prima versione in <strong>Testo originale</strong>.</li>
    <li>Incolla la seconda versione in <strong>Testo modificato</strong>.</li>
    <li>Attiva <strong>Ignora maiuscole/minuscole</strong> o <strong>Ignora spazi</strong> per nascondere le differenze minime.</li>
    <li>Leggi il risultato oppure scaricalo come file .diff.</li>
</ol>

<h2>Come leggere il risultato</h2>
<table>
    <thead>
        <tr><th>Segno</th><th>Significato</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>La riga è presente solo nel testo originale</td></tr>
        <tr><td><code>+</code></td><td>La riga è presente solo nel testo modificato</td></tr>
        <tr><td>Nessun segno</td><td>La riga è presente in entrambi</td></tr>
    </tbody>
</table>
<p>Una riga modificata compare due volte: una come rimossa e una come aggiunta. I numeri a sinistra sono i numeri di riga in ciascun testo.</p>
