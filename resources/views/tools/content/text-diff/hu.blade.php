{{-- text-diff page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Nézd meg, mi változott két szöveg között</h2>
<p>Hasonlítsd össze egy szerződés, egy cikk, egy lista vagy egy kódrészlet két verzióját. A hozzáadott és az eltávolított sorok színesek, a módosított szavak pedig külön kiemelve jelennek meg.</p>

<h2>Hogyan hasonlíts össze két szöveget</h2>
<ol>
    <li>Illeszd be az első verziót az <strong>Eredeti szöveg</strong> mezőbe.</li>
    <li>Illeszd be a második verziót a <strong>Módosított szöveg</strong> mezőbe.</li>
    <li>Kapcsold be a <strong>Kis- és nagybetűk figyelmen kívül hagyása</strong> vagy a <strong>Szóközök figyelmen kívül hagyása</strong> opciót, hogy elrejtsd a apró eltéréseket.</li>
    <li>Olvasd el az eredményt, vagy töltsd le .diff fájlként.</li>
</ol>

<h2>Hogyan értelmezd az eredményt</h2>
<table>
    <thead>
        <tr><th>Jelölés</th><th>Jelentés</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>A sor csak az eredeti szövegben szerepel</td></tr>
        <tr><td><code>+</code></td><td>A sor csak a módosított szövegben szerepel</td></tr>
        <tr><td>Nincs jelölés</td><td>A sor mindkettőben szerepel</td></tr>
    </tbody>
</table>
<p>A módosított sor kétszer jelenik meg: egyszer eltávolítottként, egyszer hozzáadottként. A bal oldali számok a sor sorszámai az egyes szövegekben.</p>
