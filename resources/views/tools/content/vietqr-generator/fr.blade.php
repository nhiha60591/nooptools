{{-- vietqr-generator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Recevoir un paiement par virement bancaire grâce à un QR code</h2>
<p>VietQR est le standard national de QR code pour les virements bancaires au Vietnam, géré par NAPAS. Le payeur scanne votre code dans son application bancaire, voit votre banque, votre compte et votre nom déjà renseignés, puis confirme le virement. Pas de faute de frappe, et le QR code ne coûte rien.</p>
<p>Cet outil crée des QR codes VietQR directement dans votre navigateur. Votre numéro de compte et vos montants ne sont jamais envoyés à nos serveurs, et les codes n'expirent pas.</p>

<h2>Mode d'emploi</h2>
<ol>
    <li>Choisissez votre <strong>Banque</strong> et saisissez votre <strong>Numéro de compte</strong>.</li>
    <li>Choisissez le <strong>Type</strong> : <strong>Statique</strong> pour laisser le payeur saisir le montant, ou <strong>Dynamique</strong> pour inclure le montant.</li>
    <li>Pour un QR code dynamique, saisissez le <strong>Montant (VND)</strong>. Ajoutez si vous le souhaitez un <strong>Motif du virement</strong>, par exemple un numéro de commande.</li>
    <li>Sélectionnez le style des <strong>Points</strong> et des <strong>Coins</strong>, la <strong>Couleur</strong> et le <strong>Format</strong> de l'image.</li>
    <li>Cliquez sur <strong>Télécharger</strong>, puis scannez le code avec votre propre application bancaire pour vérifier les informations avant de le partager.</li>
</ol>

<h2>Statique ou dynamique ?</h2>
<table>
    <thead>
        <tr><th></th><th>Statique</th><th>Dynamique</th></tr>
    </thead>
    <tbody>
        <tr><td>Contient</td><td>La banque et le numéro de compte</td><td>La banque, le numéro de compte et le montant</td></tr>
        <tr><td>Montant</td><td>Saisi par le payeur</td><td>Prérempli pour le payeur</td></tr>
        <tr><td>Idéal pour</td><td>Une affiche au comptoir d'un magasin, un stand ou une tirelire à pourboires</td><td>Factures, commandes en ligne, loyers et dépenses partagées</td></tr>
        <tr><td>Réutilisation</td><td>À imprimer une seule fois, valable pour tous les paiements</td><td>Un nouveau code pour chaque montant</td></tr>
    </tbody>
</table>
<p>Les deux types peuvent inclure un motif de virement. Indiquez-y un numéro de commande ou de facture pour pouvoir rapprocher chaque paiement sur votre relevé bancaire.</p>

<h2>Que contient un QR code VietQR ?</h2>
<p>Le code contient du texte au format EMVCo, utilisé par les banques dans le monde entier, avec les champs suivants :</p>
<ul>
    <li>L'identifiant du schéma VietQR et le code d'identification bancaire (BIN) à 6 chiffres de la banque, par exemple <code>970436</code> pour Vietcombank.</li>
    <li>Votre numéro de compte et le code de service pour un virement vers un compte.</li>
    <li>La devise (dông vietnamien) et le pays (Vietnam).</li>
    <li>Pour un QR code dynamique, le montant ; et le motif du virement, si vous en ajoutez un.</li>
    <li>Une somme de contrôle, qui permet aux applications bancaires de détecter si le code a été abîmé ou modifié.</li>
</ul>

<h2>Conseils</h2>
<ul>
    <li>Scannez toujours un nouveau code avec votre propre application bancaire et vérifiez le nom du compte affiché.</li>
    <li>Utilisez le numéro de compte indiqué dans votre application bancaire, pas le numéro de votre carte.</li>
    <li>Gardez des motifs de virement courts et sans accents. Les accents sont supprimés automatiquement.</li>
    <li>Si vous imprimez un QR code statique pour un comptoir, faites-le d'au moins 3 cm de large et gardez-le plat et propre.</li>
</ul>
