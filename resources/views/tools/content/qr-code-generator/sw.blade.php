{{-- qr-code-generator page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tengeneza msimbo wa QR kutoka kwa maandishi yoyote</h2>
<p>Msimbo wa QR ni msimbopau wa mraba ambao kamera za simu zinaweza kuusoma. Kuuskani hufungua tovuti, huunganisha kwenye mtandao wa Wi-Fi, huhifadhi mwasiliani au huonyesha ujumbe. Andika au bandika maudhui yako na msimbo wa QR huonekana papo hapo, tayari kupakuliwa.</p>
<p>Misimbo hii ni tuli: maudhui yako yanahifadhiwa ndani ya mchoro wenyewe. Haiishi muda wake, haina kikomo cha kuskaniwa na haiwapitishi watu kwenye kiungo cha kufuatilia. Kila kitu hutengenezwa kwenye kivinjari chako, kwa hivyo hakuna unachoandika kinachotumwa kwenye seva zetu.</p>

<h2>Jinsi ya kuitumia</h2>
<ol>
    <li>Bandika kiungo au andika maandishi yako upande wa kushoto. Kwa Wi-Fi, kadi za mawasiliano na kadhalika, tumia mojawapo ya miundo iliyo hapa chini.</li>
    <li>Chagua <strong>SVG</strong> kwa uchapishaji na zana za usanifu, au <strong>PNG</strong> kwa hati, mazungumzo na tovuti.</li>
    <li>Weka <strong>Ukubwa (px)</strong> na <strong>Pambizo</strong> inayozunguka msimbo.</li>
    <li>Upe mwonekano: chagua maumbo ya <strong>Nukta</strong>, <strong>Pembe</strong> na <strong>Nukta za pembeni</strong>, chagua <strong>Rangi</strong> na <strong>Mandharinyuma</strong>, na uongeze <strong>Nembo</strong> yako ukipenda.</li>
    <li>Bofya <strong>Pakua</strong> ili kuhifadhi picha, au <strong>Nakili</strong> ili kunakili msimbo wa SVG au data URL ya PNG.</li>
    <li>Skani msimbo kwa simu yako kabla ya kuuchapisha au kuusambaza.</li>
</ol>

<h2>Unachoweza kuweka kwenye msimbo wa QR</h2>
<p>Simu hutambua miundo hii na kutoa kitendo kinachofaa, kama vile kuunganisha kwenye mtandao au kupiga namba.</p>
<table>
    <thead>
        <tr><th>Aina</th><th>Maandishi ya kuingiza</th></tr>
    </thead>
    <tbody>
        <tr><td>Tovuti</td><td><code>https://example.com</code></td></tr>
        <tr><td>Mtandao wa Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>Barua pepe</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Simu</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Ujumbe mfupi</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Mahali</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Kadi ya mawasiliano</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Maandishi matupu</td><td>Maandishi yoyote, katika lugha yoyote</td></tr>
    </tbody>
</table>
<p>Kwa Wi-Fi, tumia <code>T:WPA</code> kwa mitandao ya WPA na WPA2, <code>T:WEP</code> kwa ya zamani zaidi, au <code>T:nopass</code> kwa mtandao wazi. Weka mkwaju wa nyuma kabla ya <code>;</code>, <code>,</code>, <code>:</code> au <code>\</code> yoyote katika jina la mtandao au nenosiri.</p>

<h2>Pamba msimbo wako wa QR</h2>
<table>
    <thead>
        <tr><th>Chaguo</th><th>Machaguo</th></tr>
    </thead>
    <tbody>
        <tr><td>Nukta</td><td>Mraba, Mviringo kidogo (nukta jirani huungana kuwa maumbo laini) au Nukta (nukta za duara)</td></tr>
        <tr><td>Pembe</td><td>Mraba, Mviringo kidogo au Duara kwa miraba mikubwa mitatu iliyo pembeni</td></tr>
        <tr><td>Nukta za pembeni</td><td>Mraba, Mviringo kidogo au Duara kwa nukta iliyo ndani ya kila mraba wa pembeni</td></tr>
        <tr><td>Mandharinyuma yenye uwazi</td><td>Huacha mandharinyuma wazi, ili uweke msimbo kwenye muundo wako mwenyewe</td></tr>
        <tr><td>Nembo</td><td>Picha kutoka kwenye kifaa chako, inayowekwa katikati juu ya kipande kidogo cha mandhari; <strong>Ukubwa wa nembo (%)</strong> huweka upana wake</td></tr>
    </tbody>
</table>
<p>Ukiongeza nembo, msimbo hutumia kila mara kiwango cha Juu cha usahihishaji wa makosa, hivyo bado unaweza kusomeka ingawa nembo inafunika sehemu yake. Nembo yako husomwa kwenye kivinjari chako na haipakiwi popote.</p>

<h2>Viwango vya usahihishaji wa makosa</h2>
<p>Misimbo ya QR huhifadhi data ya ziada ya urejeshaji, hivyo inaweza kusomeka hata sehemu ya msimbo ikiharibika au kufunikwa. Kiwango cha juu zaidi ni imara zaidi lakini hufanya msimbo kuwa mnene zaidi.</p>
<table>
    <thead>
        <tr><th>Kiwango</th><th>Kinaweza kurejesha</th><th>Kinafaa zaidi kwa</th></tr>
    </thead>
    <tbody>
        <tr><td>Chini</td><td>Takriban 7%</td><td>Maandishi marefu yanayoonyeshwa kwenye skrini</td></tr>
        <tr><td>Wastani</td><td>Takriban 15%</td><td>Matumizi mengi</td></tr>
        <tr><td>Robo</td><td>Takriban 25%</td><td>Misimbo iliyochapishwa inayoweza kuchakaa</td></tr>
        <tr><td>Juu</td><td>Takriban 30%</td><td>Machapisho madogo, nyuso korofi, au nembo juu yake</td></tr>
    </tbody>
</table>

<h2>Vidokezo vya misimbo inayoskaniwa kila mara</h2>
<ul>
    <li>Hakikisha utofautishaji mkali: msimbo mweusi kwenye mandharinyuma nyepesi. Misimbo iliyogeuzwa rangi au iliyofifia hushindwa kwenye simu nyingi.</li>
    <li>Kwa mandharinyuma yenye uwazi, weka msimbo kwenye eneo jepesi na tupu, si kwenye picha au rangi nyeusi.</li>
    <li>Acha pambizo ya angalau moduli 4 kuzunguka msimbo. Visomaji huhitaji eneo hili tulivu ili kuutambua.</li>
    <li>Uchapishe kwa upana wa angalau sm 2 (inchi 0.8), na zaidi ikiwa watu wataskani kutoka mbali.</li>
    <li>Maudhui mafupi hufanya msimbo kuwa rahisi zaidi. Tumia kiungo kifupi badala ya URL ndefu yenye vigezo vya kufuatilia.</li>
    <li>Tumia SVG unapochapisha kwa ukubwa mkubwa, ili kingo zibaki kali.</li>
</ul>
