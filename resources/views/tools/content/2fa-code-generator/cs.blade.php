{{-- 2fa-code-generator page content (cs). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Získejte 2FA kód z tajného klíče</h2>
<p>Dvoufázové ověření (2FA) vyžaduje 6místný kód, který se mění každých 30 sekund. Autentizační aplikace vytvářejí tento kód z tajného klíče a stejně to dělá i tento nástroj. Vložte klíč a zobrazí se aktuální kód s odpočtem do dalšího.</p>
<p>Vše probíhá ve vašem prohlížeči. Váš tajný klíč se nikdy neodesílá na naše servery ani neukládá.</p>

<h2>Jak to používat</h2>
<ol>
    <li>Zkopírujte tajný klíč 2FA z webu, který nastavujete, nebo ze své zálohy.</li>
    <li>Vložte ho vlevo. Můžete vložit také odkaz <code>otpauth://</code> nebo několik klíčů, každý na samostatný řádek.</li>
    <li>Zkopírujte kód dříve, než odpočet doběhne. Nový kód se zobrazí automaticky.</li>
    <li>Možnosti <strong>Počet číslic</strong>, <strong>Perioda (sekundy)</strong> nebo <strong>Algoritmus</strong> měňte jen tehdy, když web vyžaduje nestandardní nastavení.</li>
</ol>

<h2>Co můžete vložit</h2>
<table>
    <thead>
        <tr><th>Vstup</th><th>Příklad</th></tr>
    </thead>
    <tbody>
        <tr><td>Tajný klíč</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Tajný klíč s mezerami</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Odkaz otpauth:// z QR kódu</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Nastavení uvedená přímo v odkazu <code>otpauth://</code>, například počet číslic nebo perioda, mají přednost před volbami nástroje.</p>

<h2>Jak fungují 2FA kódy</h2>
<p>Kódy se řídí standardem TOTP (RFC 6238), který používají Google Authenticator, Microsoft Authenticator, Authy i většina webů.</p>
<ol>
    <li>Tajný klíč se dekóduje z Base32 na bajty, které sdílíte s webem.</li>
    <li>Aktuální čas se rozdělí na 30sekundové kroky, takže všichni získají stejné číslo kroku.</li>
    <li>Z HMAC-SHA1 čísla kroku, podepsaného tajným klíčem, se vytvoří 6místné číslo.</li>
    <li>Web provede stejný výpočet. Pokud se čísla shodují, jste přihlášeni.</li>
</ol>
<p>Protože stačí jen čas a tajný klíč, kódy fungují i offline. Hodiny ve vašem zařízení ale musí jít správně.</p>

<h2>Chraňte svůj tajný klíč</h2>
<ul>
    <li>Tajný klíč 2FA je stejně citlivý jako heslo. Kdo ho má, může vytvářet vaše kódy.</li>
    <li>Zálohy ukládejte do správce hesel nebo do šifrované poznámky, nikdy do běžného e-mailu ani chatu.</li>
    <li>Tajné klíče vkládejte jen do nástrojů, které běží ve vašem prohlížeči, jako je tento.</li>
</ul>
