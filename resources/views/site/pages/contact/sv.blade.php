{{-- contact page content (sv). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Vi läser varje meddelande. Snabbast når du oss via e-post:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Vad du kan ta med</h2>
<ul>
    <li><strong>Buggrapporter:</strong> verktygets adress, vad du angav, vad du förväntade dig och vad som hände i stället. Ta inte med känsliga uppgifter.</li>
    <li><strong>Översättningsrättelser:</strong> sidan, språket och formuleringen du föreslår.</li>
    <li><strong>Idéer på verktyg:</strong> vad du vill göra och hur du gör det i dag.</li>
    <li><strong>Integritetsförfrågningar:</strong> e-postadressen till ditt konto, om du har ett, och vad du vill att vi gör. Se <a href="{{ route('site.privacy') }}">Integritetspolicyn</a> för dina rättigheter.</li>
</ul>

<p>Vi svarar oftast inom några arbetsdagar. Vi kan svara på engelska och kan använda översättningsverktyg för att svara på andra språk.</p>
