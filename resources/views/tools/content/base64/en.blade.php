{{-- base64 page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Encode and decode Base64</h2>
<p>Base64 writes any data using only letters, digits, <code>+</code> and <code>/</code>, so it can travel safely through email, JSON, URLs and HTTP headers. Use this tool to encode text to Base64 or decode a Base64 string back to text.</p>

<h2>What can you do with this tool?</h2>
<ul>
    <li>Encode text to Base64 and decode Base64 to text, with full UTF-8 support for accents, emoji and non-Latin scripts.</li>
    <li>Use the URL-safe variant, which writes <code>-</code> and <code>_</code> instead of <code>+</code> and <code>/</code>, for URLs and JWTs.</li>
    <li>Click Swap to decode what you just encoded, or the other way round.</li>
</ul>

<h2>How to encode or decode Base64</h2>
<ol>
    <li>Paste your text or Base64 string into the Input pane.</li>
    <li>Choose Encode or Decode, and turn on URL-safe if you need it.</li>
    <li>Copy the result.</li>
</ol>

<h2>Base64 is not encryption</h2>
<p>Anyone can decode Base64, so never use it to hide passwords or secrets. It also makes data about a third larger: every 3 bytes become 4 characters.</p>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
