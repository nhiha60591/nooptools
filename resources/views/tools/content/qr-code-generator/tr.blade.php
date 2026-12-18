{{-- qr-code-generator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Herhangi bir metinden QR kod oluşturun</h2>
<p>QR kod, telefon kameralarının okuyabildiği kare biçimli bir barkoddur. Taradığınızda bir web sitesi açılır, bir Wi-Fi ağına bağlanılır, bir kişi kaydedilir veya bir mesaj görüntülenir. İçeriğinizi yazın ya da yapıştırın; QR kod hemen belirir ve indirmeye hazır olur.</p>
<p>Oluşturulan kodlar statiktir: içeriğiniz doğrudan desenin içinde saklanır. Süresi dolmaz, tarama sınırı yoktur ve kullanıcıları bir izleme bağlantısı üzerinden yönlendirmez. Her şey tarayıcınızda oluşturulur; yazdığınız hiçbir şey sunucularımıza gönderilmez.</p>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li>Soldaki alana bir bağlantı yapıştırın veya metninizi yazın. Wi-Fi, kişi bilgisi ve benzeri içerikler için aşağıdaki biçimlerden birini kullanın.</li>
    <li>Baskı ve tasarım araçları için <strong>SVG</strong>, belgeler, sohbetler ve web siteleri için <strong>PNG</strong> seçin.</li>
    <li><strong>Boyut (px)</strong> ve kodun etrafındaki <strong>Kenar boşluğu</strong> değerini ayarlayın.</li>
    <li>Görünümü düzenleyin: <strong>Noktalar</strong>, <strong>Köşeler</strong> ve <strong>Köşe noktaları</strong> şekillerini seçin, <strong>Renk</strong> ile <strong>Arka plan</strong> rengini belirleyin, isterseniz <strong>Logo</strong> ekleyin.</li>
    <li>Görseli kaydetmek için <strong>İndir</strong>'e, SVG kodunu veya PNG veri URL'sini kopyalamak için <strong>Kopyala</strong>'ya tıklayın.</li>
    <li>Yazdırmadan veya paylaşmadan önce kodu telefonunuzla tarayarak deneyin.</li>
</ol>

<h2>QR koda neler koyabilirsiniz?</h2>
<p>Telefonlar bu biçimleri tanır ve ağa bağlanmak ya da numarayı aramak gibi uygun işlemi sunar.</p>
<table>
    <thead>
        <tr><th>Tür</th><th>Girilecek metin</th></tr>
    </thead>
    <tbody>
        <tr><td>Web sitesi</td><td><code>https://example.com</code></td></tr>
        <tr><td>Wi-Fi ağı</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-posta</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Telefon araması</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Kısa mesaj</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Konum</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Kartvizit</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Düz metin</td><td>Herhangi bir dilde herhangi bir metin</td></tr>
    </tbody>
</table>
<p>Wi-Fi için WPA ve WPA2 ağlarında <code>T:WPA</code>, eski ağlarda <code>T:WEP</code>, açık ağlarda ise <code>T:nopass</code> kullanın. Ağ adında veya parolada geçen <code>;</code>, <code>,</code>, <code>:</code> ve <code>\</code> karakterlerinin önüne ters eğik çizgi koyun.</p>

<h2>QR kodunuzun görünümünü düzenleyin</h2>
<table>
    <thead>
        <tr><th>Seçenek</th><th>Seçimler</th></tr>
    </thead>
    <tbody>
        <tr><td>Noktalar</td><td>Kare, Yuvarlatılmış (komşu noktalar birleşerek yumuşak şekiller oluşturur) veya Noktalar (yuvarlak noktalar)</td></tr>
        <tr><td>Köşeler</td><td>Köşelerdeki üç büyük kare için Kare, Yuvarlatılmış veya Daire</td></tr>
        <tr><td>Köşe noktaları</td><td>Her köşe karesinin içindeki nokta için Kare, Yuvarlatılmış veya Daire</td></tr>
        <tr><td>Saydam arka plan</td><td>Arka planı boş bırakır; böylece kodu kendi tasarımınızın üzerine yerleştirebilirsiniz</td></tr>
        <tr><td>Logo</td><td>Cihazınızdan seçtiğiniz bir görsel; ortada küçük bir zemin üzerine yerleştirilir, <strong>Logo boyutu (%)</strong> genişliğini belirler</td></tr>
    </tbody>
</table>
<p>Logo eklediğinizde kod her zaman Yüksek hata düzeltme seviyesini kullanır; böylece logo kodun bir kısmını kapatsa bile okunabilir. Logonuz tarayıcınızda okunur ve hiçbir yere yüklenmez.</p>

<h2>Hata düzeltme seviyeleri</h2>
<p>QR kodlar ek kurtarma verisi saklar; bu sayede kodun bir kısmı zarar görse veya kapansa bile okunabilir. Seviye yükseldikçe kod daha dayanıklı olur, ancak daha yoğun görünür.</p>
<table>
    <thead>
        <tr><th>Seviye</th><th>Kurtarabilir</th><th>En uygun kullanım</th></tr>
    </thead>
    <tbody>
        <tr><td>Düşük</td><td>Yaklaşık %7</td><td>Ekranlarda gösterilen uzun metinler</td></tr>
        <tr><td>Orta</td><td>Yaklaşık %15</td><td>Çoğu kullanım</td></tr>
        <tr><td>Çeyrek</td><td>Yaklaşık %25</td><td>Zamanla yıpranabilecek basılı kodlar</td></tr>
        <tr><td>Yüksek</td><td>Yaklaşık %30</td><td>Küçük baskılar, pürüzlü yüzeyler veya üzerine logo konan kodlar</td></tr>
    </tbody>
</table>

<h2>Her seferinde okunan kodlar için ipuçları</h2>
<ul>
    <li>Güçlü kontrastı koruyun: açık bir arka plan üzerinde koyu bir kod kullanın. Ters renkli veya soluk kodlar birçok telefonda okunmaz.</li>
    <li>Saydam arka planla kullanırken kodu fotoğrafın veya koyu bir rengin üzerine değil, açık renkli, sade bir alana yerleştirin.</li>
    <li>Kodun etrafında en az 4 modül genişliğinde boşluk bırakın. Tarayıcılar kodu bulmak için bu sessiz bölgeye ihtiyaç duyar.</li>
    <li>En az 2 cm (0,8 inç) genişliğinde yazdırın; insanlar uzaktan tarayacaksa daha büyük basın.</li>
    <li>İçerik kısaldıkça kod sadeleşir. İzleme parametreleri içeren uzun bir URL yerine kısa bir bağlantı kullanın.</li>
    <li>Büyük boyutlu baskılarda SVG kullanın; kenarlar keskin kalır.</li>
</ul>
