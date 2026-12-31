{{-- html-entities page content (bn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML-এ কোড ও চিহ্ন নিরাপদে দেখান</h2>
<p>ব্লগ পোস্টে কোডের নমুনা বসাতে, অথবা <code>&amp;amp;</code> ও <code>&amp;#39;</code>-এর মতো কোডে ভরা টেক্সট পরিষ্কার করতে এই টুল ব্যবহার করুন।</p>

<h2>উদাহরণ</h2>
<x-tool-example :tool="$tool" />

<h2>প্রচলিত এনটিটি</h2>
<table>
    <thead>
        <tr><th>অক্ষর</th><th>এনটিটি</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>নন-ব্রেকিং স্পেস</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>অ্যাকসেন্ট অক্ষর কি এনকোড করতে হবে?</h2>
<p>সাধারণ পেজে নয়। ফাইল UTF-8 হিসেবে সংরক্ষিত থাকলে é-এর মতো অক্ষর যেমন আছে তেমনই ঠিকভাবে দেখায়। শুধু পুরনো সিস্টেম বা যেসব ইমেইলে এগুলো ভেঙে যায়, সেখানে এনকোড করুন।</p>
