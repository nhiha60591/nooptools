{{-- json-to-jsonl page content (el). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Μετατροπή μεταξύ JSON και JSON Lines</h2>
<p>Πολλά εργαλεία, από το BigQuery και το Elasticsearch έως το fine-tuning του OpenAI, θέλουν μία εγγραφή JSON ανά γραμμή. Μετάτρεψε έναν πίνακα JSON σε JSONL ή μετάτρεψε ένα JSONL πίσω σε ευανάγνωστο πίνακα JSON.</p>

<h2>Τι μπορείς να κάνεις;</h2>
<ul>
    <li>Μετάτρεψε έναν πίνακα JSON σε JSONL, με ένα συμπαγές αντικείμενο ανά γραμμή.</li>
    <li>Μετάτρεψε το JSONL πίσω σε πίνακα JSON με μορφοποίηση εσοχών.</li>
    <li>Βρες τη ακριβή γραμμή με μη έγκυρο JSON σε ένα αρχείο JSONL.</li>
    <li>Κατέβασε το αποτέλεσμα ως <code>.jsonl</code> ή <code>.json</code>.</li>
</ul>

<h2>Πώς χρησιμοποιείται</h2>
<ol>
    <li>Επικόλλησε έναν πίνακα JSON ή JSONL στο παράθυρο Είσοδος.</li>
    <li>Επίλεξε την κατεύθυνση ή πάτησε Αντιμετάθεση.</li>
    <li>Αντέγραψε ή κατέβασε το αποτέλεσμα.</li>
</ol>

<h2>Παράδειγμα</h2>
<x-tool-example :tool="$tool" />
