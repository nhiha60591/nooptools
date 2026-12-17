{{-- xml-formatter page content (uz). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML'ni formatlash va tekshirish</h2>
<p>Bir qatorli XML'ni tartibli, chiroyli daraxt ko'rinishiga keltiring. Undan API javoblari, SOAP xabarlari, sitemap'lar, RSS lentalari, Android layout'lari yoki Maven fayllari uchun foydalaning.</p>

<h2>Ushbu XML formatlovchi bilan nimalar qila olasiz?</h2>
<ul>
    <li>Ichki elementlarni 2 ta bo'shliq, 4 ta bo'shliq yoki tab bilan suring.</li>
    <li><code>&lt;name&gt;Ada&lt;/name&gt;</code> kabi qisqa elementlarni bir qatorda saqlang.</li>
    <li>Izohlar, CDATA bo'limlari va XML deklaratsiyasini saqlab qoling.</li>
    <li>XML to'g'ri tuzilganligini tekshiring. Xatolar qator va ustunni ko'rsatadi.</li>
    <li>Natijani <code>.xml</code> fayl sifatida yuklab oling.</li>
</ul>

<h2>XML'ni qanday formatlash mumkin</h2>
<ol>
    <li>XML'ni Kiritish oynasiga joylashtiring yoki Faylni ochish tugmasini bosing.</li>
    <li>Surish (indent) turini tanlang.</li>
    <li>Formatlangan XML'ni nusxalang yoki yuklab oling.</li>
</ol>

<h2>To'g'ri tuzilgan XML qisqacha</h2>
<p>To'g'ri tuzilgan XML'da aniq bitta ildiz elementi bo'ladi, har bir teg yopiladi, teglar bir-biriga kesishmasdan joylashadi va atribut qiymatlari qo'shtirnoq ichiga olinadi. Matn ichida <code>&lt;</code> va <code>&amp;</code> belgilari mos ravishda <code>&amp;lt;</code> va <code>&amp;amp;</code> shaklida yozilishi kerak.</p>

<h2>Misol</h2>
<x-tool-example :tool="$tool" />
