{{-- html-entities page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ኮድና ምልክቶችን በHTML ውስጥ በደህንነት ማሳየት</h2>
<p>ይህን መሣሪያ በብሎግ ጽሑፍ ውስጥ የኮድ ናሙና ለማስገባት፣ ወይም እንደ <code>&amp;amp;</code> እና <code>&amp;#39;</code> ባሉ ኮዶች የተሞላ ጽሑፍን ለማጽዳት ይጠቀሙ።</p>

<h2>ምሳሌ</h2>
<x-tool-example :tool="$tool" />

<h2>የተለመዱ ኢንቲቲዎች</h2>
<table>
    <thead>
        <tr><th>ምልክት</th><th>ኢንቲቲ</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>የማይሰበር ክፍተት</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>ዘዬ ምልክቶችን ኢንኮድ ማድረግ ያስፈልጋል?</h2>
<p>በተለመደ ገጽ ላይ አያስፈልግም። እንደ UTF-8 ከተቀመጠ፣ እንደ é ያሉ ፊደላት እንዳሉ በትክክል ይታያሉ። ኢንኮድ ያድርጓቸው ለድሮ ሥርዓቶች ወይም ለሚያበላሹዋቸው ኢሜይሎች ብቻ ነው።</p>
