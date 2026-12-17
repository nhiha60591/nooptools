{{-- markdown-to-html page content (kn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown ಅನ್ನು HTML ಗೆ ಪರಿವರ್ತಿಸುವುದು ಹೇಗೆ</h2>
<p>Markdown ನಲ್ಲಿ ಬರೆದು ಸ್ವಚ್ಛವಾದ HTML ಪಡೆಯಿರಿ. ಅದನ್ನು CMS, ಇಮೇಲ್ ಟೆಂಪ್ಲೇಟ್ ಅಥವಾ ವೆಬ್ ಪುಟಕ್ಕೆ ಅಂಟಿಸಬಹುದು. ನೀವು ಟೈಪ್ ಮಾಡುವಾಗಲೇ ಫಲಿತಾಂಶ ಹೇಗೆ ಕಾಣುತ್ತದೆ ಎಂಬುದನ್ನು ಲೈವ್ ಪೂರ್ವವೀಕ್ಷಣೆ ತೋರಿಸುತ್ತದೆ.</p>

<h2>ಈ ಪರಿವರ್ತಕದಿಂದ ನೀವು ಏನು ಮಾಡಬಹುದು?</h2>
<ul>
    <li>GitHub-flavored Markdown ಅನ್ನು ಪರಿವರ್ತಿಸಿ: ಶೀರ್ಷಿಕೆಗಳು, ಪಟ್ಟಿಗಳು, ಲಿಂಕ್‌ಗಳು, ಚಿತ್ರಗಳು, ಕೋಷ್ಟಕಗಳು, ಕಾರ್ಯ ಪಟ್ಟಿಗಳು ಮತ್ತು ಫೆನ್ಸ್ಡ್ ಕೋಡ್ ಬ್ಲಾಕ್‌ಗಳು.</li>
    <li>ಸಂಪಾದಕದ ಕೆಳಗೆ ರೆಂಡರ್ ಆದ HTML ನ ಲೈವ್ ಪೂರ್ವವೀಕ್ಷಣೆ ನೋಡಿ.</li>
    <li><code>.md</code> ಫೈಲ್ ತೆರೆದು ಫಲಿತಾಂಶವನ್ನು <code>.html</code> ಫೈಲ್ ಆಗಿ ಡೌನ್‌ಲೋಡ್ ಮಾಡಿ.</li>
</ul>

<h2>Markdown ಅನ್ನು HTML ಗೆ ಪರಿವರ್ತಿಸುವ ವಿಧಾನ</h2>
<ol>
    <li>ಇನ್‌ಪುಟ್ ಪ್ಯಾನ್‌ನಲ್ಲಿ Markdown ಟೈಪ್ ಮಾಡಿ ಅಥವಾ ಅಂಟಿಸಿ, ಅಥವಾ ಫೈಲ್ ತೆರೆಯಿರಿ ಕ್ಲಿಕ್ ಮಾಡಿ.</li>
    <li>ಪೂರ್ವವೀಕ್ಷಣೆಯಲ್ಲಿ ಫಲಿತಾಂಶವನ್ನು ಪರಿಶೀಲಿಸಿ.</li>
    <li>HTML ಅನ್ನು ನಕಲಿಸಿ ಅಥವಾ ಡೌನ್‌ಲೋಡ್ ಮಾಡಿ.</li>
</ol>

<h2>Markdown ಚೀಟ್ ಶೀಟ್</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>ವಿರುದ್ಧ ದಿಕ್ಕಿನ ಪರಿವರ್ತನೆ ಬೇಕೇ? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML ಇಂದ Markdown ಪರಿವರ್ತಕ</a> ಬಳಸಿ.</p>

<h2>ಉದಾಹರಣೆ</h2>
<x-tool-example :tool="$tool" />
