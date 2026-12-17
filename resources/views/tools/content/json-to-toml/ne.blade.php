{{-- json-to-toml page content (ne). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON लाई TOML मा बदल्नुहोस्</h2>
<p>कन्फिग फाइल TOML मा चाहिएको छ तर डेटा JSON मा छ? यहाँ पेस्ट गर्नुहोस्। Nested objects TOML tables बन्छन् र object का सूचीहरू arrays of tables बन्छन्।</p>

<h2>यसले के गर्न सक्छ?</h2>
<ul>
    <li>Nested objects लाई <code>[tables]</code> मा बदल्छ।</li>
    <li>Object का सूचीलाई <code>[[arrays of tables]]</code> मा बदल्छ।</li>
    <li>TOML ले समर्थन नगर्ने null मानहरू छोडिदिन्छ।</li>
    <li>नतिजालाई <code>.toml</code> फाइलका रूपमा डाउनलोड गर्न सकिन्छ।</li>
</ul>

<h2>यसलाई कसरी प्रयोग गर्ने</h2>
<ol>
    <li>Input pane मा JSON object पेस्ट गर्नुहोस्।</li>
    <li>TOML आउटपुट जाँच गर्नुहोस्।</li>
    <li>त्यसलाई कपी गर्नुहोस् वा डाउनलोड गर्नुहोस्।</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
