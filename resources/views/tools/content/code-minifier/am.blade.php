{{-- code-minifier page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ያነሱ ፋይሎች፣ ፈጣን ገጾች</h2>
<p>አስተያየቶችና ገባ ያሉ መስመሮች ሰዎች ኮድን ለማንበብ ይረዳሉ፣ ነገር ግን አሳሾች አያስፈልጓቸውም። እነሱን ማስወገድ ፋይሎችን ያሳንሳል፤ ስለዚህ ለማውረድ የሚቀረው መጠን ይቀንሳል።</p>

<h2>ኮድን እንዴት ማሳነስ እንደሚቻል</h2>
<ol>
    <li>HTML፣ CSS ወይም JavaScript ይምረጡ።</li>
    <li>ኮድዎን ይለጥፉ ወይም ፋይል ይክፈቱ።</li>
    <li>ውጤቱን ይቅዱ ወይም ያውርዱ። መጠኖቹ ከእያንዳንዱ ክፍል በታች ይታያሉ።</li>
</ol>

<h2>ምሳሌ</h2>
<x-tool-example :tool="$tool" />

<h2>የሚቀሩት ነገሮች</h2>
<ul>
    <li>ክፍተቶች በሚታዩበት በ<code>&lt;pre&gt;</code> እና <code>&lt;textarea&gt;</code> ውስጥ ያለ ጽሑፍ</li>
    <li>በ<code>/*!</code> የሚጀምሩ የፈቃድ አስተያየቶች</li>
    <li>በHTML ገጽ ውስጥ ያሉ ስታይሎችና ስክሪፕቶች፤ እነዚህም ይሳነሳሉ</li>
</ul>
