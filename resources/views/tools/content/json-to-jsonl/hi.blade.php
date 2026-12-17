{{-- json-to-jsonl page content (hi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON और JSON Lines के बीच कन्वर्ट करें</h2>
<p>BigQuery और Elasticsearch से लेकर OpenAI fine-tuning तक, कई टूल हर पंक्ति में एक JSON रिकॉर्ड चाहते हैं। JSON array को JSONL में बदलें, या JSONL को वापस पढ़ने में आसान array में बदलें।</p>

<h2>आप इससे क्या कर सकते हैं?</h2>
<ul>
    <li>JSON array को JSONL में बदलें, हर पंक्ति में एक कॉम्पैक्ट ऑब्जेक्ट।</li>
    <li>JSONL को वापस सुव्यवस्थित (pretty-printed) JSON array में बदलें।</li>
    <li>JSONL फ़ाइल में अमान्य JSON वाली सटीक पंक्ति ढूँढें।</li>
    <li>नतीजा <code>.jsonl</code> या <code>.json</code> के रूप में डाउनलोड करें।</li>
</ul>

<h2>इसका इस्तेमाल कैसे करें</h2>
<ol>
    <li>Input पैन में JSON array या JSONL पेस्ट करें।</li>
    <li>दिशा चुनें, या Swap दबाएँ।</li>
    <li>नतीजा कॉपी या डाउनलोड करें।</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
