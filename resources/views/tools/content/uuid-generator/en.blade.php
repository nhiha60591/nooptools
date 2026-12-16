{{-- uuid-generator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Generate UUIDs and ULIDs</h2>
<p>Create unique IDs for database rows, API resources, files and test data. Generate up to 500 at once and copy them as a list, one per line.</p>

<h2>What can you do with this generator?</h2>
<ul>
    <li>Generate random UUID v4, time-ordered UUID v7 or ULID values.</li>
    <li>Create 1 to 500 IDs at once, in lowercase or uppercase.</li>
    <li>Get IDs from your browser's secure random number generator.</li>
</ul>

<h2>How to generate UUIDs</h2>
<ol>
    <li>Choose the type and how many you need.</li>
    <li>Click Generate for a new batch.</li>
    <li>Copy the list or download it as a text file.</li>
</ol>

<h2>UUID v4, UUID v7 or ULID?</h2>
<table>
    <thead><tr><th>Type</th><th>Example</th><th>Best for</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>General use when order does not matter</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Database primary keys: new IDs sort after older ones, which keeps indexes fast</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>Short, sortable IDs that are easy to read and use in URLs</td></tr>
    </tbody>
</table>
