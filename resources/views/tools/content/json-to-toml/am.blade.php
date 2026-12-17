{{-- json-to-toml page content (am). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON ወደ TOML መቀየር</h2>
<p>ውሂብዎ በJSON ቅርጸት ነው ነገር ግን የውቅር ፋይል በTOML ያስፈልግዎታል? ለጥፈው እዚህ ያስገቡ። የተደራረቡ ነገሮች ወደ TOML ሠንጠረዦች (tables) ይቀየራሉ፣ የነገሮች ዝርዝሮችም ወደ የሠንጠረዥ ድርድሮች (arrays of tables) ይሆናሉ።</p>

<h2>በዚህ ምን ማድረግ ይችላሉ?</h2>
<ul>
    <li>የተደራረቡ ነገሮችን ወደ <code>[tables]</code> ይቀይሩ።</li>
    <li>የነገሮች ዝርዝሮችን ወደ <code>[[arrays of tables]]</code> ይቀይሩ።</li>
    <li>TOML የማይደግፋቸውን ባዶ (null) እሴቶች ይዝለሉ።</li>
    <li>ውጤቱን እንደ <code>.toml</code> ፋይል ያውርዱ።</li>
</ul>

<h2>እንዴት እንደሚጠቀሙበት</h2>
<ol>
    <li>የJSON ነገርን በግቤት ክፍሉ (Input pane) ውስጥ ይለጥፉ።</li>
    <li>የTOML ውጤቱን ያረጋግጡ።</li>
    <li>ይቅዱት ወይም ያውርዱት።</li>
</ol>

<h2>ምሳሌ</h2>
<x-tool-example :tool="$tool" />
