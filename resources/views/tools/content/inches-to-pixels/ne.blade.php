{{-- inches-to-pixels page content (ne). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>इन्चलाई पिक्सेलमा बदल्नुहोस्</h2>
<p>300 DPI मा 4×6 इन्चको फोटोमा कति pixels हुन्छन्? 1200 px को image कति ठूलो प्रिन्ट हुन्छ? मान र DPI हाली थाहा पाउनुहोस्।</p>

<h2>यसले के गर्न सक्छ?</h2>
<ul>
    <li>Inches लाई pixels वा pixels लाई inches मा बदल्नुहोस्।</li>
    <li>जुनसुकै DPI प्रयोग गर्नुहोस्: screens का लागि 96, print का लागि 300।</li>
    <li>प्रत्येक पंक्तिमा एउटा मान राखेर धेरै मान एकैपटक बदल्नुहोस्।</li>
    <li><code>in</code>, <code>"</code> वा <code>px</code> जस्ता एकाइहरू लेख्न सक्नुहुन्छ; ती बेवास्ता गरिन्छन्।</li>
</ul>

<h2>कसरी प्रयोग गर्ने</h2>
<ol>
    <li>DPI सेट गर्नुहोस्।</li>
    <li>मानहरू प्रविष्ट गर्नुहोस्, प्रत्येक पंक्तिमा एउटा।</li>
    <li>अर्को दिशामा बदल्न Swap प्रयोग गर्नुहोस्।</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
