{{-- shopify-fee-calculator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Poznaj opłaty Shopify, zanim ustalisz cenę</h2>
<p>Każde zamówienie w Shopify wiąże się z opłatą za płatność, która zależy od Twojego planu i dostawcy płatności. Wpisz dane jednego zamówienia, aby zobaczyć opłaty, swój zysk, marżę i cenę progu rentowności.</p>

<h2>Jak z tego korzystać</h2>
<ol>
    <li>Wpisz <strong>Cena produktu</strong> oraz <strong>Pobrana opłata za wysyłkę</strong>, którą płaci klient.</li>
    <li>Wpisz <strong>Twoje koszty</strong> produktu, opakowania i przesyłki.</li>
    <li>W sekcji <strong>Ustawienia</strong> wybierz swój <strong>Plan</strong> oraz sposób płatności klientów w polu <strong>Płatności</strong>.</li>
    <li>Odczytaj wynik. Aktualizuje się na bieżąco podczas wpisywania.</li>
</ol>

<h2>Opłaty Shopify w skrócie (USA, zamówienia online)</h2>
<table>
    <thead>
        <tr><th>Plan</th><th>Shopify Payments</th><th>Opłata podmiotu zewnętrznego</th></tr>
    </thead>
    <tbody>
        <tr><td>Basic</td><td>2,9% + 0,30</td><td>2%</td></tr>
        <tr><td>Grow</td><td>2,7% + 0,30</td><td>1%</td></tr>
        <tr><td>Advanced</td><td>2,5% + 0,30</td><td>0,6%</td></tr>
    </tbody>
</table>
<p>W przypadku PayPal do opłaty podmiotu zewnętrznego dolicza się jego własna opłata w wysokości 3,49% + 0,49. Nie uwzględniamy miesięcznej ceny planu, aplikacji ani stawek za sprzedaż stacjonarną.</p>

<h2>Przykład obliczeń</h2>
<p>Sklep w planie Basic z Shopify Payments sprzedaje produkt za 40,00 z darmową wysyłką. Produkt kosztuje 15,00. Opłata kartowa wynosi 1,46, więc zysk to 23,54.</p>
<x-calculator-example :tool="$tool" />

<h2>Jak zachować większą część każdej sprzedaży</h2>
<ul>
    <li>Shopify Payments całkowicie eliminuje opłatę podmiotu zewnętrznego.</li>
    <li>Wyższy plan ma niższe stawki, ale opłaca się dopiero wtedy, gdy Twoja sprzedaż pokrywa jego wyższą cenę miesięczną.</li>
    <li>Podziel miesięczną cenę planu przez liczbę zamówień, aby zobaczyć jego koszt w przeliczeniu na zamówienie.</li>
</ul>
