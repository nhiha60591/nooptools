{{-- data-converter page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>በJSON, YAML, XML እና CSV መካከል ይቀይሩ</h2>
<p>ስክሪፕት ሳትጽፉ ውሂብን በቅርጸቶች መካከል ያንቀሳቅሱ። የJSON API ምላሽን ለውቅረት ፋይል ወደ YAML፣ የCSV ወደ ውጭ መላኪያን ለመተግበሪያዎ ወደ JSON፣ ወይም የXML ምግብን ልትሠሩበት ወደሚችል JSON ይቀይሩ።</p>

<h2>ይህን መቀየሪያ ምን ማድረግ ይችላሉ?</h2>
<ul>
    <li>በJSON, YAML, XML እና CSV መካከል በማንኛውም አቅጣጫ ይቀይሩ።</li>
    <li>ውጤቱን ወደ ግብዓት ለመመለስ እና አቅጣጫውን ለመቀልበስ Swap ን ጠቅ ያድርጉ።</li>
    <li>ከCSV እና XML የሚመጡ ቁጥሮች እና እውነት/ሐሰት እሴቶች በJSON እና YAML ውስጥ እንደ እውነተኛ ቁጥሮች እና ቡሊያኖች ይገኛሉ።</li>
    <li>CSV ፋይል የተሳሳተ ሲሆን የረድፉን ቁጥር የሚያሳይ ግልጽ ስህተት ያያሉ።</li>
    <li>ውጤቱን ትክክለኛ ቅጥያ ባለው ፋይል ያውርዱ።</li>
</ul>

<h2>ውሂብን እንዴት መቀየር ይቻላል</h2>
<ol>
    <li>ውሂብዎን ወደ የግብዓት ክፍሉ ይለጥፉ፣ ወይም ፋይል ክፈት የሚለውን ጠቅ ያድርጉ።</li>
    <li>የመነሻ (From) እና የመድረሻ (To) ቅርጸቶችን ይምረጡ።</li>
    <li>ውጤቱን ይቅዱ ወይም ያውርዱ።</li>
</ol>

<h2>የትኛውን ቅርጸት ልጠቀም?</h2>
<table>
    <thead><tr><th>ቅርጸት</th><th>ለምን ተስማሚ ነው</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>ለAPIዎች እና የድር መተግበሪያዎች</td></tr>
        <tr><td>YAML</td><td>ሰዎች የሚያስተካክሏቸው የውቅረት ፋይሎች፣ ለምሳሌ Docker Compose፣ Kubernetes እና CI pipelines</td></tr>
        <tr><td>XML</td><td>ለቆዩ APIዎች፣ ምግቦች እና ባህሪያት ላሏቸው ሰነዶች</td></tr>
        <tr><td>CSV</td><td>እንደ Excel እና Google Sheets ላሉ ስፕሬድሺቶች ሰንጠረዦች</td></tr>
    </tbody>
</table>

<h2>ምሳሌ</h2>
<x-tool-example :tool="$tool" />
