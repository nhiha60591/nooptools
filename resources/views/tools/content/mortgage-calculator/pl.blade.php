{{-- mortgage-calculator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Pełna miesięczna rata kosztów mieszkaniowych</h2>
<p>Rata kredytu hipotecznego to nie tylko sam kredyt. Wpisz cenę nieruchomości, wkład własny, oprocentowanie i okres kredytowania, a następnie dodaj podatek od nieruchomości, ubezpieczenie i opłaty do wspólnoty (HOA), aby zobaczyć, ile faktycznie zapłacisz co miesiąc.</p>

<h2>Jak z tego korzystać</h2>
<ol>
    <li>Wpisz <strong>Cenę nieruchomości</strong> oraz swój <strong>Wkład własny</strong> jako procent tej ceny.</li>
    <li>Wpisz <strong>Roczne oprocentowanie</strong> i <strong>Okres kredytowania</strong> w latach.</li>
    <li>Wpisz roczny <strong>Podatek od nieruchomości</strong> i <strong>Ubezpieczenie nieruchomości</strong> oraz ewentualne miesięczne <strong>Opłaty wspólnoty (HOA)</strong>. Zostaw 0, aby zobaczyć wyłącznie kapitał i odsetki.</li>
    <li>Odczytaj wynik. Aktualizuje się on na bieżąco podczas wpisywania.</li>
</ol>

<h2>Wzór</h2>
<table>
    <thead>
        <tr><th>Wynik</th><th>Wzór</th></tr>
    </thead>
    <tbody>
        <tr><td>Kwota kredytu (P)</td><td>cena nieruchomości − wkład własny</td></tr>
        <tr><td>Kapitał i odsetki</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Rata miesięczna</td><td>kapitał i odsetki + (podatek od nieruchomości + ubezpieczenie) ÷ 12 + HOA</td></tr>
        <tr><td>Łączne odsetki</td><td>kapitał i odsetki × n − P</td></tr>
    </tbody>
</table>
<p>r to oprocentowanie miesięczne (oprocentowanie roczne ÷ 12), a n to liczba rat miesięcznych (lata × 12).</p>

<h2>Przykład obliczeń</h2>
<p>Nieruchomość za 400 000,00 z wkładem własnym 20% oznacza kredyt w wysokości 320 000,00. Przy oprocentowaniu 6,5% i okresie 30 lat kapitał i odsetki wynoszą 2 022,62 miesięcznie. Przy podatku od nieruchomości 4 800,00 i ubezpieczeniu 1 500,00 rocznie pełna rata wynosi 2 547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Zanim złożysz wniosek</h2>
<ul>
    <li><strong>PMI.</strong> Przy wkładzie własnym poniżej 20% kredytodawcy często doliczają ubezpieczenie PMI (prywatne ubezpieczenie kredytu hipotecznego). Dodaj jego roczny koszt do pola ubezpieczenia.</li>
    <li><strong>Koszty zamknięcia transakcji.</strong> Opłaty przy podpisaniu umowy zwykle wynoszą 2–5% kwoty kredytu i nie wchodzą w skład raty miesięcznej.</li>
    <li><strong>Okres kredytowania.</strong> Kredyt na 15 lat ma wyższą ratę niż kredyt na 30 lat, ale znacznie niższe łączne odsetki.</li>
</ul>
