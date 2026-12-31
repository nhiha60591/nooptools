{{-- regex-tester page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Próbáld ki a mintát, mielőtt használod</h2>
<p>Írj be egy reguláris kifejezést és egy szöveget, és azonnal láthatod, mire illeszkedik. Minden találat ki van emelve, és a pozíciójával meg a csoportjaival együtt fel van sorolva.</p>

<h2>Hogyan használd</h2>
<ol>
    <li>Írd be a mintát perjelek nélkül, és kapcsold be a szükséges jelölőket (flag).</li>
    <li>Illeszd be az átkeresendő szöveget.</li>
    <li>Ha szeretnéd, töltsd ki a <strong>Csere erre</strong> mezőt, hogy előnézetben lásd a szöveget csere után.</li>
</ol>

<h2>Gyorsreferencia</h2>
<table>
    <thead>
        <tr><th>Minta</th><th>Mire illeszkedik</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Egy számjegy</td></tr>
        <tr><td><code>\w</code></td><td>Egy betű a-tól z-ig, egy számjegy vagy egy aláhúzásjel</td></tr>
        <tr><td><code>\s</code></td><td>Szóköz, tabulátor vagy sortörés</td></tr>
        <tr><td><code>.</code></td><td>Bármely karakter a sortörés kivételével</td></tr>
        <tr><td><code>a*</code></td><td>Nulla vagy több alkalommal</td></tr>
        <tr><td><code>a+</code></td><td>Egy vagy több alkalommal</td></tr>
        <tr><td><code>a?</code></td><td>Nulla vagy egy alkalommal</td></tr>
        <tr><td><code>[abc]</code></td><td>A felsorolt karakterek egyike</td></tr>
        <tr><td><code>(abc)</code></td><td>Csoport, amelyre <code>$1</code> néven hivatkozhatsz</td></tr>
        <tr><td><code>^</code> és <code>$</code></td><td>A szöveg eleje és vége, az m jelölővel pedig minden soré</td></tr>
    </tbody>
</table>
