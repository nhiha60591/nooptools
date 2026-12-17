{{-- latex-table-generator page content (te). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>స్ప్రెడ్‌షీట్ నుండి LaTeX టేబుల్స్ తయారు చేయండి</h2>
<p>LaTeX tabularను చేతితో టైప్ చేయాలంటే ampersandలను లెక్కపెట్టాలి, ప్రత్యేక చిహ్నాలను escape చేయాలి. Excel, Google Sheets లేదా CSV ఫైల్ నుండి మీ ఫలితాలను పేస్ట్ చేసి, మీ పత్రం లేదా థీసిస్‌కు సిద్ధంగా ఉన్న టేబుల్ పొందండి.</p>

<h2>దీనితో మీరు ఏమి చేయగలరు?</h2>
<ul>
    <li>పూర్తి <code>table</code> మరియు <code>tabular</code> environment తయారు చేయండి.</li>
    <li><code>&amp;</code>, <code>%</code>, <code>$</code>, <code>#</code>, <code>_</code> మరియు ఇతర ప్రత్యేక అక్షరాలను escape చేయండి.</li>
    <li>హెడర్ వరుసను బోల్డ్ చేసి borders జోడించండి, లేదా సరళంగా ఉంచండి.</li>
    <li>కాలమ్‌లను ఎడమ, మధ్య లేదా కుడి వైపుకు align చేయండి.</li>
</ul>

<h2>ఎలా ఉపయోగించాలి</h2>
<ol>
    <li>మీ స్ప్రెడ్‌షీట్ నుండి cells కాపీ చేసి Input pane లో పేస్ట్ చేయండి.</li>
    <li>Alignment, header మరియు borders ఎంచుకోండి.</li>
    <li>LaTeX ను మీ పత్రంలోకి కాపీ చేసి, శీర్షికను సవరించండి.</li>
</ol>

<h2>ఉదాహరణ</h2>
<x-tool-example :tool="$tool" />
