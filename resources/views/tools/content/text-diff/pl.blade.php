{{-- text-diff page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sprawdź, co zmieniło się między dwoma tekstami</h2>
<p>Porównaj dwie wersje umowy, artykułu, listy lub fragmentu kodu. Dodane i usunięte wiersze są kolorowane, a dokładne słowa, które się zmieniły, wyróżnione.</p>

<h2>Jak porównać dwa teksty</h2>
<ol>
    <li>Wklej pierwszą wersję w polu <strong>Tekst oryginalny</strong>.</li>
    <li>Wklej drugą wersję w polu <strong>Tekst zmieniony</strong>.</li>
    <li>Włącz opcję <strong>Ignoruj wielkość liter</strong> lub <strong>Ignoruj spacje</strong>, aby ukryć drobne różnice.</li>
    <li>Przejrzyj wynik lub pobierz go jako plik .diff.</li>
</ol>

<h2>Jak czytać wynik</h2>
<table>
    <thead>
        <tr><th>Znak</th><th>Znaczenie</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>Wiersz występuje tylko w tekście oryginalnym</td></tr>
        <tr><td><code>+</code></td><td>Wiersz występuje tylko w tekście zmienionym</td></tr>
        <tr><td>Brak znaku</td><td>Wiersz występuje w obu tekstach</td></tr>
    </tbody>
</table>
<p>Wiersz, który został zmieniony, pojawia się dwa razy: raz jako usunięty i raz jako dodany. Liczby po lewej stronie to numery tego wiersza w każdym z tekstów.</p>
