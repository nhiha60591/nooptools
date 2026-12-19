{{-- about page content (fr). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} est une collection de petits outils gratuits pour les tâches du quotidien : formater et valider du code, convertir des unités, des couleurs et des dates, encoder et décoder des données, générer des valeurs de test et nettoyer du texte.</p>
<p>{{ config('app.name') }} (également écrit Noop Tools) est un projet indépendant. Il n'est pas affilié à nopTools ni à nopCommerce.</p>

<h2>Conçus pour ne pas vous gêner</h2>
<ul>
    <li><strong>Rapides.</strong> Chaque outil s’ouvre instantanément et se met à jour pendant que vous tapez. Rien à installer, aucun compte à créer.</li>
    <li><strong>Gratuits.</strong> Tous les outils sont gratuits, sans limite d’utilisation.</li>
    <li><strong>Disponibles dans de nombreuses langues.</strong> Le site est traduit en {{ count(config('app.supported_locales')) }} langues pour que davantage de personnes puissent l’utiliser dans leur propre langue.</li>
</ul>

<h2>Confidentiel par conception</h2>
<p>Les outils fonctionnent entièrement dans votre navigateur. Le texte, les fichiers et les valeurs que vous saisissez sont traités sur votre propre appareil et ne sont jamais envoyés à nos serveurs. Vous pouvez donc les utiliser sans crainte avec du code, des journaux et d’autres données que vous préférez garder pour vous.</p>
<p>Nous utilisons Google Analytics, uniquement avec votre consentement lorsque la loi l’exige, pour savoir quels outils sont utiles. La <a href="{{ route('site.privacy') }}">Politique de confidentialité</a> explique précisément ce qui est collecté.</p>

<h2>Nous contacter</h2>
<p>Vous avez trouvé un bug, repéré une mauvaise traduction ou vous avez une idée d’outil ? Dites-le-nous sur la <a href="{{ route('site.contact') }}">page de contact</a>.</p>
