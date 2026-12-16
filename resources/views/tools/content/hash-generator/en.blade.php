{{-- hash-generator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Generate MD5, SHA-1, SHA-256 and SHA-512 hashes</h2>
<p>A hash function turns any text into a fixed-length fingerprint. The same input always gives the same hash, and even a one-letter change gives a completely different one. Use hashes to compare files and strings, check downloads or create cache keys.</p>

<h2>What can you do with this hash generator?</h2>
<ul>
    <li>Get MD5, SHA-1, SHA-256, SHA-384 and SHA-512 of your text at once.</li>
    <li>Hash any language and emoji: text is encoded as UTF-8 first, like most programming languages do.</li>
    <li>Show the hashes in lowercase or uppercase hexadecimal.</li>
</ul>

<h2>How to generate a hash</h2>
<ol>
    <li>Paste your text into the Input pane, or click Open file.</li>
    <li>Copy the hash you need from the Output pane.</li>
</ol>

<h2>Which hash should I use?</h2>
<p>Use SHA-256 or stronger for anything related to security. MD5 and SHA-1 are broken for security purposes, but they are still fine as quick checksums. To store passwords, do not use any of these hashes on their own: use a slow password hash such as bcrypt or Argon2.</p>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
