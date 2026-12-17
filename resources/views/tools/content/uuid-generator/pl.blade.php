{{-- uuid-generator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Generowanie UUID i ULID</h2>
<p>Twórz unikalne identyfikatory dla wierszy w bazie danych, zasobów API, plików i danych testowych. Generuj jednocześnie do 500 wartości i kopiuj je jako listę, po jednej w wierszu.</p>

<h2>Co możesz zrobić za pomocą tego generatora?</h2>
<ul>
    <li>Generować losowe wartości UUID v4, uporządkowane czasowo wartości UUID v7 lub ULID.</li>
    <li>Tworzyć od 1 do 500 identyfikatorów naraz, małymi lub wielkimi literami.</li>
    <li>Otrzymywać identyfikatory z bezpiecznego generatora liczb losowych Twojej przeglądarki.</li>
</ul>

<h2>Jak generować UUID</h2>
<ol>
    <li>Wybierz typ i liczbę potrzebnych identyfikatorów.</li>
    <li>Kliknij Generuj, aby utworzyć nową partię.</li>
    <li>Skopiuj listę lub pobierz ją jako plik tekstowy.</li>
</ol>

<h2>UUID v4, UUID v7 czy ULID?</h2>
<table>
    <thead><tr><th>Typ</th><th>Przykład</th><th>Najlepsze zastosowanie</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Ogólne zastosowania, gdy kolejność nie ma znaczenia</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Klucze główne w bazach danych: nowe identyfikatory sortują się za starszymi, dzięki czemu indeksy działają szybko</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>Krótkie, sortowalne identyfikatory, które są łatwe do odczytania i używania w adresach URL</td></tr>
    </tbody>
</table>
