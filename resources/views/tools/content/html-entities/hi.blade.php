{{-- html-entities page content (hi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML में कोड और प्रतीक सुरक्षित रूप से दिखाएँ</h2>
<p>इस टूल का उपयोग ब्लॉग पोस्ट में कोड का नमूना डालने के लिए करें, या ऐसे टेक्स्ट को साफ़ करने के लिए जिसमें <code>&amp;amp;</code> और <code>&amp;#39;</code> जैसे कोड भरे हों।</p>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />

<h2>सामान्य एंटिटी</h2>
<table>
    <thead>
        <tr><th>वर्ण</th><th>एंटिटी</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>नॉन-ब्रेकिंग स्पेस</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>क्या एक्सेंट वाले अक्षरों को एन्कोड करना ज़रूरी है?</h2>
<p>सामान्य पेज पर नहीं। अगर पेज UTF-8 में सहेजा गया है, तो é जैसे अक्षर जैसे हैं वैसे ही सही दिखते हैं। इन्हें केवल पुराने सिस्टम या ऐसे ईमेल के लिए एन्कोड करें जो इन्हें बिगाड़ देते हैं।</p>
