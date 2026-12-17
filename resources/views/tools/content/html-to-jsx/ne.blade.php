{{-- html-to-jsx page content (ne). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React के लागि HTML लाई JSX मा बदल्नुहोस्</h2>
<p>टेम्प्लेट, डिजाइन उपकरण वा पुरानो पेजबाट मार्कअप कपी गरेर React कम्पोनेन्टमा राख्दा दर्जनौं एट्रिब्युट हातले मिलाउनु पर्छ। यहाँ HTML टाँस्नुहोस् र कम्पोनेन्टमा सीधै राख्न मिल्ने JSX पाउनुहोस्।</p>

<h2>यसले के गर्न सक्छ?</h2>
<ul>
    <li>एट्रिब्युट नाम बदल्नुहोस्: <code>class</code> लाई <code>className</code>, <code>for</code> लाई <code>htmlFor</code>, <code>tabindex</code> लाई <code>tabIndex</code> र अन्य।</li>
    <li>इनलाइन स्टाइललाई style object मा बदल्नुहोस्।</li>
    <li><code>&lt;img /&gt;</code> र <code>&lt;input /&gt;</code> जस्ता void tag लाई स्वयं-बन्द गर्नुहोस्।</li>
    <li>धेरै root element लाई fragment मा, वा पूरै कम्पोनेन्टमा बेर्नुहोस्।</li>
</ul>

<h2>कसरी प्रयोग गर्ने</h2>
<ol>
    <li>Input pane मा HTML टाँस्नुहोस्।</li>
    <li>तयार कम्पोनेन्ट चाहिएमा Wrap in component सक्रिय गर्नुहोस्।</li>
    <li>JSX लाई आफ्नो प्रोजेक्टमा कपी गर्नुहोस्।</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
