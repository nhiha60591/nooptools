{{-- html-entities page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ipakita nang ligtas ang code at mga simbolo sa HTML</h2>
<p>Gamitin ang tool na ito para maglagay ng halimbawa ng code sa blog post, o para linisin ang tekstong puno ng mga code tulad ng <code>&amp;amp;</code> at <code>&amp;#39;</code>.</p>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />

<h2>Mga karaniwang entity</h2>
<table>
    <thead>
        <tr><th>Karakter</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Non-breaking space</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Kailangan bang i-encode ang mga accent?</h2>
<p>Hindi sa karaniwang page. Kung naka-save ito bilang UTF-8, tama ang pagpapakita ng mga letrang tulad ng é kahit hindi ito baguhin. I-encode lang ang mga ito para sa mga lumang system o email na nagpapasira sa mga ito.</p>
