{{-- case-converter page content (te). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>పేర్ల కేస్ మార్పిడి</h2>
<p>వేరియబుల్స్, కాలమ్స్ మరియు కీలను క్షణాల్లో పేరు మార్చండి. ఒక్కో పేరును ఒక్కో లైన్‌లో అతికించి, అన్నింటినీ camelCase, snake_case, kebab-case లేదా మరో కేస్‌లోకి మార్చండి. <code>getUserByID</code> లేదా <code>HTTP response</code> వంటి కలిపిన ఇన్‌పుట్‌లో కూడా కన్వర్టర్ పదాలను సరిగ్గా విడదీస్తుంది.</p>

<h2>ఈ కేస్ మార్పిడి సాధనంతో ఏమి చేయవచ్చు?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase లేదా UPPERCASEలోకి మార్చండి.</li>
    <li>మొత్తం జాబితాను ఒకేసారి మార్చండి: ప్రతి లైన్‌ను విడిగా మారుస్తారు.</li>
    <li>యాక్సెంట్ అక్షరాలతో సహా ఏ భాషలోనైనా ఉపయోగించండి.</li>
</ul>

<h2>కేస్ ఎలా మార్చాలి</h2>
<ol>
    <li>మీ టెక్స్ట్‌ను ఇన్‌పుట్ పేన్‌లో, ఒక్కో పేరును ఒక్కో లైన్‌లో అతికించండి.</li>
    <li>కేస్‌ను ఎంచుకోండి.</li>
    <li>ఫలితాన్ని కాపీ చేయండి.</li>
</ol>

<h2>నేమింగ్ కేస్‌ల సంక్షిప్త పరిచయం</h2>
<table>
    <thead><tr><th>కేస్</th><th>ఉదాహరణ</th><th>సాధారణంగా ఉపయోగించేవి</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript మరియు Java వేరియబుల్స్</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>క్లాస్ మరియు కాంపోనెంట్ పేర్లు</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby మరియు డేటాబేస్ కాలమ్స్</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URLలు, CSS క్లాసులు మరియు ఫైల్ పేర్లు</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>స్థిరాంకాలు మరియు ఎన్విరాన్‌మెంట్ వేరియబుల్స్</td></tr>
    </tbody>
</table>

<h2>ఉదాహరణ</h2>
<x-tool-example :tool="$tool" />
