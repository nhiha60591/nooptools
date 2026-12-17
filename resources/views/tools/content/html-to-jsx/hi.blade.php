{{-- html-to-jsx page content (hi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React के लिए HTML को JSX में बदलें</h2>
<p>किसी टेम्पलेट, डिज़ाइन टूल या पुराने पेज से मार्कअप को React कॉम्पोनेंट में कॉपी करने का मतलब है दर्जनों एट्रिब्यूट हाथ से ठीक करना। HTML यहाँ पेस्ट करें और ऐसा JSX पाएँ जिसे आप सीधे कॉम्पोनेंट में डाल सकें।</p>

<h2>इससे आप क्या कर सकते हैं?</h2>
<ul>
    <li>एट्रिब्यूट के नाम बदलें: <code>class</code> को <code>className</code>, <code>for</code> को <code>htmlFor</code>, <code>tabindex</code> को <code>tabIndex</code> और भी बहुत कुछ।</li>
    <li>इनलाइन स्टाइल को style ऑब्जेक्ट में बदलें।</li>
    <li><code>&lt;img /&gt;</code> और <code>&lt;input /&gt;</code> जैसे void टैग को सेल्फ-क्लोज़ करें।</li>
    <li>कई रूट एलिमेंट को एक फ़्रैगमेंट में, या पूरे कॉम्पोनेंट में रैप करें।</li>
</ul>

<h2>इसका उपयोग कैसे करें</h2>
<ol>
    <li>HTML को इनपुट पेन में पेस्ट करें।</li>
    <li>अगर आपको तैयार कॉम्पोनेंट चाहिए, तो कॉम्पोनेंट में रैप करें विकल्प चालू करें।</li>
    <li>JSX को अपने प्रोजेक्ट में कॉपी करें।</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
