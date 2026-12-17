{{-- encrypt-decrypt page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Text mit einem Passwort verschlüsseln und entschlüsseln</h2>
<p>Du möchtest eine Notiz, einen Schlüssel oder eine private Nachricht über einen unsicheren Kanal verschicken? Verschlüssle sie hier mit einem Passwort, sende das Ergebnis und teile das Passwort auf einem anderen Weg mit. Die andere Person entschlüsselt den Text dann auf dieser Seite.</p>

<h2>Wie funktioniert das?</h2>
<ul>
    <li>Der Text wird mit AES-256-GCM verschlüsselt, einem modernen Standard, der auch Manipulationen erkennt.</li>
    <li>Der Schlüssel wird mit PBKDF2-SHA-256 und 250.000 Runden aus deinem Passwort abgeleitet.</li>
    <li>Jedes Mal werden ein zufälliger Salt und ein IV hinzugefügt, sodass derselbe Text ein anderes Ergebnis liefert.</li>
    <li>Alles läuft in deinem Browser: Weder der Text noch das Passwort werden irgendwohin gesendet.</li>
</ul>

<h2>So verschlüsselst du Text</h2>
<ol>
    <li>Wähle „Verschlüsseln“ und gib ein sicheres Passwort ein.</li>
    <li>Füge deinen Text in das Eingabefeld ein.</li>
    <li>Kopiere den verschlüsselten Text. Um ihn zu lesen, wähle „Entschlüsseln“, gib dasselbe Passwort ein und füge den Text ein.</li>
</ol>
