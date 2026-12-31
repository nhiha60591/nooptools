{{-- favicon-generator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tüm site simgeleriniz tek bir görselden</h2>
<p>Favicon, tarayıcı sekmelerinde ve yer imlerinde görünen küçük simgedir. Telefonlar ve arama sonuçları ise bunun daha büyük sürümlerini kullanır. Bu araç hepsini tek seferde oluşturur.</p>

<h2>Sitenize favicon nasıl eklenir?</h2>
<ol>
    <li>Görselinizi Girdi bölmesine sürükleyip bırakın veya tıklayarak bir dosya seçin.</li>
    <li>Site adınızı yazın. Saydamlık istemiyorsanız bir arka plan rengi seçin.</li>
    <li>İndir düğmesine tıklayın ve indirilen dosyayı arşivden çıkarın.</li>
    <li>Simgeleri web sitenizin ana klasörüne yükleyin.</li>
    <li>HTML kodunu her sayfada <code>&lt;head&gt;</code> içine yapıştırın.</li>
</ol>

<h2>Her dosya ne işe yarar?</h2>
<table>
    <thead>
        <tr><th>Dosya</th><th>Kullanıldığı yer</th></tr>
    </thead>
    <tbody>
        <tr><td><code>favicon.ico</code></td><td>Tarayıcı sekmeleri, yer imleri ve eski tarayıcılar</td></tr>
        <tr><td><code>favicon-16x16.png</code>, <code>favicon-32x32.png</code></td><td>Tarayıcı sekmeleri</td></tr>
        <tr><td><code>apple-touch-icon.png</code></td><td>iPhone ve iPad ana ekranı</td></tr>
        <tr><td><code>icon-192.png</code>, <code>icon-512.png</code></td><td>Android ana ekranı</td></tr>
        <tr><td><code>site.webmanifest</code></td><td>Android'e hangi simgelerin kullanılacağını bildirir</td></tr>
    </tbody>
</table>

<h2>Saydam mı olsun, olmasın mı?</h2>
<p>Saydam bir simge tarayıcı sekmelerinde iyi görünür. iPhone'da ise saydam alanlar siyah olur. Bu sizin için önemliyse bir arka plan rengi seçin.</p>
