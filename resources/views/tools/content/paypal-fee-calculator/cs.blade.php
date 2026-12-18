{{-- paypal-fee-calculator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Výpočet poplatků PayPal oběma směry</h2>
<p>Zjistěte, kolik PayPal z platby strhne, nebo kolik požadovat, abyste po odečtení poplatků dostali celou částku.</p>

<h2>Jak kalkulačku používat</h2>
<ol>
    <li>V části <strong>Nastavení</strong> vyberte <strong>Režim</strong>: „Poplatek z částky“ nebo „Částka k vyžádání“.</li>
    <li>Zadejte <strong>Částku platby</strong> nebo <strong>Částku, kterou chcete obdržet</strong>.</li>
    <li>Vyberte <strong>Typ platby</strong> a u plateb ze zahraničí zapněte možnost <strong>Mezinárodní</strong>.</li>
    <li>Přečtěte si poplatek a částku, kterou obdržíte nebo kterou máte vyžádat.</li>
</ol>

<h2>Poplatky PayPal ve zkratce (USA)</h2>
<table>
    <thead>
        <tr><th>Typ platby</th><th>Poplatek</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49 % + 0,49</td></tr>
        <tr><td>Platba kartou</td><td>2,99 % + 0,49</td></tr>
        <tr><td>Zboží a služby</td><td>2,99 %</td></tr>
        <tr><td>Mezinárodní platby</td><td>+1,5 %</td></tr>
    </tbody>
</table>
<p>Poplatky za převod měn nejsou zahrnuty.</p>

<h2>Příklad výpočtu</h2>
<p>Zákazník zaplatí 100,00 přes PayPal Checkout. PayPal si ponechá 3,98, takže na váš účet dorazí 96,02. Abyste obdrželi celých 100,00, vyžádejte si místo toho 104,12.</p>
<x-calculator-example :tool="$tool" />
