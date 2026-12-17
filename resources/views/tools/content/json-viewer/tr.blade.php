{{-- json-viewer page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON'u ağaç olarak keşfedin</h2>
<p>Uzun API yanıtlarını ve yapılandırma dosyalarını ham metin olarak okumak zordur. Verinizi buraya yapıştırın ve ağaç yapısında gezinin: yalnızca ilgilendiğiniz kısımları açın, bir anahtar ya da değer arayın ve herhangi bir alanın tam yolunu kopyalayın.</p>

<h2>Bu JSON görüntüleyiciyle neler yapabilirsiniz?</h2>
<ul>
    <li>Nesneleri ve dizileri açıp kapatın ya da her şeyi bir kerede genişletin veya daraltın.</li>
    <li>Her nesne ve dizinin kaç öğe içerdiğini görün, örneğin <code>{4}</code> veya <code>[3]</code>.</li>
    <li>Anahtarlarda ve değerlerde arama yapın. Eşleşmeler vurgulanır ve ağaç bunları gösterecek şekilde açılır.</li>
    <li>Bir satıra tıklayarak kodda hemen kullanabileceğiniz yolunu alın, örneğin <code>$.employees.employee[0].firstName</code>.</li>
    <li>Metin değerlerindeki bağlantıları tek tıklamayla açın.</li>
    <li>Biçimlendirilmiş JSON'u kopyalayın ya da indirin; isterseniz anahtarları sıralı olarak.</li>
</ul>

<h2>JSON nasıl görüntülenir</h2>
<ol>
    <li>JSON'unuzu Girdi bölmesine yapıştırın veya Dosya aç düğmesine tıklayın.</li>
    <li>Sağdaki ağacı inceleyin. Bir düğümü açmak ya da kapatmak için oklara tıklayın.</li>
    <li>Bir anahtar ya da değer bulmak için arama kutusuna yazın.</li>
    <li>Bir satıra tıklayın ve belgede nerede yer aldığını kopyalamak için Yolu kopyala seçeneğini kullanın.</li>
</ol>

<h2>Ağacı okumak</h2>
<table>
    <thead><tr><th>Gösterim</th><th>Anlamı</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>3 anahtarı olan bir nesne.</td></tr>
        <tr><td><code>tags [2]</code></td><td>2 öğesi olan bir dizi. Öğeler 0'dan numaralandırılır.</td></tr>
        <tr><td><code>"text"</code></td><td>Bir metin (string).</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Sırasıyla bir sayı, bir boolean ve boş bir değer.</td></tr>
    </tbody>
</table>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />
