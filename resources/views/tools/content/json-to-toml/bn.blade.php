{{-- json-to-toml page content (bn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON থেকে TOML-এ রূপান্তর করুন</h2>
<p>TOML-এ একটি কনফিগ ফাইল দরকার, কিন্তু ডেটা আছে JSON-এ? এখানে পেস্ট করুন। নেস্টেড অবজেক্ট TOML টেবিলে পরিণত হয় এবং অবজেক্টের তালিকা টেবিলের অ্যারেতে পরিণত হয়।</p>

<h2>এটি দিয়ে কী করা যায়?</h2>
<ul>
    <li>নেস্টেড অবজেক্টকে <code>[tables]</code>-এ রূপান্তর করুন।</li>
    <li>অবজেক্টের তালিকাকে <code>[[arrays of tables]]</code>-এ রূপান্তর করুন।</li>
    <li>null মান বাদ দিন, কারণ TOML এগুলো সমর্থন করে না।</li>
    <li>ফলাফল একটি <code>.toml</code> ফাইল হিসেবে ডাউনলোড করুন।</li>
</ul>

<h2>কীভাবে ব্যবহার করবেন</h2>
<ol>
    <li>ইনপুট প্যানে একটি JSON অবজেক্ট পেস্ট করুন।</li>
    <li>TOML আউটপুট দেখে নিন।</li>
    <li>এটি কপি বা ডাউনলোড করুন।</li>
</ol>

<h2>উদাহরণ</h2>
<x-tool-example :tool="$tool" />
