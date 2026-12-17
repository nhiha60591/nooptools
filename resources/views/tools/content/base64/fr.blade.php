{{-- base64 page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Encoder et décoder en Base64</h2>
<p>Le Base64 représente n'importe quelle donnée avec uniquement des lettres, des chiffres, <code>+</code> et <code>/</code>, ce qui lui permet de transiter sans risque par e-mail, JSON, URL et en-têtes HTTP. Utilisez cet outil pour encoder du texte en Base64 ou décoder une chaîne Base64 en texte.</p>

<h2>Que pouvez-vous faire avec cet outil ?</h2>
<ul>
    <li>Encoder du texte en Base64 et décoder du Base64 en texte, avec prise en charge complète de l'UTF-8 pour les accents, les emoji et les écritures non latines.</li>
    <li>Utiliser la variante URL-safe, qui emploie <code>-</code> et <code>_</code> à la place de <code>+</code> et <code>/</code>, pour les URL et les JWT.</li>
    <li>Cliquer sur Inverser pour décoder ce que vous venez d'encoder, ou l'inverse.</li>
</ul>

<h2>Comment encoder ou décoder en Base64</h2>
<ol>
    <li>Collez votre texte ou votre chaîne Base64 dans le volet Entrée.</li>
    <li>Choisissez Encoder ou Décoder, et activez URL-safe si besoin.</li>
    <li>Copiez le résultat.</li>
</ol>

<h2>Le Base64 n'est pas du chiffrement</h2>
<p>N'importe qui peut décoder du Base64 : ne l'utilisez donc jamais pour cacher des mots de passe ou des secrets. Il augmente aussi la taille des données d'environ un tiers : chaque groupe de 3 octets devient 4 caractères.</p>

<h2>Exemple</h2>
<x-tool-example :tool="$tool" />
