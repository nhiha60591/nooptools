{{-- terms page content (fr). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Ces conditions s’appliquent à votre utilisation de {{ config('app.name') }} (le « site ») et de ses outils. En utilisant le site, vous les acceptez. Si vous n’êtes pas d’accord, merci de ne pas utiliser le site.</p>

<h2>Utilisation des outils</h2>
<p>Les outils sont gratuits pour un usage personnel et commercial. Vous conservez tous les droits sur le contenu que vous saisissez dans un outil et sur les résultats qu’il produit. Comme les outils fonctionnent dans votre navigateur, vous êtes responsable des données que vous choisissez de traiter avec eux.</p>

<h2>Utilisation acceptable</h2>
<p>Merci de ne pas :</p>
<ul>
    <li>utiliser le site pour enfreindre la loi ou porter atteinte aux droits d’autrui ;</li>
    <li>tenter de perturber ou de surcharger le site ou son infrastructure, ou d’y accéder sans autorisation ;</li>
    <li>aspirer ou copier le site à une échelle qui nuit à sa disponibilité, ou présenter ses pages comme les vôtres.</li>
</ul>

<h2>Comptes</h2>
<p>Si vous créez un compte, protégez vos identifiants et prévenez-nous si vous pensez que quelqu’un d’autre l’a utilisé. Vous êtes responsable de l’activité de votre compte. Nous pouvons suspendre ou fermer les comptes qui enfreignent ces conditions. Vous pouvez supprimer votre compte à tout moment depuis ses paramètres.</p>

<h2>Résultats fournis « en l’état »</h2>
<p>Nous faisons tout pour que les outils soient exacts, mais les conversions, calculs, valeurs générées et autres résultats peuvent contenir des erreurs. Vérifiez les résultats importants avant de vous y fier, en particulier pour des décisions financières, juridiques, médicales, de sécurité ou de sécurité informatique. Les valeurs des générateurs, comme les mots de passe et les identifiants, sont produites par votre navigateur ; à vous de juger si elles répondent à vos exigences de sécurité.</p>
<p>Le site et ses outils sont fournis « en l’état » et « selon disponibilité », sans garantie d’aucune sorte, expresse ou implicite, notamment d’exactitude, d’adéquation à un usage particulier et d’absence de contrefaçon.</p>

<h2>Limitation de responsabilité</h2>
<p>Dans toute la mesure permise par la loi, {{ config('app.name') }} ne saurait être tenu responsable des dommages indirects, accessoires, spéciaux, consécutifs ou punitifs, ni de toute perte de données, de bénéfices ou de revenus résultant de votre utilisation du site ou de ses outils, ou de l’impossibilité de les utiliser. Rien dans ces conditions ne limite une responsabilité qui ne peut être limitée en vertu de la loi applicable.</p>

<h2>Notre contenu</h2>
<p>Le design, les textes, le code et la marque du site appartiennent à {{ config('app.name') }} et à ses concédants. Vous pouvez créer un lien vers n’importe quelle page du site.</p>

<h2>Liens et services tiers</h2>
<p>Le site peut renvoyer vers d’autres sites web et utilise des services tiers décrits dans notre <a href="{{ route('site.privacy') }}">Politique de confidentialité</a>. Nous ne sommes pas responsables du contenu ni des pratiques des autres sites.</p>

<h2>Modifications</h2>
<p>Nous pouvons modifier le site, ajouter ou retirer des outils et mettre à jour ces conditions. Lors d’une mise à jour, nous modifierons la date de « Dernière mise à jour » en haut de la page. Continuer à utiliser le site après une modification vaut acceptation des conditions mises à jour.</p>

<h2>Contact</h2>
<p>Des questions sur ces conditions ? Écrivez à <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Si une traduction de ces conditions diffère de la version anglaise, la version anglaise prévaut.</p>
