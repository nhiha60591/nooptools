{{-- yaml-formatter page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Güvenebileceğiniz düzenli YAML</h2>
<p>YAML girintiye dayanır, bu yüzden yanlış yerleştirilmiş tek bir boşluk bile bir yapılandırma dosyasını bozabilir. Bu araç dosyayı kontrol eder ve hiçbir değeri değiştirmeden eşit girintiyle yeniden yazar.</p>

<h2>YAML nasıl biçimlendirilir</h2>
<ol>
    <li>YAML'ınızı yapıştırın veya bir dosya açın.</li>
    <li>2 veya 4 boşluk seçin.</li>
    <li>Anahtarların alfabetik sırada olmasını istiyorsanız <strong>Anahtarları sırala</strong> seçeneğini açın.</li>
    <li>Sonucu kopyalayın veya indirin. Dosyada bir hata varsa satır ve sütun numarasını görürsünüz.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

<h2>Sık yapılan YAML hataları</h2>
<ul>
    <li>Boşluk yerine sekme (tab) kullanmak</li>
    <li>İki noktadan sonra boşluk bırakmamak, örneğin <code>name:Demo</code></li>
    <li><code>1.10</code> gibi bir sürüm numarasını tırnak olmadan yazmak; birçok program bunu 1.1 sayısı olarak okur</li>
</ul>
