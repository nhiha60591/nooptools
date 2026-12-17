{{-- toml-to-json page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang TOML sa JSON</h2>
<p>Basahin ang TOML config mula sa code na JSON lang ang kayang intindihin, o tingnan ang Cargo.toml o pyproject.toml bilang plain data. I-paste ang TOML at makakakuha ka ng naka-format na JSON.</p>

<h2>Ano ang magagawa mo rito?</h2>
<ul>
    <li>I-convert ang tables, nested tables, at arrays of tables.</li>
    <li>Gawing ISO 8601 strings ang mga petsa at oras ng TOML.</li>
    <li>Makita ang mga error kasama ang linya at column.</li>
    <li>Pumili ng 2 spaces, 4 spaces, o tabs para sa JSON.</li>
</ul>

<h2>Paano ito gamitin</h2>
<ol>
    <li>I-paste ang TOML sa Input pane, o buksan ang isang <code>.toml</code> file.</li>
    <li>Piliin ang indent.</li>
    <li>Kopyahin ang JSON o i-download ito.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
