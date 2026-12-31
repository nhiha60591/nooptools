{{-- regex-tester page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Jaribu mfumo kabla ya kuutumia</h2>
<p>Andika regular expression na maandishi ili uone mara moja kinacholingana. Kila kinacholingana huangaziwa na kuorodheshwa pamoja na nafasi yake na vikundi.</p>

<h2>Jinsi ya kutumia</h2>
<ol>
    <li>Andika mfumo bila mikwaju pembeni, kisha washa flags unazohitaji.</li>
    <li>Bandika maandishi ya kutafuta.</li>
    <li>Si lazima: jaza <strong>Badilisha na</strong> ili uone maandishi baada ya kubadilisha.</li>
</ol>

<h2>Rejea ya haraka</h2>
<table>
    <thead>
        <tr><th>Mfumo</th><th>Unalingana na</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Tarakimu</td></tr>
        <tr><td><code>\w</code></td><td>Herufi kutoka a hadi z, tarakimu au mstari wa chini</td></tr>
        <tr><td><code>\s</code></td><td>Nafasi, tab au mstari mpya</td></tr>
        <tr><td><code>.</code></td><td>Herufi yoyote isipokuwa mstari mpya</td></tr>
        <tr><td><code>a*</code></td><td>Mara sifuri au zaidi</td></tr>
        <tr><td><code>a+</code></td><td>Mara moja au zaidi</td></tr>
        <tr><td><code>a?</code></td><td>Mara sifuri au mara moja</td></tr>
        <tr><td><code>[abc]</code></td><td>Mojawapo ya herufi hizi</td></tr>
        <tr><td><code>(abc)</code></td><td>Kikundi unachoweza kukitumia tena kama <code>$1</code></td></tr>
        <tr><td><code>^</code> na <code>$</code></td><td>Mwanzo na mwisho wa maandishi, au wa kila mstari ukiwa na flag ya m</td></tr>
    </tbody>
</table>
