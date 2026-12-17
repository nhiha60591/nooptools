{{-- encrypt-decrypt page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chiffrer et déchiffrer du texte avec un mot de passe</h2>
<p>Besoin d'envoyer une note, une clé ou un message privé par un canal peu sûr ? Chiffrez-le ici avec un mot de passe, envoyez le résultat et communiquez le mot de passe par un autre moyen. Votre destinataire le déchiffre sur cette page.</p>

<h2>Comment ça marche ?</h2>
<ul>
    <li>Le texte est chiffré avec AES-256-GCM, une norme moderne qui détecte aussi toute modification.</li>
    <li>La clé est dérivée de votre mot de passe avec PBKDF2-SHA-256 et 250 000 itérations.</li>
    <li>Un sel et un IV aléatoires sont ajoutés à chaque fois : un même texte donne donc un résultat différent.</li>
    <li>Tout se passe dans votre navigateur : ni le texte ni le mot de passe ne sont envoyés où que ce soit.</li>
</ul>

<h2>Comment chiffrer du texte</h2>
<ol>
    <li>Choisissez Chiffrer et saisissez un mot de passe robuste.</li>
    <li>Collez votre texte dans le volet Entrée.</li>
    <li>Copiez le texte chiffré. Pour le lire, choisissez Déchiffrer, saisissez le même mot de passe et collez-le.</li>
</ol>
