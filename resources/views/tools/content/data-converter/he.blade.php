{{-- data-converter page content (he). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>המירו בין JSON, YAML, XML ו-CSV</h2>
<p>העבירו נתונים בין פורמטים בלי לכתוב סקריפט. הפכו תשובת API בפורמט JSON לקובץ YAML להגדרות, ייצוא CSV לנתוני JSON לאפליקציה שלכם, או הזנת XML ל-JSON שאפשר לעבוד איתו.</p>

<h2>מה אפשר לעשות עם הממיר הזה?</h2>
<ul>
    <li>להמיר בכל כיוון בין JSON, YAML, XML ו-CSV.</li>
    <li>ללחוץ על החלפה כדי להפוך את הפלט לקלט ולהפוך את הכיוון.</li>
    <li>לקבל מספרים וערכים של אמת/שקר מ-CSV ומ-XML כמספרים וערכי בוליאניים אמיתיים ב-JSON וב-YAML.</li>
    <li>לראות שגיאה ברורה עם מספר השורה כשקובץ CSV פגום.</li>
    <li>להוריד את התוצאה עם הסיומת המתאימה.</li>
</ul>

<h2>איך ממירים נתונים</h2>
<ol>
    <li>הדביקו את הנתונים בחלונית הקלט, או לחצו על פתיחת קובץ.</li>
    <li>בחרו את הפורמטים מ- ול-.</li>
    <li>העתיקו את התוצאה או הורידו אותה.</li>
</ol>

<h2>באיזה פורמט כדאי להשתמש?</h2>
<table>
    <thead><tr><th>פורמט</th><th>המתאים ביותר ל</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>APIs ואפליקציות web</td></tr>
        <tr><td>YAML</td><td>קבצי הגדרות שאנשים עורכים, כמו Docker Compose, Kubernetes ו-pipelines של CI</td></tr>
        <tr><td>XML</td><td>APIs ישנים, feeds ומסמכים עם מאפיינים</td></tr>
        <tr><td>CSV</td><td>טבלאות לגיליונות אלקטרוניים כמו Excel ו-Google Sheets</td></tr>
    </tbody>
</table>

<h2>דוגמה</h2>
<x-tool-example :tool="$tool" />
