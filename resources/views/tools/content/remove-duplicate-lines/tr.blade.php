{{-- remove-duplicate-lines page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Herhangi bir listeyi saniyeler içinde temizleyin</h2>
<p>E-postaları, anahtar kelimeleri, isimleri veya günlük satırlarını yapıştırın; her biri yalnızca bir kez kalsın. Sıra değişmez.</p>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

<h2>Hangi seçenekleri kullanmalısınız?</h2>
<ul>
    <li><strong>Büyük/küçük harf farkını yoksay</strong>, Anna ile ANNA'yı aynı satır sayar.</li>
    <li><strong>Satırları kırp</strong>, baştaki ve sondaki boşlukları siler. Kopyalanan listelerde yinelenen satırlar çoğu zaman bu boşluklar yüzünden fark edilmez.</li>
    <li><strong>Boş satırları kaldır</strong>, boş satırları da siler. Aksi halde boş satırlar korunur.</li>
</ul>
