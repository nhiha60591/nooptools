{{-- json-to-jsonl page content (km). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>បម្លែងរវាង JSON និង JSON Lines</h2>
<p>ឧបករណ៍ជាច្រើន ចាប់ពី BigQuery និង Elasticsearch ដល់ការ fine-tuning របស់ OpenAI ត្រូវការ record JSON មួយក្នុងមួយបន្ទាត់។ បម្លែង array JSON ទៅជា JSONL ឬបម្លែង JSONL ត្រឡប់ទៅជា array JSON ដែលអានងាយស្រួលវិញ។</p>

<h2>តើអ្នកអាចធ្វើអ្វីដោយប្រើវា?</h2>
<ul>
    <li>បម្លែង array JSON ទៅជា JSONL ដោយមាន object ប្រណីតមួយក្នុងមួយបន្ទាត់។</li>
    <li>បម្លែង JSONL ត្រឡប់ទៅជា array JSON ដែលបានจัดรูปแบบให้อ่านง่าย។</li>
    <li>ស្វែងរកបន្ទាត់ពិតប្រាកដដែលមាន JSON មិនត្រឹមត្រូវនៅក្នុងឯកសារ JSONL។</li>
    <li>ទាញយកលទ្ធផលជា <code>.jsonl</code> ឬ <code>.json</code>។</li>
</ul>

<h2>របៀបប្រើ</h2>
<ol>
    <li>បិទភ្ជាប់ array JSON ឬ JSONL ទៅក្នុងផ្ទាំង Input។</li>
    <li>ជ្រើសរើសទិសដៅបម្លែង ឬចុចប៊ូតុង Swap។</li>
    <li>ចម្លង ឬទាញយកលទ្ធផល។</li>
</ol>

<h2>ឧទាហរណ៍</h2>
<x-tool-example :tool="$tool" />
