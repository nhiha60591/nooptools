{{-- contact page content (hu). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Minden üzenetet elolvasunk. A leggyorsabban e-mailben érsz el minket:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Mit érdemes megadni</h2>
<ul>
    <li><strong>Hibajelentés:</strong> az eszköz címe, mit írtál be, mire számítottál, és mi történt helyette. Kérjük, ne küldj érzékeny adatot.</li>
    <li><strong>Fordítási javítás:</strong> az oldal, a nyelv és a javasolt megfogalmazás.</li>
    <li><strong>Eszközötlet:</strong> mit szeretnél elérni, és most hogyan csinálod.</li>
    <li><strong>Adatvédelmi kérés:</strong> a fiókod e-mail-címe, ha van fiókod, és hogy mit tegyünk. A jogaidról az <a href="{{ route('site.privacy') }}">Adatvédelmi irányelvekben</a> olvashatsz.</li>
</ul>

<p>Általában néhány munkanapon belül válaszolunk. Angolul tudunk válaszolni, más nyelveken fordítóeszközök segítségével is válaszolhatunk.</p>
