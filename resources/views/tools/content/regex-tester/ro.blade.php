{{-- regex-tester page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Încearcă un tipar înainte să-l folosești</h2>
<p>Scrie o expresie regulată și un text pentru a vedea imediat ce se potrivește. Fiecare potrivire este evidențiată și listată cu poziția și grupurile ei.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>Scrie tiparul fără bare oblice și activează flagurile de care ai nevoie.</li>
    <li>Lipește textul în care vrei să cauți.</li>
    <li>Opțional, completează <strong>Înlocuiește cu</strong> pentru a vedea textul după înlocuire.</li>
</ol>

<h2>Referință rapidă</h2>
<table>
    <thead>
        <tr><th>Tipar</th><th>Se potrivește cu</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>O cifră</td></tr>
        <tr><td><code>\w</code></td><td>O literă de la a la z, o cifră sau un caracter de subliniere</td></tr>
        <tr><td><code>\s</code></td><td>Un spațiu, o tabulare sau un sfârșit de rând</td></tr>
        <tr><td><code>.</code></td><td>Orice caracter, în afară de sfârșitul de rând</td></tr>
        <tr><td><code>a*</code></td><td>De zero sau mai multe ori</td></tr>
        <tr><td><code>a+</code></td><td>De una sau mai multe ori</td></tr>
        <tr><td><code>a?</code></td><td>De zero ori sau o dată</td></tr>
        <tr><td><code>[abc]</code></td><td>Unul dintre aceste caractere</td></tr>
        <tr><td><code>(abc)</code></td><td>Un grup pe care îl poți refolosi ca <code>$1</code></td></tr>
        <tr><td><code>^</code> și <code>$</code></td><td>Începutul și sfârșitul textului, sau al fiecărui rând cu flagul m</td></tr>
    </tbody>
</table>
