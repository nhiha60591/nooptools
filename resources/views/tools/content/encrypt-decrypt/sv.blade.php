{{-- encrypt-decrypt page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kryptera och dekryptera text med ett lösenord</h2>
<p>Behöver du skicka en anteckning, en nyckel eller ett privat meddelande över en otrygg kanal? Kryptera den här med ett lösenord, skicka resultatet och dela lösenordet på ett annat sätt. Mottagaren dekrypterar texten på den här sidan.</p>

<h2>Hur fungerar det?</h2>
<ul>
    <li>Texten krypteras med AES-256-GCM, en modern standard som också upptäcker manipulation.</li>
    <li>Nyckeln skapas från ditt lösenord med PBKDF2-SHA-256 och 250 000 varv.</li>
    <li>Ett slumpmässigt salt och en IV läggs till varje gång, så samma text ger ett olika resultat.</li>
    <li>Allt körs i din webbläsare: varken texten eller lösenordet skickas någonstans.</li>
</ul>

<h2>Så krypterar du text</h2>
<ol>
    <li>Välj Kryptera och skriv ett starkt lösenord.</li>
    <li>Klistra in din text i fönstret Indata.</li>
    <li>Kopiera den krypterade texten. För att läsa den väljer du Dekryptera, anger samma lösenord och klistrar in texten.</li>
</ol>
