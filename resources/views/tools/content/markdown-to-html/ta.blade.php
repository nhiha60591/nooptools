{{-- markdown-to-html page content (ta). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown-ஐ HTML-ஆக மாற்றுவது எப்படி</h2>
<p>Markdown-இல் எழுதி, CMS, மின்னஞ்சல் வார்ப்புரு அல்லது வலைப்பக்கத்தில் ஒட்டுவதற்கு சுத்தமான HTML பெறுங்கள். நீங்கள் தட்டச்சு செய்யும்போதே முடிவு எப்படித் தோன்றும் என்பதை நேரடி முன்னோட்டம் காட்டும்.</p>

<h2>இந்த மாற்றியில் நீங்கள் என்ன செய்யலாம்?</h2>
<ul>
    <li>GitHub-flavored Markdown-ஐ மாற்றலாம்: தலைப்புகள், பட்டியல்கள், இணைப்புகள், படங்கள், அட்டவணைகள், பணிப் பட்டியல்கள் மற்றும் குறியீடு தொகுதிகள்.</li>
    <li>எடிட்டருக்குக் கீழே HTML-இன் நேரடி முன்னோட்டத்தைப் பார்க்கலாம்.</li>
    <li><code>.md</code> கோப்பைத் திறந்து, முடிவை <code>.html</code> கோப்பாகப் பதிவிறக்கலாம்.</li>
</ul>

<h2>Markdown-ஐ HTML-ஆக மாற்றும் படிகள்</h2>
<ol>
    <li>உள்ளீட்டுப் பகுதியில் Markdown-ஐத் தட்டச்சு செய்யவும் அல்லது ஒட்டவும்; அல்லது கோப்பைத் திறக்கவும் என்பதைக் கிளிக் செய்யவும்.</li>
    <li>முன்னோட்டத்தில் முடிவைச் சரிபார்க்கவும்.</li>
    <li>HTML-ஐ நகலெடுக்கவும் அல்லது பதிவிறக்கவும்.</li>
</ol>

<h2>Markdown குறிப்புச் சுருக்கம்</h2>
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
<p>மறுதிசையில் மாற்ற வேண்டுமா? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML-இலிருந்து Markdown மாற்றி</a>-ஐப் பயன்படுத்துங்கள்.</p>

<h2>எடுத்துக்காட்டு</h2>
<x-tool-example :tool="$tool" />
