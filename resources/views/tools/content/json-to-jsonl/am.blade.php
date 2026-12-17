{{-- json-to-jsonl page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>በJSON እና በJSON Lines መካከል ይቀይሩ</h2>
<p>ከBigQuery እና Elasticsearch እስከ OpenAI fine-tuning ድረስ ብዙ መሳሪያዎች በእያንዳንዱ መስመር አንድ የJSON መዝገብ ይፈልጋሉ። የJSON ድርድርን ወደ JSONL ይቀይሩ፤ ወይም JSONL ወደ ሊነበብ የሚችል ድርድር መልሰው ይቀይሩ።</p>

<h2>ምን ማድረግ ይችላሉ?</h2>
<ul>
    <li>የJSON ድርድርን ወደ JSONL ይቀይሩ፤ በእያንዳንዱ መስመር አንድ የታመቀ ነገር።</li>
    <li>JSONL ወደ በሚያምር ሁኔታ የተሰናዳ የJSON ድርድር መልሰው ይቀይሩ።</li>
    <li>በJSONL ፋይል ውስጥ ልክ ያልሆነ JSON ያለበትን ትክክለኛ መስመር ያግኙ።</li>
    <li>ውጤቱን እንደ <code>.jsonl</code> ወይም <code>.json</code> ያውርዱ።</li>
</ul>

<h2>እንዴት እንደሚጠቀሙበት</h2>
<ol>
    <li>የJSON ድርድር ወይም JSONL ወደ የግብዓት ክፍሉ ይለጥፉ።</li>
    <li>አቅጣጫውን ይምረጡ፤ ወይም Swap ን ይጫኑ።</li>
    <li>ውጤቱን ይቅዱ ወይም ያውርዱ።</li>
</ol>

<h2>ምሳሌ</h2>
<x-tool-example :tool="$tool" />
