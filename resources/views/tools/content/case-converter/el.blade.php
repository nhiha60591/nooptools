{{-- case-converter page content (el). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Μετατροπή κειμένου σε διάφορες μορφές ονοματοδοσίας</h2>
<p>Μετονομάστε μεταβλητές, στήλες και κλειδιά σε δευτερόλεπτα. Επικολλήστε ένα όνομα ανά γραμμή και μετατρέψτε τα όλα σε camelCase, snake_case, kebab-case ή άλλη μορφή. Ο μετατροπέας χωρίζει σωστά τις λέξεις ακόμη και σε μικτή είσοδο, όπως <code>getUserByID</code> ή <code>HTTP response</code>.</p>

<h2>Τι μπορείτε να κάνετε με αυτόν τον μετατροπέα πεζών/κεφαλαίων;</h2>
<ul>
    <li>Μετατροπή σε camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, πεζά ή ΚΕΦΑΛΑΙΑ.</li>
    <li>Μετατροπή ολόκληρης λίστας ταυτόχρονα: κάθε γραμμή μετατρέπεται ξεχωριστά.</li>
    <li>Χρήση οποιασδήποτε γλώσσας, συμπεριλαμβανομένων των γραμμάτων με τόνους.</li>
</ul>

<h2>Πώς να μετατρέψετε τη μορφή κειμένου</h2>
<ol>
    <li>Επικολλήστε το κείμενο στο πεδίο Είσοδος, ένα όνομα ανά γραμμή.</li>
    <li>Επιλέξτε τη μορφή.</li>
    <li>Αντιγράψτε το αποτέλεσμα.</li>
</ol>

<h2>Μορφές ονοματοδοσίας με μια ματιά</h2>
<table>
    <thead><tr><th>Μορφή</th><th>Παράδειγμα</th><th>Συνήθης χρήση</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Μεταβλητές σε JavaScript και Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Ονόματα κλάσεων και components</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby και στήλες βάσεων δεδομένων</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, κλάσεις CSS και ονόματα αρχείων</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Σταθερές και μεταβλητές περιβάλλοντος</td></tr>
    </tbody>
</table>

<h2>Παράδειγμα</h2>
<x-tool-example :tool="$tool" />
