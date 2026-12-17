{{-- encrypt-decrypt page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Šifrování a dešifrování textu heslem</h2>
<p>Potřebujete poslat poznámku, klíč nebo důvěrnou zprávu přes nezabezpečený kanál? Zašifrujte ji zde heslem, odešlete výsledek a heslo sdílejte jiným způsobem. Druhá osoba text dešifruje na této stránce.</p>

<h2>Jak to funguje?</h2>
<ul>
    <li>Text se šifruje pomocí AES-256-GCM, moderního standardu, který zároveň odhalí neoprávněné změny.</li>
    <li>Klíč se vytváří z vašeho hesla pomocí PBKDF2-SHA-256 a 250 000 iterací.</li>
    <li>Při každém šifrování se přidává náhodná sůl (salt) a IV, takže stejný text dá pokaždé jiný výsledek.</li>
    <li>Vše běží ve vašem prohlížeči: ani text, ani heslo nikam neodesílá.</li>
</ul>

<h2>Jak text zašifrovat</h2>
<ol>
    <li>Vyberte možnost Šifrovat a zadejte silné heslo.</li>
    <li>Vložte text do panelu Vstup.</li>
    <li>Zkopírujte zašifrovaný text. Pokud ho chcete přečíst, vyberte možnost Dešifrovat, zadejte stejné heslo a text vložte.</li>
</ol>
