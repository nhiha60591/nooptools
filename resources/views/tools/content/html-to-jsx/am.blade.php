{{-- html-to-jsx page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML ወደ React JSX በመቀየር ላይ</h2>
<p>ከአብነት፣ ከዲዛይን መሳሪያ ወይም ከድሮ ገጽ ማርክአፕ ወደ React ክፍል መቅዳት ብዙ ባህሪያትን በእጅ ማስተካከል ማለት ነው። HTML እዚህ ለጥፍ እና በቀጥታ ወደ ክፍልህ ማስገባት የምትችለውን JSX ተቀበል።</p>

<h2>በዚህ ምን ማድረግ ትችላለህ?</h2>
<ul>
    <li>ባህሪያትን መሰየም ቀይር፦ <code>class</code> ወደ <code>className</code>፣ <code>for</code> ወደ <code>htmlFor</code>፣ <code>tabindex</code> ወደ <code>tabIndex</code> እና ሌሎችም።</li>
    <li>የውስጥ ቅጦችን ወደ style ነገሮች ቀይር።</li>
    <li>እንደ <code>&lt;img /&gt;</code> እና <code>&lt;input /&gt;</code> ያሉ ባዶ መለያዎችን በራሳቸው ዝጋ።</li>
    <li>ብዙ ዋና ኤለመንቶችን በfragment ወይም ሙሉ ክፍል ውስጥ ጠቅልል።</li>
</ul>

<h2>እንዴት መጠቀም ይቻላል</h2>
<ol>
    <li>HTML ወደ የግቤት ፓነሉ ለጥፍ።</li>
    <li>ዝግጁ ክፍል ከፈለግህ «በክፍል ጠቅልል»ን አብራ።</li>
    <li>JSX ወደ ፕሮጀክትህ ቅዳ።</li>
</ol>

<h2>ምሳሌ</h2>
<x-tool-example :tool="$tool" />
