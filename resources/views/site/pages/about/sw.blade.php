{{-- about page content (sw). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} ni mkusanyiko wa zana ndogo za bure kwa kazi za kila siku: kupanga na kuthibitisha msimbo, kubadilisha vipimo, rangi na tarehe, kusimba na kusimbua data, kutengeneza thamani za majaribio na kusafisha maandishi.</p>
<p>{{ config('app.name') }} (pia huandikwa Noop Tools) ni mradi huru. Hauhusiani na nopTools wala nopCommerce.</p>

<h2>Zimeundwa zisikusumbue</h2>
<ul>
    <li><strong>Haraka.</strong> Kila zana inafunguka papo hapo na kusasishwa unapoandika. Hakuna cha kusakinisha wala akaunti ya kufungua.</li>
    <li><strong>Bure.</strong> Zana zote ni bure, bila kikomo cha matumizi.</li>
    <li><strong>Kwa lugha nyingi.</strong> Tovuti imetafsiriwa katika lugha {{ count(config('app.supported_locales')) }} ili watu wengi zaidi waitumie kwa lugha yao.</li>
</ul>

<h2>Faragha tangu mwanzo</h2>
<p>Zana zinaendeshwa kikamilifu kwenye kivinjari chako. Maandishi, faili na thamani unazoweka huchakatwa kwenye kifaa chako na hazipakiwi kamwe kwenye seva zetu. Kwa hiyo unaweza kuzitumia kwa usalama na msimbo, kumbukumbu na data nyingine usiyotaka kushiriki.</p>
<p>Tunatumia Google Analytics, kwa idhini yako tu pale sheria inapohitaji, ili kujua zana zipi zina manufaa. <a href="{{ route('site.privacy') }}">Sera ya Faragha</a> inaeleza hasa kinachokusanywa.</p>

<h2>Wasiliana nasi</h2>
<p>Umepata hitilafu, tafsiri mbovu au una wazo la zana mpya? Tuambie kupitia <a href="{{ route('site.contact') }}">ukurasa wa mawasiliano</a>.</p>
