{{-- base64 page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ɓoye da buɗe Base64</h2>
<p>Base64 tana rubuta kowane bayani ta amfani da haruffa, lambobi, <code>+</code> da <code>/</code> kawai, don haka za ta iya tafiya lafiya ta imel, JSON, URL da HTTP headers. Yi amfani da wannan kayan aiki don ɓoye rubutu zuwa Base64 ko buɗe kirtani ta Base64 zuwa rubutu.</p>

<h2>Me za ka iya yi da wannan kayan aiki?</h2>
<ul>
    <li>Ɓoye rubutu zuwa Base64 da buɗe Base64 zuwa rubutu, tare da cikakken goyon bayan UTF-8 ga harufan lafazi, emoji da rubutun da ba na Latin ba.</li>
    <li>Yi amfani da sigar mai aminci ga URL, wadda ke rubuta <code>-</code> da <code>_</code> maimakon <code>+</code> da <code>/</code>, don URL da JWT.</li>
    <li>Danna Swap don buɗe abin da ka ɓoye kawai, ko akasin haka.</li>
</ul>

<h2>Yadda ake ɓoye ko buɗe Base64</h2>
<ol>
    <li>Liƙa rubutunka ko kirtanin Base64 a cikin rukunin Input.</li>
    <li>Zaɓi Encode ko Decode, sannan kunna URL-safe idan kana buƙata.</li>
    <li>Kwafi sakamakon.</li>
</ol>

<h2>Base64 ba ɓoyewa ba ce</h2>
<p>Duk wanda zai iya buɗe Base64, don haka kada ka taɓa amfani da ita don ɓoye kalmomin sirri ko asirai. Hakanan tana sa bayanai su ƙaru da kusan kashi ɗaya bisa uku: kowane bytes 3 yana zama haruffa 4.</p>

<h2>Misali</h2>
<x-tool-example :tool="$tool" />
