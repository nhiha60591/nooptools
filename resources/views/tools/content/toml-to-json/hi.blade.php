{{-- toml-to-json page content (hi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML को JSON में बदलें</h2>
<p>किसी TOML कॉन्फ़िग को ऐसे कोड से पढ़ें जो सिर्फ़ JSON समझता है, या किसी Cargo.toml या pyproject.toml को सादे डेटा के रूप में देखें। TOML पेस्ट करें और फ़ॉर्मैट किया हुआ JSON पाएँ।</p>

<h2>आप इससे क्या कर सकते हैं?</h2>
<ul>
    <li>टेबल, नेस्टेड टेबल और टेबल के array बदलें।</li>
    <li>TOML की तारीखों और समय को ISO 8601 स्ट्रिंग में बदलें।</li>
    <li>त्रुटियाँ पंक्ति और कॉलम के साथ देखें।</li>
    <li>JSON के लिए 2 स्पेस, 4 स्पेस या टैब चुनें।</li>
</ul>

<h2>इस्तेमाल कैसे करें</h2>
<ol>
    <li>TOML को इनपुट पैनल में पेस्ट करें, या कोई <code>.toml</code> फ़ाइल खोलें।</li>
    <li>इंडेंट चुनें।</li>
    <li>JSON कॉपी करें या डाउनलोड करें।</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
