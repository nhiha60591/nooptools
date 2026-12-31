{{-- vat-calculator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Lägg till moms eller ta bort den</h2>
<p>Skapa en faktura utifrån ett pris utan moms, eller ta reda på hur mycket skatt som ingår i ett kvitto. Samma uträkningar fungerar för GST och andra sales taxes som är en procentsats av priset.</p>

<h2>Formlerna</h2>
<table>
    <thead>
        <tr><th>Du vet</th><th>Du vill ha</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Pris utan moms</td><td>Pris med moms</td><td>Netto × (1 + momssats ÷ 100)</td></tr>
        <tr><td>Pris med moms</td><td>Pris utan moms</td><td>Totalt ÷ (1 + momssats ÷ 100)</td></tr>
        <tr><td>Pris med moms</td><td>Moms</td><td>Totalt − nettopris</td></tr>
    </tbody>
</table>

<h2>Om avrundning</h2>
<p>Momsen avrundas till två decimaler. På en faktura med många rader kan det bli en skillnad på någon enstaka öre i totalsumman om man avrundar varje rad jämfört med att avrunda en gång i slutet. Följ den regel som gäller i ditt land.</p>
