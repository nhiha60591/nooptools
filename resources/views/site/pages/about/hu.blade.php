{{-- about page content (hu). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>A(z) {{ config('app.name') }} kis, ingyenes eszközök gyűjteménye mindennapi feladatokhoz: kód formázása és ellenőrzése, mértékegységek, színek és dátumok átváltása, adatok kódolása és dekódolása, tesztértékek generálása és szövegek rendbetétele.</p>
<p>A {{ config('app.name') }} (Noop Tools írásmóddal is) független projekt. Nem áll kapcsolatban a nopTools-szal vagy a nopCommerce-szel.</p>

<h2>Úgy készült, hogy ne legyen útban</h2>
<ul>
    <li><strong>Gyors.</strong> Minden eszköz azonnal megnyílik, és gépelés közben frissül. Nincs mit telepíteni, és nem kell fiókot létrehozni.</li>
    <li><strong>Ingyenes.</strong> Minden eszköz ingyenes, korlátlan használattal.</li>
    <li><strong>Sok nyelven.</strong> Az oldal {{ count(config('app.supported_locales')) }} nyelvre van lefordítva, hogy minél többen használhassák a saját nyelvükön.</li>
</ul>

<h2>Adatvédelem a tervezéstől kezdve</h2>
<p>Az eszközök teljes egészében a böngésződben futnak. A beírt szöveg, fájlok és értékek a saját eszközödön kerülnek feldolgozásra, és soha nem töltődnek fel a szervereinkre. Így nyugodtan használhatod őket kóddal, naplókkal és más adatokkal, amelyeket nem szeretnél megosztani.</p>
<p>A Google Analyticset használjuk – ahol a jogszabály előírja, csak a hozzájárulásoddal –, hogy lássuk, mely eszközök hasznosak. Az <a href="{{ route('site.privacy') }}">Adatvédelmi irányelvek</a> pontosan leírják, mit gyűjtünk.</p>

<h2>Kapcsolat</h2>
<p>Hibát találtál, rossz fordítást láttál, vagy van ötleted egy új eszközre? Írj nekünk a <a href="{{ route('site.contact') }}">kapcsolati oldalon</a>.</p>
