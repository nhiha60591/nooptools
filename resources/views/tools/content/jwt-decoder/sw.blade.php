{{-- jwt-decoder page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Simbua JSON Web Token</h2>
<p>JWT ina sehemu tatu za Base64URL zilizotenganishwa kwa nukta: kichwa, mzigo wenye madai, na sahihi. Bandika tokeni ili usome kichwa na mzigo wake kama JSON iliyopangwa, na uangalie wakati inapoisha.</p>

<h2>Unaweza kufanya nini na kisimbua hiki cha JWT?</h2>
<ul>
    <li>Soma kichwa (algorithm na aina ya tokeni) na mzigo kama JSON iliyopangwa.</li>
    <li>Ona nyakati za kutolewa, kuanza kutumika na kuisha kama tarehe zinazosomeka, pamoja na hali wazi ya kuwa imeisha muda au bado ni halali.</li>
    <li>Bandika kichwa kizima cha <code>Authorization</code>: kiambishi <code>Bearer</code> kinaondolewa kiotomatiki.</li>
</ul>

<h2>Jinsi ya kusimbua JWT</h2>
<ol>
    <li>Bandika tokeni kwenye kidirisha cha Ingizo, au bofya Sampuli.</li>
    <li>Soma kichwa, mzigo na madai ya muda kwenye kidirisha cha Matokeo.</li>
</ol>

<h2>Madai ya kawaida ya JWT</h2>
<table>
    <thead><tr><th>Dai</th><th>Maana</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Mada: tokeni inamhusu nani, kwa kawaida kitambulisho cha mtumiaji</td></tr>
        <tr><td><code>iss</code></td><td>Mtoaji: ni nani aliyeunda tokeni</td></tr>
        <tr><td><code>aud</code></td><td>Hadhira: tokeni imekusudiwa kwa nani</td></tr>
        <tr><td><code>iat</code></td><td>Imetolewa mnamo: wakati tokeni iliundwa</td></tr>
        <tr><td><code>nbf</code></td><td>Si halali kabla ya: tokeni haifai kabla ya wakati huu</td></tr>
        <tr><td><code>exp</code></td><td>Inaisha mnamo: tokeni haifai baada ya wakati huu</td></tr>
    </tbody>
</table>
