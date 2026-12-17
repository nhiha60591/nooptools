{{-- css-validator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Suriin ang iyong CSS para sa mga error</h2>
<p>Ang maling type sa pangalan ng property o maling value ay nagiging dahilan para tahimik na laktawan ng browser ang linyang iyon. Inililista ng validator na ito ang bawat problema kasama ang numero ng linya, para maayos mo ito bago pa umabot sa production.</p>

<h2>Ano ang sinusuri ng CSS validator?</h2>
<ul>
    <li>Mga hindi kilalang property, gaya ng <code>colr</code> sa halip na <code>color</code>.</li>
    <li>Mga di-wastong value, gaya ng <code>width: 10 px</code> o sobrang dami ng value para sa <code>margin</code>.</li>
    <li>Mga di-wastong selector at rule na walang selector.</li>
    <li>Kulang o sobrang braces, at mga hindi kilalang at-rule.</li>
    <li>Modernong CSS: custom properties, nesting, <code>@layer</code>, <code>@container</code> at iba pa.</li>
</ul>

<h2>Paano i-validate ang CSS</h2>
<ol>
    <li>I-paste ang iyong stylesheet sa Input pane, o magbukas ng <code>.css</code> na file.</li>
    <li>Basahin ang report: bawat problema ay may kasamang numero ng linya.</li>
    <li>Ayusin ang mga linya sa iyong editor at i-paste muli para makumpirma.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
