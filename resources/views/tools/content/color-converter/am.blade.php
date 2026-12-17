{{-- color-converter page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HEX፣ RGB፣ HSL እና OKLCH መካከል ቀለሞችን ይቀይሩ</h2>
<p>ማንኛውንም የተለመደ የCSS ቀለም ቅርጽ ለጥፈው ወደ ሌሎቹ ሁሉ ይቀይሩት፤ ለማረጋገጥ የቀለም ናሙናም ይታያል። የንድፍ ፋይል፣ የብራንድ መመሪያ እና CSS ሁሉም የተለያየ ቅርጽ ሲጠቀሙ ይጠቅማል።</p>

<h2>በዚህ የቀለም መለወጫ ምን ማድረግ ይችላሉ?</h2>
<ul>
    <li>HEX (<code>#3b82f6</code>, <code>#38f</code>)፣ RGB፣ HSL ወይም OKLCH ያስገቡ።</li>
    <li>ግልጽነትን ያቆዩ፡ እንደ <code>#3b82f680</code> ያሉ ግልጽነት ያላቸው ቀለሞች በሁሉም ቅርጾች ውስጥ ግልጽነታቸውን ይይዛሉ።</li>
    <li>ውጤቱን በዘመናዊ የCSS ቀለም አጻጻፍ ይቅዱ።</li>
</ul>

<h2>ቀለምን እንዴት መቀየር ይቻላል</h2>
<ol>
    <li>ቀለሙን በግቤት ክፍሉ ውስጥ ይለጥፉ።</li>
    <li>ናሙናውን ያረጋግጡ፣ ከዚያም በውጤት ክፍሉ ላይ የሚፈልጉትን ቅርጽ ይቅዱ።</li>
</ol>

<h2>የትኛውን የቀለም ቅርጽ ልጠቀም?</h2>
<table>
    <thead><tr><th>ቅርጽ</th><th>ለምን ጥሩ ነው</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>በጣም አጭሩ ቅርጽ፣ በሁሉም ቦታ ይሰራል</td></tr>
        <tr><td>RGB</td><td>በቀይ፣ አረንጓዴ እና ሰማያዊ ቻናሎች በቀጥታ ለመስራት</td></tr>
        <tr><td>HSL</td><td>ቀለምን በእጅ ለማቅለል፣ ለማጨልም ወይም ሙሌቱን ለመቀነስ</td></tr>
        <tr><td>OKLCH</td><td>እኩል የብርሃን ደረጃዎች በዓይን እኩል ሆነው የሚታዩባቸው የቀለም ፓለቶች</td></tr>
    </tbody>
</table>

<h2>ምሳሌ</h2>
<x-tool-example :tool="$tool" />
