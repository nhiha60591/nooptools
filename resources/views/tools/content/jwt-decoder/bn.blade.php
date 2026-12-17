{{-- jwt-decoder page content (bn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON Web Token ডিকোড করুন</h2>
<p>একটি JWT-তে ডট দিয়ে আলাদা করা তিনটি Base64URL অংশ থাকে: একটি হেডার, ক্লেইমসহ একটি পেলোড এবং একটি সিগনেচার। টোকেন পেস্ট করে এর হেডার ও পেলোড ফরম্যাট করা JSON হিসেবে পড়ুন এবং দেখুন কখন এর মেয়াদ শেষ হবে।</p>

<h2>এই JWT ডিকোডার দিয়ে কী করা যায়?</h2>
<ul>
    <li>হেডার (অ্যালগরিদম ও টোকেনের ধরন) এবং পেলোড ফরম্যাট করা JSON হিসেবে পড়ুন।</li>
    <li>ইস্যুর সময়, এর আগে বৈধ নয় এবং মেয়াদ শেষের সময় সহজে পড়ার মতো তারিখ হিসেবে দেখুন, সঙ্গে মেয়াদোত্তীর্ণ নাকি এখনও বৈধ তার স্পষ্ট স্ট্যাটাস।</li>
    <li>পুরো <code>Authorization</code> হেডার পেস্ট করুন: <code>Bearer</code> প্রিফিক্সটি আপনাআপনি সরিয়ে দেওয়া হয়।</li>
</ul>

<h2>কীভাবে JWT ডিকোড করবেন</h2>
<ol>
    <li>টোকেনটি Input প্যানে পেস্ট করুন, অথবা Sample-এ ক্লিক করুন।</li>
    <li>Output প্যানে হেডার, পেলোড ও সময়ের ক্লেইম দেখুন।</li>
</ol>

<h2>প্রচলিত JWT ক্লেইম</h2>
<table>
    <thead><tr><th>ক্লেইম</th><th>অর্থ</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: টোকেনটি কার সম্পর্কে, সাধারণত একটি ইউজার আইডি</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: কে টোকেনটি তৈরি করেছে</td></tr>
        <tr><td><code>aud</code></td><td>Audience: টোকেনটি কার জন্য</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: টোকেনটি কখন তৈরি হয়েছে</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: এই সময়ের আগে টোকেনটি বৈধ নয়</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: এই সময়ের পরে টোকেনটি আর বৈধ নয়</td></tr>
    </tbody>
</table>
