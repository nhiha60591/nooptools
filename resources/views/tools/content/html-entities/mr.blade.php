{{-- html-entities page content (mr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML मध्ये कोड आणि चिन्हे सुरक्षितपणे दाखवा</h2>
<p>ब्लॉग पोस्टमध्ये कोडचा नमुना टाकण्यासाठी, किंवा <code>&amp;amp;</code> आणि <code>&amp;#39;</code> सारख्या कोडने भरलेला मजकूर स्वच्छ करण्यासाठी हे टूल वापरा.</p>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />

<h2>नेहमी वापरल्या जाणाऱ्या एंटिटी</h2>
<table>
    <thead>
        <tr><th>अक्षर</th><th>एंटिटी</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>नॉन-ब्रेकिंग स्पेस</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>ॲक्सेंट असलेली अक्षरे एन्कोड करण्याची गरज आहे का?</h2>
<p>सामान्य पेजवर नाही. पेज UTF-8 मध्ये सेव्ह केलेले असेल, तर é सारखी अक्षरे आहेत तशीच बरोबर दिसतात. जुन्या सिस्टीम किंवा ही अक्षरे बिघडवणाऱ्या ईमेलसाठीच ती एन्कोड करा.</p>
