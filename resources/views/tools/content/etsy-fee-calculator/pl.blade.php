{{-- etsy-fee-calculator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zobacz, ile zostaje Ci z każdej sprzedaży na Etsy</h2>
<p>Etsy pobiera od każdego zamówienia kilka drobnych opłat, które szybko się sumują. Wpisz jeden produkt, a kalkulator pokaże wszystkie opłaty, Twój zysk, marżę oraz najniższą cenę, która nadal pokrywa Twoje koszty.</p>

<h2>Jak z niego korzystać</h2>
<ol>
    <li>Wpisz <strong>Cena produktu</strong>, którą kupujący płaci za produkt.</li>
    <li>Wpisz <strong>Pobrana opłata za wysyłkę</strong> naliczoną kupującemu lub 0, jeśli wysyłka jest darmowa.</li>
    <li>Wpisz <strong>Twoje koszty</strong>: materiały, opakowanie i opłaconą przez Ciebie przesyłkę.</li>
    <li>W sekcji <strong>Ustawienia</strong> wybierz <strong>Kraj sklepu</strong> oraz to, czy sprzedaż pochodzi z <strong>Offsite Ads</strong>.</li>
    <li>Sprawdź swój zysk, marżę, opłaty i cenę progu rentowności. Wyniki aktualizują się podczas wpisywania.</li>
</ol>

<h2>Opłaty Etsy w skrócie</h2>
<table>
    <thead>
        <tr><th>Opłata</th><th>Stawka</th><th>Od czego naliczana</th></tr>
    </thead>
    <tbody>
        <tr><td>Opłata za wystawienie</td><td>0,20 USD</td><td>Każdy sprzedany przedmiot</td></tr>
        <tr><td>Opłata transakcyjna</td><td>6,5%</td><td>Cena produktu + wysyłka</td></tr>
        <tr><td>Przetwarzanie płatności (USA, Kanada, Australia)</td><td>3% + 0,25</td><td>Suma zamówienia</td></tr>
        <tr><td>Przetwarzanie płatności (Wielka Brytania)</td><td>4% + 0,20</td><td>Suma zamówienia</td></tr>
        <tr><td>Przetwarzanie płatności (UE)</td><td>4% + 0,30</td><td>Suma zamówienia</td></tr>
        <tr><td>Offsite Ads</td><td>15% lub 12% dla sklepów ze sprzedażą powyżej 10 000 USD rocznie</td><td>Zamówienia z reklamy, maksymalnie 100 na zamówienie</td></tr>
    </tbody>
</table>
<p>Nie uwzględniamy regulacyjnych opłat operacyjnych, przewalutowania ani podatku od sprzedaży.</p>

<h2>Przykład krok po kroku</h2>
<p>Sklep z USA sprzedaje przedmiot za 25,00 i pobiera 5,00 za wysyłkę. Materiały, opakowanie i przesyłka kosztują 12,00. Opłaty Etsy wynoszą 3,30, czyli około 11% zamówienia, więc zysk to 14,70.</p>
<x-calculator-example :tool="$tool" />

<h2>Jak zachować więcej z każdej sprzedaży</h2>
<ul>
    <li>Etsy nalicza opłaty także od wysyłki, więc wpisz rzeczywisty koszt przesyłki w polu <strong>Twoje koszty</strong>.</li>
    <li>Sprawdź swoją marżę z włączonym Offsite Ads, zanim ustalisz cenę.</li>
    <li>Nigdy nie ustalaj ceny poniżej ceny progu rentowności, bo każda sprzedaż będzie przynosić stratę.</li>
</ul>
