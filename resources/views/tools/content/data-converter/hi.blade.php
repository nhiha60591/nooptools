{{-- data-converter page content (hi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON, YAML, XML और CSV के बीच बदलें</h2>
<p>बिना कोई स्क्रिप्ट लिखे डेटा को एक फ़ॉर्मेट से दूसरे में ले जाएँ। JSON API रिस्पॉन्स को कॉन्फ़िग फ़ाइल के लिए YAML में, CSV एक्सपोर्ट को अपने ऐप के लिए JSON में, या XML फ़ीड को काम लायक JSON में बदलें।</p>

<h2>इस कन्वर्टर से आप क्या कर सकते हैं?</h2>
<ul>
    <li>JSON, YAML, XML और CSV के बीच किसी भी दिशा में बदलें।</li>
    <li>आउटपुट को वापस इनपुट बनाने और दिशा उलटने के लिए Swap पर क्लिक करें।</li>
    <li>CSV और XML की संख्याएँ और true/false मान JSON और YAML में असली नंबर और बूलियन के रूप में पाएँ।</li>
    <li>CSV फ़ाइल गड़बड़ होने पर पंक्ति संख्या के साथ साफ़ त्रुटि संदेश देखें।</li>
    <li>नतीजे को सही एक्सटेंशन के साथ डाउनलोड करें।</li>
</ul>

<h2>डेटा कैसे बदलें</h2>
<ol>
    <li>अपना डेटा Input पैन में पेस्ट करें, या Open file पर क्लिक करें।</li>
    <li>From और To फ़ॉर्मेट चुनें।</li>
    <li>नतीजा कॉपी करें या डाउनलोड करें।</li>
</ol>

<h2>मुझे कौन-सा फ़ॉर्मेट इस्तेमाल करना चाहिए?</h2>
<table>
    <thead><tr><th>फ़ॉर्मेट</th><th>किसके लिए सबसे अच्छा</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API और वेब ऐप</td></tr>
        <tr><td>YAML</td><td>लोगों द्वारा एडिट की जाने वाली कॉन्फ़िग फ़ाइलें, जैसे Docker Compose, Kubernetes और CI पाइपलाइन</td></tr>
        <tr><td>XML</td><td>पुराने API, फ़ीड और एट्रिब्यूट वाले दस्तावेज़</td></tr>
        <tr><td>CSV</td><td>Excel और Google Sheets जैसी स्प्रेडशीट के लिए टेबल</td></tr>
    </tbody>
</table>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
