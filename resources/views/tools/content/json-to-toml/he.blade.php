{{-- json-to-toml page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>המרת JSON ל-TOML</h2>
<p>צריכים קובץ הגדרות ב-TOML אבל הנתונים שלכם ב-JSON? הדביקו אותם כאן. אובייקטים מקוננים הופכים לטבלאות TOML, ורשימות של אובייקטים הופכות למערכים של טבלאות.</p>

<h2>מה אפשר לעשות עם הכלי?</h2>
<ul>
    <li>להפוך אובייקטים מקוננים ל-<code>[tables]</code>.</li>
    <li>להפוך רשימות של אובייקטים ל-<code>[[arrays of tables]]</code>.</li>
    <li>לדלג על ערכי null, שאינם נתמכים ב-TOML.</li>
    <li>להוריד את התוצאה כקובץ <code>.toml</code>.</li>
</ul>

<h2>איך משתמשים בכלי?</h2>
<ol>
    <li>הדביקו אובייקט JSON בחלונית הקלט.</li>
    <li>בדקו את פלט ה-TOML.</li>
    <li>העתיקו אותו או הורידו אותו.</li>
</ol>

<h2>דוגמה</h2>
<x-tool-example :tool="$tool" />
