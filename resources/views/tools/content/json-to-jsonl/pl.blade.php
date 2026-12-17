{{-- json-to-jsonl page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konwersja między JSON a JSON Lines</h2>
<p>Wiele narzędzi, od BigQuery i Elasticsearch po dostrajanie modeli OpenAI, wymaga jednego rekordu JSON w każdym wierszu. Zamień tablicę JSON na JSONL albo zamień JSONL z powrotem na czytelną tablicę JSON.</p>

<h2>Co możesz zrobić?</h2>
<ul>
    <li>Zamienić tablicę JSON na JSONL, z jednym zwartym obiektem w wierszu.</li>
    <li>Zamienić JSONL z powrotem na sformatowaną tablicę JSON.</li>
    <li>Znaleźć dokładny wiersz z nieprawidłowym JSON w pliku JSONL.</li>
    <li>Pobrać wynik jako <code>.jsonl</code> lub <code>.json</code>.</li>
</ul>

<h2>Jak korzystać?</h2>
<ol>
    <li>Wklej tablicę JSON lub JSONL do panelu wejściowego.</li>
    <li>Wybierz kierunek konwersji lub naciśnij Zamień.</li>
    <li>Skopiuj lub pobierz wynik.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
