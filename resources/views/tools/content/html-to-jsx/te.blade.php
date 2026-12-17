{{-- html-to-jsx page content (te). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React కోసం HTML ని JSX గా మార్చండి</h2>
<p>ఒక టెంప్లేట్, డిజైన్ టూల్ లేదా పాత పేజీ నుండి మార్కప్‌ను React కాంపోనెంట్‌లోకి కాపీ చేస్తే, డజన్ల కొద్దీ attributes ని చేతితో సరిచేయాల్సి వస్తుంది. ఇక్కడ HTML ని అతికించండి, మీ కాంపోనెంట్‌లో నేరుగా ఉపయోగించగల JSX పొందండి.</p>

<h2>దీంతో మీరు ఏమి చేయవచ్చు?</h2>
<ul>
    <li>Attributes పేర్లు మార్చండి: <code>class</code> ను <code>className</code> కు, <code>for</code> ను <code>htmlFor</code> కు, <code>tabindex</code> ను <code>tabIndex</code> కు మరియు ఇంకా ఎన్నో.</li>
    <li>ఇన్‌లైన్ స్టైల్‌లను style ఆబ్జెక్ట్‌లుగా మార్చండి.</li>
    <li><code>&lt;img /&gt;</code> మరియు <code>&lt;input /&gt;</code> వంటి void ట్యాగ్‌లను self-close చేయండి.</li>
    <li>అనేక root ఎలిమెంట్‌లను fragment లో, లేదా మొత్తం కాంపోనెంట్ లో చుట్టండి.</li>
</ul>

<h2>ఎలా ఉపయోగించాలి</h2>
<ol>
    <li>Input పేన్‌లో HTML ని అతికించండి.</li>
    <li>సిద్ధంగా ఉన్న కాంపోనెంట్ కావాలంటే Wrap in component ని ఆన్ చేయండి.</li>
    <li>JSX ను మీ ప్రాజెక్ట్‌లోకి కాపీ చేయండి.</li>
</ol>

<h2>ఉదాహరణ</h2>
<x-tool-example :tool="$tool" />
