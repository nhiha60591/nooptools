{{-- qr-code-generator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Créez un QR code à partir de n'importe quel texte</h2>
<p>Un QR code est un code-barres carré que l'appareil photo d'un téléphone peut lire. Le scanner ouvre un site web, connecte à un réseau Wi-Fi, enregistre un contact ou affiche un message. Saisissez ou collez votre contenu : le QR code apparaît aussitôt, prêt à être téléchargé.</p>
<p>Les codes sont statiques : votre contenu est inscrit dans le motif lui-même. Ils n'expirent jamais, n'ont aucune limite de scans et ne font pas passer les utilisateurs par un lien de suivi. Tout est généré dans votre navigateur, donc rien de ce que vous saisissez n'est envoyé à nos serveurs.</p>

<h2>Comment l'utiliser</h2>
<ol>
    <li>Collez un lien ou saisissez votre texte à gauche. Pour un Wi-Fi, un contact et autres, utilisez l'un des formats ci-dessous.</li>
    <li>Choisissez <strong>SVG</strong> pour l'impression et les outils de création graphique, ou <strong>PNG</strong> pour les documents, les messageries et les sites web.</li>
    <li>Réglez la <strong>Taille (px)</strong> et la <strong>Marge</strong> autour du code.</li>
    <li>Personnalisez-le : choisissez les formes des <strong>Points</strong>, des <strong>Coins</strong> et des <strong>Points des coins</strong>, sélectionnez la <strong>Couleur</strong> et l'<strong>Arrière-plan</strong>, puis ajoutez votre <strong>Logo</strong> si vous le souhaitez.</li>
    <li>Cliquez sur <strong>Télécharger</strong> pour enregistrer l'image, ou sur <strong>Copier</strong> pour copier le code SVG ou l'URL de données PNG.</li>
    <li>Scannez le code avec votre téléphone avant de l'imprimer ou de le partager.</li>
</ol>

<h2>Ce que vous pouvez mettre dans un QR code</h2>
<p>Les téléphones reconnaissent ces formats et proposent l'action correspondante, comme rejoindre le réseau ou appeler le numéro.</p>
<table>
    <thead>
        <tr><th>Type</th><th>Texte à saisir</th></tr>
    </thead>
    <tbody>
        <tr><td>Site web</td><td><code>https://example.com</code></td></tr>
        <tr><td>Réseau Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-mail</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Appel téléphonique</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>SMS</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Position</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Carte de contact</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Texte brut</td><td>N'importe quel texte, dans n'importe quelle langue</td></tr>
    </tbody>
</table>
<p>Pour le Wi-Fi, utilisez <code>T:WPA</code> pour les réseaux WPA et WPA2, <code>T:WEP</code> pour les plus anciens, ou <code>T:nopass</code> pour un réseau ouvert. Placez une barre oblique inverse avant tout caractère <code>;</code>, <code>,</code>, <code>:</code> ou <code>\</code> dans le nom du réseau ou le mot de passe.</p>

<h2>Personnalisez votre QR code</h2>
<table>
    <thead>
        <tr><th>Option</th><th>Choix</th></tr>
    </thead>
    <tbody>
        <tr><td>Points</td><td>Carrés, Arrondis (les points voisins fusionnent en formes douces) ou Points (points ronds)</td></tr>
        <tr><td>Coins</td><td>Carré, Arrondi ou Cercle pour les trois grands carrés situés dans les coins</td></tr>
        <tr><td>Points des coins</td><td>Carré, Arrondi ou Cercle pour le point à l'intérieur de chaque carré de coin</td></tr>
        <tr><td>Arrière-plan transparent</td><td>Laisse l'arrière-plan vide, pour placer le code sur votre propre création</td></tr>
        <tr><td>Logo</td><td>Une image provenant de votre appareil, placée au centre sur un petit fond ; <strong>Taille du logo (%)</strong> définit sa largeur</td></tr>
    </tbody>
</table>
<p>Lorsque vous ajoutez un logo, le code utilise toujours la correction d'erreur élevée, afin de rester lisible même si le logo en recouvre une partie. Votre logo est lu dans votre navigateur et n'est jamais envoyé.</p>

<h2>Niveaux de correction d'erreur</h2>
<p>Les QR codes contiennent des données de récupération supplémentaires, ce qui leur permet de rester lisibles lorsqu'une partie du code est abîmée ou masquée. Un niveau plus élevé est plus robuste, mais rend le code plus dense.</p>
<table>
    <thead>
        <tr><th>Niveau</th><th>Peut récupérer</th><th>Idéal pour</th></tr>
    </thead>
    <tbody>
        <tr><td>Faible</td><td>Environ 7 %</td><td>Textes longs affichés sur écran</td></tr>
        <tr><td>Moyen</td><td>Environ 15 %</td><td>La plupart des usages</td></tr>
        <tr><td>Quartile</td><td>Environ 25 %</td><td>Codes imprimés susceptibles de s'user</td></tr>
        <tr><td>Élevé</td><td>Environ 30 %</td><td>Petits supports imprimés, surfaces rugueuses, ou logo par-dessus</td></tr>
    </tbody>
</table>

<h2>Conseils pour des codes qui se scannent à chaque fois</h2>
<ul>
    <li>Gardez un fort contraste : un code foncé sur un fond clair. Les codes inversés ou pâles échouent sur de nombreux téléphones.</li>
    <li>Avec un arrière-plan transparent, placez le code sur une zone claire et unie, pas sur une photo ni sur une couleur foncée.</li>
    <li>Laissez une marge d'au moins 4 modules autour du code. Les scanners ont besoin de cette zone de silence pour le repérer.</li>
    <li>Imprimez-le avec une largeur d'au moins 2 cm, et plus grand si on doit le scanner à distance.</li>
    <li>Un contenu plus court donne un code plus simple. Utilisez un lien court plutôt qu'une longue URL avec des paramètres de suivi.</li>
    <li>Utilisez le SVG pour les grandes impressions, afin que les bords restent nets.</li>
</ul>
