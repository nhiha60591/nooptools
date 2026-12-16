{{-- url-encoder page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Encode and decode URLs</h2>
<p>URLs can only contain a limited set of characters. Spaces, accents and symbols like <code>&amp;</code> or <code>=</code> must be percent-encoded, for example a space becomes <code>%20</code>. Use this tool to encode values for query strings, or decode an encoded URL to read it.</p>

<h2>What can you do with this tool?</h2>
<ul>
    <li>Encode a single value (URL component) or a full URL.</li>
    <li>Decode percent-encoded text, including <code>+</code> used for spaces in form data.</li>
    <li>Encode or decode a list: each line is handled separately.</li>
    <li>Click Swap to reverse what you just did.</li>
</ul>

<h2>How to encode or decode a URL</h2>
<ol>
    <li>Paste your text or URL into the Input pane.</li>
    <li>Choose Encode or Decode, and URL component or Full URL.</li>
    <li>Copy the result.</li>
</ol>

<h2>URL component or full URL?</h2>
<p>Choose <strong>URL component</strong> for a value you put inside a URL, such as a search term: it encodes every special character, including <code>/</code>, <code>?</code> and <code>&amp;</code>. Choose <strong>Full URL</strong> for a whole address: it keeps the characters that give a URL its structure, so the link still works.</p>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
