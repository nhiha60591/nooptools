{{-- json-to-jsonl page content (ne). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON और JSON Lines बीच रूपान्तरण गर्नुहोस्</h2>
<p>BigQuery र Elasticsearch देखि OpenAI fine-tuning सम्मका धेरै टूलहरूले प्रत्येक लाइनमा एउटा JSON record चाहन्छन्। JSON array लाई JSONL मा बदल्नुहोस्, वा JSONL लाई पढ्न मिल्ने array मा फर्काउनुहोस्।</p>

<h2>यसबाट के गर्न सकिन्छ?</h2>
<ul>
    <li>JSON array लाई JSONL मा बदल्नुहोस्, प्रत्येक लाइनमा एउटा compact object हुने गरी।</li>
    <li>JSONL लाई फेरि pretty-printed JSON array मा बदल्नुहोस्।</li>
    <li>JSONL फाइलमा अमान्य JSON भएको ठीक लाइन फेला पार्नुहोस्।</li>
    <li>नतिजा <code>.jsonl</code> वा <code>.json</code> रूपमा डाउनलोड गर्नुहोस्।</li>
</ul>

<h2>कसरी प्रयोग गर्ने</h2>
<ol>
    <li>Input pane मा JSON array वा JSONL टाँस्नुहोस्।</li>
    <li>दिशा छान्नुहोस्, वा Swap थिच्नुहोस्।</li>
    <li>नतिजा कपी वा डाउनलोड गर्नुहोस्।</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
