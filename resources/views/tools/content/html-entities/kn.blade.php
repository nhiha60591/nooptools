{{-- html-entities page content (kn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML ನಲ್ಲಿ ಕೋಡ್ ಮತ್ತು ಚಿಹ್ನೆಗಳನ್ನು ಸುರಕ್ಷಿತವಾಗಿ ತೋರಿಸಿ</h2>
<p>ಬ್ಲಾಗ್ ಪೋಸ್ಟ್‌ನಲ್ಲಿ ಕೋಡ್ ಮಾದರಿಯನ್ನು ಸೇರಿಸಲು, ಅಥವಾ <code>&amp;amp;</code> ಮತ್ತು <code>&amp;#39;</code> ನಂತಹ ಕೋಡ್‌ಗಳಿಂದ ತುಂಬಿರುವ ಪಠ್ಯವನ್ನು ಸರಿಪಡಿಸಲು ಈ ಟೂಲ್ ಬಳಸಿ.</p>

<h2>ಉದಾಹರಣೆ</h2>
<x-tool-example :tool="$tool" />

<h2>ಸಾಮಾನ್ಯ ಎಂಟಿಟಿಗಳು</h2>
<table>
    <thead>
        <tr><th>ಅಕ್ಷರ</th><th>ಎಂಟಿಟಿ</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>ಮುರಿಯದ ಸ್ಪೇಸ್</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>ಉಚ್ಚಾರಚಿಹ್ನೆಗಳನ್ನು ಎನ್‌ಕೋಡ್ ಮಾಡಬೇಕೇ?</h2>
<p>ಸಾಮಾನ್ಯ ಪುಟದಲ್ಲಿ ಅಗತ್ಯವಿಲ್ಲ. ಪುಟವನ್ನು UTF-8 ನಲ್ಲಿ ಉಳಿಸಿದ್ದರೆ, é ನಂತಹ ಅಕ್ಷರಗಳು ಇದ್ದಂತೆಯೇ ಸರಿಯಾಗಿ ಕಾಣಿಸುತ್ತವೆ. ಅವುಗಳನ್ನು ಹಾಳುಮಾಡುವ ಹಳೆಯ ಸಿಸ್ಟಮ್‌ಗಳು ಅಥವಾ ಇಮೇಲ್‌ಗಳಿಗೆ ಮಾತ್ರ ಎನ್‌ಕೋಡ್ ಮಾಡಿ.</p>
