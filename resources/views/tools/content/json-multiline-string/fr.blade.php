{{-- json-multiline-string page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Insérer un texte multiligne dans du JSON</h2>
<p>Modèles, requêtes SQL, corps d'e-mails et prompts doivent souvent être placés dans une valeur JSON. JSON n'autorise pas les retours à la ligne dans les chaînes : il faut donc les échapper. Collez le texte et obtenez une chaîne JSON valide.</p>

<h2>À quoi sert cet outil ?</h2>
<ul>
    <li>Échapper les retours à la ligne, tabulations, guillemets et barres obliques inverses.</li>
    <li>Choisir d'entourer ou non le résultat de guillemets.</li>
    <li>Décoder une chaîne JSON pour retrouver un texte lisible.</li>
    <li>Conserver tels quels toutes les langues et les emoji.</li>
</ul>

<h2>Comment l'utiliser</h2>
<ol>
    <li>Collez votre texte dans le panneau Entrée.</li>
    <li>Choisissez Encoder ou Décoder.</li>
    <li>Copiez le résultat dans votre JSON.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
