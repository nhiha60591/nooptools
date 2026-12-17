{{-- toml-to-json page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>המרת TOML ל-JSON</h2>
<p>קראו הגדרות TOML מקוד שמבין רק JSON, או בדקו קובץ Cargo.toml או pyproject.toml כנתונים פשוטים. הדביקו את ה-TOML וקבלו JSON מעוצב.</p>

<h2>מה אפשר לעשות איתו?</h2>
<ul>
    <li>המרת טבלאות, טבלאות מקוננות ומערכים של טבלאות.</li>
    <li>המרת תאריכים ושעות של TOML למחרוזות ISO 8601.</li>
    <li>הצגת שגיאות עם מספר השורה והעמודה.</li>
    <li>בחירת 2 רווחים, 4 רווחים או טאבים עבור ה-JSON.</li>
</ul>

<h2>איך משתמשים בכלי</h2>
<ol>
    <li>הדביקו TOML בחלון הקלט, או פתחו קובץ <code>.toml</code>.</li>
    <li>בחרו את הזחה.</li>
    <li>העתיקו את ה-JSON או הורידו אותו.</li>
</ol>

<h2>דוגמה</h2>
<x-tool-example :tool="$tool" />
