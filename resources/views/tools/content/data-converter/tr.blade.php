{{-- data-converter page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON, YAML, XML ve CSV arasında dönüştürme</h2>
<p>Bir betik yazmadan veriyi formatlar arasında taşıyın. Bir JSON API yanıtını yapılandırma dosyası için YAML'a, bir CSV dışa aktarımını uygulamanız için JSON'a ya da bir XML beslemesini üzerinde çalışabileceğiniz JSON'a çevirin.</p>

<h2>Bu dönüştürücüyle neler yapabilirsiniz?</h2>
<ul>
    <li>JSON, YAML, XML ve CSV arasında her yönde dönüştürme yapın.</li>
    <li>Çıktıyı girdiye geri çevirip yönü tersine çevirmek için Değiş'e tıklayın.</li>
    <li>CSV ve XML'deki sayıları ve doğru/yanlış değerlerini JSON ve YAML'da gerçek sayı ve boolean değerler olarak alın.</li>
    <li>Bir CSV dosyası hatalı biçimlendirildiğinde satır numarasıyla birlikte açık bir hata görün.</li>
    <li>Sonucu doğru uzantıyla indirin.</li>
</ul>

<h2>Veriyi nasıl dönüştürürsünüz?</h2>
<ol>
    <li>Verinizi Girdi bölmesine yapıştırın ya da Dosya aç'a tıklayın.</li>
    <li>Kaynak ve Hedef formatlarını seçin.</li>
    <li>Sonucu kopyalayın ya da indirin.</li>
</ol>

<h2>Hangi formatı kullanmalıyım?</h2>
<table>
    <thead><tr><th>Format</th><th>En uygun kullanım</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API'ler ve web uygulamaları</td></tr>
        <tr><td>YAML</td><td>Docker Compose, Kubernetes ve CI işlem hatları gibi insanların düzenlediği yapılandırma dosyaları</td></tr>
        <tr><td>XML</td><td>Eski API'ler, beslemeler ve öznitelik içeren belgeler</td></tr>
        <tr><td>CSV</td><td>Excel ve Google E-Tablolar gibi elektronik tablolar için tablolar</td></tr>
    </tbody>
</table>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />
