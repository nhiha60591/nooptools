{{-- html-to-jsx page content (el). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Μετατροπή HTML σε JSX για React</h2>
<p>Όταν αντιγράφετε markup από ένα πρότυπο, ένα εργαλείο σχεδίασης ή μια παλιά σελίδα σε ένα στοιχείο React, πρέπει να διορθώσετε με το χέρι δεκάδες χαρακτηριστικά. Επικολλήστε το HTML εδώ και πάρτε JSX που μπορείτε να βάλετε κατευθείαν σε ένα στοιχείο.</p>

<h2>Τι μπορείτε να κάνετε;</h2>
<ul>
    <li>Μετονομάστε χαρακτηριστικά: <code>class</code> σε <code>className</code>, <code>for</code> σε <code>htmlFor</code>, <code>tabindex</code> σε <code>tabIndex</code> και άλλα.</li>
    <li>Μετατρέψτε τα inline styles σε αντικείμενα style.</li>
    <li>Κλείνετε αυτόματα ετικέτες χωρίς περιεχόμενο όπως το <code>&lt;img /&gt;</code> και το <code>&lt;input /&gt;</code>.</li>
    <li>Τυλίξτε πολλά στοιχεία ρίζας σε fragment ή σε ολόκληρο στοιχείο.</li>
</ul>

<h2>Πώς να το χρησιμοποιήσετε</h2>
<ol>
    <li>Επικολλήστε το HTML στο παράθυρο Είσοδος.</li>
    <li>Ενεργοποιήστε την επιλογή Τύλιγμα σε στοιχείο αν θέλετε έτοιμο στοιχείο.</li>
    <li>Αντιγράψτε το JSX στο έργο σας.</li>
</ol>

<h2>Παράδειγμα</h2>
<x-tool-example :tool="$tool" />
