{{-- paypal-fee-calculator page content (hi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal फ़ीस दोनों तरह से कैलकुलेट करें</h2>
<p>देखें कि PayPal किसी भुगतान में से कितना रखता है, या फ़ीस के बाद पूरी राशि पाने के लिए कितनी राशि माँगनी चाहिए।</p>

<h2>इसका उपयोग कैसे करें</h2>
<ol>
    <li><strong>Settings</strong> के अंतर्गत एक <strong>Mode</strong> चुनें: "Fee on amount" या "Amount to request"।</li>
    <li><strong>भुगतान राशि</strong> दर्ज करें, या <strong>वह राशि जो आप प्राप्त करना चाहते हैं</strong>।</li>
    <li><strong>Payment type</strong> चुनें, और किसी दूसरे देश से आने वाले भुगतान के लिए <strong>International</strong> चालू करें।</li>
    <li>शुल्क और वह राशि देखें जो आपको मिलेगी या जो आपको माँगनी चाहिए।</li>
</ol>

<h2>PayPal फ़ीस एक नज़र में (US)</h2>
<table>
    <thead>
        <tr><th>भुगतान का प्रकार</th><th>शुल्क</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>कार्ड भुगतान</td><td>2.99% + 0.49</td></tr>
        <tr><td>वस्तुएँ और सेवाएँ</td><td>2.99%</td></tr>
        <tr><td>अंतरराष्ट्रीय भुगतान</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>मुद्रा रूपांतरण शुल्क शामिल नहीं हैं।</p>

<h2>उदाहरण</h2>
<p>एक ग्राहक PayPal Checkout से 100.00 का भुगतान करता है। PayPal 3.98 रखता है, इसलिए आपके खाते में 96.02 पहुँचते हैं। पूरे 100.00 पाने के लिए इसके बजाय 104.12 माँगें।</p>
<x-calculator-example :tool="$tool" />
