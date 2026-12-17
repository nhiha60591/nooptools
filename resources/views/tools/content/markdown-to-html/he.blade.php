{{-- markdown-to-html page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>המרת Markdown ל-HTML</h2>
<p>כתבו ב-Markdown וקבלו HTML נקי להדבקה במערכת ניהול תוכן, בתבנית דוא"ל או בעמוד אינטרנט. תצוגה מקדימה חיה מראה איך התוצאה תיראה תוך כדי הקלדה.</p>

<h2>מה אפשר לעשות עם הממיר הזה?</h2>
<ul>
    <li>להמיר Markdown בסגנון GitHub: כותרות, רשימות, קישורים, תמונות, טבלאות, רשימות משימות ובלוקים של קוד מגודרים.</li>
    <li>לראות תצוגה מקדימה חיה של ה-HTML המעובד מתחת לעורך.</li>
    <li>לפתוח קובץ <code>.md</code> ולהוריד את התוצאה כקובץ <code>.html</code>.</li>
</ul>

<h2>איך ממירים Markdown ל-HTML</h2>
<ol>
    <li>הקלידו או הדביקו Markdown בחלונית הקלט, או לחצו על פתיחת קובץ.</li>
    <li>בדקו את התוצאה בתצוגה המקדימה.</li>
    <li>העתיקו את ה-HTML או הורידו אותו.</li>
</ol>

<h2>דף עזר מהיר ל-Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>רוצים את הכיוון ההפוך? השתמשו בממיר <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML ל-Markdown</a>.</p>

<h2>דוגמה</h2>
<x-tool-example :tool="$tool" />
