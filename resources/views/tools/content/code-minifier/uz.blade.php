{{-- code-minifier page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kichikroq fayllar, tezroq sahifalar</h2>
<p>Izohlar va chekinishlar odamlarga kodni o'qishda yordam beradi, brauzerlarga esa ular kerak emas. Ularni olib tashlash fayllar hajmini kamaytiradi, ya'ni yuklab olinadigan ma'lumot ham kamayadi.</p>

<h2>Kodni qanday kichraytirish mumkin</h2>
<ol>
    <li>HTML, CSS yoki JavaScript'ni tanlang.</li>
    <li>Kodingizni joylashtiring yoki fayl oching.</li>
    <li>Natijani nusxalang yoki yuklab oling. Hajmlar har bir oynaning ostida ko'rsatiladi.</li>
</ol>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />

<h2>Nimalar saqlanadi</h2>
<ul>
    <li><code>&lt;pre&gt;</code> va <code>&lt;textarea&gt;</code> ichidagi matn, chunki u yerda bo'shliqlar ko'rinib turadi</li>
    <li><code>/*!</code> bilan boshlanadigan litsenziya izohlari</li>
    <li>HTML sahifa ichidagi uslublar va skriptlar, ular ham kichraytiriladi</li>
</ul>
