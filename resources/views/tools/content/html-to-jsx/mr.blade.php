{{-- html-to-jsx page content (mr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React साठी HTML चे JSX मध्ये रूपांतर करा</h2>
<p>टेम्पलेट, डिझाइन टूल किंवा जुन्या पेजवरून मार्कअप React कॉम्पोनंटमध्ये कॉपी केल्यावर डझनभर अ‍ॅट्रिब्यूट हाताने दुरुस्त करावे लागतात. येथे HTML पेस्ट करा आणि थेट कॉम्पोनंटमध्ये वापरता येणारे JSX मिळवा.</p>

<h2>याने तुम्ही काय करू शकता?</h2>
<ul>
    <li>अ‍ॅट्रिब्यूट्सची नावे बदला: <code>class</code> ते <code>className</code>, <code>for</code> ते <code>htmlFor</code>, <code>tabindex</code> ते <code>tabIndex</code> आणि इतर.</li>
    <li>इनलाइन स्टाइल्सचे style ऑब्जेक्ट्समध्ये रूपांतर करा.</li>
    <li><code>&lt;img /&gt;</code> आणि <code>&lt;input /&gt;</code> सारखे void टॅग्ज स्वतः बंद करा.</li>
    <li>अनेक रूट एलिमेंट्स फ्रॅगमेंटमध्ये किंवा संपूर्ण कॉम्पोनंटमध्ये गुंडाळा.</li>
</ul>

<h2>वापरण्याची पद्धत</h2>
<ol>
    <li>इनपुट पेनमध्ये HTML पेस्ट करा.</li>
    <li>तयार कॉम्पोनंट हवा असल्यास Wrap in component चालू करा.</li>
    <li>JSX तुमच्या प्रोजेक्टमध्ये कॉपी करा.</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
