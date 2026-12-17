{{-- json-to-jsonl page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>המרה בין JSON ל-JSON Lines</h2>
<p>כלים רבים, מ-BigQuery ו-Elasticsearch ועד כוונון עדין של OpenAI, דורשים רשומת JSON אחת בכל שורה. המירו מערך JSON ל-JSONL, או המירו JSONL חזרה למערך JSON קריא.</p>

<h2>מה אפשר לעשות בעזרתו?</h2>
<ul>
    <li>להמיר מערך JSON ל-JSONL, אובייקט מכווץ אחד בכל שורה.</li>
    <li>להמיר JSONL חזרה למערך JSON מעוצב.</li>
    <li>למצוא את השורה המדויקת עם JSON לא תקין בקובץ JSONL.</li>
    <li>להוריד את התוצאה כ-<code>.jsonl</code> או כ-<code>.json</code>.</li>
</ul>

<h2>איך משתמשים בו</h2>
<ol>
    <li>הדביקו מערך JSON או JSONL בחלונית הקלט.</li>
    <li>בחרו את הכיוון, או לחצו על החלף.</li>
    <li>העתיקו או הורידו את התוצאה.</li>
</ol>

<h2>דוגמה</h2>
<x-tool-example :tool="$tool" />
