{{-- base64 page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Base64 kódolása és dekódolása</h2>
<p>A Base64 az adatokat csak betűkkel, számjegyekkel, <code>+</code> és <code>/</code> karakterekkel írja le, így biztonságosan továbbítható e-mailben, JSON-ben, URL-ekben és HTTP-fejlécekben. Ezzel az eszközzel szöveget kódolhatsz Base64 formátumba, vagy egy Base64 karakterláncot visszafejthetsz szöveggé.</p>

<h2>Mire használhatod ezt az eszközt?</h2>
<ul>
    <li>Szöveget kódolhatsz Base64 formátumba, és Base64 karakterláncot dekódolhatsz szöveggé, teljes UTF-8 támogatással: ékezetekkel, emojikkal és nem latin írásrendszerekkel is.</li>
    <li>Használhatod az URL-barát változatot, amely <code>-</code> és <code>_</code> karaktereket ír a <code>+</code> és <code>/</code> helyett, URL-ekhez és JWT-khez.</li>
    <li>A Csere gombra kattintva dekódolhatod azt, amit éppen kódoltál, vagy fordítva.</li>
</ul>

<h2>Hogyan kódolhatsz vagy dekódolhatsz Base64 formátumban?</h2>
<ol>
    <li>Illeszd be a szöveget vagy a Base64 karakterláncot a Bemeneti panelbe.</li>
    <li>Válaszd a Kódolás vagy a Dekódolás lehetőséget, és szükség esetén kapcsold be az URL-barát beállítást.</li>
    <li>Másold ki az eredményt.</li>
</ol>

<h2>A Base64 nem titkosítás</h2>
<p>Bárki vissza tudja fejteni a Base64 kódolást, ezért soha ne használd jelszavak vagy titkos adatok elrejtésére. Emellett az adatok mintegy egyharmadával nagyobbak lesznek: minden 3 bájt 4 karakterré alakul.</p>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
