{{-- cron-explainer page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Přečtěte si plán cron na první pohled</h2>
<p>Vložte řádek ze svého crontabu, s příkazem i bez něj. Zobrazí se, co jednotlivá pole znamenají, a také pět dalších časů spuštění. Přidáte-li další řádky, můžete zkontrolovat několik plánů najednou.</p>

<h2>Běžné plány</h2>
<table>
    <thead>
        <tr><th>Plán</th><th>Spouští se</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Každých 5 minut</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Každou hodinu, vždy v celou</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>V 8:30, od pondělí do pátku</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>O půlnoci první den každého měsíce</td></tr>
        <tr><td><code>@weekly</code></td><td>O půlnoci každou neděli</td></tr>
    </tbody>
</table>

<h2>Zkontrolujte časové pásmo serveru</h2>
<p>Časy spuštění se zde zobrazují ve vašem vlastním časovém pásmu. Cron používá časové pásmo serveru, což bývá často UTC, takže se úloha může spustit v jinou hodinu, než očekáváte.</p>
