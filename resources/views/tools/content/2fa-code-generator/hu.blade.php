{{-- 2fa-code-generator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>2FA kód előállítása a titkos kulcsból</h2>
<p>A kétfaktoros hitelesítés (2FA) egy 6 számjegyű kódot kér, amely 30 másodpercenként változik. A hitelesítő alkalmazások ezt a kódot egy titkos kulcsból állítják elő, és ez az eszköz is így működik. Illessze be a kulcsot, és megjelenik az aktuális kód, a következő kódig hátralévő idővel együtt.</p>
<p>Minden a böngészőjében fut. A titkos kulcsot nem küldjük el a szervereinknek, és nem is mentjük el.</p>

<h2>Használat</h2>
<ol>
    <li>Másolja ki a 2FA titkos kulcsot arról az oldalról, amelyen a kétfaktoros hitelesítést beállítja, vagy a biztonsági mentésből.</li>
    <li>Illessze be a bal oldalon. Beilleszthet <code>otpauth://</code> hivatkozást is, vagy több kulcsot, soronként egyet.</li>
    <li>Másolja ki a kódot, mielőtt lejár a visszaszámlálás. Az új kód automatikusan megjelenik.</li>
    <li>A <strong>Számjegyek</strong>, az <strong>Időszak (másodperc)</strong> vagy az <strong>Algoritmus</strong> beállítást csak akkor módosítsa, ha az oldal nem szokványos beállításokat kér.</li>
</ol>

<h2>Mit illeszthet be</h2>
<table>
    <thead>
        <tr><th>Bemenet</th><th>Példa</th></tr>
    </thead>
    <tbody>
        <tr><td>Titkos kulcs</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Szóközökkel tagolt titkos kulcs</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>QR-kódból származó otpauth:// hivatkozás</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Az <code>otpauth://</code> hivatkozásban megadott beállítások, például a számjegyek száma vagy az időszak, elsőbbséget élveznek a beállítási lehetőségekkel szemben.</p>

<h2>Hogyan működnek a 2FA kódok</h2>
<p>A kódok a TOTP szabványt (RFC 6238) követik, amelyet a Google Authenticator, a Microsoft Authenticator, az Authy és a legtöbb weboldal használ.</p>
<ol>
    <li>A titkos kulcsot Base32-ből bájtokká alakítjuk, amelyeken Ön és a weboldal osztozik.</li>
    <li>Az aktuális időt 30 másodperces lépésekre osztjuk, így mindenki ugyanazt a lépésszámot kapja.</li>
    <li>A lépésszám HMAC-SHA1 értékét a titkos kulccsal számoljuk ki, majd 6 számjegyű számmá rövidítjük.</li>
    <li>A weboldal ugyanezt a számítást végzi el. Ha a két szám egyezik, belép a fiókjába.</li>
</ol>
<p>Mivel csak az időre és a titkos kulcsra van szükség, a kódok internetkapcsolat nélkül is működnek. Az eszköz óráját azonban pontosan kell beállítani.</p>

<h2>Őrizze biztonságban a titkos kulcsot</h2>
<ul>
    <li>A 2FA titkos kulcs ugyanolyan érzékeny adat, mint egy jelszó. Aki megszerzi, elő tudja állítani a kódjait.</li>
    <li>A biztonsági másolatokat jelszókezelőben vagy titkosított jegyzetben tárolja, soha ne sima e-mailben vagy csevegésben.</li>
    <li>Titkos kulcsot csak olyan eszközbe illesszen be, amely a böngészőjében fut, mint ez is.</li>
</ul>
