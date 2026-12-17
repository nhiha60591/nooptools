{{-- json-viewer page content (sw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chunguza JSON kama mti</h2>
<p>Majibu marefu ya API na faili za usanidi ni vigumu kusomeka kama maandishi ghafi. Bandika data hapa na uivinjari kama mti: fungua sehemu unazozihitaji tu, tafuta funguo au thamani, na nakili njia kamili ya sehemu yoyote.</p>

<h2>Unaweza kufanya nini na kitazamaji hiki cha JSON?</h2>
<ul>
    <li>Fungua na kufunga vitu (objects) na safu (arrays), au panua na kukunja vyote kwa mara moja.</li>
    <li>Ona idadi ya vipengele vilivyomo kwenye kila kitu na safu, kama <code>{4}</code> au <code>[3]</code>.</li>
    <li>Tafuta funguo na thamani. Matokeo yanaangaziwa na mti unafunguka kuonyesha yalipo.</li>
    <li>Bofya safu ili upate njia yake, kama <code>$.employees.employee[0].firstName</code>, tayari kutumika kwenye msimbo.</li>
    <li>Fungua viungo vilivyomo kwenye thamani za maandishi kwa bofya moja.</li>
    <li>Nakili au pakua JSON iliyopangwa, pamoja na funguo zilizopangwa kwa mpangilio ukipenda.</li>
</ul>

<h2>Jinsi ya kutazama JSON</h2>
<ol>
    <li>Bandika JSON yako kwenye kidirisha cha Ingizo, au bofya Fungua faili.</li>
    <li>Vinjari mti upande wa kulia. Bofya mishale kufungua au kufunga nodi.</li>
    <li>Andika kwenye kisanduku cha utafutaji ili kupata ufunguo au thamani.</li>
    <li>Bofya safu kisha utumie Nakili njia ili kunakili mahali ilipo kwenye hati.</li>
</ol>

<h2>Kusoma mti</h2>
<table>
    <thead><tr><th>Inavyoonyeshwa</th><th>Maana yake</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Kitu chenye funguo 3.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Safu yenye vipengele 2. Vipengele vinahesabiwa kuanzia 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Maandishi (string).</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Namba, thamani ya kweli/uongo (boolean) na thamani tupu.</td></tr>
    </tbody>
</table>

<h2>Mfano</h2>
<x-tool-example :tool="$tool" />
