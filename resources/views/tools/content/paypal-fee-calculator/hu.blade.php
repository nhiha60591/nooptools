{{-- paypal-fee-calculator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal-díjak kiszámítása mindkét irányban</h2>
<p>Nézze meg, mennyit tart vissza a PayPal egy fizetésből, vagy mekkora összeget kérjen, hogy a díjak levonása után megkapja a teljes összeget.</p>

<h2>Használat</h2>
<ol>
    <li>A <strong>Beállítások</strong> alatt válasszon <strong>Módot</strong>: „Díj az összegből" vagy „Kérendő összeg".</li>
    <li>Adja meg a <strong>Fizetett összeget</strong>, vagy a <strong>Fogadni kívánt összeget</strong>.</li>
    <li>Válassza ki a <strong>Fizetés típusát</strong>, és kapcsolja be a <strong>Nemzetközi</strong> opciót, ha a fizetés másik országból érkezik.</li>
    <li>Olvassa le a díjat, valamint azt az összeget, amelyet megkap, illetve amelyet kérnie kell.</li>
</ol>

<h2>PayPal-díjak dióhéjban (USA)</h2>
<table>
    <thead>
        <tr><th>Fizetés típusa</th><th>Díj</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49% + 0,49</td></tr>
        <tr><td>Kártyás fizetés</td><td>2,99% + 0,49</td></tr>
        <tr><td>Áruk és szolgáltatások</td><td>2,99%</td></tr>
        <tr><td>Nemzetközi fizetések</td><td>+1,5%</td></tr>
    </tbody>
</table>
<p>A pénzváltási díjakat nem tartalmazza.</p>

<h2>Számítási példa</h2>
<p>Egy vásárló 100,00 összeget fizet PayPal Checkouttal. A PayPal 3,98 díjat tart vissza, így 96,02 érkezik a számlájára. Hogy a teljes 100,00 összeget megkapja, ehelyett 104,12 összeget kérjen.</p>
<x-calculator-example :tool="$tool" />
