{{-- html-entities page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>הצגה בטוחה של קוד וסמלים ב-HTML</h2>
<p>השתמשו בכלי הזה כדי להוסיף דוגמת קוד לפוסט בבלוג, או כדי לנקות טקסט מלא בקודים כמו <code>&amp;amp;</code> ו-<code>&amp;#39;</code>.</p>

<h2>דוגמה</h2>
<x-tool-example :tool="$tool" />

<h2>HTML entities נפוצים</h2>
<table>
    <thead>
        <tr><th>תו</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>רווח לא שובר</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>האם צריך לקודד אותיות עם סימנים דיאקריטיים?</h2>
<p>לא בדף רגיל. אם הקובץ נשמר בקידוד UTF-8, אותיות כמו é מוצגות נכון כמו שהן. קודדו אותן רק עבור מערכות ישנות או הודעות אימייל ששוברות אותן.</p>
