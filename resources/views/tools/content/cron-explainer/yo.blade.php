{{-- cron-explainer page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ka àkókò cron ní ìwòyí kan</h2>
<p>Lẹ̀ ìlà kan láti inú crontab rẹ mọ́ ibí, pẹ̀lú àṣẹ tàbí láìsí i. Wàá rí ohun tí ààyè kọ̀ọ̀kan túmọ̀ sí àti àwọn àkókò márùn-ún tó kàn tí yóò ṣiṣẹ́. Fi àwọn ìlà míì kún un láti ṣàyẹ̀wò ọ̀pọ̀ àkókò papọ̀.</p>

<h2>Àwọn àkókò tí a sábà máa ń lò</h2>
<table>
    <thead>
        <tr><th>Àkókò</th><th>Ìgbà tí ó ń ṣiṣẹ́</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Ní ìṣẹ́jú márùn-ún-márùn-ún</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Ní wákàtí kọ̀ọ̀kan, ní àkókò gangan</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Ní aago 8:30, láti Ọjọ́ Ajé dé Ọjọ́ Ẹtì</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Ní ọ̀gànjọ́ ọjọ́ kìíní oṣù kọ̀ọ̀kan</td></tr>
        <tr><td><code>@weekly</code></td><td>Ní ọ̀gànjọ́ ọjọ́ Àìkú kọ̀ọ̀kan</td></tr>
    </tbody>
</table>

<h2>Ṣàyẹ̀wò agbègbè àkókò olùpèsè</h2>
<p>Agbègbè àkókò tìrẹ ni a fi ṣe àwọn àkókò ìṣiṣẹ́ tó wà níbí. Agbègbè àkókò olùpèsè (server) ni cron ń lò, èyí tí ó sábà máa ń jẹ́ UTC, nítorí náà iṣẹ́ náà lè ṣiṣẹ́ ní wákàtí tó yàtọ̀ sí tìrẹ.</p>
