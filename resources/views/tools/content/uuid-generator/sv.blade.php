{{-- uuid-generator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Generera UUID:er och ULID:er</h2>
<p>Skapa unika ID:n till databasrader, API-resurser, filer och testdata. Generera upp till 500 åt gången och kopiera dem som en lista, ett per rad.</p>

<h2>Vad kan du göra med generatorn?</h2>
<ul>
    <li>Generera slumpmässiga UUID v4-, tidsordnade UUID v7- eller ULID-värden.</li>
    <li>Skapa 1 till 500 ID:n åt gången, med gemener eller versaler.</li>
    <li>Få ID:n från webbläsarens kryptografiskt säkra slumptalsgenerator.</li>
</ul>

<h2>Så genererar du UUID:er</h2>
<ol>
    <li>Välj typ och hur många du behöver.</li>
    <li>Klicka på Generera för en ny omgång.</li>
    <li>Kopiera listan eller ladda ner den som en textfil.</li>
</ol>

<h2>UUID v4, UUID v7 eller ULID?</h2>
<table>
    <thead><tr><th>Typ</th><th>Exempel</th><th>Bäst för</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Allmän användning när ordningen inte spelar roll</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Primärnycklar i databaser: nya ID:n sorteras efter äldre, vilket håller index snabba</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>Korta, sorterbara ID:n som är lätta att läsa och använda i URL:er</td></tr>
    </tbody>
</table>
