{{-- html-entities page content (km). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>បង្ហាញកូដ និងនិមិត្តសញ្ញាក្នុង HTML ដោយសុវត្ថិភាព</h2>
<p>ប្រើឧបករណ៍នេះដើម្បីដាក់ឧទាហរណ៍កូដក្នុងអត្ថបទប្លក់ ឬសម្អាតអត្ថបទដែលពេញដោយកូដដូចជា <code>&amp;amp;</code> និង <code>&amp;#39;</code>។</p>

<h2>ឧទាហរណ៍</h2>
<x-tool-example :tool="$tool" />

<h2>Entity ដែលប្រើញឹកញាប់</h2>
<table>
    <thead>
        <tr><th>តួអក្សរ</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>ចន្លោះដែលមិនបំបែកបន្ទាត់</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>តើត្រូវអ៊ិនកូដតួអក្សរមានសញ្ញាសំឡេងទេ?</h2>
<p>មិនចាំបាច់ទេ នៅលើទំព័រធម្មតា។ ប្រសិនបើរក្សាទុកជា UTF-8 អក្សរដូចជា é បង្ហាញបានត្រឹមត្រូវដូចដើម។ អ៊ិនកូដតែសម្រាប់ប្រព័ន្ធចាស់ ឬអ៊ីមែលដែលធ្វើឱ្យតួអក្សរទាំងនោះខូចប៉ុណ្ណោះ។</p>
