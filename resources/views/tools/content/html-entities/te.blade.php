{{-- html-entities page content (te). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTMLలో కోడ్ మరియు చిహ్నాలను సురక్షితంగా చూపించండి</h2>
<p>బ్లాగ్ పోస్ట్‌లో కోడ్ నమూనాను ఉంచడానికి, లేదా <code>&amp;amp;</code> మరియు <code>&amp;#39;</code> వంటి కోడ్‌లతో నిండిన టెక్స్ట్‌ను శుభ్రం చేయడానికి ఈ టూల్‌ను ఉపయోగించండి.</p>

<h2>ఉదాహరణ</h2>
<x-tool-example :tool="$tool" />

<h2>సాధారణ ఎంటిటీలు</h2>
<table>
    <thead>
        <tr><th>అక్షరం</th><th>ఎంటిటీ</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>బ్రేక్ కాని స్పేస్ (Non-breaking space)</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>యాక్సెంట్లను ఎన్‌కోడ్ చేయాల్సిన అవసరం ఉందా?</h2>
<p>సాధారణ పేజీలో అవసరం లేదు. దాన్ని UTF-8గా సేవ్ చేసి ఉంటే, é వంటి అక్షరాలు యథాతథంగా సరిగ్గా కనిపిస్తాయి. వాటిని చెడగొట్టే పాత సిస్టమ్‌లు లేదా ఇమెయిల్‌ల కోసం మాత్రమే ఎన్‌కోడ్ చేయండి.</p>
