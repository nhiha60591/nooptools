{{-- qr-code-generator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Utwórz kod QR z dowolnego tekstu</h2>
<p>Kod QR to kwadratowy kod kreskowy, który odczytuje aparat w telefonie. Po zeskanowaniu otwiera stronę internetową, łączy z siecią Wi-Fi, zapisuje kontakt lub wyświetla wiadomość. Wpisz lub wklej treść, a kod QR pojawi się od razu i będzie gotowy do pobrania.</p>
<p>Kody są statyczne: treść jest zapisana w samym wzorze. Nigdy nie tracą ważności, nie mają limitu skanowań i nie przekierowują ludzi przez link śledzący. Wszystko powstaje w Twojej przeglądarce, więc nic, co wpiszesz, nie jest wysyłane na nasze serwery.</p>

<h2>Jak z tego korzystać</h2>
<ol>
    <li>Wklej link lub wpisz tekst po lewej stronie. W przypadku Wi-Fi, kontaktów i innych danych użyj jednego z poniższych formatów.</li>
    <li>Wybierz <strong>SVG</strong> do druku i programów graficznych albo <strong>PNG</strong> do dokumentów, komunikatorów i stron internetowych.</li>
    <li>Ustaw <strong>Rozmiar (px)</strong> oraz <strong>Margines</strong> wokół kodu.</li>
    <li>Dopasuj wygląd: wybierz kształt <strong>Kropek</strong>, <strong>Narożników</strong> i <strong>Kropek w narożnikach</strong>, ustaw <strong>Kolor</strong> i <strong>Tło</strong>, a w razie potrzeby dodaj swoje <strong>Logo</strong>.</li>
    <li>Kliknij <strong>Pobierz</strong>, aby zapisać obraz, lub <strong>Kopiuj</strong>, aby skopiować kod SVG albo adres data URL obrazu PNG.</li>
    <li>Zanim wydrukujesz kod lub go udostępnisz, zeskanuj go telefonem.</li>
</ol>

<h2>Co można zapisać w kodzie QR</h2>
<p>Telefony rozpoznają te formaty i proponują odpowiednią czynność, na przykład połączenie z siecią lub wykonanie telefonu.</p>
<table>
    <thead>
        <tr><th>Rodzaj</th><th>Tekst do wpisania</th></tr>
    </thead>
    <tbody>
        <tr><td>Strona internetowa</td><td><code>https://example.com</code></td></tr>
        <tr><td>Sieć Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-mail</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Połączenie telefoniczne</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>SMS</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Lokalizacja</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Wizytówka</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Zwykły tekst</td><td>Dowolny tekst, w dowolnym języku</td></tr>
    </tbody>
</table>
<p>Dla Wi-Fi użyj <code>T:WPA</code> dla sieci WPA i WPA2, <code>T:WEP</code> dla starszych sieci albo <code>T:nopass</code> dla sieci otwartej. Przed każdym znakiem <code>;</code>, <code>,</code>, <code>:</code> lub <code>\</code> w nazwie sieci albo haśle dodaj ukośnik odwrotny.</p>

<h2>Dostosuj wygląd kodu QR</h2>
<table>
    <thead>
        <tr><th>Opcja</th><th>Dostępne wartości</th></tr>
    </thead>
    <tbody>
        <tr><td>Kropki</td><td>Kwadratowe, Zaokrąglone (sąsiednie kropki łączą się w gładkie kształty) lub Kropki (okrągłe kropki)</td></tr>
        <tr><td>Narożniki</td><td>Kwadratowe, Zaokrąglone lub Okrągłe dla trzech dużych kwadratów w rogach</td></tr>
        <tr><td>Kropki w narożnikach</td><td>Kwadratowe, Zaokrąglone lub Okrągłe dla kropki wewnątrz każdego narożnego kwadratu</td></tr>
        <tr><td>Przezroczyste tło</td><td>Pozostawia tło puste, dzięki czemu możesz umieścić kod na własnym projekcie</td></tr>
        <tr><td>Logo</td><td>Obraz z Twojego urządzenia, umieszczony na środku na małym podkładzie; <strong>Rozmiar logo (%)</strong> określa jego szerokość</td></tr>
    </tbody>
</table>
<p>Po dodaniu logo kod zawsze używa wysokiego poziomu korekcji błędów, dzięki czemu da się go odczytać, mimo że logo zasłania jego część. Logo jest wczytywane w Twojej przeglądarce i nigdy nie jest przesyłane na serwer.</p>

<h2>Poziomy korekcji błędów</h2>
<p>Kody QR zawierają dodatkowe dane naprawcze, dzięki czemu można je odczytać, nawet gdy część kodu jest uszkodzona lub zasłonięta. Wyższy poziom jest bardziej odporny, ale kod staje się gęstszy.</p>
<table>
    <thead>
        <tr><th>Poziom</th><th>Może odzyskać</th><th>Najlepszy do</th></tr>
    </thead>
    <tbody>
        <tr><td>Niski</td><td>Około 7%</td><td>Długiego tekstu wyświetlanego na ekranach</td></tr>
        <tr><td>Średni</td><td>Około 15%</td><td>Większości zastosowań</td></tr>
        <tr><td>Kwartylowy</td><td>Około 25%</td><td>Drukowanych kodów, które mogą się zetrzeć</td></tr>
        <tr><td>Wysoki</td><td>Około 30%</td><td>Małych wydruków, chropowatych powierzchni lub kodu z logo</td></tr>
    </tbody>
</table>

<h2>Wskazówki, jak uzyskać kod, który zawsze się skanuje</h2>
<ul>
    <li>Zadbaj o mocny kontrast: ciemny kod na jasnym tle. Kody odwrócone lub blade nie działają na wielu telefonach.</li>
    <li>Przy przezroczystym tle umieść kod na jasnym, jednolitym obszarze, a nie na zdjęciu ani ciemnym kolorze.</li>
    <li>Zostaw wokół kodu margines co najmniej 4 modułów. Skanery potrzebują tej strefy ciszy, aby go znaleźć.</li>
    <li>Drukuj kod o szerokości co najmniej 2 cm, a większy, jeśli ludzie będą go skanować z daleka.</li>
    <li>Krótsza treść daje prostszy kod. Użyj krótkiego linku zamiast długiego adresu URL z parametrami śledzącymi.</li>
    <li>Przy dużych wydrukach używaj SVG, aby krawędzie pozostały ostre.</li>
</ul>
