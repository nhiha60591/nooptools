{{-- privacy page content (fr). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Cette politique explique quelles informations {{ config('app.name') }} (« nous ») collecte lorsque vous utilisez {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (le « site »), pourquoi nous les collectons et quels choix s’offrent à vous.</p>

<h2>En bref</h2>
<ul>
    <li>Les outils fonctionnent dans votre navigateur. <strong>Ce que vous tapez, collez ou ouvrez dans un outil est traité sur votre appareil et n’est jamais envoyé à nos serveurs.</strong></li>
    <li>Avec votre consentement lorsque la loi l’exige, nous utilisons Google Analytics pour compter les visites et voir quels outils sont utilisés.</li>
    <li>Si vous créez un compte, nous conservons les informations nécessaires à son fonctionnement.</li>
    <li>Nous ne vendons pas vos informations personnelles.</li>
</ul>

<h2>Données saisies dans les outils</h2>
<p>Le texte, les fichiers, les images et les réglages que vous saisissez dans un outil sont traités par du code exécuté dans votre navigateur. Nous ne les téléversons pas, ne les stockons pas et ne les journalisons pas. Certains outils conservent votre saisie récente ou vos préférences dans le stockage local du navigateur pour les retrouver à votre retour ; vous pouvez les effacer à tout moment dans les réglages du navigateur.</p>

<h2>Informations collectées automatiquement</h2>
<h3>Journaux du serveur</h3>
<p>Comme la plupart des sites web, notre infrastructure d’hébergement enregistre des informations de base sur les requêtes, comme votre adresse IP, le type de navigateur, la page demandée et l’heure de la requête. Nous les utilisons pour assurer la sécurité et le bon fonctionnement du site, et ne les conservons que le temps nécessaire à ces fins.</p>

<h3>Mesure d’audience</h3>
<p>Nous utilisons Google Analytics, chargé via Google Tag Manager, pour comprendre comment le site est utilisé : par exemple, quelles pages sont visitées, d’où viennent approximativement les visiteurs et quel type d’appareil ils utilisent. Cela nous aide à décider quels outils améliorer. Google Analytics ne reçoit pas le contenu que vous saisissez dans les outils.</p>
<p>Les visiteurs de l’Espace économique européen, du Royaume-Uni et de la Suisse ne sont pas suivis par des cookies de mesure d’audience, sauf s’ils les acceptent dans notre bandeau cookies. Chacun peut accepter ou refuser ces cookies dans le bandeau et modifier son choix plus tard via le lien « Paramètres des cookies » en bas de page. En cas de refus, Google peut encore recevoir des signaux de base, sans cookies, qui ne vous identifient pas. En savoir plus sur <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">la façon dont Google utilise les informations des sites qui utilisent ses services</a>.</p>

<h2>Cookies et stockage local</h2>
<table>
    <thead>
        <tr><th>Nom</th><th>Finalité</th><th>Type</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Mémorise la langue choisie</td><td>Nécessaire</td></tr>
        <tr><td>Session et <code>XSRF-TOKEN</code></td><td>Vous maintiennent connecté et protègent les formulaires contre la falsification</td><td>Nécessaire</td></tr>
        <tr><td>Apparence, choix des cookies et réglages des outils (stockage local)</td><td>Mémorisent le mode sombre, votre choix de cookies et vos préférences</td><td>Nécessaire</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics : distinguer les visiteurs et les sessions</td><td>Mesure d’audience, uniquement avec consentement lorsqu’il est requis</td></tr>
    </tbody>
</table>

<h2>Comptes</h2>
<p>Vous pouvez utiliser tous les outils sans compte. Si vous vous inscrivez, nous conservons votre nom, votre adresse e-mail, un mot de passe haché de façon sécurisée et, si vous les activez, les informations d’authentification à deux facteurs et de clés d’accès. Nous utilisons ces informations uniquement pour fournir votre compte, le sécuriser et vous envoyer des messages le concernant, comme la vérification de l’e-mail ou la réinitialisation du mot de passe. Vous pouvez supprimer votre compte à tout moment depuis ses paramètres, ce qui efface ces informations.</p>

<h2>Bases juridiques</h2>
<p>Lorsque le RGPD ou des lois similaires s’appliquent, nous nous fondons sur votre consentement pour les cookies de mesure d’audience, sur l’exécution de notre accord avec vous pour les comptes, et sur notre intérêt légitime à assurer la sécurité et le bon fonctionnement du site pour les journaux du serveur et les cookies nécessaires.</p>

<h2>Partage</h2>
<p>Nous ne partageons des informations qu’avec les prestataires qui nous aident à faire fonctionner le site, comme notre hébergeur, notre prestataire d’envoi d’e-mails et Google pour la mesure d’audience, et uniquement dans la mesure nécessaire à leurs services. Nous pouvons aussi divulguer des informations si la loi l’exige. Nous ne vendons ni ne louons d’informations personnelles. Certains prestataires peuvent traiter des données hors de votre pays, avec les garanties exigées par la loi applicable.</p>

<h2>Durée de conservation</h2>
<p>Les informations du compte sont conservées jusqu’à sa suppression. Les journaux du serveur sont conservés pendant une durée limitée à des fins de sécurité et de dépannage. Les données d’audience sont conservées selon la durée définie dans Google Analytics.</p>

<h2>Vos droits</h2>
<p>Selon votre lieu de résidence, vous pouvez avoir le droit d’accéder à vos informations personnelles, de les rectifier, de les supprimer ou de les exporter, de vous opposer à leur utilisation ou de la limiter, et de retirer votre consentement à tout moment. Vous pouvez aussi saisir votre autorité de protection des données. Pour toute demande, écrivez-nous à <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Enfants</h2>
<p>Le site ne s’adresse pas aux enfants de moins de 13 ans, ou de moins de 16 ans lorsque la loi locale fixe un âge plus élevé, et nous ne collectons pas sciemment leurs informations personnelles. Les comptes ne leur sont pas destinés.</p>

<h2>Modifications de cette politique</h2>
<p>Nous pouvons mettre à jour cette politique à mesure que le site évolue. Nous modifierons la date de « Dernière mise à jour » en haut de la page et, pour les changements importants, ferons des efforts raisonnables pour vous en informer.</p>

<h2>Contact</h2>
<p>Des questions sur cette politique ? Écrivez à <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Si une traduction de cette politique diffère de la version anglaise, la version anglaise prévaut.</p>
