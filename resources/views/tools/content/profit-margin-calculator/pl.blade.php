{{-- profit-margin-calculator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Marża, narzut i cena w jednym miejscu</h2>
<p>Wpisz, ile kosztuje Cię towar i za ile go sprzedajesz, aby zobaczyć zysk, marżę i narzut. Możesz też zacząć od docelowej marży lub narzutu i znaleźć odpowiednią cenę.</p>

<h2>Jak z tego korzystać</h2>
<ol>
    <li>W sekcji <strong>Ustawienia</strong> wybierz <strong>Tryb</strong>.</li>
    <li>Wpisz <strong>Koszt</strong> towaru.</li>
    <li>Wpisz <strong>Cenę sprzedaży</strong>, <strong>Docelową marżę</strong> lub <strong>Docelowy narzut</strong>, zależnie od trybu.</li>
    <li>Odczytaj wynik. Aktualizuje się podczas wpisywania.</li>
</ol>

<h2>Wzory</h2>
<table>
    <thead>
        <tr><th>Wynik</th><th>Wzór</th></tr>
    </thead>
    <tbody>
        <tr><td>Zysk</td><td>cena − koszt</td></tr>
        <tr><td>Marża</td><td>(cena − koszt) ÷ cena</td></tr>
        <tr><td>Narzut</td><td>(cena − koszt) ÷ koszt</td></tr>
        <tr><td>Cena na podstawie marży</td><td>koszt ÷ (1 − marża)</td></tr>
        <tr><td>Cena na podstawie narzutu</td><td>koszt × (1 + narzut)</td></tr>
    </tbody>
</table>

<h2>Przykład</h2>
<p>Towar kosztuje 40,00 i sprzedaje się za 100,00. Zysk wynosi 60,00, czyli marża to 60%, a narzut 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Marża czy narzut?</h2>
<p>Przy tej samej cenie marża jest zawsze niższa niż narzut. Narzut 50% to zaledwie marża 33,33%, dlatego upewnij się, o którą wartość chodzi w docelowej cenie.</p>
