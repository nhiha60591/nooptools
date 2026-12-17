{{-- binary-to-text page content (km). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>បម្លែងលេខកូដ binary និង ASCII ទៅជាអក្សរ</h2>
<p>កុំព្យូទ័រចងចាំអក្សរជាលេខ។ កម្មវិធីនេះបម្លែងលេខទាំងនោះត្រឡប់ទៅជាអក្សរដែលអាចអាន ឬបម្លែងអក្សរទៅជាលេខកូដ binary, hex, octal ឬ decimal សម្រាប់ល្បែងផ្គុំ មេរៀន និងការ debug។</p>

<h2>តើអ្នកអាចធ្វើអ្វីជាមួយកម្មវិធីបម្លែងនេះបាន?</h2>
<ul>
    <li>ដោះរหัส binary ដូចជា <code>01001000 01101001</code> ទៅជាអក្សរ។</li>
    <li>បម្លែងលេខកូដ ASCII ដូចជា <code>72 101 108 108 111</code> ទៅជាពាក្យ។</li>
    <li>អ៊ីនកូដអក្សរទៅជា binary, hex, octal ឬ decimal។</li>
    <li>បិទភ្ជាប់ bytes ដែលមានចន្លោះ ក្បៀស ឬគ្មានសញ្ញាបំបែកណាមួយ។</li>
    <li>ប្រើភាសាណាក៏បាន និង emoji បាន៖ bytes ត្រូវបានអានជា UTF-8។</li>
</ul>

<h2>របៀបបម្លែង binary ទៅជាអក្សរ</h2>
<ol>
    <li>បិទភ្ជាប់លេខកូដទៅក្នុងផ្ទាំង Input។</li>
    <li>ជ្រើសរើសទម្រង់៖ Binary, Hex, Decimal ឬ Octal។</li>
    <li>ប្រើ Swap ដើម្បីបម្លែងអក្សរត្រឡប់ទៅជាលេខកូដវិញ។</li>
</ol>

<h2>ឧទាហរណ៍</h2>
<x-tool-example :tool="$tool" />
