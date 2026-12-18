{{-- paypal-fee-calculator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Oblicz opłaty PayPal w obie strony</h2>
<p>Sprawdź, ile PayPal pobiera od płatności, albo ile poprosić, aby po odliczeniu opłat otrzymać pełną kwotę.</p>

<h2>Jak z tego korzystać</h2>
<ol>
    <li>W sekcji <strong>Ustawienia</strong> wybierz <strong>Tryb</strong>: „Opłata od kwoty” lub „Kwota do zażądania”.</li>
    <li>Wpisz <strong>Kwotę płatności</strong> albo <strong>Kwotę, którą chcesz otrzymać</strong>.</li>
    <li>Wybierz <strong>Typ płatności</strong> i włącz opcję <strong>Międzynarodowa</strong> dla płatności z innego kraju.</li>
    <li>Odczytaj opłatę oraz kwotę, którą otrzymasz lub którą powinieneś zażądać.</li>
</ol>

<h2>Opłaty PayPal w skrócie (USA)</h2>
<table>
    <thead>
        <tr><th>Typ płatności</th><th>Opłata</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49% + 0,49</td></tr>
        <tr><td>Płatność kartą</td><td>2,99% + 0,49</td></tr>
        <tr><td>Towary i usługi</td><td>2,99%</td></tr>
        <tr><td>Płatności międzynarodowe</td><td>+1,5%</td></tr>
    </tbody>
</table>
<p>Opłaty za przewalutowanie nie są uwzględnione.</p>

<h2>Przykład krok po kroku</h2>
<p>Klient płaci 100,00 przez PayPal Checkout. PayPal pobiera 3,98, więc na Twoje konto trafia 96,02. Aby otrzymać pełne 100,00, zażądaj zamiast tego 104,12.</p>
<x-calculator-example :tool="$tool" />
