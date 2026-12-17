{{-- markdown-to-html page content (gu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown થી HTML માં કન્વર્ટ કરો</h2>
<p>Markdown માં લખો અને CMS, ઇમેઇલ ટેમ્પલેટ કે વેબ પેજમાં ચોંટાડવા માટે સ્વચ્છ HTML મેળવો. તમે ટાઇપ કરો તેમ લાઇવ પ્રિવ્યૂ બતાવે છે કે પરિણામ કેવું દેખાશે.</p>

<h2>આ કન્વર્ટરથી તમે શું કરી શકો છો?</h2>
<ul>
    <li>GitHub-flavored Markdown કન્વર્ટ કરો: હેડિંગ, યાદીઓ, લિંક, ઇમેજ, ટેબલ, ટાસ્ક લિસ્ટ અને fenced code blocks.</li>
    <li>એડિટર નીચે રેન્ડર થયેલા HTMLનો લાઇવ પ્રિવ્યૂ જુઓ.</li>
    <li><code>.md</code> ફાઇલ ખોલો અને પરિણામને <code>.html</code> ફાઇલ તરીકે ડાઉનલોડ કરો.</li>
</ul>

<h2>Markdown થી HTML કેવી રીતે કન્વર્ટ કરવું</h2>
<ol>
    <li>Input પેનમાં Markdown ટાઇપ કરો અથવા પેસ્ટ કરો, અથવા ફાઇલ ખોલો પર ક્લિક કરો.</li>
    <li>Preview માં પરિણામ તપાસો.</li>
    <li>HTML કોપી કરો અથવા ડાઉનલોડ કરો.</li>
</ol>

<h2>Markdown ચીટ શીટ</h2>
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
<p>બીજી દિશામાં જોઈએ છે? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML થી Markdown કન્વર્ટર</a> વાપરો.</p>

<h2>ઉદાહરણ</h2>
<x-tool-example :tool="$tool" />
