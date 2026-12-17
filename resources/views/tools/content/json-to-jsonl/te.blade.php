{{-- json-to-jsonl page content (te). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON మరియు JSON Lines మధ్య మార్చండి</h2>
<p>BigQuery మరియు Elasticsearch నుండి OpenAI fine-tuning వరకు చాలా టూల్స్ ప్రతి లైన్‌లో ఒక JSON రికార్డ్ ఉండాలని కోరుకుంటాయి. JSON అర్రేను JSONL గా మార్చండి, లేదా JSONL ను చదవడానికి సులువైన అర్రేగా మార్చండి.</p>

<h2>దీనితో మీరు ఏమి చేయగలరు?</h2>
<ul>
    <li>JSON అర్రేను JSONL గా మార్చండి, ప్రతి లైన్‌లో ఒక కాంపాక్ట్ ఆబ్జెక్ట్ ఉంటుంది.</li>
    <li>JSONL ను తిరిగి అందంగా ఫార్మాట్ చేసిన JSON అర్రేగా మార్చండి.</li>
    <li>JSONL ఫైల్‌లో చెల్లని JSON ఉన్న ఖచ్చితమైన లైన్‌ను కనుగొనండి.</li>
    <li>ఫలితాన్ని <code>.jsonl</code> లేదా <code>.json</code> గా డౌన్‌లోడ్ చేసుకోండి.</li>
</ul>

<h2>ఎలా ఉపయోగించాలి</h2>
<ol>
    <li>JSON అర్రే లేదా JSONL ను ఇన్‌పుట్ పేన్‌లో పేస్ట్ చేయండి.</li>
    <li>దిశను ఎంచుకోండి, లేదా Swap నొక్కండి.</li>
    <li>ఫలితాన్ని కాపీ చేయండి లేదా డౌన్‌లోడ్ చేసుకోండి.</li>
</ol>

<h2>ఉదాహరణ</h2>
<x-tool-example :tool="$tool" />
