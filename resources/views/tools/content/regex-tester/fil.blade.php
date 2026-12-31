{{-- regex-tester page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Subukan ang pattern bago gamitin</h2>
<p>Mag-type ng regular expression at ng teksto para makita agad kung ano ang tinutugma nito. Naka-highlight ang bawat tugma at nakalista kasama ang posisyon at mga group nito.</p>

<h2>Paano gamitin</h2>
<ol>
    <li>I-type ang pattern nang walang slash at i-on ang mga flag na kailangan mo.</li>
    <li>I-paste ang tekstong hahanapan.</li>
    <li>Kung gusto, punan ang <strong>Ipalit sa</strong> para makita ang teksto pagkatapos palitan.</li>
</ol>

<h2>Mabilis na sanggunian</h2>
<table>
    <thead>
        <tr><th>Pattern</th><th>Tinutugma</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Isang digit</td></tr>
        <tr><td><code>\w</code></td><td>Isang letrang a hanggang z, isang digit o isang underscore</td></tr>
        <tr><td><code>\s</code></td><td>Isang espasyo, tab o line break</td></tr>
        <tr><td><code>.</code></td><td>Anumang character maliban sa line break</td></tr>
        <tr><td><code>a*</code></td><td>Zero o higit pang beses</td></tr>
        <tr><td><code>a+</code></td><td>Isa o higit pang beses</td></tr>
        <tr><td><code>a?</code></td><td>Zero o isang beses</td></tr>
        <tr><td><code>[abc]</code></td><td>Isa sa mga character na ito</td></tr>
        <tr><td><code>(abc)</code></td><td>Isang group na magagamit mo ulit bilang <code>$1</code></td></tr>
        <tr><td><code>^</code> at <code>$</code></td><td>Ang simula at dulo ng teksto, o ng bawat linya kapag may m flag</td></tr>
    </tbody>
</table>
