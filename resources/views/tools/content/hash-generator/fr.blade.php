{{-- hash-generator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Générer des hashs MD5, SHA-1, SHA-256 et SHA-512</h2>
<p>Une fonction de hachage transforme n'importe quel texte en une empreinte de longueur fixe. Une même entrée donne toujours le même hash, et la moindre modification, ne serait-ce que d'une lettre, produit un hash complètement différent. Utilisez les hashs pour comparer des fichiers et des chaînes, vérifier des téléchargements ou créer des clés de cache.</p>

<h2>Que pouvez-vous faire avec ce générateur de hash ?</h2>
<ul>
    <li>Obtenir en une seule fois les hashs MD5, SHA-1, SHA-256, SHA-384 et SHA-512 de votre texte.</li>
    <li>Hacher du texte dans n'importe quelle langue et des emojis : le texte est d'abord encodé en UTF-8, comme le font la plupart des langages de programmation.</li>
    <li>Afficher les hashs en hexadécimal minuscule ou majuscule.</li>
</ul>

<h2>Comment générer un hash</h2>
<ol>
    <li>Collez votre texte dans le volet Entrée, ou cliquez sur Ouvrir un fichier.</li>
    <li>Copiez le hash dont vous avez besoin depuis le volet Sortie.</li>
</ol>

<h2>Quel hash choisir ?</h2>
<p>Utilisez SHA-256 ou un algorithme plus robuste pour tout ce qui touche à la sécurité. MD5 et SHA-1 ne sont plus sûrs pour un usage de sécurité, mais ils conviennent encore très bien comme sommes de contrôle rapides. Pour stocker des mots de passe, n'utilisez aucun de ces hashs seul : optez pour une fonction de hachage lente dédiée aux mots de passe, comme bcrypt ou Argon2.</p>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
