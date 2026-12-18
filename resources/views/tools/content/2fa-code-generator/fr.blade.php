{{-- 2fa-code-generator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Obtenir un code 2FA à partir de votre clé secrète</h2>
<p>La double authentification (2FA) demande un code à 6 chiffres qui change toutes les 30 secondes. Les applications d'authentification génèrent ce code à partir d'une clé secrète, et cet outil fait de même. Collez la clé : le code actuel s'affiche, avec un compte à rebours avant le suivant.</p>
<p>Tout se passe dans votre navigateur. Votre clé secrète n'est jamais envoyée à nos serveurs ni enregistrée.</p>

<h2>Comment l'utiliser</h2>
<ol>
    <li>Copiez la clé secrète 2FA depuis le site que vous configurez, ou depuis votre sauvegarde.</li>
    <li>Collez-la à gauche. Vous pouvez aussi coller un lien <code>otpauth://</code>, ou plusieurs clés, une par ligne.</li>
    <li>Copiez le code avant la fin du compte à rebours. Un nouveau code apparaît automatiquement.</li>
    <li>Modifiez <strong>Chiffres</strong>, <strong>Période (secondes)</strong> ou <strong>Algorithme</strong> uniquement si le site exige des paramètres non standard.</li>
</ol>

<h2>Ce que vous pouvez coller</h2>
<table>
    <thead>
        <tr><th>Entrée</th><th>Exemple</th></tr>
    </thead>
    <tbody>
        <tr><td>Clé secrète</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Clé secrète avec espaces</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Lien otpauth:// issu d'un QR code</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Les paramètres contenus dans un lien <code>otpauth://</code>, comme le nombre de chiffres ou la période, sont prioritaires sur les options.</p>

<h2>Comment fonctionnent les codes 2FA</h2>
<p>Les codes suivent la norme TOTP (RFC 6238), utilisée par Google Authenticator, Microsoft Authenticator, Authy et la plupart des sites web.</p>
<ol>
    <li>La clé secrète est décodée de Base32 en octets que vous partagez avec le site.</li>
    <li>L'heure actuelle est découpée en intervalles de 30 secondes, de sorte que tout le monde obtient le même numéro d'intervalle.</li>
    <li>Un HMAC-SHA1 du numéro d'intervalle, calculé avec la clé secrète, est réduit à un nombre à 6 chiffres.</li>
    <li>Le site effectue le même calcul. Si les nombres correspondent, vous êtes connecté.</li>
</ol>
<p>Comme seuls l'heure et la clé secrète sont nécessaires, les codes fonctionnent hors ligne. En revanche, l'horloge de votre appareil doit être exacte.</p>

<h2>Protégez votre clé secrète</h2>
<ul>
    <li>Une clé secrète 2FA est aussi sensible qu'un mot de passe. Quiconque la possède peut générer vos codes.</li>
    <li>Conservez vos sauvegardes dans un gestionnaire de mots de passe ou une note chiffrée, jamais dans un e-mail ou un chat en clair.</li>
    <li>Ne collez vos clés secrètes que dans des outils qui s'exécutent dans votre navigateur, comme celui-ci.</li>
</ul>
