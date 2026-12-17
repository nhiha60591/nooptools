{{-- data-converter page content (bn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON, YAML, XML ও CSV-এর মধ্যে রূপান্তর করুন</h2>
<p>কোনো স্ক্রিপ্ট না লিখেই এক ফরম্যাট থেকে আরেক ফরম্যাটে ডেটা নিন। কনফিগ ফাইলের জন্য JSON API রেসপন্সকে YAML-এ, আপনার অ্যাপের জন্য CSV এক্সপোর্টকে JSON-এ, কিংবা XML ফিডকে কাজের উপযোগী JSON-এ রূপান্তর করুন।</p>

<h2>এই কনভার্টার দিয়ে কী কী করা যায়?</h2>
<ul>
    <li>JSON, YAML, XML ও CSV-এর মধ্যে যেকোনো দিকে রূপান্তর করুন।</li>
    <li>Swap-এ ক্লিক করলে আউটপুট আবার ইনপুটে চলে যায় এবং রূপান্তরের দিক উল্টে যায়।</li>
    <li>CSV ও XML-এর সংখ্যা এবং true/false মানগুলো JSON ও YAML-এ আসল সংখ্যা ও বুলিয়ান হিসেবে পান।</li>
    <li>CSV ফাইলে গঠনগত ত্রুটি থাকলে সারি নম্বরসহ স্পষ্ট ত্রুটি বার্তা দেখুন।</li>
    <li>সঠিক এক্সটেনশনসহ ফলাফল ডাউনলোড করুন।</li>
</ul>

<h2>কীভাবে ডেটা রূপান্তর করবেন</h2>
<ol>
    <li>Input প্যানে আপনার ডেটা পেস্ট করুন, অথবা Open file-এ ক্লিক করুন।</li>
    <li>From ও To ফরম্যাট বেছে নিন।</li>
    <li>ফলাফল কপি করুন বা ডাউনলোড করুন।</li>
</ol>

<h2>কোন ফরম্যাট ব্যবহার করব?</h2>
<table>
    <thead><tr><th>ফরম্যাট</th><th>সবচেয়ে উপযোগী</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API ও ওয়েব অ্যাপ</td></tr>
        <tr><td>YAML</td><td>মানুষের হাতে সম্পাদিত কনফিগ ফাইল, যেমন Docker Compose, Kubernetes ও CI পাইপলাইন</td></tr>
        <tr><td>XML</td><td>পুরোনো API, ফিড এবং অ্যাট্রিবিউটযুক্ত ডকুমেন্ট</td></tr>
        <tr><td>CSV</td><td>Excel ও Google Sheets-এর মতো স্প্রেডশিটের জন্য টেবিল</td></tr>
    </tbody>
</table>

<h2>উদাহরণ</h2>
<x-tool-example :tool="$tool" />
