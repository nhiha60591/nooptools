{{-- password-generator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Un mot de passe différent pour chaque compte</h2>
<p>Réutiliser un mot de passe, c'est prendre le risque qu'une seule fuite donne accès à tous vos comptes. Générez un nouveau mot de passe aléatoire pour chaque site et laissez un gestionnaire de mots de passe s'en souvenir.</p>

<h2>Mode d'emploi</h2>
<ol>
    <li>Choisissez la longueur et le nombre de mots de passe souhaités.</li>
    <li>Désactivez les types de caractères que le site n'accepte pas.</li>
    <li>Cliquez sur Générer pour obtenir une nouvelle série, puis copiez celui qui vous plaît.</li>
</ol>

<h2>Quelle est sa robustesse ?</h2>
<p>Chaque caractère supplémentaire multiplie le nombre d'essais dont un attaquant a besoin. Avec les quatre types de caractères activés, la robustesse est d'environ :</p>
<table>
    <thead>
        <tr><th>Longueur</th><th>Caractère aléatoire</th><th>Usage</th></tr>
    </thead>
    <tbody>
        <tr><td>8</td><td>environ 51 bits</td><td>Trop court pour la plupart des comptes</td></tr>
        <tr><td>12</td><td>environ 77 bits</td><td>Convient aux comptes de tous les jours</td></tr>
        <tr><td>16</td><td>environ 103 bits</td><td>Robuste, pour la messagerie et la banque</td></tr>
        <tr><td>20</td><td>environ 129 bits</td><td>Largement suffisant en toutes circonstances</td></tr>
    </tbody>
</table>
