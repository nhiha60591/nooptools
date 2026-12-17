{{-- html-to-jsx page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>המרת HTML ל-JSX עבור React</h2>
<p>העתקת קוד מ-HTML של תבנית, מכלי עיצוב או מדף ישן אל רכיב React פירושה תיקון של עשרות מאפיינים ביד. הדביקו את ה-HTML כאן וקבלו JSX שאפשר להכניס ישירות לרכיב.</p>

<h2>מה אפשר לעשות בעזרתו?</h2>
<ul>
    <li>לשנות שמות מאפיינים: <code>class</code> ל-<code>className</code>, <code>for</code> ל-<code>htmlFor</code>, <code>tabindex</code> ל-<code>tabIndex</code> ועוד.</li>
    <li>להפוך סגנונות inline לאובייקטי style.</li>
    <li>לסגור בעצמן תגיות ריקות כמו <code>&lt;img /&gt;</code> ו-<code>&lt;input /&gt;</code>.</li>
    <li>לעטוף כמה אלמנטים שורשיים ב-fragment, או ברכיב שלם.</li>
</ul>

<h2>איך משתמשים בכלי</h2>
<ol>
    <li>הדביקו HTML בחלונית הקלט.</li>
    <li>הפעילו את האפשרות עטיפה ברכיב אם אתם רוצים רכיב מוכן.</li>
    <li>העתיקו את ה-JSX אל הפרויקט שלכם.</li>
</ol>

<h2>דוגמה</h2>
<x-tool-example :tool="$tool" />
