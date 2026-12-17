{{-- hash-generator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Generowanie skrótów MD5, SHA-1, SHA-256 i SHA-512</h2>
<p>Funkcja skrótu zamienia dowolny tekst na odcisk palca o stałej długości. Ten sam tekst zawsze daje ten sam skrót, a nawet zmiana jednej litery daje zupełnie inny wynik. Skrótów używa się do porównywania plików i ciągów znaków, sprawdzania pobranych plików lub tworzenia kluczy pamięci podręcznej.</p>

<h2>Co możesz zrobić w tym generatorze skrótów?</h2>
<ul>
    <li>Od razu uzyskać skróty MD5, SHA-1, SHA-256, SHA-384 i SHA-512 swojego tekstu.</li>
    <li>Haszować tekst w dowolnym języku i z emotikonami: tekst jest najpierw kodowany w UTF-8, tak jak w większości języków programowania.</li>
    <li>Wyświetlać skróty w szesnastkowym zapisie małymi lub wielkimi literami.</li>
</ul>

<h2>Jak wygenerować skrót</h2>
<ol>
    <li>Wklej tekst do panelu Wejście lub kliknij Otwórz plik.</li>
    <li>Skopiuj potrzebny skrót z panelu Wyjście.</li>
</ol>

<h2>Którego skrótu użyć?</h2>
<p>Do wszystkiego, co dotyczy bezpieczeństwa, używaj SHA-256 lub silniejszej funkcji. MD5 i SHA-1 nie nadają się do celów bezpieczeństwa, ale nadal sprawdzają się jako szybkie sumy kontrolne. Do przechowywania haseł nie stosuj żadnego z tych skrótów samodzielnie: użyj wolnej funkcji do haszowania haseł, takiej jak bcrypt lub Argon2.</p>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
