{{-- terms page content (sw). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Masharti haya yanahusu matumizi yako ya {{ config('app.name') }} (“tovuti”) na zana zake. Kwa kutumia tovuti, unakubali masharti haya. Ikiwa hukubaliani, tafadhali usitumie tovuti.</p>

<h2>Kutumia zana</h2>
<p>Zana ni bure kwa matumizi binafsi na ya kibiashara. Unabaki na haki zote za maudhui unayoweka kwenye zana na matokeo yake. Kwa kuwa zana zinaendeshwa kwenye kivinjari chako, unawajibika kwa data unayochagua kuchakata nazo.</p>

<h2>Matumizi yanayokubalika</h2>
<p>Tafadhali usi:</p>
<ul>
    <li>tumie tovuti kuvunja sheria au kukiuka haki za wengine;</li>
    <li>jaribu kuvuruga, kuelemea au kufikia bila ruhusa tovuti au miundombinu yake;</li>
    <li>vune au kunakili tovuti kwa kiwango kinachoathiri upatikanaji wake, au kudai kurasa zake kuwa zako.</li>
</ul>

<h2>Akaunti</h2>
<p>Ukifungua akaunti, linda taarifa zako za kuingia na utujulishe ukishuku mtu mwingine ameitumia. Unawajibika kwa shughuli kwenye akaunti yako. Tunaweza kusimamisha au kufunga akaunti zinazokiuka masharti haya. Unaweza kufuta akaunti yako wakati wowote kwenye mipangilio.</p>

<h2>Matokeo yanatolewa kama yalivyo</h2>
<p>Tunajitahidi zana ziwe sahihi, lakini ubadilishaji, hesabu, thamani zinazotengenezwa na matokeo mengine yanaweza kuwa na makosa. Kagua matokeo muhimu kabla ya kuyategemea, hasa kwa maamuzi ya kifedha, kisheria, kitabibu, ya usalama au ya usalama wa mtandao. Thamani kutoka kwa jenereta kama manenosiri na vitambulisho hutengenezwa na kivinjari chako; amua mwenyewe kama zinakidhi mahitaji yako ya usalama.</p>
<p>Tovuti na zana zake zinatolewa “kama zilivyo” na “kama zinavyopatikana”, bila dhamana yoyote, ya wazi au inayodokezwa, ikiwemo dhamana za usahihi, kufaa kwa madhumuni fulani na kutokiuka haki.</p>

<h2>Kikomo cha dhima</h2>
<p>Kwa kiwango cha juu kinachoruhusiwa na sheria, {{ config('app.name') }} haitawajibika kwa hasara zozote zisizo za moja kwa moja, za bahati mbaya, maalum, za matokeo au za adhabu, wala kwa upotevu wa data, faida au mapato unaotokana na matumizi yako, au kushindwa kutumia, tovuti au zana zake. Hakuna kitu katika masharti haya kinachopunguza dhima isiyoweza kupunguzwa chini ya sheria husika.</p>

<h2>Maudhui yetu</h2>
<p>Muundo, maandishi, msimbo na chapa ya tovuti ni mali ya {{ config('app.name') }} na watoa leseni wake. Unaweza kuweka kiungo kwenda ukurasa wowote wa tovuti.</p>

<h2>Viungo na huduma za wahusika wengine</h2>
<p>Tovuti inaweza kuunganisha na tovuti nyingine na hutumia huduma za wahusika wengine zilizoelezwa katika <a href="{{ route('site.privacy') }}">Sera ya Faragha</a>. Hatuwajibiki kwa maudhui au mienendo ya tovuti nyingine.</p>

<h2>Mabadiliko</h2>
<p>Tunaweza kubadilisha tovuti, kuongeza au kuondoa zana na kusasisha masharti haya. Tukisasisha, tutabadilisha tarehe ya “Ilisasishwa mwisho” juu. Kuendelea kutumia tovuti baada ya mabadiliko kunamaanisha unakubali masharti yaliyosasishwa.</p>

<h2>Mawasiliano</h2>
<p>Una maswali kuhusu masharti haya? Tuandikie kwa <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Tafsiri ya masharti haya ikitofautiana na toleo la Kiingereza, toleo la Kiingereza ndilo litakalotumika.</p>
