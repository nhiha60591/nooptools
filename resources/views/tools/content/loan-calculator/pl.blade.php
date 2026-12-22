{{-- loan-calculator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ile naprawdę kosztuje kredyt</h2>
<p>Wpisz, ile pożyczasz, roczne oprocentowanie i w jakim czasie chcesz spłacić kredyt. Zobaczysz miesięczną ratę, łączne odsetki, całkowitą kwotę do zapłaty oraz termin zakończenia kredytu. Dodaj dodatkową miesięczną wpłatę, aby sprawdzić, o ile szybciej spłacisz kredyt i ile zaoszczędzisz na odsetkach.</p>

<h2>Jak korzystać z kalkulatora</h2>
<ol>
    <li>Wpisz <strong>Kwotę kredytu</strong>.</li>
    <li>Wpisz <strong>Roczne oprocentowanie</strong> z oferty kredytu.</li>
    <li>W sekcji <strong>Ustawienia</strong> wybierz, czy okres kredytowania podajesz w latach, czy w miesiącach, a następnie wpisz <strong>Okres kredytowania</strong>.</li>
    <li>Opcjonalnie wpisz <strong>Dodatkową miesięczną wpłatę</strong>.</li>
    <li>Odczytaj wynik. Aktualizuje się on na bieżąco podczas wpisywania.</li>
</ol>

<h2>Wzór</h2>
<table>
    <thead>
        <tr><th>Wynik</th><th>Wzór</th></tr>
    </thead>
    <tbody>
        <tr><td>Oprocentowanie miesięczne (r)</td><td>oprocentowanie roczne ÷ 12</td></tr>
        <tr><td>Miesięczna rata</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Łącznie do zapłaty</td><td>miesięczna rata × n</td></tr>
        <tr><td>Łączne odsetki</td><td>łącznie do zapłaty − P</td></tr>
    </tbody>
</table>
<p>P to kwota kredytu, a n to liczba rat miesięcznych. Przy nadpłatach kredyt jest spłacany miesiąc po miesiącu: odsetki za każdy miesiąc nalicza się od pozostałego salda, a reszta raty zmniejsza to saldo.</p>

<h2>Przykład</h2>
<p>Kredyt w wysokości 20 000,00 przy oprocentowaniu 6,5% rocznie na 5 lat to miesięczna rata 391,32. Przez 60 rat zapłacisz łącznie 23 479,38, z czego 3 479,38 to odsetki.</p>
<x-calculator-example :tool="$tool" />

<h2>Jak zapłacić mniej odsetek</h2>
<ul>
    <li><strong>Wpłacaj co miesiąc więcej.</strong> W powyższym przykładzie dodatkowe 100,00 miesięcznie skraca okres spłaty o 13 miesięcy i pozwala zaoszczędzić 823,87 na odsetkach.</li>
    <li><strong>Wybierz krótszy okres kredytowania.</strong> Rata jest wyższa, ale odsetki mają mniej czasu, by się naliczać.</li>
    <li><strong>Porównuj oprocentowanie.</strong> Nawet pół punktu procentowego robi realną różnicę przy dużym lub długim kredycie.</li>
</ul>
<p>Upewnij się u kredytodawcy, że nadpłaty są zaliczane na poczet kapitału i że nie ma opłaty za wcześniejszą spłatę.</p>
