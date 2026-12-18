{{-- profit-margin-calculator page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ህዳግ፣ ማርካፕ እና ዋጋ በአንድ ቦታ</h2>
<p>ዕቃው ምን ያህል እንደወጣብዎና በስንት እንደሚሸጡት ያስገቡ፤ ትርፍዎን፣ ህዳግዎን እና ማርካፕዎን ያያሉ። ወይም ትክክለኛውን ዋጋ ለማግኘት ከታለመ ህዳግ ወይም ማርካፕ ይጀምሩ።</p>

<h2>እንዴት እንደሚጠቀሙ</h2>
<ol>
    <li>በ<strong>ቅንብሮች</strong> ስር <strong>ሁነታ</strong> ይምረጡ።</li>
    <li>የዕቃውን <strong>ወጪ</strong> ያስገቡ።</li>
    <li>እንደ ሁነታው <strong>መሸጫ ዋጋ</strong>፣ <strong>የታለመ ህዳግ</strong> ወይም <strong>የታለመ ማርካፕ</strong> ያስገቡ።</li>
    <li>ውጤቱን ያንብቡ። በሚተይቡበት ጊዜ ይዘምናል።</li>
</ol>

<h2>ቀመሮቹ</h2>
<table>
    <thead>
        <tr><th>ውጤት</th><th>ቀመር</th></tr>
    </thead>
    <tbody>
        <tr><td>ትርፍ</td><td>ዋጋ − ወጪ</td></tr>
        <tr><td>ህዳግ</td><td>(ዋጋ − ወጪ) ÷ ዋጋ</td></tr>
        <tr><td>ማርካፕ</td><td>(ዋጋ − ወጪ) ÷ ወጪ</td></tr>
        <tr><td>ከህዳግ የሚገኝ ዋጋ</td><td>ወጪ ÷ (1 − ህዳግ)</td></tr>
        <tr><td>ከማርካፕ የሚገኝ ዋጋ</td><td>ወጪ × (1 + ማርካፕ)</td></tr>
    </tbody>
</table>

<h2>ምሳሌ</h2>
<p>አንድ ዕቃ 40.00 ወጪ ሆኖ በ100.00 ይሸጣል። ትርፉ 60.00 ነው፤ ይህም 60% ህዳግ እና 150% ማርካፕ ነው።</p>
<x-calculator-example :tool="$tool" />

<h2>ህዳግ ወይስ ማርካፕ?</h2>
<p>ለተመሳሳይ ዋጋ ህዳግ ሁልጊዜ ከማርካፕ ያነሰ ነው። 50% ማርካፕ 33.33% ህዳግ ብቻ ነው፤ ስለዚህ የዋጋ ግቡ የትኛውን እንደሚያመለክት እርግጠኛ ይሁኑ።</p>
