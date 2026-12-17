{{-- base64 page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Base64 ኢንኮድ እና ዲኮድ ማድረግ</h2>
<p>Base64 ማንኛውንም ዳታ የሚጽፈው letters፣ ቁጥሮች፣ <code>+</code> እና <code>/</code> ብቻ በመጠቀም ነው፤ ስለዚህ በኢሜይል፣ JSON፣ URL እና HTTP ራስጌዎች በሰላም ሊጓዝ ይችላል። ይህንን መሳሪያ ጽሑፍን ወደ Base64 ለመቀየር ወይም የBase64 ሕብረቁምፊን ወደ ጽሑፍ ለመመለስ ይጠቀሙበት።</p>

<h2>ይህንን መሳሪያ ምን ማድረግ ይችላሉ?</h2>
<ul>
    <li>ጽሑፍን ወደ Base64 ማስቀየር እና Base64ን ወደ ጽሑፍ መመለስ ይችላሉ፤ ለአክሰንት፣ ለኢሞጂ እና ለላቲን ያልሆኑ ፊደላት ሙሉ UTF-8 ድጋፍ አለው።</li>
    <li>ለURLs እና JWTs፣ <code>+</code> እና <code>/</code> ፋንታ <code>-</code> እና <code>_</code> የሚጽፈውን URL-safe ስሪት ይጠቀሙ።</li>
    <li>አሁን ያስቀየሩትን ለመፍታት ወይም በተቃራኒው ለማድረግ Swap የሚለውን ይጫኑ።</li>
</ul>

<h2>Base64 እንዴት ኢንኮድ ወይም ዲኮድ ማድረግ ይቻላል</h2>
<ol>
    <li>ጽሑፍዎን ወይም Base64 ሕብረቁምፊዎን በInput ክፍሉ ውስጥ ለጥፍ።</li>
    <li>Encode ወይም Decode ን ይምረጡ፤ ከፈለጉ URL-safe ን ያብሩ።</li>
    <li>ውጤቱን ይቅዱ።</li>
</ol>

<h2>Base64 ምስጠራ አይደለም</h2>
<p>ማንኛውም ሰው Base64ን ዲኮድ ማድረግ ስለሚችል የይለፍ ቃሎችን ወይም ምስጢሮችን ለመደበቅ ፈጽሞ አይጠቀሙበት። በተጨማሪም ዳታውን ወደ አንድ ሦስተኛ ያህል ያሰፋዋል፦ እያንዳንዱ 3 ባይት 4 ቁምፊዎች ይሆናል።</p>

<h2>ምሳሌ</h2>
<x-tool-example :tool="$tool" />
