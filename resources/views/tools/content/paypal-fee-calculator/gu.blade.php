{{-- paypal-fee-calculator page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal ફી બંને રીતે ગણો</h2>
<p>PayPal પેમેન્ટમાંથી કેટલું રાખે છે, અથવા ફી પછી તમને પૂરી રકમ મળે તે માટે કેટલી રકમ માંગવી તે જાણો.</p>

<h2>કેવી રીતે વાપરવું</h2>
<ol>
    <li><strong>Settings</strong> હેઠળ <strong>Mode</strong> પસંદ કરો: "Fee on amount" અથવા "Amount to request".</li>
    <li><strong>ચુકવણીની રકમ</strong> અથવા <strong>તમે મેળવવા માંગો છો તે રકમ</strong> દાખલ કરો.</li>
    <li><strong>Payment type</strong> પસંદ કરો, અને બીજા દેશમાંથી આવતી ચુકવણી માટે <strong>International</strong> ચાલુ કરો.</li>
    <li>ફી અને તમને મળનારી અથવા તમારે માગવાની રકમ જુઓ.</li>
</ol>

<h2>PayPal ફી એક નજરમાં (US)</h2>
<table>
    <thead>
        <tr><th>ચુકવણીનો પ્રકાર</th><th>ફી</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>કાર્ડ પેમેન્ટ</td><td>2.99% + 0.49</td></tr>
        <tr><td>Goods &amp; services</td><td>2.99%</td></tr>
        <tr><td>આંતરરાષ્ટ્રીય ચુકવણી</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>કરન્સી કન્વર્ઝન ફી સામેલ નથી.</p>

<h2>ઉદાહરણ</h2>
<p>એક ગ્રાહક PayPal Checkout દ્વારા 100.00 ચૂકવે છે. PayPal 3.98 રાખે છે, એટલે તમારા ખાતામાં 96.02 પહોંચે છે. પૂરા 100.00 મેળવવા માટે તેના બદલે 104.12 માગો.</p>
<x-calculator-example :tool="$tool" />
