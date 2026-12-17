{{-- timestamp-converter page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konwertuj znaczniki czasu Unix i daty</h2>
<p>Znacznik czasu Unix to liczba sekund, które upłynęły od 1 stycznia 1970 roku o 00:00 UTC. Logi, bazy danych i API używają go, bo jest krótki i nie zawiera strefy czasowej. To narzędzie zamienia znacznik czasu na czytelną datę, a datę z powrotem na znacznik czasu.</p>

<h2>Co możesz zrobić za pomocą tego konwertera?</h2>
<ul>
    <li>Wklej sekundy Unix, milisekundy Unix albo datę, na przykład <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Od razu zobacz czas w sekundach, milisekundach, ISO 8601, UTC i w swojej strefie czasowej.</li>
    <li>Zobacz, jak dawno temu, albo jak daleko w przyszłości, wypada dany moment.</li>
</ul>

<h2>Jak przekonwertować znacznik czasu</h2>
<ol>
    <li>Wklej znacznik czasu lub datę do panelu Wejście. Kliknij Przykład, aby wypróbować przykładową wartość.</li>
    <li>Przeczytaj wszystkie formaty w panelu Wyjście i skopiuj ten, którego potrzebujesz.</li>
</ol>

<h2>Formaty znaczników czasu</h2>
<table>
    <thead><tr><th>Format</th><th>Przykład</th><th>Używany przez</th></tr></thead>
    <tbody>
        <tr><td>Sekundy Unix (10 cyfr)</td><td><code>1767225600</code></td><td>Większość baz danych, PHP, Python, JWT</td></tr>
        <tr><td>Milisekundy Unix (13 cyfr)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>API JSON</td></tr>
    </tbody>
</table>
