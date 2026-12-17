{{-- json-to-jsonl page content (si). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON සහ JSON Lines අතර පරිවර්තනය කරන්න</h2>
<p>BigQuery සහ Elasticsearch සිට OpenAI fine-tuning දක්වා බොහෝ මෙවලම්වලට, එක් JSON වාර්තාවක් පේළියකට එකක් බැගින් අවශ්‍ය වේ. JSON array එකක් JSONL බවට හරවන්න, හෝ JSONL නැවත කියවිය හැකි array එකක් බවට හරවන්න.</p>

<h2>මෙයින් ඔබට කළ හැක්කේ මොනවාද?</h2>
<ul>
    <li>JSON array එකක් JSONL බවට හරවන්න, එක් object එකක් බැගින් පේළියකට, සංක්ෂිප්තව.</li>
    <li>JSONL නැවත ලස්සනට සකසන ලද JSON array එකක් බවට හරවන්න.</li>
    <li>JSONL file එකක වලංගු නොවන JSON ඇති හරියටම පේළිය සොයා ගන්න.</li>
    <li>ප්‍රතිඵලය <code>.jsonl</code> හෝ <code>.json</code> ලෙස බාගන්න.</li>
</ul>

<h2>භාවිතා කරන ආකාරය</h2>
<ol>
    <li>JSON array එකක් හෝ JSONL, Input pane එකට ඇලවන්න.</li>
    <li>පරිවර්තන දිශාව තෝරන්න, නැතහොත් Swap ඔබන්න.</li>
    <li>ප්‍රතිඵලය පිටපත් කරන්න හෝ බාගන්න.</li>
</ol>

<h2>උදාහරණය</h2>
<x-tool-example :tool="$tool" />
