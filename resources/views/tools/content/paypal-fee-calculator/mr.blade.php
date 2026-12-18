{{-- paypal-fee-calculator page content (mr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal शुल्क दोन्ही प्रकारे मोजा</h2>
<p>PayPal एखाद्या पेमेंटमधून किती रक्कम घेते ते शोधा, किंवा शुल्कानंतर पूर्ण रक्कम मिळण्यासाठी किती रक्कम मागावी ते जाणून घ्या.</p>

<h2>कसे वापरावे</h2>
<ol>
    <li><strong>Settings</strong> अंतर्गत <strong>Mode</strong> निवडा: "Fee on amount" किंवा "Amount to request".</li>
    <li><strong>पेमेंट रक्कम</strong> किंवा <strong>तुम्हाला मिळवायची असलेली रक्कम</strong> टाका.</li>
    <li><strong>Payment type</strong> निवडा, आणि दुसऱ्या देशातून येणाऱ्या पेमेंटसाठी <strong>International</strong> चालू करा.</li>
    <li>शुल्क आणि तुम्हाला मिळणारी किंवा मागवायची रक्कम पहा.</li>
</ol>

<h2>PayPal शुल्क एका नजरेत (US)</h2>
<table>
    <thead>
        <tr><th>पेमेंटचा प्रकार</th><th>शुल्क</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>कार्ड पेमेंट</td><td>2.99% + 0.49</td></tr>
        <tr><td>वस्तू आणि सेवा</td><td>2.99%</td></tr>
        <tr><td>आंतरराष्ट्रीय पेमेंट</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>चलन रूपांतरण शुल्क यात समाविष्ट नाही.</p>

<h2>उदाहरण</h2>
<p>एक ग्राहक PayPal Checkout द्वारे 100.00 भरतो. PayPal 3.98 ठेवते, त्यामुळे तुमच्या खात्यात 96.02 जमा होतात. पूर्ण 100.00 मिळवण्यासाठी त्याऐवजी 104.12 मागा.</p>
<x-calculator-example :tool="$tool" />
