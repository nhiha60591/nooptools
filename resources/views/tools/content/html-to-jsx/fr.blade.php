{{-- html-to-jsx page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir du HTML en JSX pour React</h2>
<p>Copier le balisage d'un template, d'un outil de design ou d'une ancienne page dans un composant React oblige à corriger des dizaines d'attributs à la main. Collez le HTML ici et obtenez du JSX prêt à être intégré directement dans un composant.</p>

<h2>À quoi sert-il ?</h2>
<ul>
    <li>Renommer les attributs : <code>class</code> en <code>className</code>, <code>for</code> en <code>htmlFor</code>, <code>tabindex</code> en <code>tabIndex</code>, et bien d'autres.</li>
    <li>Transformer les styles en ligne en objets style.</li>
    <li>Fermer automatiquement les balises vides comme <code>&lt;img /&gt;</code> et <code>&lt;input /&gt;</code>.</li>
    <li>Envelopper plusieurs éléments racines dans un fragment, ou dans un composant complet.</li>
</ul>

<h2>Mode d'emploi</h2>
<ol>
    <li>Collez le HTML dans le volet Entrée.</li>
    <li>Activez Envelopper dans un composant si vous voulez un composant prêt à l'emploi.</li>
    <li>Copiez le JSX dans votre projet.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
