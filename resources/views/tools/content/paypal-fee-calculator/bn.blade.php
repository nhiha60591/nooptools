{{-- paypal-fee-calculator page content (bn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>উভয় দিক থেকে PayPal ফি হিসাব করুন</h2>
<p>PayPal একটি পেমেন্ট থেকে কত কেটে নেয়, বা ফি কাটার পর পুরো পরিমাণ পেতে কত অর্থ চাইতে হবে তা জেনে নিন।</p>

<h2>কীভাবে ব্যবহার করবেন</h2>
<ol>
    <li><strong>Settings</strong>-এর অধীনে একটি <strong>Mode</strong> বেছে নিন: "Fee on amount" অথবা "Amount to request"।</li>
    <li><strong>পেমেন্টের পরিমাণ</strong> লিখুন, অথবা <strong>আপনি যে পরিমাণ পেতে চান</strong> তা লিখুন।</li>
    <li><strong>Payment type</strong> বেছে নিন, এবং অন্য দেশ থেকে আসা পেমেন্টের জন্য <strong>International</strong> চালু করুন।</li>
    <li>ফি এবং আপনি যে পরিমাণ পাবেন বা যে পরিমাণ অনুরোধ করবেন তা দেখুন।</li>
</ol>

<h2>এক নজরে PayPal ফি (US)</h2>
<table>
    <thead>
        <tr><th>পেমেন্টের ধরন</th><th>ফি</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>কার্ড পেমেন্ট</td><td>2.99% + 0.49</td></tr>
        <tr><td>পণ্য ও সেবা</td><td>2.99%</td></tr>
        <tr><td>আন্তর্জাতিক পেমেন্ট</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>মুদ্রা রূপান্তর ফি অন্তর্ভুক্ত নয়।</p>

<h2>উদাহরণসহ হিসাব</h2>
<p>একজন ক্রেতা PayPal Checkout-এর মাধ্যমে 100.00 পেমেন্ট করেন। PayPal 3.98 রেখে দেয়, ফলে আপনার অ্যাকাউন্টে 96.02 পৌঁছায়। পুরো 100.00 পেতে হলে বরং 104.12 অনুরোধ করুন।</p>
<x-calculator-example :tool="$tool" />
