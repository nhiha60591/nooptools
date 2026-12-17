{{-- markdown-to-html page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konwersja Markdown na HTML</h2>
<p>Napisz tekst w Markdownie i otrzymaj czysty HTML, który wkleisz do CMS-a, szablonu e-maila lub strony internetowej. Podgląd na żywo pokazuje, jak wynik będzie wyglądał, gdy piszesz.</p>

<h2>Co możesz zrobić za pomocą tego konwertera?</h2>
<ul>
    <li>Konwertować Markdown w wariancie GitHub: nagłówki, listy, linki, obrazy, tabele, listy zadań i bloki kodu ogrodzone znacznikami.</li>
    <li>Zobaczyć pod edytorem podgląd wyrenderowanego HTML na żywo.</li>
    <li>Otworzyć plik <code>.md</code> i pobrać wynik jako plik <code>.html</code>.</li>
</ul>

<h2>Jak przekonwertować Markdown na HTML</h2>
<ol>
    <li>Wpisz lub wklej Markdown w panelu Wejście albo kliknij Otwórz plik.</li>
    <li>Sprawdź wynik w Podglądzie.</li>
    <li>Skopiuj HTML lub go pobierz.</li>
</ol>

<h2>Ściągawka Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Tytuł</code></td><td><code>&lt;h1&gt;Tytuł&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**pogrubienie**</code></td><td><code>&lt;strong&gt;pogrubienie&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*kursywa*</code></td><td><code>&lt;em&gt;kursywa&lt;/em&gt;</code></td></tr>
        <tr><td><code>[tekst](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;tekst&lt;/a&gt;</code></td></tr>
        <tr><td><code>- element</code></td><td><code>&lt;ul&gt;&lt;li&gt;element&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`kod`</code></td><td><code>&lt;code&gt;kod&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Potrzebujesz kierunku odwrotnego? Skorzystaj z <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">konwertera HTML na Markdown</a>.</p>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
