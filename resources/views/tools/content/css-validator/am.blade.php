{{-- css-validator page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>CSS ኮድዎን ለስህተቶች ያረጋግጡ</h2>
<p>በንብረት ስም ላይ ያለ የፊደል ስህተት ወይም የተሳሳተ እሴት ብሮውዘሩ ያንን መስመር ሳይታወቅ እንዲዘል ያደርገዋል። ይህ አረጋጋጭ እያንዳንዱን ችግር ከመስመር ቁጥሩ ጋር ይዘረዝራል፤ ስለዚህ ወደ ስራ ከመግባቱ በፊት ማስተካከል ይችላሉ።</p>

<h2>CSS አረጋጋጩ ምን ያረጋግጣል?</h2>
<ul>
    <li>ያልታወቁ ንብረቶች፣ ለምሳሌ <code>color</code> ፋንታ <code>colr</code>።</li>
    <li>ልክ ያልሆኑ እሴቶች፣ ለምሳሌ <code>width: 10 px</code> ወይም ለ<code>margin</code> ከሚፈቀደው በላይ እሴቶች።</li>
    <li>ልክ ያልሆኑ ሴሌክተሮች እና ሴሌክተር የሌላቸው ህጎች።</li>
    <li>የጎደሉ ወይም ተጨማሪ ቅንፎች፣ እና ያልታወቁ at-rules።</li>
    <li>ዘመናዊ CSS፦ ብጁ ንብረቶች፣ ኔስቲንግ፣ <code>@layer</code>፣ <code>@container</code> እና ሌሎችም።</li>
</ul>

<h2>CSS እንዴት ማረጋገጥ ይቻላል</h2>
<ol>
    <li>ስታይል ሺቱን ወደ ግብዓት ክፍሉ ይለጥፉ፤ ወይም <code>.css</code> ፋይል ይክፈቱ።</li>
    <li>ሪፖርቱን ያንብቡ፤ እያንዳንዱ ችግር የመስመር ቁጥሩን ያሳያል።</li>
    <li>መስመሮቹን በአርታዒዎ ያስተካክሉ፤ ከዚያም ደግመው ለጥፈው ያረጋግጡ።</li>
</ol>

<h2>ምሳሌ</h2>
<x-tool-example :tool="$tool" />
