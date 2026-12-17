{{-- base64 page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kodowanie i dekodowanie Base64</h2>
<p>Base64 zapisuje dowolne dane wyłącznie za pomocą liter, cyfr, <code>+</code> i <code>/</code>, dzięki czemu bezpiecznie przechodzi przez e-mail, JSON, adresy URL i nagłówki HTTP. Użyj tego narzędzia, aby zakodować tekst do Base64 albo zdekodować ciąg Base64 z powrotem do tekstu.</p>

<h2>Co możesz zrobić za pomocą tego narzędzia?</h2>
<ul>
    <li>Kodować tekst do Base64 i dekodować Base64 do tekstu, z pełną obsługą UTF-8 dla znaków diakrytycznych, emoji i pism innych niż łacińskie.</li>
    <li>Użyć wariantu bezpiecznego dla URL, który zapisuje <code>-</code> i <code>_</code> zamiast <code>+</code> i <code>/</code>, do adresów URL i JWT.</li>
    <li>Kliknąć Zamień, aby zdekodować to, co właśnie zakodowałeś, lub odwrotnie.</li>
</ul>

<h2>Jak zakodować lub zdekodować Base64</h2>
<ol>
    <li>Wklej swój tekst lub ciąg Base64 do pola Wejście.</li>
    <li>Wybierz Koduj lub Dekoduj i włącz opcję bezpieczną dla URL, jeśli jest potrzebna.</li>
    <li>Skopiuj wynik.</li>
</ol>

<h2>Base64 to nie szyfrowanie</h2>
<p>Każdy może zdekodować Base64, dlatego nigdy nie używaj go do ukrywania haseł ani sekretów. Dodatkowo zwiększa rozmiar danych o około jedną trzecią: każde 3 bajty zamieniają się w 4 znaki.</p>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
