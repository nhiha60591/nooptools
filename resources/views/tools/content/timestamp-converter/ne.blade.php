{{-- timestamp-converter page content (ne). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unix timestamp को मितिमा रूपान्तरण र मिति</h2>
<p>Unix timestamp ले 1 January 1970, 00:00 UTC देखि बितेका सेकेन्ड गन्छ। लगहरू, डाटाबेस र APIs ले यसलाई प्रयोग गर्छन् किनभने यो छोटो हुन्छ र यसमा समय क्षेत्र हुँदैन। यो उपकरणले timestamp लाई पढ्न मिल्ने मितिमा बदल्छ, र मितिलाई फेरि timestamp मा बदल्छ।</p>

<h2>यो कन्भर्टरले के गर्न सक्छ?</h2>
<ul>
    <li>Unix सेकेन्ड, Unix मिलिसेकेन्ड वा <code>2026-01-31T09:00:00Z</code> जस्तो मिति टाँस्नुहोस्।</li>
    <li>एकैपटक सेकेन्ड, मिलिसेकेन्ड, ISO 8601, UTC र तपाईंको आफ्नै समय क्षेत्रमा समय हेर्नुहोस्।</li>
    <li>त्यो क्षण कति समय अघि, वा कति समय पछि हो, सो हेर्नुहोस्।</li>
</ul>

<h2>timestamp कसरी रूपान्तरण गर्ने</h2>
<ol>
    <li>Input प्यानलमा timestamp वा मिति टाँस्नुहोस्। एउटा नमुना प्रयोग गर्न Sample मा क्लिक गर्नुहोस्।</li>
    <li>Output प्यानलमा हरेक ढाँचा पढ्नुहोस्, र तपाईंलाई चाहिने ढाँचा कपी गर्नुहोस्।</li>
</ol>

<h2>Timestamp का ढाँचाहरू</h2>
<table>
    <thead><tr><th>ढाँचा</th><th>उदाहरण</th><th>प्रयोग गर्ने</th></tr></thead>
    <tbody>
        <tr><td>Unix सेकेन्ड (10 अंक)</td><td><code>1767225600</code></td><td>अधिकांश डाटाबेस, PHP, Python, JWT</td></tr>
        <tr><td>Unix मिलिसेकेन्ड (13 अंक)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON APIs</td></tr>
    </tbody>
</table>
