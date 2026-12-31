{{-- code-minifier page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>קבצים קטנים יותר, דפים מהירים יותר</h2>
<p>הערות והזחות עוזרות לאנשים לקרוא קוד, אבל הדפדפן לא זקוק להן. הסרתן מקטינה את הקבצים, ולכן יש פחות מה להוריד.</p>

<h2>איך מכווצים קוד</h2>
<ol>
    <li>בחרו HTML, CSS או JavaScript.</li>
    <li>הדביקו את הקוד או פתחו קובץ.</li>
    <li>העתיקו או הורידו את התוצאה. הגדלים מוצגים מתחת לכל חלונית.</li>
</ol>

<h2>דוגמה</h2>
<x-tool-example :tool="$tool" />

<h2>מה נשמר</h2>
<ul>
    <li>טקסט בתוך <code>&lt;pre&gt;</code> ו-<code>&lt;textarea&gt;</code>, שבהם הרווחים גלויים</li>
    <li>הערות רישיון שמתחילות ב-<code>/*!</code></li>
    <li>סגנונות וסקריפטים בתוך דף HTML, שגם הם מכווצים</li>
</ul>
