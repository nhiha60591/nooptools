{{-- xml-viewer page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Az XML fastruktúraként</h2>
<p>A nagy XML-fájlokat, például hírcsatornákat, SOAP-válaszokat és konfigurációs fájlokat szöveges formában nehéz olvasni. Illessze be őket ide, és böngéssze az elemeket fastruktúrában, keressen bármely címkére, attribútumra vagy értékre, és másolja ki a csomópont útvonalát.</p>

<h2>Mire használhatja ezt az XML-megjelenítőt?</h2>
<ul>
    <li>Elemeket nyithat és zárhat, vagy mindent egyszerre kinyithat és összecsukhat.</li>
    <li>Az attribútumokat a gyermekelemek mellett <code>@name</code> kulcsokként láthatja.</li>
    <li>Kereshet címkék, attribútumok és szöveg között. A találatok kiemelve és láthatóvá téve jelennek meg.</li>
    <li>Egy csomópontra kattintva kimásolhatja az útvonalát, például <code>$.catalog.book[0].title</code>.</li>
    <li>Az XML-t szépen behúzva másolhatja vagy letöltheti. A hibák esetén megjelenik a sor és az oszlop.</li>
</ul>

<h2>Hogyan tekintheti meg az XML-t?</h2>
<ol>
    <li>Illessze be az XML-t a Bemenet panelbe, vagy kattintson a Fájl megnyitása gombra.</li>
    <li>Böngéssze a fát a jobb oldalon, és nyissa ki a szükséges csomópontokat.</li>
    <li>Keressen egy címkére vagy értékre, vagy kattintson egy sorra az útvonal megtekintéséhez.</li>
    <li>Másolja vagy töltse le a formázott XML-t.</li>
</ol>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />
