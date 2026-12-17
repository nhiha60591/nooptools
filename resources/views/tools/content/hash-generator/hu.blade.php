{{-- hash-generator page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>MD5, SHA-1, SHA-256 és SHA-512 hash-ek generálása</h2>
<p>A hash függvény bármilyen szöveget rögzített hosszúságú ujjlenyomattá alakít. Ugyanaz a bemenet mindig ugyanazt a hash-t adja, és már egyetlen betű megváltoztatása is teljesen más hash-t eredményez. Hash-ekkel fájlokat és szövegeket hasonlíthatsz össze, letöltéseket ellenőrizhetsz, vagy gyorsítótár-kulcsokat hozhatsz létre.</p>

<h2>Mire használhatod ezt a hash generátort?</h2>
<ul>
    <li>Egyszerre kapod meg a szöveged MD5, SHA-1, SHA-256, SHA-384 és SHA-512 hash-ét.</li>
    <li>Bármilyen nyelvű szöveget és emojit hash-elhetsz: a szöveg először UTF-8 kódolást kap, ahogy a legtöbb programozási nyelvben is.</li>
    <li>A hash-eket kisbetűs vagy nagybetűs hexadecimális formában jelenítheted meg.</li>
</ul>

<h2>Hogyan generálj hash-t?</h2>
<ol>
    <li>Illeszd be a szöveged a Bemenet panelbe, vagy kattints a Fájl megnyitása gombra.</li>
    <li>Másold ki a kívánt hash-t a Kimenet paneltől.</li>
</ol>

<h2>Melyik hash-t használjam?</h2>
<p>Biztonsággal kapcsolatos feladatokhoz használj SHA-256-ot vagy erősebbet. Az MD5 és a SHA-1 biztonsági célra már nem megbízható, gyors ellenőrző összegként viszont továbbra is jól használhatók. Jelszavak tárolására ezek közül egyik hash sem használható önmagában: használj lassú jelszó-hash függvényt, például bcrypt-et vagy Argon2-t.</p>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
