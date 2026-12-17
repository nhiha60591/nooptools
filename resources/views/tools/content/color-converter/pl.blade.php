{{-- color-converter page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konwertuj kolory między HEX, RGB, HSL i OKLCH</h2>
<p>Wklej kolor w dowolnym popularnym formacie CSS, a otrzymasz go we wszystkich pozostałych, z podglądem, dzięki któremu możesz go sprawdzić. Przydatne, gdy plik projektu, przewodnik marki i Twój CSS używają różnych formatów.</p>

<h2>Co możesz zrobić w tym konwerterze kolorów?</h2>
<ul>
    <li>Wpisz HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL lub OKLCH.</li>
    <li>Zachowaj przezroczystość: kolory z kanałem alfa, na przykład <code>#3b82f680</code>, zachowują ją we wszystkich formatach.</li>
    <li>Skopiuj wynik jako nowoczesną składnię kolorów CSS.</li>
</ul>

<h2>Jak przekonwertować kolor</h2>
<ol>
    <li>Wklej kolor w pole Wejście.</li>
    <li>Sprawdź podgląd, a następnie skopiuj potrzebny format z panelu Wyjście.</li>
</ol>

<h2>Którego formatu koloru użyć?</h2>
<table>
    <thead><tr><th>Format</th><th>Najlepszy do</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Najkrótsza forma, obsługiwana wszędzie</td></tr>
        <tr><td>RGB</td><td>Bezpośredniej pracy z kanałami czerwonym, zielonym i niebieskim</td></tr>
        <tr><td>HSL</td><td>Ręcznego rozjaśniania, przyciemniania lub zmniejszania nasycenia koloru</td></tr>
        <tr><td>OKLCH</td><td>Palet kolorów, w których równe kroki jasności wyglądają dla oka równo</td></tr>
    </tbody>
</table>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
