{{-- json-to-toml page content (hi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON को TOML में बदलें</h2>
<p>कॉन्फ़िग फ़ाइल TOML में चाहिए, पर डेटा JSON में है? उसे यहाँ पेस्ट करें। नेस्टेड ऑब्जेक्ट TOML टेबल बन जाते हैं और ऑब्जेक्ट की सूचियाँ टेबल के ऐरे बन जाती हैं।</p>

<h2>आप इससे क्या कर सकते हैं?</h2>
<ul>
    <li>नेस्टेड ऑब्जेक्ट को <code>[tables]</code> में बदलें।</li>
    <li>ऑब्जेक्ट की सूचियों को <code>[[arrays of tables]]</code> में बदलें।</li>
    <li>null मानों को छोड़ दें, क्योंकि TOML इन्हें सपोर्ट नहीं करता।</li>
    <li>नतीजे को <code>.toml</code> फ़ाइल के रूप में डाउनलोड करें।</li>
</ul>

<h2>इसका इस्तेमाल कैसे करें</h2>
<ol>
    <li>इनपुट पेन में एक JSON ऑब्जेक्ट पेस्ट करें।</li>
    <li>TOML आउटपुट जाँचें।</li>
    <li>इसे कॉपी करें या डाउनलोड करें।</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
