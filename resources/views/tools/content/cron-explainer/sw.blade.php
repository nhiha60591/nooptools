{{-- cron-explainer page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Soma ratiba ya cron kwa haraka</h2>
<p>Bandika mstari kutoka kwenye crontab yako, pamoja na amri au bila amri. Utaona maana ya kila sehemu na nyakati tano zijazo za utekelezaji. Ongeza mistari zaidi ili kukagua ratiba kadhaa kwa wakati mmoja.</p>

<h2>Ratiba za kawaida</h2>
<table>
    <thead>
        <tr><th>Ratiba</th><th>Hutekelezwa</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Kila dakika 5</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Kila saa, saa kamili</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Saa 8:30, Jumatatu hadi Ijumaa</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Usiku wa manane siku ya kwanza ya kila mwezi</td></tr>
        <tr><td><code>@weekly</code></td><td>Usiku wa manane kila Jumapili</td></tr>
    </tbody>
</table>

<h2>Angalia saa za eneo za seva</h2>
<p>Nyakati za utekelezaji zinazoonyeshwa hapa hutumia saa za eneo lako. Cron hutumia saa za eneo za seva, ambazo mara nyingi ni UTC, kwa hivyo kazi inaweza kutekelezwa saa tofauti kwako.</p>
