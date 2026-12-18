{{-- profit-margin-calculator page content (el). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margin, markup και τιμή πώλησης σε ένα σημείο</h2>
<p>Εισαγάγετε πόσο σας κοστίζει ένα προϊόν και σε ποια τιμή το πουλάτε, για να δείτε το κέρδος, το περιθώριο κέρδους (margin) και το markup. Ή ξεκινήστε από ένα επιθυμητό margin ή markup για να βρείτε τη σωστή τιμή.</p>

<h2>Πώς να το χρησιμοποιήσετε</h2>
<ol>
    <li>Στις <strong>Ρυθμίσεις</strong>, επιλέξτε μια <strong>Λειτουργία</strong>.</li>
    <li>Εισαγάγετε το <strong>Κόστος</strong> του προϊόντος.</li>
    <li>Εισαγάγετε την <strong>Τιμή πώλησης</strong>, το <strong>Επιθυμητό margin</strong> ή το <strong>Επιθυμητό markup</strong>, ανάλογα με τη λειτουργία.</li>
    <li>Δείτε το αποτέλεσμα. Ενημερώνεται καθώς πληκτρολογείτε.</li>
</ol>

<h2>Οι τύποι</h2>
<table>
    <thead>
        <tr><th>Αποτέλεσμα</th><th>Τύπος</th></tr>
    </thead>
    <tbody>
        <tr><td>Κέρδος</td><td>τιμή − κόστος</td></tr>
        <tr><td>Margin</td><td>(τιμή − κόστος) ÷ τιμή</td></tr>
        <tr><td>Markup</td><td>(τιμή − κόστος) ÷ κόστος</td></tr>
        <tr><td>Τιμή από margin</td><td>κόστος ÷ (1 − margin)</td></tr>
        <tr><td>Τιμή από markup</td><td>κόστος × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>Παράδειγμα</h2>
<p>Ένα προϊόν κοστίζει 40,00 και πουλιέται προς 100,00. Το κέρδος είναι 60,00, δηλαδή margin 60% και markup 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Margin ή markup;</h2>
<p>Για την ίδια τιμή, το margin είναι πάντα χαμηλότερο από το markup. Ένα markup 50% αντιστοιχεί μόλις σε margin 33,33%, γι' αυτό βεβαιωθείτε ότι γνωρίζετε σε ποιο από τα δύο αναφέρεται ο στόχος τιμολόγησης.</p>
