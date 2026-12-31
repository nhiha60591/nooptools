{{-- html-entities page content (el). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Εμφανίστε με ασφάλεια κώδικα και σύμβολα σε HTML</h2>
<p>Χρησιμοποιήστε αυτό το εργαλείο για να βάλετε ένα δείγμα κώδικα σε μια ανάρτηση ιστολογίου ή για να καθαρίσετε κείμενο γεμάτο κωδικούς όπως <code>&amp;amp;</code> και <code>&amp;#39;</code>.</p>

<h2>Παράδειγμα</h2>
<x-tool-example :tool="$tool" />

<h2>Συνηθισμένες οντότητες</h2>
<table>
    <thead>
        <tr><th>Χαρακτήρας</th><th>Οντότητα</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Σύμβολο κενού χωρίς αλλαγή γραμμής</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Χρειάζεται να κωδικοποιήσετε τους τόνους;</h2>
<p>Όχι σε μια κανονική σελίδα. Αν αποθηκεύεται σε UTF-8, γράμματα όπως το é εμφανίζονται σωστά ως έχουν. Κωδικοποιήστε τα μόνο για παλιά συστήματα ή για email που τα χαλάνε.</p>
