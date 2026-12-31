{{-- html-entities page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Onyesha msimbo na alama kwa usalama ndani ya HTML</h2>
<p>Tumia zana hii kuweka mfano wa msimbo kwenye chapisho la blogu, au kusafisha maandishi yaliyojaa misimbo kama <code>&amp;amp;</code> na <code>&amp;#39;</code>.</p>

<h2>Mfano</h2>
<x-tool-example :tool="$tool" />

<h2>HTML entities zinazotumika sana</h2>
<table>
    <thead>
        <tr><th>Herufi</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Nafasi isiyovunjika</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Je, unahitaji kusimba herufi zenye alama za lafudhi?</h2>
<p>Si kwenye ukurasa wa kawaida. Ikiwa umehifadhiwa kama UTF-8, herufi kama é huonekana vizuri jinsi zilivyo. Zisimbe tu kwa mifumo ya zamani au barua pepe zinazoharibu herufi hizo.</p>
