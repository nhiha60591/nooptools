{{-- binary-to-text page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zamieniaj kody binarne i ASCII na tekst</h2>
<p>Komputery zapisują tekst jako liczby. To narzędzie zamienia te liczby z powrotem na czytelny tekst albo zamienia tekst na kody binarne, szesnastkowe, ósemkowe lub dziesiętne – przydatne do zagadek, lekcji i debugowania.</p>

<h2>Co możesz zrobić za pomocą tego konwertera?</h2>
<ul>
    <li>Odkodować zapis binarny, na przykład <code>01001000 01101001</code>, na tekst.</li>
    <li>Zamienić kody ASCII, takie jak <code>72 101 108 108 111</code>, na słowa.</li>
    <li>Zakodować tekst jako binarny, szesnastkowy, ósemkowy lub dziesiętny.</li>
    <li>Wkleić bajty oddzielone spacjami, przecinkami lub bez żadnego separatora.</li>
    <li>Używać dowolnego języka i emoji: bajty są odczytywane jako UTF-8.</li>
</ul>

<h2>Jak zamienić binarny na tekst</h2>
<ol>
    <li>Wklej kody do panelu Wejście.</li>
    <li>Wybierz format: Binarny, Szesnastkowy, Dziesiętny lub Ósemkowy.</li>
    <li>Użyj przycisku Zamień, aby zamienić tekst z powrotem na kody.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
