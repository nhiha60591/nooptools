{{-- css-validator page content (el). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ελέγξτε το CSS σας για σφάλματα</h2>
<p>Ένα τυπογραφικό λάθος στο όνομα μιας ιδιότητας ή μια λανθασμένη τιμή κάνει τον browser να παραλείψει σιωπηλά εκείνη τη γραμμή. Αυτός ο validator εμφανίζει κάθε πρόβλημα με τον αριθμό γραμμής του, ώστε να το διορθώσετε πριν φτάσει στην παραγωγή.</p>

<h2>Τι ελέγχει ο CSS validator;</h2>
<ul>
    <li>Άγνωστες ιδιότητες, όπως <code>colr</code> αντί για <code>color</code>.</li>
    <li>Μη έγκυρες τιμές, όπως <code>width: 10 px</code> ή πάρα πολλές τιμές για το <code>margin</code>.</li>
    <li>Μη έγκυροι selectors και κανόνες χωρίς selector.</li>
    <li>Λείπουσες ή περισσεύουσες αγκύλες και άγνωστοι at-rules.</li>
    <li>Σύγχρονο CSS: custom properties, nesting, <code>@layer</code>, <code>@container</code> και άλλα.</li>
</ul>

<h2>Πώς να ελέγξετε CSS</h2>
<ol>
    <li>Επικολλήστε το φύλλο στυλ σας στο πεδίο Input ή ανοίξτε ένα αρχείο <code>.css</code>.</li>
    <li>Διαβάστε την αναφορά: κάθε πρόβλημα εμφανίζει τον αριθμό γραμμής του.</li>
    <li>Διορθώστε τις γραμμές στον επεξεργαστή σας και επικολλήστε ξανά για επιβεβαίωση.</li>
</ol>

<h2>Παράδειγμα</h2>
<x-tool-example :tool="$tool" />
