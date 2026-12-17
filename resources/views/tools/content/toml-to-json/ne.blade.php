{{-- toml-to-json page content (ne). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML लाई JSON मा बदल्नुहोस्</h2>
<p>JSON मात्र बुझ्ने कोडबाट TOML कन्फिग पढ्नुहोस्, वा Cargo.toml या pyproject.toml लाई साधारण डेटाका रूपमा जाँच्नुहोस्। TOML पेस्ट गर्नुहोस् र ढाँचाबद्ध JSON पाउनुहोस्।</p>

<h2>यसले के गर्न सक्छ?</h2>
<ul>
    <li>Tables, nested tables र arrays of tables लाई बदल्नुहोस्।</li>
    <li>TOML का मिति र समयलाई ISO 8601 स्ट्रिङमा बदल्नुहोस्।</li>
    <li>त्रुटिहरू लाइन र स्तम्भसहित हेर्नुहोस्।</li>
    <li>JSON का लागि 2 स्पेस, 4 स्पेस वा ट्याब छान्नुहोस्।</li>
</ul>

<h2>यसरी प्रयोग गर्नुहोस्</h2>
<ol>
    <li>Input प्यानमा TOML पेस्ट गर्नुहोस्, वा <code>.toml</code> फाइल खोल्नुहोस्।</li>
    <li>इन्डेन्ट छान्नुहोस्।</li>
    <li>JSON कपी गर्नुहोस् वा डाउनलोड गर्नुहोस्।</li>
</ol>

<h2>उदाहरण</h2>
<x-tool-example :tool="$tool" />
