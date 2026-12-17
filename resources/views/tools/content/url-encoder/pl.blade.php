{{-- url-encoder page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kodowanie i dekodowanie adresów URL</h2>
<p>Adresy URL mogą zawierać tylko ograniczony zestaw znaków. Spacje, znaki diakrytyczne i symbole, takie jak <code>&amp;</code> czy <code>=</code>, trzeba zakodować procentowo, na przykład spacja zamienia się w <code>%20</code>. Użyj tego narzędzia, aby zakodować wartości do ciągów zapytania albo zdekodować zakodowany adres URL i odczytać go.</p>

<h2>Co możesz zrobić za pomocą tego narzędzia?</h2>
<ul>
    <li>Zakodować pojedynczą wartość (składnik URL) lub cały adres URL.</li>
    <li>Zdekodować tekst zakodowany procentowo, w tym znak <code>+</code> użyty jako spacja w danych formularza.</li>
    <li>Zakodować lub zdekodować listę: każdy wiersz jest przetwarzany osobno.</li>
    <li>Kliknąć Zamień, aby odwrócić właśnie wykonaną operację.</li>
</ul>

<h2>Jak zakodować lub zdekodować adres URL</h2>
<ol>
    <li>Wklej tekst lub adres URL do panelu Wejście.</li>
    <li>Wybierz Koduj lub Dekoduj oraz Składnik URL lub Pełny URL.</li>
    <li>Skopiuj wynik.</li>
</ol>

<h2>Składnik URL czy pełny URL?</h2>
<p>Wybierz <strong>Składnik URL</strong> dla wartości, którą umieszczasz wewnątrz adresu URL, na przykład frazy wyszukiwania: koduje ona każdy znak specjalny, w tym <code>/</code>, <code>?</code> i <code>&amp;</code>. Wybierz <strong>Pełny URL</strong> dla całego adresu: zachowuje on znaki nadające adresowi URL strukturę, dzięki czemu link nadal działa.</p>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
