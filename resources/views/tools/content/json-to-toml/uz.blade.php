{{-- json-to-toml page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON’dan TOML’ga konvertatsiya qilish</h2>
<p>Konfiguratsiya faylini TOML formatida kerak qilasizmi, lekin ma’lumotlar JSON’da bo‘lsa? Ularni shu yerga joylashtiring. Ichki obyektlar TOML jadvallariga, obyektlar ro‘yxati esa jadvallar massiviga aylanadi.</p>

<h2>Bu yerda nimalar qila olasiz?</h2>
<ul>
    <li>Ichki obyektlarni <code>[jadvallar]</code>ga aylantirish.</li>
    <li>Obyektlar ro‘yxatini <code>[[jadvallar massivi]]</code>ga aylantirish.</li>
    <li>TOML qo‘llab-quvvatlamaydigan null qiymatlarni o‘tkazib yuborish.</li>
    <li>Natijani <code>.toml</code> fayl sifatida yuklab olish.</li>
</ul>

<h2>Qanday ishlatiladi</h2>
<ol>
    <li>Kiritish oynasiga JSON obyektini joylashtiring.</li>
    <li>TOML natijasini tekshiring.</li>
    <li>Uni nusxalang yoki yuklab oling.</li>
</ol>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
