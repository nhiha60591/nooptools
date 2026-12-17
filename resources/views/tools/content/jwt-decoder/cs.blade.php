{{-- jwt-decoder page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Dekódování JSON Web Tokenu</h2>
<p>JWT se skládá ze tří částí kódovaných pomocí Base64URL, oddělených tečkami: z hlavičky, payloadu s tvrzeními a podpisu. Vložte token a přečtěte si jeho hlavičku a payload jako formátovaný JSON a zjistěte, kdy vyprší.</p>

<h2>Co s tímto dekodérem JWT můžete dělat?</h2>
<ul>
    <li>Přečíst hlavičku (algoritmus a typ tokenu) a payload jako formátovaný JSON.</li>
    <li>Zobrazit časy vydání, začátku platnosti a vypršení jako čitelná data s jasným stavem, zda token vypršel, nebo je stále platný.</li>
    <li>Vložit celou hlavičku <code>Authorization</code>: předpona <code>Bearer</code> se odstraní automaticky.</li>
</ul>

<h2>Jak dekódovat JWT</h2>
<ol>
    <li>Vložte token do panelu Vstup, nebo klikněte na Ukázka.</li>
    <li>Přečtěte si hlavičku, payload a časová tvrzení v panelu Výstup.</li>
</ol>

<h2>Běžná tvrzení JWT</h2>
<table>
    <thead><tr><th>Tvrzení</th><th>Význam</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subjekt: na koho se token vztahuje, obvykle ID uživatele</td></tr>
        <tr><td><code>iss</code></td><td>Vydavatel: kdo token vytvořil</td></tr>
        <tr><td><code>aud</code></td><td>Příjemce: pro koho je token určen</td></tr>
        <tr><td><code>iat</code></td><td>Vydáno: kdy byl token vytvořen</td></tr>
        <tr><td><code>nbf</code></td><td>Neplatné před: token není platný před tímto časem</td></tr>
        <tr><td><code>exp</code></td><td>Vyprší: token není platný po tomto čase</td></tr>
    </tbody>
</table>
