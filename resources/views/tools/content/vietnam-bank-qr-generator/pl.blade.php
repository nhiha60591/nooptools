{{-- vietqr-generator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Odbieraj płatności przelewem bankowym za pomocą kodu QR</h2>
<p>VietQR to krajowy standard kodów QR do przelewów bankowych w Wietnamie, prowadzony przez NAPAS. Płatnik skanuje Twój kod w aplikacji bankowej, widzi uzupełnione dane: bank, numer konta i nazwę odbiorcy, a następnie zatwierdza przelew. Nie ma literówek, a za sam kod QR nie płacisz żadnych opłat.</p>
<p>To narzędzie tworzy kody VietQR w Twojej przeglądarce. Numer konta i kwoty nigdy nie trafiają na nasze serwery, a kody nie wygasają.</p>

<h2>Jak z tego korzystać</h2>
<ol>
    <li>Wybierz swój <strong>bank</strong> i wpisz <strong>numer konta</strong>.</li>
    <li>Wybierz <strong>typ</strong>: <strong>Statyczny</strong>, aby kwotę wpisał płatnik, lub <strong>Dynamiczny</strong>, aby kwota była zapisana w kodzie.</li>
    <li>W przypadku dynamicznego kodu QR wpisz <strong>kwotę (VND)</strong>.</li>
    <li>Opcjonalnie dodaj <strong>identyfikator transakcji</strong>, np. numer zamówienia lub faktury, oraz <strong>tytuł przelewu</strong>.</li>
    <li>Wybierz styl <strong>kropek</strong> i <strong>narożników</strong>, <strong>kolor</strong> oraz <strong>format</strong> obrazu.</li>
    <li>Kliknij <strong>Pobierz</strong>, a potem zeskanuj kod własną aplikacją bankową, aby sprawdzić dane, zanim go udostępnisz.</li>
</ol>

<h2>Statyczny czy dynamiczny?</h2>
<table>
    <thead>
        <tr><th></th><th>Statyczny</th><th>Dynamiczny</th></tr>
    </thead>
    <tbody>
        <tr><td>Zawiera</td><td>Bank i numer konta</td><td>Bank, numer konta i kwotę</td></tr>
        <tr><td>Kwota</td><td>Wpisuje ją płatnik</td><td>Jest uzupełniona dla płatnika</td></tr>
        <tr><td>Najlepszy do</td><td>Tabliczki przy kasie, stoiska lub słoika na napiwki</td><td>Faktur, zamówień online, czynszu i wspólnych rachunków</td></tr>
        <tr><td>Ponowne użycie</td><td>Drukujesz raz i używasz przy każdej płatności</td><td>Dla każdej kwoty tworzysz nowy kod</td></tr>
    </tbody>
</table>
<p>Oba typy mogą zawierać identyfikator transakcji i tytuł przelewu. Identyfikator transakcji jest dodawany na początku tytułu, dzięki czemu widać go na wyciągu bankowym i możesz łatwo przypisać każdą płatność do zamówienia.</p>

<h2>Co zawiera kod VietQR</h2>
<p>Kod zawiera tekst w formacie EMVCo, z którego korzystają banki na całym świecie, z następującymi polami:</p>
<ul>
    <li>Identyfikator schematu VietQR oraz 6-cyfrowy numer identyfikacyjny banku (BIN), np. <code>970436</code> dla Vietcombank.</li>
    <li>Numer Twojego konta i kod usługi dla przelewu na konto.</li>
    <li>Waluta (dong wietnamski) i kraj (Wietnam).</li>
    <li>W przypadku dynamicznego kodu: kwota.</li>
    <li>Identyfikator transakcji w polu referencyjnym oraz tytuł przelewu, jeśli je dodasz.</li>
    <li>Suma kontrolna, dzięki której aplikacje bankowe wykryją, że kod został uszkodzony lub zmieniony.</li>
</ul>

<h2>Wskazówki</h2>
<ul>
    <li>Zawsze najpierw zeskanuj nowy kod własną aplikacją bankową i sprawdź wyświetlaną nazwę właściciela konta.</li>
    <li>Użyj numeru konta z aplikacji bankowej, a nie numeru karty.</li>
    <li>Tytuły przelewów niech będą krótkie i bez znaków diakrytycznych. Są one usuwane automatycznie.</li>
    <li>Drukując statyczny kod do postawienia przy kasie, zadbaj, aby miał co najmniej 3 cm szerokości, był płaski i czysty.</li>
</ul>
