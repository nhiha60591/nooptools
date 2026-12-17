{{-- toml-validator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sprawdź pliki konfiguracyjne TOML</h2>
<p>TOML to format konfiguracji używany przez Cargo, pyproject.toml, Hugo i wiele innych narzędzi. Brakujący cudzysłów albo zduplikowany klucz potrafi zatrzymać build. Wklej tutaj swój plik, aby szybko znaleźć problem.</p>

<h2>Co możesz zrobić?</h2>
<ul>
    <li>Sprawdzić składnię zgodnie z TOML 1.0.</li>
    <li>Zobaczyć dokładny wiersz i kolumnę pierwszego błędu.</li>
    <li>Wykryć zduplikowane klucze, błędne daty oraz niezamknięte ciągi znaków lub tablice.</li>
    <li>Uzyskać liczbę tabel i kluczy, gdy plik jest poprawny.</li>
</ul>

<h2>Jak korzystać</h2>
<ol>
    <li>Wklej TOML do panelu Wejście albo otwórz plik <code>.toml</code>.</li>
    <li>Sprawdź wynik: poprawny TOML albo błąd wraz z jego wierszem i kolumną.</li>
    <li>Popraw wskazany wiersz i sprawdź ponownie.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
