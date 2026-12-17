{{-- toml-to-json page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir du TOML en JSON</h2>
<p>Lisez une configuration TOML depuis du code qui ne comprend que le JSON, ou examinez un Cargo.toml ou un pyproject.toml sous forme de données brutes. Collez le TOML et obtenez du JSON formaté.</p>

<h2>Que pouvez-vous en faire ?</h2>
<ul>
    <li>Convertir les tables, les tables imbriquées et les tableaux de tables.</li>
    <li>Transformer les dates et heures TOML en chaînes ISO 8601.</li>
    <li>Voir les erreurs avec la ligne et la colonne.</li>
    <li>Choisir une indentation de 2 espaces, 4 espaces ou des tabulations pour le JSON.</li>
</ul>

<h2>Mode d’emploi</h2>
<ol>
    <li>Collez du TOML dans le volet Entrée, ou ouvrez un fichier <code>.toml</code>.</li>
    <li>Choisissez l’indentation.</li>
    <li>Copiez le JSON ou téléchargez-le.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
