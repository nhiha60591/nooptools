{{-- regex-tester page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Try a pattern before you use it</h2>
<p>Type a regular expression and a text to see at once what it matches. Each match is highlighted and listed with its position and groups.</p>

<h2>How to use it</h2>
<ol>
    <li>Type the pattern without slashes and turn on the flags you need.</li>
    <li>Paste the text to search.</li>
    <li>Optionally fill in <strong>Replace with</strong> to preview the text after replacing.</li>
</ol>

<h2>Quick reference</h2>
<table>
    <thead>
        <tr><th>Pattern</th><th>Matches</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>A digit</td></tr>
        <tr><td><code>\w</code></td><td>A letter from a to z, a digit or an underscore</td></tr>
        <tr><td><code>\s</code></td><td>A space, tab or line break</td></tr>
        <tr><td><code>.</code></td><td>Any character except a line break</td></tr>
        <tr><td><code>a*</code></td><td>Zero or more times</td></tr>
        <tr><td><code>a+</code></td><td>One or more times</td></tr>
        <tr><td><code>a?</code></td><td>Zero or one time</td></tr>
        <tr><td><code>[abc]</code></td><td>One of these characters</td></tr>
        <tr><td><code>(abc)</code></td><td>A group you can reuse as <code>$1</code></td></tr>
        <tr><td><code>^</code> and <code>$</code></td><td>The start and the end of the text, or of each line with the m flag</td></tr>
    </tbody>
</table>
