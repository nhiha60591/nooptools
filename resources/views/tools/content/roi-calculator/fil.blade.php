{{-- roi-calculator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sulit ba ito?</h2>
<p>Ipinapakita ng return on investment (ROI) kung gaano ang kinita ng isang puhunan kumpara sa ginastos dito. Ilagay ang halagang inilagak mo at ang halagang nabalik sa iyo para makita ang kita, ang ROI at ang money multiple. Idagdag kung gaano katagal mo itong hinawakan para makita ang annualized ROI, para maikumpara mo ang mga puhunang magkakaiba ang tagal.</p>

<h2>Paano gamitin</h2>
<ol>
    <li>Ilagay ang <strong>Halagang inilagak</strong>, kasama ang mga bayarin.</li>
    <li>Ilagay ang <strong>Halagang nabalik</strong>: ang presyo ng pagbenta o kasalukuyang halaga, kasama ang anumang kitang ibinayad nito.</li>
    <li>Kung gusto, ilagay ang <strong>Taon na hawak</strong>.</li>
    <li>Basahin ang resulta. Nag-a-update ito habang nagta-type ka.</li>
</ol>

<h2>Ang mga formula</h2>
<table>
    <thead>
        <tr><th>Resulta</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Kita</td><td>nabalik − inilagak</td></tr>
        <tr><td>ROI</td><td>(nabalik − inilagak) ÷ inilagak</td></tr>
        <tr><td>Annualized ROI</td><td>(nabalik ÷ inilagak)<sup>1 ÷ taon</sup> − 1</td></tr>
        <tr><td>Money multiple</td><td>nabalik ÷ inilagak</td></tr>
    </tbody>
</table>

<h2>Halimbawa</h2>
<p>Naglagak ka ng 10,000.00 at nakabalik ka ng 15,000.00 pagkalipas ng 3 taon. Ang kita ay 5,000.00, o 50% na ROI, na katumbas ng 14.47% kada taon kapag na-annualize.</p>
<x-calculator-example :tool="$tool" />

<h2>Bakit mahalaga ang annualized ROI</h2>
<p>Mas maganda pakinggan ang 50% na kita kaysa sa 30%, pero hindi kung inabot ito ng sampung taon sa halip na dalawa. Inilalagay ng annualized ROI ang dalawa sa parehong taunang sukatan: ang 50% sa loob ng 10 taon ay humigit-kumulang 4.1% kada taon, habang ang 30% sa loob ng 2 taon ay humigit-kumulang 14% kada taon.</p>
