{{-- html-to-jsx page content (bn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React-এর জন্য HTML-কে JSX-এ রূপান্তর করুন</h2>
<p>কোনো টেমপ্লেট, ডিজাইন টুল বা পুরোনো পেজ থেকে মার্কআপ কপি করে React কম্পোনেন্টে বসাতে গেলে ডজনখানেক অ্যাট্রিবিউট হাতে ঠিক করতে হয়। এখানে HTML পেস্ট করুন আর এমন JSX পান, যা সরাসরি কম্পোনেন্টে বসিয়ে দেওয়া যায়।</p>

<h2>এটি দিয়ে কী করা যায়?</h2>
<ul>
    <li>অ্যাট্রিবিউটের নাম বদলানো: <code>class</code> থেকে <code>className</code>, <code>for</code> থেকে <code>htmlFor</code>, <code>tabindex</code> থেকে <code>tabIndex</code> এবং আরও অনেক।</li>
    <li>ইনলাইন স্টাইলকে style অবজেক্টে রূপান্তর করা।</li>
    <li><code>&lt;img /&gt;</code> ও <code>&lt;input /&gt;</code>-এর মতো void ট্যাগকে সেলফ-ক্লোজিং করা।</li>
    <li>একাধিক রুট এলিমেন্টকে একটি fragment-এ, অথবা পুরো একটি কম্পোনেন্টে মুড়ে দেওয়া।</li>
</ul>

<h2>কীভাবে ব্যবহার করবেন</h2>
<ol>
    <li>Input প্যানে HTML পেস্ট করুন।</li>
    <li>রেডিমেড কম্পোনেন্ট চাইলে Wrap in component চালু করুন।</li>
    <li>JSX কপি করে আপনার প্রজেক্টে বসান।</li>
</ol>

<h2>উদাহরণ</h2>
<x-tool-example :tool="$tool" />
