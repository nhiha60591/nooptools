{{-- json-to-jsonl page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir entre JSON et JSON Lines</h2>
<p>De nombreux outils, de BigQuery et Elasticsearch au fine-tuning d'OpenAI, attendent un enregistrement JSON par ligne. Transformez un tableau JSON en JSONL, ou reconvertissez du JSONL en un tableau lisible.</p>

<h2>À quoi sert cet outil ?</h2>
<ul>
    <li>Convertir un tableau JSON en JSONL, avec un objet compact par ligne.</li>
    <li>Reconvertir du JSONL en tableau JSON indenté.</li>
    <li>Repérer la ligne exacte contenant du JSON invalide dans un fichier JSONL.</li>
    <li>Télécharger le résultat au format <code>.jsonl</code> ou <code>.json</code>.</li>
</ul>

<h2>Mode d'emploi</h2>
<ol>
    <li>Collez un tableau JSON ou du JSONL dans le volet Entrée.</li>
    <li>Choisissez le sens de conversion, ou cliquez sur Inverser.</li>
    <li>Copiez ou téléchargez le résultat.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
