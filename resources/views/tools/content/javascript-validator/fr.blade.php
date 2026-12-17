{{-- javascript-validator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Vérifier la syntaxe JavaScript</h2>
<p>Un crochet ou une virgule manquants peuvent casser toute une page. Collez un script, un extrait tiré d'un ticket ou un fichier de configuration écrit en JavaScript, et voyez l'endroit exact où la syntaxe pose problème.</p>

<h2>À quoi sert-il ?</h2>
<ul>
    <li>Vérifiez du JavaScript moderne, y compris les classes, async/await, le chaînage optionnel et les modules.</li>
    <li>Détectez automatiquement les modules (import/export) ou choisissez vous-même Module ou Script.</li>
    <li>Consultez la ligne, la colonne et un repère pointant vers l'erreur.</li>
    <li>Restez en sécurité : le code est analysé, jamais exécuté.</li>
</ul>

<h2>Mode d'emploi</h2>
<ol>
    <li>Collez du JavaScript dans le volet Entrée, ou ouvrez un fichier <code>.js</code>.</li>
    <li>Laissez Type de source sur Auto, ou choisissez Module ou Script.</li>
    <li>Corrigez la ligne signalée et vérifiez à nouveau.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
