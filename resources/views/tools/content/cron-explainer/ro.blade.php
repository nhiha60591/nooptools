{{-- cron-explainer page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Citește rapid un program cron</h2>
<p>Lipește o linie din crontab, cu sau fără comandă. Vei vedea ce înseamnă fiecare câmp și următoarele cinci momente de rulare. Adaugă mai multe linii ca să verifici mai multe programe deodată.</p>

<h2>Programe frecvente</h2>
<table>
    <thead>
        <tr><th>Program</th><th>Se execută</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>La fiecare 5 minute</td></tr>
        <tr><td><code>0 * * * *</code></td><td>În fiecare oră, la ora fixă</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>La 8:30, de luni până vineri</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>La miezul nopții, în prima zi a fiecărei luni</td></tr>
        <tr><td><code>@weekly</code></td><td>La miezul nopții, în fiecare duminică</td></tr>
    </tbody>
</table>

<h2>Verifică fusul orar al serverului</h2>
<p>Orele de rulare afișate aici folosesc fusul tău orar. Cron îl folosește pe cel al serverului, care este adesea UTC, așa că job-ul poate rula la o altă oră decât cea la care te aștepți.</p>
