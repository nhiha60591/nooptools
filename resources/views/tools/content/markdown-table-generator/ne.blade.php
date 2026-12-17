{{-- markdown-table-generator page content (ne). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>स्प्रेडशिटबाट Markdown table बनाउनुहोस्</h2>
<p>हातैले Markdown table लेख्न ढिलो हुन्छ र गल्ती हुने सम्भावना पनि धेरै हुन्छ। Excel वा Google Sheets बाट cells कपी गरेर यहाँ पेस्ट गर्नुहोस्, र सादा पाठमा मिलेर देखिने तथा GitHub मा राम्रोसँग render हुने table पाउनुहोस्।</p>

<h2>यसले के गर्न सक्छ?</h2>
<ul>
    <li>स्प्रेडशिट cells वा CSV पेस्ट गर्नुहोस्।</li>
    <li>सादा पाठमा पढ्न सजिलो होस् भनेर स्तम्भहरूमा padding थप्नुहोस्।</li>
    <li>स्तम्भहरू बायाँ, बीचमा वा दायाँ मिलाउनुहोस्।</li>
    <li>cells भित्रका <code>|</code> चिन्हहरूलाई escape गर्नुहोस्।</li>
</ul>

<h2>कसरी प्रयोग गर्ने</h2>
<ol>
    <li>आफ्नो स्प्रेडशिटबाट cells कपी गरेर Input pane मा पेस्ट गर्नुहोस्।</li>
    <li>alignment छान्नुहोस् र पहिलो पंक्ति header हो कि होइन भन्ने तोक्नुहोस्।</li>
    <li>Markdown लाई आफ्नो README, issue वा नोटमा कपी गर्नुहोस्।</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
