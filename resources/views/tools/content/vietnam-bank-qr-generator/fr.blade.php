{{-- vietnam-bank-qr-generator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Se faire payer par virement bancaire avec un QR code</h2>
<p>VietQR est le standard national de QR code pour les virements bancaires au Vietnam, géré par NAPAS. Le payeur scanne votre code dans son application bancaire, voit votre banque, votre compte et votre nom déjà renseignés, puis confirme le virement. Pas d'erreur de saisie, et aucun frais pour le QR code.</p>
<p>Cet outil génère des QR codes VietQR directement dans votre navigateur. Votre numéro de compte et vos montants ne sont jamais envoyés à nos serveurs, et les codes n'expirent pas.</p>

<h2>Comment l'utiliser</h2>
<ol>
    <li>Choisissez votre <strong>Banque</strong> et saisissez votre <strong>Numéro de compte</strong>.</li>
    <li>Choisissez le <strong>Type</strong> : <strong>Statique</strong> pour laisser le payeur saisir le montant, ou <strong>Dynamique</strong> pour inclure le montant.</li>
    <li>Pour un code dynamique, saisissez le <strong>Montant (VND)</strong>.</li>
    <li>Si vous le souhaitez, ajoutez un <strong>Identifiant de transaction</strong>, comme un numéro de commande ou de facture, et un <strong>Motif de virement</strong>.</li>
    <li>Choisissez le style des <strong>Points</strong> et des <strong>Coins</strong>, la <strong>Couleur</strong> et le <strong>Format</strong> de l'image.</li>
    <li>Cliquez sur <strong>Télécharger</strong>, puis scannez le code avec votre propre application bancaire pour vérifier les informations avant de le partager.</li>
</ol>

<h2>Statique ou dynamique ?</h2>
<table>
    <thead>
        <tr><th></th><th>Statique</th><th>Dynamique</th></tr>
    </thead>
    <tbody>
        <tr><td>Contenu</td><td>Banque et numéro de compte</td><td>Banque, numéro de compte et montant</td></tr>
        <tr><td>Montant</td><td>Saisi par le payeur</td><td>Renseigné pour le payeur</td></tr>
        <tr><td>Idéal pour</td><td>Une affichette au comptoir d'une boutique, un stand ou un pot à pourboires</td><td>Factures, commandes en ligne, loyers et dépenses partagées</td></tr>
        <tr><td>Réutilisation</td><td>À imprimer une fois, pour tous les paiements</td><td>Un nouveau code pour chaque montant</td></tr>
    </tbody>
</table>
<p>Les deux types peuvent inclure un identifiant de transaction et un motif de virement. L'identifiant de transaction est ajouté au début du motif : il apparaît donc sur votre relevé bancaire et vous permet de rapprocher chaque paiement de sa commande.</p>

<h2>Ce que contient un QR code VietQR</h2>
<p>Le code contient du texte au format EMVCo, utilisé par les banques du monde entier, avec les champs suivants :</p>
<ul>
    <li>L'identifiant du schéma VietQR et le numéro d'identification bancaire (BIN) à 6 chiffres de la banque, par exemple <code>970436</code> pour Vietcombank.</li>
    <li>Votre numéro de compte et le code de service pour un virement vers un compte.</li>
    <li>La devise (dong vietnamien) et le pays (Vietnam).</li>
    <li>Pour un code dynamique, le montant.</li>
    <li>L'identifiant de transaction dans le champ de référence, et le motif de virement, si vous les ajoutez.</li>
    <li>Une somme de contrôle, qui permet aux applications bancaires de détecter un code endommagé ou modifié.</li>
</ul>

<h2>Conseils</h2>
<ul>
    <li>Scannez toujours un nouveau code avec votre propre application bancaire et vérifiez le nom du compte affiché.</li>
    <li>Utilisez le numéro de compte indiqué dans votre application bancaire, et non le numéro de votre carte.</li>
    <li>Gardez des motifs de virement courts et sans accents. Les accents sont supprimés automatiquement.</li>
    <li>Si vous imprimez un code statique pour un comptoir, faites-le d'au moins 3 cm de large et gardez-le plat et propre.</li>
</ul>
