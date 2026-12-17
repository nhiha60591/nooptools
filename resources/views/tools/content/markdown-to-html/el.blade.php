{{-- markdown-to-html page content (el). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Μετατροπή Markdown σε HTML</h2>
<p>Γράψτε σε Markdown και πάρτε καθαρό HTML για επικόλληση σε CMS, πρότυπο email ή ιστοσελίδα. Μια ζωντανή προεπισκόπηση δείχνει πώς θα φαίνεται το αποτέλεσμα καθώς πληκτρολογείτε.</p>

<h2>Τι μπορείτε να κάνετε με αυτόν τον μετατροπέα;</h2>
<ul>
    <li>Μετατροπή Markdown τύπου GitHub: επικεφαλίδες, λίστες, συνδέσμοι, εικόνες, πίνακες, λίστες εργασιών και μπλοκ κώδικα με περιφράξεις.</li>
    <li>Προβολή ζωντανής προεπισκόπησης του αποδοθέντος HTML κάτω από τον επεξεργαστή.</li>
    <li>Άνοιγμα αρχείου <code>.md</code> και λήψη του αποτελέσματος ως αρχείου <code>.html</code>.</li>
</ul>

<h2>Πώς να μετατρέψετε Markdown σε HTML</h2>
<ol>
    <li>Πληκτρολογήστε ή επικολλήστε Markdown στο παράθυρο Είσοδος, ή κάντε κλικ στο Άνοιγμα αρχείου.</li>
    <li>Ελέγξτε το αποτέλεσμα στην Προεπισκόπηση.</li>
    <li>Αντιγράψτε το HTML ή κατεβάστε το.</li>
</ol>

<h2>Σύντομος οδηγός Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Χρειάζεστε την αντίστροφη μετατροπή; Χρησιμοποιήστε τον <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">μετατροπέα HTML σε Markdown</a>.</p>

<h2>Παράδειγμα</h2>
<x-tool-example :tool="$tool" />
