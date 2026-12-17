{{-- json-formatter page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tsara, tabbatar da rage sarari JSON</h2>
<p>Liƙa JSON daga amsar API, layin log ko fayil ɗin config, sannan a dawo da shi an tsara shi da sarari kuma yana da sauƙin karantawa. Mai tsarawa yana kuma duba ko JSON ɗin daidai yake, kuma yana gaya maka inda ya karye.</p>

<h2>Me za ka iya yi da wannan mai tsara JSON?</h2>
<ul>
    <li>Tsara JSON da sarari 2, sarari 4 ko tab.</li>
    <li>Rage JSON zuwa layi ɗaya don adana sarari a cikin buƙatu da ajiya.</li>
    <li>Tsara sunayen maɓalli (keys) bisa tsarin haruffa, wanda ke sauƙaƙa kwatanta takardu biyu.</li>
    <li>Nemo kurakuran tsari da sauri: saƙon yana nuna layi da ginshiƙin matsalar.</li>
    <li>Buɗe fayil <code>.json</code> daga kwamfutarka kuma sauke sakamakon.</li>
</ul>

<h2>Yadda ake tsara JSON</h2>
<ol>
    <li>Liƙa JSON ɗinka a cikin akwatin Shigarwa, ko danna Buɗe fayil.</li>
    <li>Zaɓi Tsara ko Rage, da sararin da kake so.</li>
    <li>Kunna Tsara maɓalli idan kana son maɓallai su bi tsarin haruffa.</li>
    <li>Kwafi sakamakon ko sauke shi a matsayin fayil <code>.json</code>.</li>
</ol>

<h2>Kurakuran JSON na yau da kullum</h2>
<table>
    <thead><tr><th>Kuskure</th><th>Gyara</th></tr></thead>
    <tbody>
        <tr><td>Waƙafi a ƙarshe: <code>[1, 2,]</code></td><td>Cire waƙafin da ke bayan abu na ƙarshe.</td></tr>
        <tr><td>Ƙananan alamomi: <code>{'a': 1}</code></td><td>Yi amfani da alamomi biyu (") ga maɓalli da rubutu.</td></tr>
        <tr><td>Maɓallai ba tare da alamomi ba: <code>{a: 1}</code></td><td>Sanya kowane maɓalli a cikin alamomi biyu (").</td></tr>
        <tr><td>Sharhi: <code>// note</code></td><td>Cire su. JSON ba ya yarda da sharhi.</td></tr>
    </tbody>
</table>

<h2>Misali</h2>
<x-tool-example :tool="$tool" />
