{{-- html-entities page content (ne). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML मा कोड र चिन्हहरू सुरक्षित रूपमा देखाउनुहोस्</h2>
<p>ब्लग पोस्टमा कोडको नमूना राख्न, वा <code>&amp;amp;</code> र <code>&amp;#39;</code> जस्ता कोडहरूले भरिएको टेक्स्ट सफा गर्न यो टुल प्रयोग गर्नुहोस्।</p>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />

<h2>सामान्य इन्टिटीहरू</h2>
<table>
    <thead>
        <tr><th>क्यारेक्टर</th><th>इन्टिटी</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>नन-ब्रेकिङ स्पेस</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>के तपाईंले एक्सेन्ट एन्कोड गर्नुपर्छ?</h2>
<p>सामान्य पेजमा पर्दैन। यदि पेज UTF-8 मा सेभ गरिएको छ भने é जस्ता अक्षरहरू जस्ताको तस्तै ठिकसँग देखिन्छन्। पुराना सिस्टम वा यस्ता अक्षर बिगार्ने इमेलका लागि मात्र एन्कोड गर्नुहोस्।</p>
