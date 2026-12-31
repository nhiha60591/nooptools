{{-- html-entities page content (ml). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>കോഡും ചിഹ്നങ്ങളും HTML-ൽ സുരക്ഷിതമായി കാണിക്കാം</h2>
<p>ഒരു ബ്ലോഗ് പോസ്റ്റിൽ കോഡ് സാമ്പിൾ ചേർക്കാനോ, <code>&amp;amp;</code>, <code>&amp;#39;</code> പോലുള്ള കോഡുകൾ നിറഞ്ഞ ടെക്സ്റ്റ് വൃത്തിയാക്കാനോ ഈ ടൂൾ ഉപയോഗിക്കുക.</p>

<h2>ഉദാഹരണം</h2>
<x-tool-example :tool="$tool" />

<h2>സാധാരണ എന്റിറ്റികൾ</h2>
<table>
    <thead>
        <tr><th>അക്ഷരം</th><th>എന്റിറ്റി</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>നോൺ-ബ്രേക്കിങ് സ്പേസ്</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>ആക്സന്റ് അക്ഷരങ്ങൾ എൻകോഡ് ചെയ്യണോ?</h2>
<p>സാധാരണ പേജിൽ വേണ്ട. UTF-8 ആയി സേവ് ചെയ്തിട്ടുണ്ടെങ്കിൽ é പോലുള്ള അക്ഷരങ്ങൾ അതേപടി ശരിയായി കാണിക്കും. പഴയ സിസ്റ്റങ്ങളിലോ അവ തെറ്റായി കാണിക്കുന്ന ഇമെയിലുകളിലോ മാത്രം എൻകോഡ് ചെയ്താൽ മതി.</p>
