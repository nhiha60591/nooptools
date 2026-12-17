{{-- sql-formatter page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatowanie zapytań SQL</h2>
<p>Wklej długie zapytanie zapisane w jednej linii, z kodu, logu ORM lub raportu wolnych zapytań, a otrzymasz czysty SQL z jedną klauzulą w każdym wierszu. Czytelny SQL łatwiej sprawdzić, debugować i wkleić do pull requesta.</p>

<h2>Co możesz zrobić z tym formaterem SQL?</h2>
<ul>
    <li>Formatuj dla standardowego SQL, MySQL, PostgreSQL, SQLite, SQL Server lub Oracle PL/SQL.</li>
    <li>Zapisuj słowa kluczowe WIELKIMI lub małymi literami albo zachowaj je tak, jak wpisano.</li>
    <li>Wcinaj tekst 2 spacjami, 4 spacjami lub tabulatorami.</li>
    <li>Formatuj kilka instrukcji naraz, oddzielonych średnikami.</li>
</ul>

<h2>Jak sformatować SQL</h2>
<ol>
    <li>Wklej SQL do panelu Wejście albo kliknij Otwórz plik, aby wczytać plik <code>.sql</code>.</li>
    <li>Wybierz dialekt używany przez Twoją bazę danych, wielkość liter słów kluczowych i wcięcie.</li>
    <li>Skopiuj wynik lub pobierz go jako plik <code>.sql</code>.</li>
</ol>

<h2>Warto wiedzieć</h2>
<p>Formater zmienia tylko białe znaki i wielkość liter słów kluczowych. Nigdy nie uruchamia zapytania i nie łączy się z żadną bazą danych, więc nie sprawdzi, czy tabele lub kolumny istnieją.</p>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
