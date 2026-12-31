{{-- regex-tester page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>בדקו תבנית לפני השימוש בה</h2>
<p>הקלידו ביטוי רגולרי וטקסט כדי לראות מיד מה הוא מתאים. כל התאמה מודגשת ומופיעה ברשימה עם המיקום והקבוצות שלה.</p>

<h2>איך משתמשים</h2>
<ol>
    <li>הקלידו את התבנית בלי לוכסנים והפעילו את הדגלים הנדרשים.</li>
    <li>הדביקו את הטקסט לחיפוש.</li>
    <li>אפשר למלא גם את <strong>החלפה ב־</strong> כדי לראות תצוגה מקדימה של הטקסט אחרי ההחלפה.</li>
</ol>

<h2>עזר מהיר</h2>
<table>
    <thead>
        <tr><th>תבנית</th><th>מתאימה ל־</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>ספרה</td></tr>
        <tr><td><code>\w</code></td><td>אות מ־a עד z, ספרה או קו תחתון</td></tr>
        <tr><td><code>\s</code></td><td>רווח, tab או ירידת שורה</td></tr>
        <tr><td><code>.</code></td><td>כל תו חוץ מירידת שורה</td></tr>
        <tr><td><code>a*</code></td><td>אפס פעמים או יותר</td></tr>
        <tr><td><code>a+</code></td><td>פעם אחת או יותר</td></tr>
        <tr><td><code>a?</code></td><td>אפס פעמים או פעם אחת</td></tr>
        <tr><td><code>[abc]</code></td><td>אחד מהתווים האלה</td></tr>
        <tr><td><code>(abc)</code></td><td>קבוצה שאפשר להשתמש בה שוב בתור <code>$1</code></td></tr>
        <tr><td><code>^</code> ו־<code>$</code></td><td>תחילת הטקסט וסופו, או של כל שורה עם הדגל m</td></tr>
    </tbody>
</table>
