{{-- jwt-decoder page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Dekodowanie JSON Web Token</h2>
<p>JWT składa się z trzech części zakodowanych w Base64URL, oddzielonych kropkami: nagłówka, ładunku z roszczeniami oraz podpisu. Wklej token, aby odczytać jego nagłówek i ładunek jako sformatowany JSON oraz sprawdzić, kiedy wygasa.</p>

<h2>Co możesz zrobić za pomocą tego dekodera JWT?</h2>
<ul>
    <li>Odczytać nagłówek (algorytm i typ tokenu) oraz ładunek jako sformatowany JSON.</li>
    <li>Zobaczyć czas wystawienia, czas nieaktywny przed oraz czas wygaśnięcia jako czytelne daty, z wyraźnym statusem: wygasł lub nadal ważny.</li>
    <li>Wkleić cały nagłówek <code>Authorization</code>: prefiks <code>Bearer</code> zostanie usunięty automatycznie.</li>
</ul>

<h2>Jak zdekodować JWT</h2>
<ol>
    <li>Wklej token do panelu wejściowego lub kliknij Przykład.</li>
    <li>Odczytaj nagłówek, ładunek i znaczniki czasu w panelu wyjściowym.</li>
</ol>

<h2>Popularne roszczenia JWT</h2>
<table>
    <thead><tr><th>Roszczenie</th><th>Znaczenie</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Podmiot: kogo dotyczy token, zwykle identyfikator użytkownika</td></tr>
        <tr><td><code>iss</code></td><td>Wystawca: kto utworzył token</td></tr>
        <tr><td><code>aud</code></td><td>Odbiorca: dla kogo przeznaczony jest token</td></tr>
        <tr><td><code>iat</code></td><td>Wystawiono: kiedy token został utworzony</td></tr>
        <tr><td><code>nbf</code></td><td>Nieaktywny przed: token nie jest ważny przed tym czasem</td></tr>
        <tr><td><code>exp</code></td><td>Wygasa: token nie jest ważny po tym czasie</td></tr>
    </tbody>
</table>
