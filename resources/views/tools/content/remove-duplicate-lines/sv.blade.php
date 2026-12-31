{{-- remove-duplicate-lines page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Rensa vilken lista som helst på några sekunder</h2>
<p>Klistra in e-postadresser, nyckelord, namn eller loggrader, så behålls varje rad bara en gång. Ordningen ändras inte.</p>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />

<h2>Vilka alternativ bör du använda?</h2>
<ul>
    <li><strong>Ignorera skiftläge</strong> behandlar Anna och ANNA som samma rad.</li>
    <li><strong>Trimma rader</strong> tar bort mellanslag i början och slutet, som ofta döljer dubbletter i kopierade listor.</li>
    <li><strong>Ta bort tomma rader</strong> raderar även tomma rader. Annars behålls de.</li>
</ul>
