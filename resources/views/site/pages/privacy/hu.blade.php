{{-- privacy page content (hu). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Ez az irányelv elmagyarázza, milyen adatokat gyűjt a(z) {{ config('app.name') }} („mi”), amikor a(z) {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} oldalt („az oldal”) használod, miért gyűjtjük őket, és milyen lehetőségeid vannak.</p>

<h2>Röviden</h2>
<ul>
    <li>Az eszközök a böngésződben futnak. <strong>Amit egy eszközbe beírsz, beillesztesz vagy megnyitsz, az a saját eszközödön kerül feldolgozásra, és soha nem jut el a szervereinkre.</strong></li>
    <li>Ahol a jogszabály előírja, a hozzájárulásoddal a Google Analyticset használjuk a látogatások számlálására és annak megértésére, mely eszközöket használják.</li>
    <li>Ha fiókot hozol létre, tároljuk a működtetéséhez szükséges adatokat.</li>
    <li>Nem adjuk el a személyes adataidat.</li>
</ul>

<h2>Az eszközökbe beírt adatok</h2>
<p>Az eszközökbe beírt szöveget, fájlokat, képeket és beállításokat a böngésződben futó kód dolgozza fel. Nem töltjük fel, nem tároljuk és nem naplózzuk őket. Egyes eszközök a legutóbbi bevitelt vagy a beállításaidat a böngésző helyi tárolójában őrzik, hogy visszatéréskor is meglegyenek; ezeket bármikor törölheted a böngésző beállításaiban.</p>

<h2>Automatikusan gyűjtött adatok</h2>
<h3>Szervernaplók</h3>
<p>A legtöbb weboldalhoz hasonlóan tárhely-infrastruktúránk is rögzíti a kérések alapadatait, például az IP-címedet, a böngésző típusát, a kért oldalt és a kérés idejét. Ezeket az oldal biztonságos és megbízható működéséhez használjuk, és csak addig őrizzük, ameddig ehhez szükséges.</p>

<h3>Analitika</h3>
<p>A Google Tag Manageren keresztül betöltött Google Analyticset használjuk annak megértésére, hogyan használják az oldalt: például mely oldalakat látogatják, nagyjából honnan érkeznek a látogatók, és milyen eszközt használnak. Ez segít eldönteni, mely eszközöket fejlesszük. A Google Analytics nem kapja meg az eszközökbe beírt tartalmat.</p>
<p>Az Európai Gazdasági Térség, az Egyesült Királyság és Svájc látogatóit nem követjük analitikai sütikkel, hacsak el nem fogadják őket a sütisávban. Bárki elfogadhatja vagy elutasíthatja az analitikai sütiket a sávban, és később módosíthatja a döntését a lábléc „Sütibeállítások” hivatkozásával. Elutasítás esetén a Google továbbra is kaphat olyan alapvető, süti nélküli jelzéseket, amelyek nem azonosítanak téged. További információ arról, <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">hogyan használja a Google a szolgáltatásait használó webhelyekről származó adatokat</a>.</p>

<h2>Sütik és helyi tároló</h2>
<table>
    <thead>
        <tr><th>Név</th><th>Cél</th><th>Típus</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Megjegyzi a választott nyelvet</td><td>Szükséges</td></tr>
        <tr><td>Munkamenet és <code>XSRF-TOKEN</code></td><td>Bejelentkezve tart, és védi az űrlapokat a hamisítás ellen</td><td>Szükséges</td></tr>
        <tr><td>Megjelenés, sütidöntés és eszközbeállítások (helyi tároló)</td><td>Megjegyzi a sötét módot, a sütidöntésedet és a beállításaidat</td><td>Szükséges</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: a látogatók és munkamenetek megkülönböztetése</td><td>Analitikai, ahol kötelező, csak hozzájárulással</td></tr>
    </tbody>
</table>

<h2>Fiókok</h2>
<p>Minden eszköz használható fiók nélkül. Ha regisztrálsz, tároljuk a nevedet, az e-mail-címedet, egy biztonságosan hash-elt jelszót, és ha bekapcsolod őket, a kétlépcsős azonosítás és a passkey-k adatait. Ezeket csak a fiókod biztosítására, védelmére és a vele kapcsolatos üzenetek – például e-mail-megerősítés és jelszó-visszaállítás – küldésére használjuk. A fiókodat bármikor törölheted a fiókbeállításokban, ezzel ezek az adatok is törlődnek.</p>

<h2>Jogalapok</h2>
<p>Ahol a GDPR vagy hasonló jogszabály alkalmazandó, az analitikai sütik esetében a hozzájárulásodra, a fiókok esetében a veled kötött megállapodás teljesítésére, a szervernaplók és szükséges sütik esetében pedig az oldal biztonságos működéséhez fűződő jogos érdekünkre támaszkodunk.</p>

<h2>Adattovábbítás</h2>
<p>Adatokat csak az oldal működtetésében segítő szolgáltatókkal osztunk meg – például a tárhelyszolgáltatóval, az e-mail-küldő szolgáltatással és a Google-lal az analitikához –, és csak a szolgáltatásaikhoz szükséges mértékben. Jogszabályi kötelezettség esetén adatokat is kiadhatunk. Személyes adatokat nem adunk el és nem adunk bérbe. Egyes szolgáltatók az országodon kívül is kezelhetnek adatokat, az alkalmazandó jog által előírt garanciákkal.</p>

<h2>Megőrzés</h2>
<p>A fiókadatokat a fiók törléséig őrizzük. A szervernaplókat korlátozott ideig őrizzük biztonsági és hibaelhárítási célból. Az analitikai adatokat a Google Analyticsben beállított megőrzési idő szerint tároljuk.</p>

<h2>Jogaid</h2>
<p>Lakóhelyedtől függően jogod lehet hozzáférni személyes adataidhoz, helyesbíteni, törölni vagy exportálni őket, tiltakozni a felhasználásuk ellen vagy korlátozni azt, és bármikor visszavonni a hozzájárulásodat. Panaszt is tehetsz a helyi adatvédelmi hatóságnál. Kérésedet a(z) <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a> címre küldd.</p>

<h2>Gyermekek</h2>
<p>Az oldal nem 13 év alatti gyermekeknek szól – illetve 16 év alattiaknak, ahol a helyi jog magasabb korhatárt ír elő –, és tudatosan nem gyűjtjük a személyes adataikat. A fiókok nem nekik készültek.</p>

<h2>Az irányelv módosítása</h2>
<p>Az oldal változásával frissíthetjük ezt az irányelvet. Ilyenkor módosítjuk a fenti „Utolsó frissítés” dátumot, és jelentős változásokról észszerű módon igyekszünk értesíteni.</p>

<h2>Kapcsolat</h2>
<p>Kérdésed van az irányelvvel kapcsolatban? Írj a(z) <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a> címre. Ha az irányelv valamely fordítása eltér az angol változattól, az angol változat az irányadó.</p>
