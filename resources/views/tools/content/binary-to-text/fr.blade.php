{{-- binary-to-text page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertir du binaire et des codes ASCII en texte</h2>
<p>Les ordinateurs stockent le texte sous forme de nombres. Cet outil retransforme ces nombres en texte lisible, ou convertit du texte en codes binaires, hexadécimaux, octaux ou décimaux pour des énigmes, des cours ou du débogage.</p>

<h2>Que pouvez-vous faire avec ce convertisseur ?</h2>
<ul>
    <li>Décoder du binaire comme <code>01001000 01101001</code> en texte.</li>
    <li>Transformer des codes ASCII comme <code>72 101 108 108 111</code> en mots.</li>
    <li>Encoder du texte en binaire, hexadécimal, octal ou décimal.</li>
    <li>Coller des octets séparés par des espaces, des virgules ou sans aucun séparateur.</li>
    <li>Utiliser n'importe quelle langue et des emoji : les octets sont lus en UTF-8.</li>
</ul>

<h2>Comment convertir du binaire en texte</h2>
<ol>
    <li>Collez les codes dans le volet Entrée.</li>
    <li>Choisissez le format : Binaire, Hexadécimal, Décimal ou Octal.</li>
    <li>Utilisez Inverser pour retransformer le texte en codes.</li>
</ol>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
