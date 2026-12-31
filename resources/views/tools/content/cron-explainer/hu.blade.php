{{-- cron-explainer page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cron ütemezés áttekintése egy pillantással</h2>
<p>Illesszen be egy sort a crontabjából, a paranccsal együtt vagy anélkül. Megjelenik, hogy az egyes mezők mit jelentenek, valamint a következő öt futási időpont. Több sort is hozzáadhat, így egyszerre több ütemezést is ellenőrizhet.</p>

<h2>Gyakori ütemezések</h2>
<table>
    <thead>
        <tr><th>Ütemezés</th><th>Futás</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>5 percenként</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Óránként, pontosan az egész órakor</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>8:30-kor, hétfőtől péntekig</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Éjfélkor, minden hónap első napján</td></tr>
        <tr><td><code>@weekly</code></td><td>Éjfélkor, minden vasárnap</td></tr>
    </tbody>
</table>

<h2>Ellenőrizze a szerver időzónáját</h2>
<p>Az itt látható futási időpontok az Ön időzónáját használják. A cron a szerverét használja, ami gyakran UTC, ezért a feladat az Ön számára más órában futhat le.</p>
