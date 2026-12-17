{{-- data-converter page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konwertuj między JSON, YAML, XML i CSV</h2>
<p>Przenoś dane między formatami bez pisania skryptu. Zamień odpowiedź API w JSON na YAML do pliku konfiguracyjnego, eksport CSV na JSON dla swojej aplikacji albo kanał XML na JSON, z którym łatwo pracować.</p>

<h2>Co można zrobić z tym konwerterem?</h2>
<ul>
    <li>Konwertuj w dowolnym kierunku między JSON, YAML, XML i CSV.</li>
    <li>Kliknij Zamień, aby przekształcić wynik z powrotem w dane wejściowe i odwrócić kierunek konwersji.</li>
    <li>Otrzymuj liczby oraz wartości prawda/fałsz z CSV i XML jako prawdziwe liczby i wartości logiczne w JSON i YAML.</li>
    <li>Zobacz czytelny błąd z numerem wiersza, gdy plik CSV jest nieprawidłowo sformatowany.</li>
    <li>Pobierz wynik z odpowiednim rozszerzeniem.</li>
</ul>

<h2>Jak konwertować dane</h2>
<ol>
    <li>Wklej dane do panelu Wejście lub kliknij Otwórz plik.</li>
    <li>Wybierz format źródłowy (Z) i docelowy (Na).</li>
    <li>Skopiuj wynik lub pobierz go.</li>
</ol>

<h2>Którego formatu użyć?</h2>
<table>
    <thead><tr><th>Format</th><th>Najlepszy do</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API i aplikacji internetowych</td></tr>
        <tr><td>YAML</td><td>Plików konfiguracyjnych edytowanych ręcznie, na przykład Docker Compose, Kubernetes i potoków CI</td></tr>
        <tr><td>XML</td><td>Starszych API, kanałów i dokumentów z atrybutami</td></tr>
        <tr><td>CSV</td><td>Tabel do arkuszy kalkulacyjnych, na przykład Excel i Arkusze Google</td></tr>
    </tbody>
</table>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
