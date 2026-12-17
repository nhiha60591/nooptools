{{-- toml-validator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-validate ang mga TOML config file</h2>
<p>Ang TOML ang config format sa likod ng Cargo, pyproject.toml, Hugo at marami pang ibang tool. Ang isang nawawalang quote o duplicate key ay maaaring pumigil sa build. I-paste ang iyong file dito para mabilis mahanap ang problema.</p>

<h2>Ano ang magagawa mo rito?</h2>
<ul>
    <li>Suriin ang syntax ayon sa TOML 1.0.</li>
    <li>Tingnan ang eksaktong linya at column ng unang error.</li>
    <li>Mahuli ang duplicate key, maling date, at mga string o array na hindi nasara.</li>
    <li>Kumuha ng bilang ng table at key kapag valid ang file.</li>
</ul>

<h2>Paano ito gamitin</h2>
<ol>
    <li>I-paste ang TOML sa Input pane, o magbukas ng <code>.toml</code> file.</li>
    <li>Basahin ang resulta: valid, o ang error kasama ang linya at column nito.</li>
    <li>Ayusin ang linya at suriin muli.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
