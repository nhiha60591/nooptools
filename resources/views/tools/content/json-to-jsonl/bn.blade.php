{{-- json-to-jsonl page content (bn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON এবং JSON Lines-এর মধ্যে রূপান্তর করুন</h2>
<p>BigQuery ও Elasticsearch থেকে শুরু করে OpenAI fine-tuning পর্যন্ত অনেক টুল প্রতি লাইনে একটি করে JSON রেকর্ড চায়। একটি JSON অ্যারেকে JSONL-এ রূপান্তর করুন, অথবা JSONL-কে আবার পড়ার উপযোগী অ্যারেতে ফেরান।</p>

<h2>এটি দিয়ে কী করা যায়?</h2>
<ul>
    <li>একটি JSON অ্যারেকে JSONL-এ রূপান্তর করুন, প্রতি লাইনে একটি কমপ্যাক্ট অবজেক্ট।</li>
    <li>JSONL-কে আবার সুন্দরভাবে ফরম্যাট করা JSON অ্যারেতে রূপান্তর করুন।</li>
    <li>JSONL ফাইলে অবৈধ JSON ঠিক কোন লাইনে আছে তা খুঁজে বের করুন।</li>
    <li>ফলাফল <code>.jsonl</code> বা <code>.json</code> হিসেবে ডাউনলোড করুন।</li>
</ul>

<h2>কীভাবে ব্যবহার করবেন</h2>
<ol>
    <li>Input প্যানে একটি JSON অ্যারে বা JSONL পেস্ট করুন।</li>
    <li>রূপান্তরের দিক বেছে নিন, অথবা Swap চাপুন।</li>
    <li>ফলাফল কপি বা ডাউনলোড করুন।</li>
</ol>

<h2>উদাহরণ</h2>
<x-tool-example :tool="$tool" />
