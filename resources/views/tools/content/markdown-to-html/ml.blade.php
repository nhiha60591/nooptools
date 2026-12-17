{{-- markdown-to-html page content (ml). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown-ൽ നിന്ന് HTML-ലേക്ക് മാറ്റുക</h2>
<p>Markdown-ൽ എഴുതി, CMS, ഇമെയിൽ ടെംപ്ലേറ്റ് അല്ലെങ്കിൽ വെബ് പേജിൽ ഒട്ടിക്കാൻ വൃത്തിയുള്ള HTML നേടുക. നിങ്ങൾ ടൈപ്പ് ചെയ്യുമ്പോൾ ഫലം എങ്ങനെ കാണപ്പെടുമെന്ന് ലൈവ് പ്രിവ്യൂ കാണിക്കുന്നു.</p>

<h2>ഈ കൺവെർട്ടർ കൊണ്ട് എന്തൊക്കെ ചെയ്യാം?</h2>
<ul>
    <li>GitHub-flavored Markdown മാറ്റുക: തലക്കെട്ടുകൾ, ലിസ്റ്റുകൾ, ലിങ്കുകൾ, ചിത്രങ്ങൾ, ടേബിളുകൾ, ടാസ്ക് ലിസ്റ്റുകൾ, fenced code blocks എന്നിവ.</li>
    <li>എഡിറ്ററിന് താഴെ റെൻഡർ ചെയ്ത HTML-ന്റെ ലൈവ് പ്രിവ്യൂ കാണുക.</li>
    <li><code>.md</code> ഫയൽ തുറന്ന് ഫലം <code>.html</code> ഫയലായി ഡൗൺലോഡ് ചെയ്യുക.</li>
</ul>

<h2>Markdown-ൽ നിന്ന് HTML മാറ്റുന്ന വിധം</h2>
<ol>
    <li>Input പാനിൽ Markdown ടൈപ്പ് ചെയ്യുക അല്ലെങ്കിൽ ഒട്ടിക്കുക, അല്ലെങ്കിൽ Open file ക്ലിക്ക് ചെയ്യുക.</li>
    <li>Preview-ൽ ഫലം പരിശോധിക്കുക.</li>
    <li>HTML പകർത്തുക അല്ലെങ്കിൽ ഡൗൺലോഡ് ചെയ്യുക.</li>
</ol>

<h2>Markdown ചീറ്റ് ഷീറ്റ്</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>മറ്റേദിശയിലേക്ക് വേണോ? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML-ൽ നിന്ന് Markdown കൺവെർട്ടർ</a> ഉപയോഗിക്കുക.</p>

<h2>ഉദാഹരണം</h2>
<x-tool-example :tool="$tool" />
