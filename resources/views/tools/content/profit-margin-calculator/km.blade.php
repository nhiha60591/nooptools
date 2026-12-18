{{-- profit-margin-calculator page content (km). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margin, markup និងតម្លៃ នៅកន្លែងតែមួយ</h2>
<p>បញ្ចូលថ្លៃដើមនៃទំនិញ និងតម្លៃដែលអ្នកលក់ ដើម្បីមើលប្រាក់ចំណេញ margin និង markup របស់អ្នក។ ឬចាប់ផ្តើមពី margin ឬ markup គោលដៅ ដើម្បីរកតម្លៃលក់ដែលសមស្រប។</p>

<h2>របៀបប្រើ</h2>
<ol>
    <li>នៅក្រោម <strong>ការកំណត់</strong> សូមជ្រើសរើស <strong>របៀប</strong>។</li>
    <li>បញ្ចូល<strong>ថ្លៃដើម</strong>របស់ទំនិញ។</li>
    <li>បញ្ចូល<strong>តម្លៃលក់</strong> <strong>Margin គោលដៅ</strong> ឬ <strong>Markup គោលដៅ</strong> ទៅតាមរបៀបដែលបានជ្រើស។</li>
    <li>មើលលទ្ធផល។ វានឹងធ្វើបច្ចុប្បន្នភាពភ្លាមៗពេលអ្នកវាយ។</li>
</ol>

<h2>រូបមន្ត</h2>
<table>
    <thead>
        <tr><th>លទ្ធផល</th><th>រូបមន្ត</th></tr>
    </thead>
    <tbody>
        <tr><td>ប្រាក់ចំណេញ</td><td>តម្លៃ − ថ្លៃដើម</td></tr>
        <tr><td>Margin</td><td>(តម្លៃ − ថ្លៃដើម) ÷ តម្លៃ</td></tr>
        <tr><td>Markup</td><td>(តម្លៃ − ថ្លៃដើម) ÷ ថ្លៃដើម</td></tr>
        <tr><td>តម្លៃពី margin</td><td>ថ្លៃដើម ÷ (1 − margin)</td></tr>
        <tr><td>តម្លៃពី markup</td><td>ថ្លៃដើម × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>ឧទាហរណ៍</h2>
<p>ទំនិញមួយមានថ្លៃដើម 40.00 ហើយលក់ក្នុងតម្លៃ 100.00។ ប្រាក់ចំណេញគឺ 60.00 ស្មើនឹង margin 60% និង markup 150%។</p>
<x-calculator-example :tool="$tool" />

<h2>Margin ឬ markup?</h2>
<p>ចំពោះតម្លៃដូចគ្នា margin តែងតែទាបជាង markup។ markup 50% គឺស្មើនឹង margin ត្រឹមតែ 33.33% ប៉ុណ្ណោះ ដូច្នេះត្រូវប្រាកដថាអ្នកដឹងថាគោលដៅតម្លៃមានន័យថាអ្វី។</p>
