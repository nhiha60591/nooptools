{{-- json-formatter page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formater, valider et minifier du JSON</h2>
<p>Collez du JSON issu d'une réponse d'API, d'une ligne de log ou d'un fichier de configuration et récupérez-le indenté et facile à lire. Le formateur vérifie aussi que le JSON est valide et vous indique où il pose problème.</p>

<h2>Que pouvez-vous faire avec ce formateur JSON ?</h2>
<ul>
    <li>Indenter le JSON avec 2 espaces, 4 espaces ou des tabulations.</li>
    <li>Minifier le JSON sur une seule ligne pour gagner de la place dans les requêtes et le stockage.</li>
    <li>Trier les clés des objets par ordre alphabétique, ce qui facilite la comparaison de deux documents.</li>
    <li>Repérer rapidement les erreurs de syntaxe : le message indique la ligne et la colonne du problème.</li>
    <li>Ouvrir un fichier <code>.json</code> depuis votre ordinateur et télécharger le résultat.</li>
</ul>

<h2>Comment formater du JSON</h2>
<ol>
    <li>Collez votre JSON dans le volet Entrée, ou cliquez sur Ouvrir un fichier.</li>
    <li>Choisissez Formater ou Minifier, ainsi que l'indentation souhaitée.</li>
    <li>Activez Trier les clés si vous voulez les clés par ordre alphabétique.</li>
    <li>Copiez le résultat ou téléchargez-le sous forme de fichier <code>.json</code>.</li>
</ol>

<h2>Erreurs JSON courantes</h2>
<table>
    <thead><tr><th>Erreur</th><th>Solution</th></tr></thead>
    <tbody>
        <tr><td>Virgule finale : <code>[1, 2,]</code></td><td>Supprimez la virgule après le dernier élément.</td></tr>
        <tr><td>Guillemets simples : <code>{'a': 1}</code></td><td>Utilisez des guillemets doubles pour les clés et les chaînes.</td></tr>
        <tr><td>Clés sans guillemets : <code>{a: 1}</code></td><td>Mettez chaque clé entre guillemets doubles.</td></tr>
        <tr><td>Commentaires : <code>// note</code></td><td>Supprimez-les. Le JSON n'accepte pas les commentaires.</td></tr>
    </tbody>
</table>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
