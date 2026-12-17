{{-- html-to-jsx page content (km). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>បម្លែង HTML ទៅ JSX សម្រាប់ React</h2>
<p>ការចម្លងកូដ markup ពីគំរូ ឧបករណ៍រចនា ឬទំព័រចាស់ ទៅក្នុង component React មានន័យថាត្រូវកែគុណលក្ខណៈរាប់សិបដោយដៃ។ បិទភ្ជាប់ HTML នៅទីនេះ ហើយទទួលបាន JSX ដែលអាចដាក់ចូលក្នុង component បានភ្លាមៗ។</p>

<h2>តើអ្នកអាចធ្វើអ្វីជាមួយវាបាន?</h2>
<ul>
    <li>ប្ដូរឈ្មោះគុណលក្ខណៈ៖ <code>class</code> ទៅ <code>className</code>, <code>for</code> ទៅ <code>htmlFor</code>, <code>tabindex</code> ទៅ <code>tabIndex</code> និងច្រើនទៀត។</li>
    <li>បម្លែង inline style ទៅជាវត្ថុ style។</li>
    <li>បិទស្លាក void ដោយខ្លួនឯង ដូចជា <code>&lt;img /&gt;</code> និង <code>&lt;input /&gt;</code>។</li>
    <li>រុំធាតុ root ច្រើនក្នុង fragment ឬក្នុង component ទាំងមូល។</li>
</ul>

<h2>របៀបប្រើ</h2>
<ol>
    <li>បិទភ្ជាប់ HTML ទៅក្នុងផ្ទាំង Input។</li>
    <li>បើកជម្រើស Wrap in component ប្រសិនបើអ្នកចង់បាន component ដែលបានរៀបចំរួច។</li>
    <li>ចម្លង JSX ទៅក្នុងគម្រោងរបស់អ្នក។</li>
</ol>

<h2>ឧទាហរណ៍</h2>
<x-tool-example :tool="$tool" />
