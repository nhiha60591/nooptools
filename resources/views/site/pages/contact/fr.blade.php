{{-- contact page content (fr). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Nous lisons tous les messages. Le moyen le plus rapide de nous joindre est l’e-mail :</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Que préciser</h2>
<ul>
    <li><strong>Signalement de bug :</strong> l’adresse de l’outil, ce que vous avez saisi, ce que vous attendiez et ce qui s’est passé. Merci de ne rien inclure de sensible.</li>
    <li><strong>Correction de traduction :</strong> la page, la langue et la formulation que vous proposez.</li>
    <li><strong>Idée d’outil :</strong> ce que vous cherchez à faire et comment vous le faites aujourd’hui.</li>
    <li><strong>Demande liée à la vie privée :</strong> l’adresse e-mail de votre compte, si vous en avez un, et ce que vous souhaitez que nous fassions. Consultez la <a href="{{ route('site.privacy') }}">Politique de confidentialité</a> pour connaître vos droits.</li>
</ul>

<p>Nous répondons généralement sous quelques jours ouvrés. Nous pouvons répondre en anglais et utiliser des outils de traduction pour répondre dans d’autres langues.</p>
