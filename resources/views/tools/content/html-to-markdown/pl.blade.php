{{-- html-to-markdown page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konwertuj HTML na Markdown</h2>
<p>Ten konwerter zamienia HTML na czytelny Markdown. Wklej stronę internetową, szablon e-maila lub eksport z systemu CMS, a otrzymasz Markdown, który możesz wkleić do pliku README, generatora stron statycznych, takiego jak Hugo czy Jekyll, na wiki lub do serwisu z dokumentacją.</p>

<h2>Co można zrobić za pomocą tego konwertera?</h2>
<ul>
    <li>Konwertować nagłówki, akapity, pogrubienia, kursywę, linki, obrazy, cytaty i bloki kodu.</li>
    <li>Zachować zagnieżdżone listy punktowane i numerowane z poprawnym wcięciem.</li>
    <li>Wybrać CommonMark lub GitHub Flavored Markdown (GFM). GFM dodaje tabele, przekreślenie i listy zadań.</li>
    <li>Otworzyć plik .html z komputera, a następnie skopiować wynik lub pobrać go jako plik .md.</li>
    <li>Korzystać z narzędzia w systemach Windows, macOS, Linux, Android i iOS w dowolnej nowoczesnej przeglądarce.</li>
</ul>

<h2>Jak konwertować HTML na Markdown</h2>
<ol>
    <li>Wklej HTML do panelu Wejście lub kliknij Otwórz plik, aby wczytać plik .html.</li>
    <li>Wybierz wariant Markdown: GitHub Flavored dla tabel i list zadań albo CommonMark dla ścisłego standardu.</li>
    <li>Markdown pojawia się w panelu Wyjście w miarę wpisywania.</li>
    <li>Kliknij Kopiuj, aby skopiować wynik, lub Pobierz, aby zapisać go jako plik .md.</li>
</ol>

<h2>Jak to działa?</h2>
<p>Twój HTML jest analizowany przez wbudowany w przeglądarkę parser HTML, ten sam, który wyświetla strony internetowe, dzięki czemu nawet niedoskonały lub niekompletny kod jest odczytywany tak, jak zrobiłaby to przeglądarka. Skrypty, style i formularze są ignorowane, a nic nie jest uruchamiane ani pobierane.</p>
<p>Konwersja odbywa się w całości na Twoim urządzeniu. Twój HTML nigdy nie jest wysyłany na nasze serwery.</p>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />
