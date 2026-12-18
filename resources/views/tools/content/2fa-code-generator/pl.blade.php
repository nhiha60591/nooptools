{{-- 2fa-code-generator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Uzyskaj kod 2FA z klucza tajnego</h2>
<p>Uwierzytelnianie dwuskładnikowe (2FA) wymaga 6-cyfrowego kodu, który zmienia się co 30 sekund. Aplikacje uwierzytelniające tworzą taki kod z klucza tajnego i to narzędzie robi dokładnie to samo. Wklej klucz, a pojawi się aktualny kod wraz z odliczaniem do następnego.</p>
<p>Wszystko działa w Twojej przeglądarce. Twój klucz tajny nigdy nie jest wysyłany na nasze serwery ani zapisywany.</p>

<h2>Jak z tego korzystać</h2>
<ol>
    <li>Skopiuj klucz tajny 2FA ze strony, którą konfigurujesz, lub ze swojej kopii zapasowej.</li>
    <li>Wklej go po lewej stronie. Możesz też wkleić link <code>otpauth://</code> albo kilka kluczy, każdy w osobnym wierszu.</li>
    <li>Skopiuj kod, zanim skończy się odliczanie. Nowy kod pojawi się automatycznie.</li>
    <li>Zmieniaj <strong>Liczbę cyfr</strong>, <strong>Okres (sekundy)</strong> lub <strong>Algorytm</strong> tylko wtedy, gdy strona wymaga niestandardowych ustawień.</li>
</ol>

<h2>Co możesz wkleić</h2>
<table>
    <thead>
        <tr><th>Dane</th><th>Przykład</th></tr>
    </thead>
    <tbody>
        <tr><td>Klucz tajny</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Klucz tajny ze spacjami</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Link otpauth:// z kodu QR</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Ustawienia zawarte w linku <code>otpauth://</code>, takie jak liczba cyfr lub okres, mają pierwszeństwo przed opcjami.</p>

<h2>Jak działają kody 2FA</h2>
<p>Kody opierają się na standardzie TOTP (RFC 6238), używanym przez Google Authenticator, Microsoft Authenticator, Authy i większość serwisów.</p>
<ol>
    <li>Klucz tajny jest dekodowany z Base32 do bajtów, które współdzielicie Ty i serwis.</li>
    <li>Bieżący czas jest dzielony na 30-sekundowe kroki, dzięki czemu każdy otrzymuje ten sam numer kroku.</li>
    <li>HMAC-SHA1 z numeru kroku, z użyciem klucza tajnego, jest skracany do 6-cyfrowej liczby.</li>
    <li>Serwis wykonuje te same obliczenia. Jeśli liczby się zgadzają, zostajesz zalogowany.</li>
</ol>
<p>Ponieważ potrzebne są tylko czas i klucz tajny, kody działają offline. Zegar w urządzeniu musi jednak wskazywać poprawny czas.</p>

<h2>Zadbaj o bezpieczeństwo klucza</h2>
<ul>
    <li>Klucz tajny 2FA jest równie wrażliwy jak hasło. Każdy, kto go ma, może generować Twoje kody.</li>
    <li>Kopie zapasowe przechowuj w menedżerze haseł lub zaszyfrowanej notatce, nigdy w zwykłym e-mailu ani na czacie.</li>
    <li>Wklejaj klucze tajne tylko w narzędziach, które działają w przeglądarce, takich jak to.</li>
</ul>
