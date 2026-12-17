{{-- markdown-to-html page content (te). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown నుండి HTML కు మార్చండి</h2>
<p>Markdown లో వ్రాసి, CMS, ఇమెయిల్ టెంప్లేట్ లేదా వెబ్ పేజీలో అతికించడానికి శుభ్రమైన HTML పొందండి. మీరు టైప్ చేస్తున్నప్పుడే ఫలితం ఎలా కనిపిస్తుందో లైవ్ ప్రివ్యూ చూపిస్తుంది.</p>

<h2>ఈ కన్వర్టర్ తో మీరు ఏమి చేయవచ్చు?</h2>
<ul>
    <li>GitHub-flavored Markdown ను మార్చండి: హెడ్డింగ్‌లు, జాబితాలు, లింక్‌లు, చిత్రాలు, టేబుల్‌లు, టాస్క్ జాబితాలు మరియు fenced code blocks.</li>
    <li>ఎడిటర్ కింద మార్చబడిన HTML యొక్క లైవ్ ప్రివ్యూ చూడండి.</li>
    <li><code>.md</code> ఫైల్‌ను తెరిచి, ఫలితాన్ని <code>.html</code> ఫైల్‌గా డౌన్‌లోడ్ చేయండి.</li>
</ul>

<h2>Markdown నుండి HTML కు ఎలా మార్చాలి</h2>
<ol>
    <li>Input పేన్‌లో Markdown టైప్ చేయండి లేదా అతికించండి, లేదా ఫైల్ తెరవండి పై క్లిక్ చేయండి.</li>
    <li>Preview లో ఫలితాన్ని తనిఖీ చేయండి.</li>
    <li>HTML ను కాపీ చేయండి లేదా డౌన్‌లోడ్ చేయండి.</li>
</ol>

<h2>Markdown చీట్ షీట్</h2>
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
<p>వ్యతిరేక దిశలో కావాలా? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML నుండి Markdown కన్వర్టర్</a> ఉపయోగించండి.</p>

<h2>ఉదాహరణ</h2>
<x-tool-example :tool="$tool" />
