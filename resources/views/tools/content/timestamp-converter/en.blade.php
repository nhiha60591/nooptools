{{-- timestamp-converter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert Unix timestamps and dates</h2>
<p>A Unix timestamp counts the seconds since 1 January 1970 at 00:00 UTC. Logs, databases and APIs use it because it is short and has no time zone. This tool turns a timestamp into a readable date, and a date back into a timestamp.</p>

<h2>What can you do with this converter?</h2>
<ul>
    <li>Paste Unix seconds, Unix milliseconds or a date such as <code>2026-01-31T09:00:00Z</code>.</li>
    <li>See the time in seconds, milliseconds, ISO 8601, UTC and your own time zone at once.</li>
    <li>See how long ago, or how far in the future, the moment is.</li>
</ul>

<h2>How to convert a timestamp</h2>
<ol>
    <li>Paste a timestamp or a date into the Input pane. Click Sample to try one.</li>
    <li>Read every format in the Output pane, and copy the one you need.</li>
</ol>

<h2>Timestamp formats</h2>
<table>
    <thead><tr><th>Format</th><th>Example</th><th>Used by</th></tr></thead>
    <tbody>
        <tr><td>Unix seconds (10 digits)</td><td><code>1767225600</code></td><td>Most databases, PHP, Python, JWT</td></tr>
        <tr><td>Unix milliseconds (13 digits)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON APIs</td></tr>
    </tbody>
</table>
