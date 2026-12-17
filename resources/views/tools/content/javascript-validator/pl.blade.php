{{-- javascript-validator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sprawdź składnię JavaScript</h2>
<p>Brakujący nawias albo przecinek może zepsuć działanie całej strony. Wklej skrypt, fragment z zgłoszenia lub plik konfiguracyjny napisany w JavaScript i zobacz dokładne miejsce, w którym składnia jest błędna.</p>

<h2>Co możesz zrobić?</h2>
<ul>
    <li>Sprawdzić nowoczesny JavaScript, w tym klasy, async/await, optional chaining i moduły.</li>
    <li>Automatycznie wykrywać moduły (import/export) albo wybrać samodzielnie Moduł lub Skrypt.</li>
    <li>Zobaczyć wiersz, kolumnę i wskazanie błędu.</li>
    <li>Pracować bezpiecznie: kod jest tylko analizowany, nigdy nie jest uruchamiany.</li>
</ul>

<h2>Jak korzystać?</h2>
<ol>
    <li>Wklej JavaScript do panelu Wejście albo otwórz plik <code>.js</code>.</li>
    <li>Zostaw Typ źródła na Auto albo wybierz Moduł lub Skrypt.</li>
    <li>Popraw wskazany wiersz i sprawdź ponownie.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
