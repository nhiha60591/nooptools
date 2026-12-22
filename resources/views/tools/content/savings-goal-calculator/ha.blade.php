{{-- savings-goal-calculator page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mayar da buri zuwa shirin wata-wata</h2>
<p>Ko kuɗin gida ne, mota ko tanadin gaggawa, shigar da nawa kake buƙata, abin da ka riga ka ajiye, adadin riba da lokacin da kake buƙatar kuɗin. Za ka ga nawa ya kamata ka ware kowane wata don cimma burin.</p>

<h2>Yadda ake amfani da shi</h2>
<ol>
    <li>Shigar da <strong>Burin tanadi</strong> da <strong>Tanadin yanzu</strong>.</li>
    <li>Shigar da <strong>Ribar shekara</strong> da tanadinka yake samu. Yi amfani da 0% idan kuɗin tsabar kuɗi ne.</li>
    <li>Shigar da <strong>Shekarun cimma buri</strong>.</li>
    <li>Karanta ajiyar wata-wata. Tana sabuntawa yayin da kake rubutu.</li>
</ol>

<h2>Dabarar lissafi</h2>
<table>
    <thead>
        <tr><th>Sakamako</th><th>Dabara</th></tr>
    </thead>
    <tbody>
        <tr><td>Ƙaruwar wata-wata (g)</td><td>1 + riba ÷ 12</td></tr>
        <tr><td>Abin da har yanzu ake buƙata</td><td>buri − tanadin yanzu × g<sup>n</sup></td></tr>
        <tr><td>Ajiyar wata-wata</td><td>abin da ake buƙata × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n shi ne adadin watanni. Idan babu riba, ajiyar wata-wata kawai ita ce abin da ake buƙata ÷ n.</p>

<h2>Misali</h2>
<p>Don cimma 50,000.00 cikin shekaru 5 da 5,000.00 a ajiye da riba ta 4%, za ka buƙaci ajiyar 662.08 kowane wata. Za ka saka 39,724.61, kuma riba za ta ƙara 5,275.39.</p>
<x-calculator-example :tool="$tool" />

<h2>Yadda za ka dore a kai</h2>
<ul>
    <li><strong>Sanya shi ya zama na kai-tsaye.</strong> Shirya aika kuɗi na dindindin a ranar albashi don a ajiye kuɗin kafin ka samu damar kashe su.</li>
    <li><strong>Ƙara masa lokaci.</strong> Shekara ɗaya ƙari tana rage ajiyar wata-wata kuma tana bai wa riba damar yin aiki mai yawa.</li>
    <li><strong>Sake dubawa.</strong> Idan ribar ko tanadinka ya canza, shigar da sababbin lambobi don shirin ya ci gaba da tafiya daidai.</li>
</ul>
