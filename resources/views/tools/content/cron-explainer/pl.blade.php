{{-- cron-explainer page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Odczytaj harmonogram cron na pierwszy rzut oka</h2>
<p>Wklej linię z crontaba, z poleceniem lub bez. Zobaczysz, co oznacza każde pole, oraz pięć następnych terminów uruchomienia. Dodaj więcej linii, aby sprawdzić kilka harmonogramów naraz.</p>

<h2>Popularne harmonogramy</h2>
<table>
    <thead>
        <tr><th>Harmonogram</th><th>Uruchamia się</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Co 5 minut</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Co godzinę, równo o pełnej godzinie</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>O 8:30, od poniedziałku do piątku</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>O północy w pierwszym dniu każdego miesiąca</td></tr>
        <tr><td><code>@weekly</code></td><td>O północy w każdą niedzielę</td></tr>
    </tbody>
</table>

<h2>Sprawdź strefę czasową serwera</h2>
<p>Terminy uruchomień pokazane tutaj uwzględniają Twoją strefę czasową. Cron używa strefy serwera, często jest to UTC, więc zadanie może uruchomić się u Ciebie o innej godzinie.</p>
