{{-- vietnam-bank-qr-generator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Odbieraj płatności przelewem bankowym dzięki kodowi QR</h2>
<p>VietQR to krajowy standard kodów QR do przelewów bankowych w Wietnamie, prowadzony przez NAPAS. Płatnik skanuje Twój kod w swojej aplikacji bankowej, widzi uzupełnione dane: bank, konto i nazwę odbiorcy, a następnie potwierdza przelew. Nie ma literówek ani opłat za sam kod QR.</p>
<p>To narzędzie tworzy kody VietQR w przeglądarce. Numer konta i kwoty nigdy nie trafiają na nasze serwery, a kody nie wygasają.</p>

<h2>Jak z niego korzystać</h2>
<ol>
    <li>Wybierz swój <strong>bank</strong> i wpisz <strong>numer konta</strong>.</li>
    <li>Wybierz <strong>typ</strong>: <strong>Statyczny</strong>, aby kwotę wpisał płatnik, lub <strong>Dynamiczny</strong>, aby kwota była zawarta w kodzie.</li>
    <li>Dla dynamicznego kodu wpisz <strong>kwotę (VND)</strong>.</li>
    <li>Opcjonalnie dodaj <strong>identyfikator transakcji</strong>, np. numer zamówienia lub faktury, oraz <strong>tytuł przelewu</strong>.</li>
    <li>Wybierz styl <strong>kropek</strong> i <strong>rogów</strong>, <strong>kolor</strong> oraz <strong>format</strong> obrazu.</li>
    <li>Kliknij <strong>Pobierz</strong>, a potem zeskanuj kod własną aplikacją bankową, aby sprawdzić dane, zanim go udostępnisz.</li>
</ol>

<h2>Statyczny czy dynamiczny?</h2>
<table>
    <thead>
        <tr><th></th><th>Statyczny</th><th>Dynamiczny</th></tr>
    </thead>
    <tbody>
        <tr><td>Zawiera</td><td>Bank i numer konta</td><td>Bank, numer konta i kwotę</td></tr>
        <tr><td>Kwota</td><td>Wpisuje ją płatnik</td><td>Uzupełniona za płatnika</td></tr>
        <tr><td>Najlepszy do</td><td>Tabliczki przy ladzie sklepowej, straganu lub słoika na napiwki</td><td>Faktur, zamówień online, czynszu i wspólnych rachunków</td></tr>
        <tr><td>Wielokrotne użycie</td><td>Wydrukuj raz i używaj przy każdej płatności</td><td>Twórz nowy kod dla każdej kwoty</td></tr>
    </tbody>
</table>
<p>Oba typy mogą zawierać identyfikator transakcji i tytuł przelewu. Identyfikator jest dodawany na początku tytułu, dzięki czemu widać go na wyciągu bankowym i możesz dopasować każdą płatność do zamówienia.</p>

<h2>Co zawiera kod VietQR</h2>
<p>Kod przechowuje tekst w formacie EMVCo, z którego korzystają banki na całym świecie. Zawiera następujące pola:</p>
<ul>
    <li>Identyfikator schematu VietQR oraz 6-cyfrowy identyfikator banku (BIN), np. <code>970436</code> dla Vietcombank.</li>
    <li>Numer Twojego konta i kod usługi dla przelewu na konto.</li>
    <li>Walutę (dong wietnamski) i kraj (Wietnam).</li>
    <li>W przypadku kodu dynamicznego: kwotę.</li>
    <li>Identyfikator transakcji w polu referencyjnym oraz tytuł przelewu, jeśli je dodasz.</li>
    <li>Sumę kontrolną, dzięki której aplikacje bankowe rozpoznają, czy kod został uszkodzony lub zmieniony.</li>
</ul>

<h2>Wskazówki</h2>
<ul>
    <li>Zawsze najpierw zeskanuj nowy kod własną aplikacją bankową i sprawdź wyświetloną nazwę konta.</li>
    <li>Użyj numeru konta z aplikacji bankowej, a nie numeru karty.</li>
    <li>Tytuły przelewów niech będą krótkie i bez znaków diakrytycznych. Są one usuwane automatycznie.</li>
    <li>Drukując kod statyczny do umieszczenia przy ladzie, zadbaj o szerokość co najmniej 3 cm i trzymaj go płasko oraz w czystości.</li>
</ul>
