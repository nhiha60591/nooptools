{{-- text-diff page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Hitta vad som har ändrats mellan två texter</h2>
<p>Jämför två versioner av ett avtal, en artikel, en lista eller en bit kod. Rader som lagts till och tagits bort färgmarkeras, och de exakta orden som har ändrats framhävs.</p>

<h2>Så jämför du två texter</h2>
<ol>
    <li>Klistra in den första versionen i <strong>Originaltext</strong>.</li>
    <li>Klistra in den andra versionen i <strong>Ändrad text</strong>.</li>
    <li>Aktivera <strong>Ignorera versaler/gemener</strong> eller <strong>Ignorera mellanslag</strong> för att dölja små skillnader.</li>
    <li>Läs resultatet, eller ladda ner det som en .diff-fil.</li>
</ol>

<h2>Så läser du resultatet</h2>
<table>
    <thead>
        <tr><th>Markering</th><th>Betydelse</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>Raden finns bara i originaltexten</td></tr>
        <tr><td><code>+</code></td><td>Raden finns bara i den ändrade texten</td></tr>
        <tr><td>Ingen markering</td><td>Raden finns i båda</td></tr>
    </tbody>
</table>
<p>En rad som har redigerats visas två gånger: en gång som borttagen och en gång som tillagd. Siffrorna till vänster är radens radnummer i respektive text.</p>
