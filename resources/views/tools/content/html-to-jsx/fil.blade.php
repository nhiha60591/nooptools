{{-- html-to-jsx page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang HTML sa JSX para sa React</h2>
<p>Kapag kinopya mo ang markup mula sa template, design tool, o lumang pahina papunta sa React component, kailangan mo pang ayusin nang isa-isa ang dose-dosenang attribute. I-paste lang dito ang HTML at makakakuha ka ng JSX na direktang maipapasok sa component mo.</p>

<h2>Ano ang magagawa mo dito?</h2>
<ul>
    <li>Palitan ang pangalan ng mga attribute: <code>class</code> ay magiging <code>className</code>, <code>for</code> ay magiging <code>htmlFor</code>, <code>tabindex</code> ay magiging <code>tabIndex</code> at marami pang iba.</li>
    <li>I-convert ang inline styles na maging style objects.</li>
    <li>Gawing self-closing ang mga void tag gaya ng <code>&lt;img /&gt;</code> at <code>&lt;input /&gt;</code>.</li>
    <li>Balutin ang maraming root element sa fragment, o sa buong component.</li>
</ul>

<h2>Paano ito gamitin</h2>
<ol>
    <li>I-paste ang HTML sa Input pane.</li>
    <li>I-on ang Wrap in component kung gusto mo ng handang component.</li>
    <li>Kopyahin ang JSX papunta sa project mo.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
