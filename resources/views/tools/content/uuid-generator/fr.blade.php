{{-- uuid-generator page content (fr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Générer des UUID et des ULID</h2>
<p>Créez des identifiants uniques pour vos lignes de base de données, ressources d'API, fichiers et données de test. Générez-en jusqu'à 500 d'un coup et copiez-les sous forme de liste, un par ligne.</p>

<h2>Que pouvez-vous faire avec ce générateur ?</h2>
<ul>
    <li>Générer des UUID v4 aléatoires, des UUID v7 ordonnés dans le temps ou des ULID.</li>
    <li>Créer de 1 à 500 identifiants à la fois, en minuscules ou en majuscules.</li>
    <li>Obtenir des identifiants issus du générateur de nombres aléatoires sécurisé de votre navigateur.</li>
</ul>

<h2>Comment générer des UUID</h2>
<ol>
    <li>Choisissez le type et le nombre d'identifiants souhaités.</li>
    <li>Cliquez sur Générer pour obtenir une nouvelle série.</li>
    <li>Copiez la liste ou téléchargez-la sous forme de fichier texte.</li>
</ol>

<h2>UUID v4, UUID v7 ou ULID ?</h2>
<table>
    <thead><tr><th>Type</th><th>Exemple</th><th>Idéal pour</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Usage général, quand l'ordre n'a pas d'importance</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Clés primaires de base de données : les nouveaux identifiants se classent après les anciens, ce qui garde les index rapides</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>Identifiants courts et triables, faciles à lire et à utiliser dans les URL</td></tr>
    </tbody>
</table>
