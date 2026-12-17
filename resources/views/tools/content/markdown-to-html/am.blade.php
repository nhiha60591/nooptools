{{-- markdown-to-html page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown ወደ HTML መቀየር</h2>
<p>በ Markdown ይጻፉ እና ንጹህ HTML ያግኙ፤ ይህንን ወደ CMS፣ ወደ ኢሜል ቅንብር ወይም ወደ ድረ-ገጽ መለጠፍ ይችላሉ። ሲጽፉ የቀጥታ ቅድመ-እይታ ውጤቱ እንዴት እንደሚታይ ያሳይዎታል።</p>

<h2>ይህ መቀየሪያ ምን ማድረግ ይችላል?</h2>
<ul>
    <li>GitHub-flavored Markdown ን መቀየር፦ ርዕሶች፣ ዝርዝሮች፣ ማገናኛዎች፣ ምስሎች፣ ሰንጠረዦች፣ የተግባር ዝርዝሮች እና የኮድ ብሎኮች።</li>
    <li>ከአርታዒው በታች የተሰራውን HTML የቀጥታ ቅድመ-እይታ ማየት።</li>
    <li>የ<code>.md</code> ፋይል ከፍተው ውጤቱን እንደ <code>.html</code> ፋይል ማውረድ።</li>
</ul>

<h2>Markdown ወደ HTML እንዴት መቀየር ይቻላል?</h2>
<ol>
    <li>በ«ግቤት» ፓነል ውስጥ Markdown ይጻፉ ወይም ይለጥፉ፤ ወይም «ፋይል ክፈት» ላይ ጠቅ ያድርጉ።</li>
    <li>ውጤቱን በ«ቅድመ-እይታ» ውስጥ ይመልከቱ።</li>
    <li>HTML ን ይቅዱ ወይም ያውርዱ።</li>
</ol>

<h2>የ Markdown ፈጣን መመሪያ</h2>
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
<p>በተቃራኒው መቀየር ይፈልጋሉ? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">ከ HTML ወደ Markdown መቀየሪያን</a> ይጠቀሙ።</p>

<h2>ምሳሌ</h2>
<x-tool-example :tool="$tool" />
