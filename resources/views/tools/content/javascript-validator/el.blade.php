{{-- javascript-validator page content (el). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Έλεγχος σύνταξης JavaScript</h2>
<p>Μια λείπουσα αγκύλη ή ένα κόμμα μπορεί να χαλάσει ολόκληρη τη σελίδα. Επικολλήστε ένα script, ένα απόσπασμα από ticket ή ένα αρχείο ρυθμίσεων γραμμένο σε JavaScript, και δείτε ακριβώς το σημείο όπου η σύνταξη στραβώνει.</p>

<h2>Τι μπορείτε να κάνετε με αυτό;</h2>
<ul>
    <li>Ελέγξτε σύγχρονη JavaScript, συμπεριλαμβανομένων των κλάσεων, των async/await, του optional chaining και των modules.</li>
    <li>Αυτόματη ανίχνευση modules (import/export) ή επιλογή Module ή Script μόνοι σας.</li>
    <li>Δείτε τη γραμμή, τη στήλη και έναν δείκτη προς το σφάλμα.</li>
    <li>Ασφάλεια: ο κώδικας αναλύεται, δεν εκτελείται ποτέ.</li>
</ul>

<h2>Πώς να το χρησιμοποιήσετε</h2>
<ol>
    <li>Επικολλήστε JavaScript στο πεδίο Input, ή ανοίξτε ένα αρχείο <code>.js</code>.</li>
    <li>Αφήστε τον Τύπο πηγής στο Auto, ή επιλέξτε Module ή Script.</li>
    <li>Διορθώστε τη γραμμή που αναφέρεται και ελέγξτε ξανά.</li>
</ol>

<h2>Παράδειγμα</h2>
<x-tool-example :tool="$tool" />
