{{-- json-viewer page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Przeglądaj JSON jako drzewo</h2>
<p>Długie odpowiedzi API i pliki konfiguracyjne trudno czytać jako zwykły tekst. Wklej je tutaj i przeglądaj dane w formie drzewa: otwieraj tylko te części, które Cię interesują, wyszukuj klucz lub wartość oraz kopiuj dokładną ścieżkę do dowolnego pola.</p>

<h2>Co można zrobić w przeglądarce JSON?</h2>
<ul>
    <li>Otwierać i zwijać obiekty oraz tablice albo rozwinąć i zwinąć wszystko naraz.</li>
    <li>Sprawdzić, ile elementów zawiera każdy obiekt i tablica, np. <code>{4}</code> lub <code>[3]</code>.</li>
    <li>Wyszukiwać klucze i wartości. Dopasowania są podświetlane, a drzewo rozwija się, by je pokazać.</li>
    <li>Kliknąć wiersz, aby uzyskać jego ścieżkę, np. <code>$.employees.employee[0].firstName</code>, gotową do użycia w kodzie.</li>
    <li>Otwierać linki w wartościach tekstowych jednym kliknięciem.</li>
    <li>Skopiować lub pobrać sformatowany JSON, w razie potrzeby z posortowanymi kluczami.</li>
</ul>

<h2>Jak przeglądać JSON</h2>
<ol>
    <li>Wklej JSON do panelu Wejście lub kliknij Otwórz plik.</li>
    <li>Przeglądaj drzewo po prawej stronie. Kliknij strzałki, aby otworzyć lub zwinąć węzeł.</li>
    <li>Wpisz klucz lub wartość w polu wyszukiwania.</li>
    <li>Kliknij wiersz i użyj opcji Kopiuj ścieżkę, aby skopiować miejsce, w którym znajduje się dane w dokumencie.</li>
</ol>

<h2>Jak czytać drzewo</h2>
<table>
    <thead><tr><th>Wyświetlane jako</th><th>Znaczenie</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Obiekt z 3 kluczami.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Tablica z 2 elementami. Elementy są numerowane od 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Ciąg znaków (tekst).</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Liczba, wartość logiczna i pusta wartość.</td></tr>
    </tbody>
</table>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
