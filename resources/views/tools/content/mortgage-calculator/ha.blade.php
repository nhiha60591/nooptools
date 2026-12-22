{{-- mortgage-calculator page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cikakken biyan kuɗin gidanka na wata-wata</h2>
<p>Biyan jinginar gida ya fi kuɗin rancen kansa. Shigar da farashin gida, kuɗin gaba da za ka biya, kuɗin ruwa da tsawon lokacin rance, sannan ka ƙara harajin kadara, inshorar gida da kuɗin HOA don ganin abin da za ka biya a zahiri kowane wata.</p>

<h2>Yadda ake amfani da shi</h2>
<ol>
    <li>Shigar da <strong>Farashin gida</strong> da <strong>Kuɗin gaba da za a biya</strong> a matsayin kashi na farashin.</li>
    <li>Shigar da <strong>Kuɗin ruwa na shekara</strong> da <strong>Tsawon lokacin rance</strong> a shekaru.</li>
    <li>Shigar da <strong>Harajin kadara</strong> da <strong>Inshorar gida</strong> na shekara, da duk <strong>Kuɗin HOA</strong> na wata-wata. Ka bar su a 0 idan kana son ganin asalin rance da ruwa kawai.</li>
    <li>Karanta sakamakon. Yana sabuntawa yayin da kake rubutu.</li>
</ol>

<h2>Dabarar lissafi</h2>
<table>
    <thead>
        <tr><th>Sakamako</th><th>Dabara</th></tr>
    </thead>
    <tbody>
        <tr><td>Adadin rance (P)</td><td>farashin gida − kuɗin gaba</td></tr>
        <tr><td>Asalin rance da ruwa</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Biyan kuɗi na wata-wata</td><td>asalin rance da ruwa + (harajin kadara + inshora) ÷ 12 + HOA</td></tr>
        <tr><td>Jimillar kuɗin ruwa</td><td>asalin rance da ruwa × n − P</td></tr>
    </tbody>
</table>
<p>r shi ne kuɗin ruwa na wata (kuɗin ruwa na shekara ÷ 12) kuma n shi ne adadin biyan kuɗi na wata-wata (shekaru × 12).</p>

<h2>Misali da lissafi</h2>
<p>Gida na 400,000.00 da kuɗin gaba na kashi 20% ya bar rance na 320,000.00. A kuɗin ruwa na 6.5% a tsawon shekaru 30, asalin rance da ruwa su ne 2,022.62 a wata. Tare da harajin kadara na 4,800.00 da inshora na 1,500.00 a shekara, cikakken biyan kuɗin shi ne 2,547.62.</p>
<x-calculator-example :tool="$tool" />

<h2>Kafin ka nema</h2>
<ul>
    <li><strong>PMI.</strong> Idan kuɗin gaba bai kai 20% ba, masu bayar da rance kan ƙara inshorar jinginar gida ta sirri (PMI). Ƙara kuɗinta na shekara a filin inshora.</li>
    <li><strong>Kuɗaɗen rufe ciniki.</strong> Kuɗaɗen lokacin sa hannu yawanci su ne 2–5% na rancen, kuma ba sa cikin biyan kuɗi na wata-wata.</li>
    <li><strong>Tsawon lokaci.</strong> Rancen shekaru 15 yana da biyan kuɗi mafi yawa fiye da na shekaru 30, amma jimillar kuɗin ruwansa ya fi ƙaranci sosai.</li>
</ul>
