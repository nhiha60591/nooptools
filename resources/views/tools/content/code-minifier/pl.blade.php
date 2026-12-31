{{-- code-minifier page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mniejsze pliki, szybsze strony</h2>
<p>Komentarze i wcięcia pomagają ludziom czytać kod, ale przeglądarki ich nie potrzebują. Po ich usunięciu pliki są mniejsze, więc jest mniej danych do pobrania.</p>

<h2>Jak zminifikować kod</h2>
<ol>
    <li>Wybierz HTML, CSS lub JavaScript.</li>
    <li>Wklej kod lub otwórz plik.</li>
    <li>Skopiuj lub pobierz wynik. Rozmiary są widoczne pod każdym polem.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

<h2>Co zostaje zachowane</h2>
<ul>
    <li>Tekst wewnątrz <code>&lt;pre&gt;</code> i <code>&lt;textarea&gt;</code>, gdzie spacje są widoczne</li>
    <li>Komentarze z licencją, które zaczynają się od <code>/*!</code></li>
    <li>Style i skrypty wewnątrz strony HTML, które również są minifikowane</li>
</ul>
