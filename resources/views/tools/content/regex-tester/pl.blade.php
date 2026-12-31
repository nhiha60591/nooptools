{{-- regex-tester page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Wypróbuj wzorzec, zanim go użyjesz</h2>
<p>Wpisz wyrażenie regularne i tekst, aby od razu zobaczyć, co zostanie dopasowane. Każde dopasowanie jest podświetlone i wypisane wraz z pozycją i grupami.</p>

<h2>Jak z tego korzystać</h2>
<ol>
    <li>Wpisz wzorzec bez ukośników i włącz potrzebne flagi.</li>
    <li>Wklej tekst do przeszukania.</li>
    <li>Opcjonalnie wypełnij pole <strong>Zamień na</strong>, aby zobaczyć podgląd tekstu po zamianie.</li>
</ol>

<h2>Krótka ściąga</h2>
<table>
    <thead>
        <tr><th>Wzorzec</th><th>Dopasowuje</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Cyfrę</td></tr>
        <tr><td><code>\w</code></td><td>Literę od a do z, cyfrę lub podkreślenie</td></tr>
        <tr><td><code>\s</code></td><td>Spację, tabulator lub koniec wiersza</td></tr>
        <tr><td><code>.</code></td><td>Dowolny znak oprócz końca wiersza</td></tr>
        <tr><td><code>a*</code></td><td>Zero lub więcej razy</td></tr>
        <tr><td><code>a+</code></td><td>Jeden lub więcej razy</td></tr>
        <tr><td><code>a?</code></td><td>Zero lub jeden raz</td></tr>
        <tr><td><code>[abc]</code></td><td>Jeden z tych znaków</td></tr>
        <tr><td><code>(abc)</code></td><td>Grupę, której możesz użyć ponownie jako <code>$1</code></td></tr>
        <tr><td><code>^</code> i <code>$</code></td><td>Początek i koniec tekstu, a z flagą m także każdego wiersza</td></tr>
    </tbody>
</table>
