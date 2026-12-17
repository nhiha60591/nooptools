{{-- markdown-to-html page content (km). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>បម្លែង Markdown ទៅ HTML</h2>
<p>សរសេរជា Markdown ហើយទទួលបាន HTML ស្អាត ដើម្បីបិទភ្ជាប់ទៅក្នុង CMS, ទម្រង់អ៊ីមែល ឬទំព័រវែបសាយ។ ការមើលជាមុនផ្ទាល់បង្ហាញពីរបៀបដែលលទ្ធផលនឹងមើលទៅ ខណៈពេលដែលអ្នកកំពុងវាយ។</p>

<h2>តើអ្នកអាចធ្វើអ្វីជាមួយកម្មវិធីបម្លែងនេះបាន?</h2>
<ul>
    <li>បម្លែង Markdown ប្រភេទ GitHub: ចំណងជើង បញ្ជី តំណភ្ជាប់ រូបភាព តារាង បញ្ជីកិច្ចការ និងប្លុកកូដដែលមានសញ្ញាបិទបើក។</li>
    <li>មើលការមើលជាមុនផ្ទាល់នៃ HTML ដែលបានបង្ហាញនៅក្រោមកម្មវិធីកែសម្រួល។</li>
    <li>បើកឯកសារ <code>.md</code> ហើយទាញយកលទ្ធផលជាឯកសារ <code>.html</code>។</li>
</ul>

<h2>របៀបបម្លែង Markdown ទៅ HTML</h2>
<ol>
    <li>វាយ ឬបិទភ្ជាប់ Markdown ទៅក្នុងផ្ទាំងបញ្ចូល ឬចុចបើកឯកសារ។</li>
    <li>ពិនិត្យលទ្ធផលនៅក្នុងការមើលជាមុន។</li>
    <li>ចម្លង HTML ឬទាញយកវា។</li>
</ol>

<h2>តារាងសង្ខេប Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>ត្រូវការទិសដៅផ្ទុយវិញឬ? ប្រើ<a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">កម្មវិធីបម្លែង HTML ទៅ Markdown</a>។</p>

<h2>ឧទាហរណ៍</h2>
<x-tool-example :tool="$tool" />
