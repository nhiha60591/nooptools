{{-- paypal-fee-calculator page content (te). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal ఫీజులను రెండు విధాలుగా లెక్కించండి</h2>
<p>PayPal ఒక చెల్లింపు నుండి ఎంత తీసుకుంటుందో చూడండి, లేదా ఫీజుల తర్వాత మీకు పూర్తి మొత్తం అందాలంటే ఎంత అడగాలో తెలుసుకోండి.</p>

<h2>ఎలా ఉపయోగించాలి</h2>
<ol>
    <li><strong>Settings</strong> కింద ఒక <strong>Mode</strong> ఎంచుకోండి: "Fee on amount" లేదా "Amount to request".</li>
    <li><strong>చెల్లింపు మొత్తం</strong> నమోదు చేయండి, లేదా <strong>మీరు అందుకోవాలనుకునే మొత్తం</strong> నమోదు చేయండి.</li>
    <li><strong>Payment type</strong> ఎంచుకోండి, మరో దేశం నుండి వచ్చే చెల్లింపుల కోసం <strong>International</strong> ఆన్ చేయండి.</li>
    <li>ఫీజును, అలాగే మీకు అందే మొత్తాన్ని లేదా అభ్యర్థించాల్సిన మొత్తాన్ని చూడండి.</li>
</ol>

<h2>PayPal ఫీజులు ఒక చూపులో (US)</h2>
<table>
    <thead>
        <tr><th>చెల్లింపు రకం</th><th>ఫీజు</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>కార్డ్ చెల్లింపు</td><td>2.99% + 0.49</td></tr>
        <tr><td>వస్తువులు &amp; సేవలు</td><td>2.99%</td></tr>
        <tr><td>అంతర్జాతీయ చెల్లింపులు</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>కరెన్సీ మార్పిడి ఫీజులు చేర్చబడలేదు.</p>

<h2>ఉదాహరణ</h2>
<p>ఒక కస్టమర్ PayPal Checkout ద్వారా 100.00 చెల్లిస్తారు. PayPal 3.98 తీసుకుంటుంది, కాబట్టి మీ ఖాతాకు 96.02 చేరుతుంది. పూర్తి 100.00 అందుకోవాలంటే, బదులుగా 104.12 అభ్యర్థించండి.</p>
<x-calculator-example :tool="$tool" />
