{{-- sql-formatter page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-format ang mga SQL query</h2>
<p>I-paste ang mahaba at isang linyang query mula sa iyong code, ORM log, o slow-query report at makakuha ng malinis na SQL na may isang clause bawat linya. Mas madaling suriin, i-debug, at ilagay sa pull request ang SQL na madaling basahin.</p>

<h2>Ano ang magagawa mo sa SQL formatter na ito?</h2>
<ul>
    <li>I-format para sa Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server, o Oracle PL/SQL.</li>
    <li>Isulat ang mga keyword sa UPPERCASE o lowercase, o panatilihin ang pagkakasulat ng mga ito.</li>
    <li>Mag-indent gamit ang 2 spaces, 4 spaces, o tabs.</li>
    <li>I-format ang ilang statement nang sabay-sabay, na pinaghihiwalay ng semicolon.</li>
</ul>

<h2>Paano i-format ang SQL</h2>
<ol>
    <li>I-paste ang iyong SQL sa Input pane, o i-click ang Open file para mag-load ng <code>.sql</code> na file.</li>
    <li>Piliin ang dialect na gamit ng iyong database, ang keyword case, at ang indent.</li>
    <li>Kopyahin ang resulta o i-download ito bilang <code>.sql</code> na file.</li>
</ol>

<h2>Dapat mo ring malaman</h2>
<p>Ang formatter ay nagbabago lamang ng whitespace at keyword case. Hindi nito pinapatakbo ang iyong query at hindi ito kumokonekta sa anumang database, kaya hindi nito matutukoy kung umiiral ang mga table o column.</p>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />
