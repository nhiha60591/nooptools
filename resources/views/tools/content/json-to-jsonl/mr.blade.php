{{-- json-to-jsonl page content (mr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON आणि JSON Lines दरम्यान रूपांतर करा</h2>
<p>BigQuery आणि Elasticsearch पासून OpenAI fine-tuning पर्यंत अनेक साधनांना प्रत्येक ओळीत एक JSON रेकॉर्ड हवा असतो. JSON array चे JSONL मध्ये रूपांतर करा, किंवा JSONL पुन्हा वाचता येण्याजोग्या array मध्ये बदला.</p>

<h2>तुम्ही यासह काय करू शकता?</h2>
<ul>
    <li>JSON array चे JSONL मध्ये रूपांतर करा, प्रत्येक ओळीत एक संक्षिप्त ऑब्जेक्ट.</li>
    <li>JSONL चे पुन्हा सुटसुटीत मांडणी केलेल्या JSON array मध्ये रूपांतर करा.</li>
    <li>JSONL फाइलमधील अवैध JSON असलेली नेमकी ओळ शोधा.</li>
    <li>निकाल <code>.jsonl</code> किंवा <code>.json</code> स्वरूपात डाउनलोड करा.</li>
</ul>

<h2>हे कसे वापरायचे</h2>
<ol>
    <li>JSON array किंवा JSONL इनपुट पॅनमध्ये पेस्ट करा.</li>
    <li>दिशा निवडा, किंवा Swap दाबा.</li>
    <li>निकाल कॉपी करा किंवा डाउनलोड करा.</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
