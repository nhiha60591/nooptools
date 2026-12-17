{{-- html-to-markdown page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir du HTML en Markdown</h2>
<p>Ce convertisseur transforme du HTML en Markdown lisible. Collez une page web, un modèle d'e-mail ou un export de CMS et obtenez du Markdown à intégrer dans un README, un générateur de site statique comme Hugo ou Jekyll, un wiki ou un site de documentation.</p>

<h2>Que pouvez-vous faire avec ce convertisseur ?</h2>
<ul>
    <li>Convertir les titres, paragraphes, le gras, l'italique, les liens, images, citations et blocs de code.</li>
    <li>Conserver les listes à puces et numérotées imbriquées, avec la bonne indentation.</li>
    <li>Choisir entre CommonMark et GitHub Flavored Markdown (GFM). GFM ajoute les tableaux, le texte barré et les listes de tâches.</li>
    <li>Ouvrir un fichier .html depuis votre ordinateur, puis copier le résultat ou le télécharger au format .md.</li>
    <li>L'utiliser sous Windows, macOS, Linux, Android et iOS dans n'importe quel navigateur récent.</li>
</ul>

<h2>Comment convertir du HTML en Markdown</h2>
<ol>
    <li>Collez votre HTML dans le volet Entrée, ou cliquez sur Ouvrir un fichier pour charger un fichier .html.</li>
    <li>Choisissez une variante de Markdown : GitHub Flavored pour les tableaux et les listes de tâches, CommonMark pour la norme stricte.</li>
    <li>Le Markdown s'affiche dans le volet Sortie au fur et à mesure de la saisie.</li>
    <li>Cliquez sur Copier pour le copier, ou sur Télécharger pour l'enregistrer dans un fichier .md.</li>
</ol>

<h2>Comment ça fonctionne ?</h2>
<p>Votre HTML est analysé par le propre analyseur HTML de votre navigateur, celui-là même qui affiche les pages web : même un balisage désordonné ou incomplet est donc lu comme le lirait un navigateur. Les scripts, styles et formulaires sont ignorés, et rien n'est jamais exécuté ni téléchargé.</p>
<p>La conversion s'effectue entièrement sur votre appareil. Votre HTML n'est jamais envoyé sur nos serveurs.</p>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
