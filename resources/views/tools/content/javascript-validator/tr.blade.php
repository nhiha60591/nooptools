{{-- javascript-validator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JavaScript sözdizimini kontrol edin</h2>
<p>Eksik bir parantez ya da virgül tüm bir sayfayı bozabilir. Bir betik, bir bileti ya da JavaScript ile yazılmış bir yapılandırma dosyasından parça yapıştırın ve sözdiziminin tam olarak nerede bozulduğunu görün.</p>

<h2>Bununla neler yapabilirsiniz?</h2>
<ul>
    <li>Sınıflar, async/await, isteğe bağlı zincirleme ve modüller dahil modern JavaScript kodunu kontrol edin.</li>
    <li>Modülleri (import/export) otomatik algılayın ya da Modül veya Betik seçimini kendiniz yapın.</li>
    <li>Satırı, sütunu ve hatanın yerini gösteren işaretçiyi görün.</li>
    <li>Güvenli kalın: kod yalnızca çözümlenir, asla çalıştırılmaz.</li>
</ul>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li>Giriş bölmesine JavaScript kodunu yapıştırın ya da bir <code>.js</code> dosyası açın.</li>
    <li>Kaynak türünü Otomatik olarak bırakın ya da Modül veya Betik seçin.</li>
    <li>Bildirilen satırdaki hatayı düzeltin ve yeniden kontrol edin.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />
