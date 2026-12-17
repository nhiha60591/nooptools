{{-- case-converter page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konwertuj tekst między konwencjami nazewnictwa</h2>
<p>Zmieniaj nazwy zmiennych, kolumn i kluczy w kilka sekund. Wklej jedną nazwę w każdym wierszu i przekonwertuj je wszystkie na camelCase, snake_case, kebab-case lub inną konwencję. Konwerter poprawnie dzieli słowa nawet w mieszanym tekście, takim jak <code>getUserByID</code> czy <code>HTTP response</code>.</p>

<h2>Co możesz zrobić z tym konwerterem wielkości liter?</h2>
<ul>
    <li>Konwertować do camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, małych liter lub WIELKICH LITER.</li>
    <li>Konwertować całą listę naraz: każdy wiersz jest przetwarzany osobno.</li>
    <li>Używać dowolnego języka, w tym liter z diakrytykami.</li>
</ul>

<h2>Jak zmienić wielkość liter</h2>
<ol>
    <li>Wklej tekst do panelu Wejście, jedną nazwę w każdym wierszu.</li>
    <li>Wybierz konwencję.</li>
    <li>Skopiuj wynik.</li>
</ol>

<h2>Konwencje nazewnictwa w skrócie</h2>
<table>
    <thead><tr><th>Konwencja</th><th>Przykład</th><th>Często spotykana w</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>zmiennych w JavaScript i Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>nazwach klas i komponentów</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby i kolumnach baz danych</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>adresach URL, klasach CSS i nazwach plików</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>stałych i zmiennych środowiskowych</td></tr>
    </tbody>
</table>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
