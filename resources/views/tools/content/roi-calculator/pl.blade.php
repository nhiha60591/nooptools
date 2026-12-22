{{-- roi-calculator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Czy się opłaciło?</h2>
<p>Zwrot z inwestycji (ROI) pokazuje, ile inwestycja zarobiła w porównaniu z tym, ile kosztowała. Wpisz, ile wpłaciłeś i ile dostałeś z powrotem, aby zobaczyć zysk, ROI i mnożnik kapitału. Dodaj, jak długo trwała inwestycja, aby zobaczyć annualizowany ROI i móc porównywać inwestycje o różnym czasie trwania.</p>

<h2>Jak z tego korzystać</h2>
<ol>
    <li>Wpisz <strong>Zainwestowana kwota</strong>, razem z opłatami.</li>
    <li>Wpisz <strong>Zwrócona kwota</strong>: cenę sprzedaży lub bieżącą wartość oraz ewentualne wypłacone dochody.</li>
    <li>Opcjonalnie wpisz <strong>Okres inwestycji (w latach)</strong>.</li>
    <li>Odczytaj wynik. Aktualizuje się podczas wpisywania.</li>
</ol>

<h2>Wzory</h2>
<table>
    <thead>
        <tr><th>Wynik</th><th>Wzór</th></tr>
    </thead>
    <tbody>
        <tr><td>Zysk</td><td>zwrócona − zainwestowana</td></tr>
        <tr><td>ROI</td><td>(zwrócona − zainwestowana) ÷ zainwestowana</td></tr>
        <tr><td>Annualizowany ROI</td><td>(zwrócona ÷ zainwestowana)<sup>1 ÷ lata</sup> − 1</td></tr>
        <tr><td>Mnożnik kapitału</td><td>zwrócona ÷ zainwestowana</td></tr>
    </tbody>
</table>

<h2>Przykład obliczeń</h2>
<p>Inwestujesz 10 000,00 i po 3 latach otrzymujesz 15 000,00. Zysk wynosi 5 000,00, czyli ROI to 50%, a po annualizacji 14,47% rocznie.</p>
<x-calculator-example :tool="$tool" />

<h2>Dlaczego annualizowany ROI ma znaczenie</h2>
<p>Zwrot 50% brzmi lepiej niż 30%, ale nie wtedy, gdy zajął dziesięć lat zamiast dwóch. Annualizowany ROI sprowadza oba wyniki do tej samej skali rocznej: 50% w 10 lat to około 4,1% rocznie, a 30% w 2 lata to około 14% rocznie.</p>
