{{-- savings-goal-calculator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zamień cel w miesięczny plan</h2>
<p>Niezależnie od tego, czy chodzi o wkład własny na mieszkanie, samochód czy poduszkę finansową, wpisz, ile potrzebujesz, ile już odłożyłeś, jakie jest oprocentowanie i kiedy będziesz potrzebować pieniędzy. Zobaczysz, ile odkładać co miesiąc, aby osiągnąć cel.</p>

<h2>Jak z tego korzystać</h2>
<ol>
    <li>Wpisz swój <strong>Cel oszczędnościowy</strong> i <strong>Obecne oszczędności</strong>.</li>
    <li>Wpisz <strong>Roczna stopa procentowa</strong>, jaką przynoszą Twoje oszczędności. Dla gotówki wpisz 0%.</li>
    <li>Wpisz <strong>Liczba lat do osiągnięcia celu</strong>.</li>
    <li>Odczytaj miesięczną wpłatę. Aktualizuje się w trakcie wpisywania.</li>
</ol>

<h2>Wzór</h2>
<table>
    <thead>
        <tr><th>Wynik</th><th>Wzór</th></tr>
    </thead>
    <tbody>
        <tr><td>Miesięczny wzrost (g)</td><td>1 + stopa ÷ 12</td></tr>
        <tr><td>Wciąż potrzebna kwota</td><td>cel − obecne oszczędności × g<sup>n</sup></td></tr>
        <tr><td>Miesięczna wpłata</td><td>wciąż potrzebna kwota × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n to liczba miesięcy. Bez odsetek miesięczna wpłata to po prostu wciąż potrzebna kwota ÷ n.</p>

<h2>Przykład krok po kroku</h2>
<p>Aby w 5 lat osiągnąć 50 000,00 przy 5 000,00 już odłożonych i oprocentowaniu 4%, musisz wpłacać 662,08 miesięcznie. Wpłacisz łącznie 39 724,61, a odsetki dodadzą 5 275,39.</p>
<x-calculator-example :tool="$tool" />

<h2>Jak wytrwać w planie</h2>
<ul>
    <li><strong>Zautomatyzuj to.</strong> Ustaw zlecenie stałe w dniu wypłaty, aby pieniądze były odłożone, zanim zdążysz je wydać.</li>
    <li><strong>Daj sobie więcej czasu.</strong> Dodatkowy rok obniża miesięczną wpłatę i pozwala odsetkom zrobić większą część pracy.</li>
    <li><strong>Sprawdzaj ponownie.</strong> Gdy zmieni się oprocentowanie lub stan oszczędności, wpisz nowe dane, aby plan nadal był aktualny.</li>
</ul>
