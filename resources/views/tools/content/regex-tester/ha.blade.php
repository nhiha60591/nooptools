{{-- regex-tester page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gwada pattern kafin ka yi amfani da shi</h2>
<p>Rubuta regular expression da wani rubutu don ganin abin da yake daidaitawa nan take. Ana haskaka kowane daidaito (match) kuma a jera shi tare da matsayinsa da groups ɗinsa.</p>

<h2>Yadda ake amfani da shi</h2>
<ol>
    <li>Rubuta pattern ba tare da slashes ba, sannan ka kunna flags ɗin da kake buƙata.</li>
    <li>Manna rubutun da za a bincika.</li>
    <li>Idan kana so, cika <strong>Maye gurbi da</strong> don ganin rubutun bayan maye gurbi.</li>
</ol>

<h2>Taƙaitaccen bayani</h2>
<table>
    <thead>
        <tr><th>Pattern</th><th>Yana daidaitawa da</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Lamba ɗaya</td></tr>
        <tr><td><code>\w</code></td><td>Harafi daga a zuwa z, lamba ko underscore</td></tr>
        <tr><td><code>\s</code></td><td>Sarari, tab ko saukar layi</td></tr>
        <tr><td><code>.</code></td><td>Kowane harafi sai dai saukar layi</td></tr>
        <tr><td><code>a*</code></td><td>Sau sifili ko fiye</td></tr>
        <tr><td><code>a+</code></td><td>Sau ɗaya ko fiye</td></tr>
        <tr><td><code>a?</code></td><td>Sau sifili ko sau ɗaya</td></tr>
        <tr><td><code>[abc]</code></td><td>Ɗaya daga cikin waɗannan haruffa</td></tr>
        <tr><td><code>(abc)</code></td><td>Group da za ka iya sake amfani da shi a matsayin <code>$1</code></td></tr>
        <tr><td><code>^</code> da <code>$</code></td><td>Farkon rubutu da ƙarshensa, ko na kowane layi idan an kunna flag ɗin m</td></tr>
    </tbody>
</table>
