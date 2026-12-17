{{-- case-converter page content (bn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>বিভিন্ন নেমিং কেসে টেক্সট রূপান্তর করুন</h2>
<p>কয়েক সেকেন্ডেই ভেরিয়েবল, কলাম ও কী-এর নাম বদলে ফেলুন। প্রতি লাইনে একটি করে নাম পেস্ট করুন এবং সবগুলোকে একসাথে camelCase, snake_case, kebab-case বা অন্য কোনো কেসে রূপান্তর করুন। <code>getUserByID</code> বা <code>HTTP response</code>-এর মতো মিশ্র ইনপুটেও কনভার্টারটি শব্দগুলো সঠিকভাবে আলাদা করে।</p>

<h2>এই কেস কনভার্টার দিয়ে কী কী করা যায়?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase বা UPPERCASE-এ রূপান্তর করুন।</li>
    <li>পুরো তালিকা একবারে রূপান্তর করুন: প্রতিটি লাইন আলাদাভাবে রূপান্তরিত হয়।</li>
    <li>যেকোনো ভাষা ব্যবহার করুন, অ্যাকসেন্টযুক্ত অক্ষরসহ।</li>
</ul>

<h2>কীভাবে কেস রূপান্তর করবেন</h2>
<ol>
    <li>Input প্যানে আপনার টেক্সট পেস্ট করুন, প্রতি লাইনে একটি নাম।</li>
    <li>কেস বেছে নিন।</li>
    <li>ফলাফল কপি করুন।</li>
</ol>

<h2>এক নজরে নেমিং কেস</h2>
<table>
    <thead><tr><th>কেস</th><th>উদাহরণ</th><th>সাধারণত ব্যবহৃত হয়</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript ও Java ভেরিয়েবল</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>ক্লাস ও কম্পোনেন্টের নাম</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby ও ডেটাবেস কলাম</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, CSS ক্লাস ও ফাইলের নাম</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>কনস্ট্যান্ট ও এনভায়রনমেন্ট ভেরিয়েবল</td></tr>
    </tbody>
</table>

<h2>উদাহরণ</h2>
<x-tool-example :tool="$tool" />
