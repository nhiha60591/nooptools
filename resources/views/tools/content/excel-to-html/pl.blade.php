{{-- excel-to-html page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zamień komórki arkusza w tabelę HTML</h2>
<p>Skopiuj zakres z Excela, Arkuszy Google lub Numbers i wklej go tutaj. Otrzymasz czystą tabelę HTML, którą możesz wkleić na stronę, do wiadomości e-mail lub do CMS-a, wraz z podglądem wyglądu.</p>

<h2>Co możesz zrobić za pomocą tego konwertera?</h2>
<ul>
    <li>Wklejaj komórki bezpośrednio z arkusza (rozdzielone tabulatorami) lub użyj CSV.</li>
    <li>Użyj pierwszego wiersza jako nagłówka z komórkami <code>&lt;th&gt;</code> albo wyłącz tę opcję.</li>
    <li>Zachowaj znaki nowej linii wewnątrz komórek jako <code>&lt;br&gt;</code>.</li>
    <li>Otrzymuj bezpieczny kod: znaki specjalne są zamieniane na encje.</li>
</ul>

<h2>Jak przekonwertować Excel na HTML</h2>
<ol>
    <li>Zaznacz komórki w arkuszu i skopiuj je.</li>
    <li>Wklej je w panelu Wejście.</li>
    <li>Wybierz, czy pierwszy wiersz ma być nagłówkiem.</li>
    <li>Skopiuj kod HTML lub pobierz go jako plik.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
