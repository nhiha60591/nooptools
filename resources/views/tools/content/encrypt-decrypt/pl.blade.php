{{-- encrypt-decrypt page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Szyfruj i deszyfruj tekst hasłem</h2>
<p>Musisz wysłać notatkę, klucz lub prywatną wiadomość przez niezaufany kanał? Zaszyfruj ją tutaj hasłem, wyślij wynik, a hasło przekaż innym sposobem. Druga osoba odszyfruje tekst na tej stronie.</p>

<h2>Jak to działa?</h2>
<ul>
    <li>Tekst jest szyfrowany algorytmem AES-256-GCM, nowoczesnym standardem, który wykrywa też ingerencję w dane.</li>
    <li>Klucz powstaje z Twojego hasła za pomocą PBKDF2-SHA-256 i 250 000 iteracji.</li>
    <li>Za każdym razem dodawana jest losowa sól i wektor IV, więc ten sam tekst daje inny wynik.</li>
    <li>Wszystko działa w Twojej przeglądarce: ani tekst, ani hasło nie są nigdzie wysyłane.</li>
</ul>

<h2>Jak zaszyfrować tekst</h2>
<ol>
    <li>Wybierz opcję Szyfruj i wpisz silne hasło.</li>
    <li>Wklej tekst do panelu Wejście.</li>
    <li>Skopiuj zaszyfrowany tekst. Aby go odczytać, wybierz opcję Deszyfruj, wpisz to samo hasło i wklej tekst.</li>
</ol>
