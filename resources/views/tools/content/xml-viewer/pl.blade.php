{{-- xml-viewer page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Przeglądaj XML jako drzewo</h2>
<p>Duże pliki XML, takie jak kanały danych, odpowiedzi SOAP i pliki konfiguracyjne, trudno czytać jako zwykły tekst. Wklej je tutaj, aby przeglądać elementy w formie drzewa, wyszukiwać dowolny znacznik, atrybut lub wartość oraz kopiować ścieżkę do węzła.</p>

<h2>Co możesz zrobić w przeglądarce XML?</h2>
<ul>
    <li>Otwierać i zwijać elementy albo rozwijać i zwijać wszystkie naraz.</li>
    <li>Zobaczyć atrybuty jako klucze <code>@name</code> obok elementów potomnych.</li>
    <li>Wyszukiwać znaczniki, atrybuty i tekst. Trafienia są podświetlane i pokazywane.</li>
    <li>Kliknąć węzeł, aby skopiować jego ścieżkę, na przykład <code>$.catalog.book[0].title</code>.</li>
    <li>Skopiować lub pobrać XML, starannie wcięty. Błędy pokazują wiersz i kolumnę.</li>
</ul>

<h2>Jak przeglądać XML</h2>
<ol>
    <li>Wklej XML do panelu wejściowego lub kliknij Otwórz plik.</li>
    <li>Przeglądaj drzewo po prawej stronie i otwieraj potrzebne węzły.</li>
    <li>Wyszukaj znacznik lub wartość albo kliknij wiersz, aby zobaczyć jego ścieżkę.</li>
    <li>Skopiuj lub pobierz sformatowany XML.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
