{{-- cron-explainer page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Lisez une planification cron en un coup d'œil</h2>
<p>Collez une ligne de votre crontab, avec ou sans la commande. Vous verrez la signification de chaque champ et les cinq prochaines exécutions. Ajoutez d'autres lignes pour vérifier plusieurs planifications à la fois.</p>

<h2>Planifications courantes</h2>
<table>
    <thead>
        <tr><th>Planification</th><th>Exécution</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Toutes les 5 minutes</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Toutes les heures, pile à l'heure</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>À 8h30, du lundi au vendredi</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>À minuit le premier jour de chaque mois</td></tr>
        <tr><td><code>@weekly</code></td><td>À minuit tous les dimanches</td></tr>
    </tbody>
</table>

<h2>Vérifiez le fuseau horaire du serveur</h2>
<p>Les heures d'exécution affichées ici utilisent votre propre fuseau horaire. Cron utilise celui du serveur, souvent UTC, donc la tâche peut s'exécuter à une autre heure pour vous.</p>
