{{-- case-converter page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>המרת טקסט בין סוגי כתיבה של שמות</h2>
<p>שנו שמות של משתנים, עמודות ומפתחות בשניות. הדביקו שם אחד בכל שורה והמירו את כולם ל-camelCase, snake_case, kebab-case או סוג כתיבה אחר. הממיר מפריד בין המילים נכון גם בקלט מעורב, כמו <code>getUserByID</code> או <code>HTTP response</code>.</p>

<h2>מה אפשר לעשות עם ממיר האותיות?</h2>
<ul>
    <li>להמיר ל-camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, אותיות קטנות או אותיות גדולות.</li>
    <li>להמיר רשימה שלמה בבת אחת: כל שורה מומרת בנפרד.</li>
    <li>להשתמש בכל שפה, כולל אותיות עם סימנים דיאקריטיים.</li>
</ul>

<h2>איך ממירים סוג כתיבה</h2>
<ol>
    <li>הדביקו את הטקסט בחלונית הקלט, שם אחד בכל שורה.</li>
    <li>בחרו את סוג הכתיבה.</li>
    <li>העתיקו את התוצאה.</li>
</ol>

<h2>סקירה מהירה של סוגי כתיבה</h2>
<table>
    <thead><tr><th>סוג כתיבה</th><th>דוגמה</th><th>נפוץ ב</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>משתנים ב-JavaScript וב-Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>שמות של מחלקות ורכיבים</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby ועמודות במסדי נתונים</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>כתובות URL, מחלקות CSS ושמות קבצים</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>קבועים ומשתני סביבה</td></tr>
    </tbody>
</table>

<h2>דוגמה</h2>
<x-tool-example :tool="$tool" />
