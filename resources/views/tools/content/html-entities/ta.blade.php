{{-- html-entities page content (ta). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML-இல் குறியீடுகளையும் சின்னங்களையும் பாதுகாப்பாகக் காட்டுங்கள்</h2>
<p>வலைப்பதிவு இடுகையில் குறியீட்டு மாதிரியைச் சேர்க்க, அல்லது <code>&amp;amp;</code> மற்றும் <code>&amp;#39;</code> போன்ற குறியீடுகள் நிறைந்த உரையைச் சரிசெய்ய இந்தக் கருவியைப் பயன்படுத்துங்கள்.</p>

<h2>எடுத்துக்காட்டு</h2>
<x-tool-example :tool="$tool" />

<h2>பொதுவான என்டிட்டிகள்</h2>
<table>
    <thead>
        <tr><th>எழுத்து</th><th>என்டிட்டி</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>உடையாத இடைவெளி</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>உச்சரிப்புக் குறிகளை என்கோட் செய்ய வேண்டுமா?</h2>
<p>சாதாரண பக்கத்தில் தேவையில்லை. UTF-8 ஆகச் சேமித்திருந்தால், é போன்ற எழுத்துகள் அப்படியே சரியாகத் தெரியும். அவற்றைச் சிதைக்கும் பழைய அமைப்புகள் அல்லது மின்னஞ்சல்களுக்கு மட்டும் என்கோட் செய்யுங்கள்.</p>
