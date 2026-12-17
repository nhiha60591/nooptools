{{-- json-to-toml page content (km). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>បម្លែង JSON ទៅ TOML</h2>
<p>ត្រូវការឯកសារកំណត់រចនាសម្ព័ន្ធ TOML ប៉ុន្តែទិន្នន័យរបស់អ្នកនៅក្នុង JSON? ចម្លងវាមកទីនេះ។ object ដែលដាក់ជាន់គ្នានឹងក្លាយជាតារាង TOML ហើយបញ្ជី object នឹងក្លាយជាអារេនៃតារាង។</p>

<h2>តើអ្នកអាចធ្វើអ្វីដោយប្រើវា?</h2>
<ul>
    <li>បម្លែង object ដែលដាក់ជាន់គ្នាទៅជា <code>[tables]</code>។</li>
    <li>បម្លែងបញ្ជី object ទៅជា <code>[[arrays of tables]]</code>។</li>
    <li>រំលងតម្លៃ null ដែល TOML មិនគាំទ្រ។</li>
    <li>ទាញយកលទ្ធផលជាឯកសារ <code>.toml</code>។</li>
</ul>

<h2>វិធីប្រើ</h2>
<ol>
    <li>ចម្លង JSON object ទៅក្នុងផ្ទាំង Input។</li>
    <li>ពិនិត្យលទ្ធផល TOML។</li>
    <li>ចម្លង ឬទាញយកវា។</li>
</ol>

<h2>ឧទាហរណ៍</h2>
<x-tool-example :tool="$tool" />
