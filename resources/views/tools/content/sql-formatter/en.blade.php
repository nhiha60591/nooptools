{{-- sql-formatter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Format SQL queries</h2>
<p>Paste a long, single-line query from your code, an ORM log or a slow-query report and get clean SQL with one clause per line. Readable SQL is easier to review, debug and paste into a pull request.</p>

<h2>What can you do with this SQL formatter?</h2>
<ul>
    <li>Format for Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server or Oracle PL/SQL.</li>
    <li>Write keywords in UPPERCASE or lowercase, or keep them as typed.</li>
    <li>Indent with 2 spaces, 4 spaces or tabs.</li>
    <li>Format several statements at once, separated by semicolons.</li>
</ul>

<h2>How to format SQL</h2>
<ol>
    <li>Paste your SQL into the Input pane, or click Open file to load a <code>.sql</code> file.</li>
    <li>Pick the dialect your database uses, the keyword case and the indent.</li>
    <li>Copy the result or download it as a <code>.sql</code> file.</li>
</ol>

<h2>Good to know</h2>
<p>The formatter only changes whitespace and keyword case. It never runs your query and does not connect to any database, so it cannot tell whether tables or columns exist.</p>

<h2>Example</h2>
<x-tool-example :tool="$tool" />
