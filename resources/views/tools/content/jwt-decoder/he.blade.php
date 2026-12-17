{{-- jwt-decoder page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>פענוח JSON Web Token</h2>
<p>JWT מורכב משלושה חלקים בקידוד Base64URL המופרדים בנקודות: כותרת, מטען עם התביעות, וחתימה. הדביקו טוקן כדי לקרוא את הכותרת והמטען כ-JSON מעוצב, ולבדוק מתי הוא פג תוקף.</p>

<h2>מה אפשר לעשות עם מפענח ה-JWT הזה?</h2>
<ul>
    <li>לקרוא את הכותרת (אלגוריתם וסוג הטוקן) ואת המטען כ-JSON מעוצב.</li>
    <li>לראות את זמני ההנפקה, תחילת התוקף ותפוגה כתאריכים קריאים, עם סטטוס ברור של פג תוקף או עדיין בתוקף.</li>
    <li>להדביק כותרת <code>Authorization</code> שלמה: הקידומת <code>Bearer</code> מוסרת אוטומטית.</li>
</ul>

<h2>איך מפענחים JWT</h2>
<ol>
    <li>הדביקו את הטוקן בחלונית הקלט, או לחצו על Sample.</li>
    <li>קראו את הכותרת, המטען וזמני התביעות בחלונית הפלט.</li>
</ol>

<h2>תביעות נפוצות ב-JWT</h2>
<table>
    <thead><tr><th>תביעה</th><th>משמעות</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>נושא (Subject): למי שייך הטוקן, בדרך כלל מזהה משתמש</td></tr>
        <tr><td><code>iss</code></td><td>מנפיק (Issuer): מי יצר את הטוקן</td></tr>
        <tr><td><code>aud</code></td><td>קהל יעד (Audience): למי הטוקן מיועד</td></tr>
        <tr><td><code>iat</code></td><td>זמן הנפקה (Issued at): מתי נוצר הטוקן</td></tr>
        <tr><td><code>nbf</code></td><td>לא תקף לפני (Not before): הטוקן אינו תקף לפני זמן זה</td></tr>
        <tr><td><code>exp</code></td><td>פג תוקף (Expires at): הטוקן אינו תקף אחרי זמן זה</td></tr>
    </tbody>
</table>
