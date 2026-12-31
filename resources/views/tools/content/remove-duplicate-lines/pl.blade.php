{{-- remove-duplicate-lines page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Wyczyść dowolną listę w kilka sekund</h2>
<p>Wklej adresy e-mail, słowa kluczowe, imiona i nazwiska albo wiersze logów, a każdy z nich zostanie tylko raz. Kolejność się nie zmienia.</p>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

<h2>Z jakich opcji warto skorzystać?</h2>
<ul>
    <li><strong>Ignoruj wielkość liter</strong> traktuje Anna i ANNA jako ten sam wiersz.</li>
    <li><strong>Przytnij wiersze</strong> usuwa spacje na początku i na końcu, które w kopiowanych listach często ukrywają duplikaty.</li>
    <li><strong>Usuń puste wiersze</strong> usuwa także puste linie. W przeciwnym razie są zachowywane.</li>
</ul>
