{{-- toml-to-json page content (bn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML থেকে JSON-এ রূপান্তর করুন</h2>
<p>যে কোড শুধু JSON বোঝে, সেখান থেকে TOML কনফিগ পড়ুন, অথবা Cargo.toml বা pyproject.toml সাধারণ ডেটা হিসেবে দেখুন। TOML পেস্ট করুন আর ফরম্যাট করা JSON পান।</p>

<h2>এটি দিয়ে কী করা যায়?</h2>
<ul>
    <li>টেবিল, নেস্টেড টেবিল এবং টেবিলের অ্যারে রূপান্তর করুন।</li>
    <li>TOML-এর তারিখ ও সময়কে ISO 8601 স্ট্রিং-এ পরিণত করুন।</li>
    <li>লাইন ও কলাম নম্বরসহ ত্রুটি দেখুন।</li>
    <li>JSON-এর জন্য ২ স্পেস, ৪ স্পেস বা ট্যাব বেছে নিন।</li>
</ul>

<h2>কীভাবে ব্যবহার করবেন</h2>
<ol>
    <li>ইনপুট প্যানে TOML পেস্ট করুন, অথবা একটি <code>.toml</code> ফাইল খুলুন।</li>
    <li>ইনডেন্ট বেছে নিন।</li>
    <li>JSON কপি করুন বা ডাউনলোড করুন।</li>
</ol>

<h2>উদাহরণ</h2>
<x-tool-example :tool="$tool" />
