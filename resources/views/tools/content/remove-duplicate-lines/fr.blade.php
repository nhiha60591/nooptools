{{-- remove-duplicate-lines page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Nettoyez n'importe quelle liste en quelques secondes</h2>
<p>Collez des e-mails, des mots-clés, des noms ou des lignes de journal : chacun n'apparaît plus qu'une seule fois. L'ordre reste inchangé.</p>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />

<h2>Quelles options choisir ?</h2>
<ul>
    <li><strong>Ignorer la casse</strong> considère Anna et ANNA comme une seule et même ligne.</li>
    <li><strong>Supprimer les espaces des lignes</strong> retire les espaces au début et à la fin, qui cachent souvent des doublons dans les listes copiées.</li>
    <li><strong>Supprimer les lignes vides</strong> efface aussi les lignes vides. Sinon, elles sont conservées.</li>
</ul>
