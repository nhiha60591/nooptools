{{-- markdown-to-html page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown සිට HTML දක්වා පරිවර්තනය කරන ආකාරය</h2>
<p>Markdown ලියා, CMS එකකට, ඊමේල් සැකිල්ලකට හෝ වෙබ් පිටුවකට ඇලවීමට සුදුසු පිරිසිදු HTML ලබාගන්න. ඔබ ටයිප් කරන විට ප්‍රතිඵලය කෙසේ පෙනේදැයි සජීවී පෙරදසුනක් පෙන්වයි.</p>

<h2>මෙම පරිවර්තකයෙන් ඔබට කළ හැක්කේ මොනවාද?</h2>
<ul>
    <li>GitHub-flavored Markdown පරිවර්තනය කරන්න: ශීර්ෂක, ලැයිස්තු, සබැඳි, රූප, වගු, කාර්ය ලැයිස්තු සහ fenced code blocks.</li>
    <li>සංස්කරණ කොටසට පහළින් රෙන්ඩර් කළ HTML හි සජීවී පෙරදසුන බලන්න.</li>
    <li><code>.md</code> ගොනුවක් විවෘත කර ප්‍රතිඵලය <code>.html</code> ගොනුවක් ලෙස බාගන්න.</li>
</ul>

<h2>Markdown සිට HTML දක්වා පරිවර්තනය කරන ආකාරය</h2>
<ol>
    <li>ආදාන කොටසට Markdown ටයිප් කරන්න හෝ ඇලවන්න, නැතහොත් ගොනුව විවෘත කරන්න ක්ලික් කරන්න.</li>
    <li>පෙරදසුනේ ප්‍රතිඵලය පරීක්ෂා කරන්න.</li>
    <li HTML පිටපත් කරන්න හෝ බාගන්න.</li>
</ol>

<h2>Markdown කෙටි මාර්ගෝපදේශය</h2>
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
<p>අනෙක් දිශාවට පරිවර්තනය කිරීමට අවශ්‍යද? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML සිට Markdown පරිවර්තකය</a> භාවිතා කරන්න.</p>

<h2>උදාහරණය</h2>
<x-tool-example :tool="$tool" />
