{{-- base64 page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Base64 kodlama ve çözme</h2>
<p>Base64, her türlü veriyi yalnızca harfler, rakamlar, <code>+</code> ve <code>/</code> kullanarak yazar; böylece e-posta, JSON, URL ve HTTP başlıklarında güvenle taşınabilir. Bu aracı metni Base64'e kodlamak veya bir Base64 dizisini tekrar metne çözmek için kullanın.</p>

<h2>Bu araçla neler yapabilirsiniz?</h2>
<ul>
    <li>Metni Base64'e kodlayın ve Base64'ü metne çözün; aksanlı harfler, emoji ve Latin dışı yazılarla tam UTF-8 desteği.</li>
    <li>URL'ler ve JWT'ler için, <code>+</code> ve <code>/</code> yerine <code>-</code> ve <code>_</code> kullanan URL güvenli sürümü kullanın.</li>
    <li>Az önce kodladığınızı çözmek ya da tersini yapmak için Değiştir'e tıklayın.</li>
</ul>

<h2>Base64 nasıl kodlanır veya çözülür</h2>
<ol>
    <li>Metninizi ya da Base64 dizinizi Girdi bölmesine yapıştırın.</li>
    <li>Kodla veya Çöz seçeneğini seçin; gerekirse URL güvenli seçeneğini açın.</li>
    <li>Sonucu kopyalayın.</li>
</ol>

<h2>Base64 şifreleme değildir</h2>
<p>Base64'ü herkes çözebilir; bu yüzden parolaları veya gizli bilgileri gizlemek için asla kullanmayın. Ayrıca verinin boyutunu yaklaşık üçte bir oranında büyütür: her 3 bayt 4 karaktere dönüşür.</p>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />
