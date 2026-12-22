{{-- compound-interest-calculator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zobacz, jak rosną Twoje pieniądze</h2>
<p>Wpisz kwotę początkową, ile dopłacasz co miesiąc, oprocentowanie i przez ile lat będziesz oszczędzać. Zobaczysz saldo końcowe, jaka jego część to odsetki oraz efektywną roczną stopę procentową dla wybranej kapitalizacji.</p>

<h2>Jak z tego korzystać</h2>
<ol>
    <li>Wpisz <strong>Kwota początkowa</strong> i <strong>Miesięczna wpłata</strong>.</li>
    <li>Wpisz <strong>Roczne oprocentowanie</strong> i liczbę <strong>Lata</strong>.</li>
    <li>W sekcji <strong>Ustawienia</strong> wybierz, jak często odsetki są kapitalizowane.</li>
    <li>Odczytaj wynik. Aktualizuje się w trakcie wpisywania.</li>
</ol>

<h2>Wzór</h2>
<table>
    <thead>
        <tr><th>Wynik</th><th>Wzór</th></tr>
    </thead>
    <tbody>
        <tr><td>Miesięczny wzrost (g)</td><td>(1 + stopa ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Saldo końcowe</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Efektywna roczna stopa procentowa</td><td>(1 + stopa ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Zarobione odsetki</td><td>saldo końcowe − P − C × n</td></tr>
    </tbody>
</table>
<p>P to kwota początkowa, C miesięczna wpłata, n liczba miesięcy, a k liczba kapitalizacji odsetek w roku (1, 4, 12 lub 365).</p>

<h2>Przykład</h2>
<p>Zaczynasz od 10 000,00 i dopłacasz 200,00 miesięcznie przy oprocentowaniu 7% z kapitalizacją miesięczną. Po 10 latach masz 54 713,58. Wpłacasz łącznie 34 000,00, więc 20 713,58 to odsetki.</p>
<x-calculator-example :tool="$tool" />

<h2>Czas robi najwięcej</h2>
<p>Odsetki zarabiają kolejne odsetki, więc wzrost przyspiesza z każdym rokiem. Przy powyższych liczbach 20 lat zamiast 10 to ponad dwukrotnie wyższy wynik, choć dopłacasz tylko 24 000,00 więcej. Wczesny start ma większe znaczenie niż częstotliwość kapitalizacji.</p>
