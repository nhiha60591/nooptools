{{-- privacy page content (tr). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Bu politika, {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} sitesini (“site”) kullandığınızda {{ config('app.name') }}’in (“biz”) hangi bilgileri topladığını, neden topladığını ve hangi seçeneklere sahip olduğunuzu açıklar.</p>

<h2>Kısaca</h2>
<ul>
    <li>Araçlar tarayıcınızda çalışır. <strong>Bir araca yazdığınız, yapıştırdığınız veya açtığınız her şey cihazınızda işlenir ve sunucularımıza asla gönderilmez.</strong></li>
    <li>Yasanın gerektirdiği yerlerde onayınızla, ziyaretleri saymak ve hangi araçların kullanıldığını görmek için Google Analytics kullanırız.</li>
    <li>Hesap oluşturursanız, hesabı yönetmek için gereken bilgileri saklarız.</li>
    <li>Kişisel bilgilerinizi satmayız.</li>
</ul>

<h2>Araçlara girdiğiniz veriler</h2>
<p>Bir araca girdiğiniz metin, dosya, görsel ve ayarlar tarayıcınızda çalışan kod tarafından işlenir. Bunları yüklemez, saklamaz veya kaydetmeyiz. Bazı araçlar son girdinizi veya tercihlerinizi tarayıcının yerel depolamasında tutar, böylece geri döndüğünüzde hâlâ oradadır; bunları istediğiniz zaman tarayıcı ayarlarından silebilirsiniz.</p>

<h2>Otomatik olarak toplanan bilgiler</h2>
<h3>Sunucu kayıtları</h3>
<p>Çoğu web sitesi gibi barındırma altyapımız da IP adresiniz, tarayıcı türünüz, istenen sayfa ve isteğin zamanı gibi temel istek bilgilerini kaydeder. Bunları siteyi güvenli ve çalışır tutmak için kullanır, yalnızca bu amaçlar için gerektiği süre saklarız.</p>

<h3>Analiz</h3>
<p>Sitenin nasıl kullanıldığını anlamak için Google Tag Manager üzerinden yüklenen Google Analytics’i kullanırız: örneğin hangi sayfaların ziyaret edildiği, ziyaretçilerin yaklaşık olarak nereden geldiği ve ne tür cihaz kullandıkları. Bu, hangi araçları geliştireceğimize karar vermemize yardımcı olur. Google Analytics, araçlara girdiğiniz içeriği almaz.</p>
<p>Avrupa Ekonomik Alanı, Birleşik Krallık ve İsviçre’deki ziyaretçiler, çerez bannerımızda kabul etmedikçe analiz çerezleriyle izlenmez. Herkes bannerda analiz çerezlerini kabul edebilir veya reddedebilir ve seçimini daha sonra alt bilgideki “Çerez ayarları” bağlantısıyla değiştirebilir. Analiz çerezleri reddedildiğinde Google, sizi tanımlamayan çerezsiz temel sinyaller almaya devam edebilir. <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">Google’ın, hizmetlerini kullanan sitelerden gelen bilgileri nasıl kullandığı</a> hakkında daha fazla bilgi edinin.</p>

<h2>Çerezler ve yerel depolama</h2>
<table>
    <thead>
        <tr><th>Ad</th><th>Amaç</th><th>Tür</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Seçtiğiniz dili hatırlar</td><td>Gerekli</td></tr>
        <tr><td>Oturum ve <code>XSRF-TOKEN</code></td><td>Oturumunuzu açık tutar ve formları sahteciliğe karşı korur</td><td>Gerekli</td></tr>
        <tr><td>Görünüm, çerez tercihi ve araç ayarları (yerel depolama)</td><td>Karanlık modu, çerez tercihinizi ve araç tercihlerinizi hatırlar</td><td>Gerekli</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: ziyaretçileri ve oturumları ayırt eder</td><td>Analiz, gerektiğinde yalnızca onayla</td></tr>
    </tbody>
</table>

<h2>Hesaplar</h2>
<p>Tüm araçları hesap olmadan kullanabilirsiniz. Kaydolursanız adınızı, e-posta adresinizi, güvenli şekilde karma (hash) uygulanmış parolanızı ve etkinleştirirseniz iki adımlı doğrulama ile geçiş anahtarı bilgilerinizi saklarız. Bu bilgileri yalnızca hesabınızı sağlamak, güvende tutmak ve e-posta doğrulama ile parola sıfırlama gibi hesapla ilgili mesajlar göndermek için kullanırız. Hesabınızı istediğiniz zaman hesap ayarlarından silebilirsiniz; bu bilgiler de silinir.</p>

<h2>Hukuki dayanaklar</h2>
<p>GDPR, KVKK veya benzeri yasaların geçerli olduğu yerlerde, analiz çerezleri için onayınıza, hesaplar için sizinle yaptığımız sözleşmenin ifasına, sunucu kayıtları ve gerekli çerezler için ise siteyi güvenli ve çalışır tutmaktaki meşru menfaatimize dayanırız.</p>

<h2>Paylaşım</h2>
<p>Bilgileri yalnızca siteyi işletmemize yardımcı olan hizmet sağlayıcılarla, örneğin barındırma sağlayıcımız, e-posta gönderim hizmetimiz ve analiz için Google ile ve yalnızca hizmetlerini sunmaları için gerektiği ölçüde paylaşırız. Yasa gerektirirse bilgileri açıklayabiliriz. Kişisel bilgileri satmaz veya kiralamayız. Bazı sağlayıcılar verileri ülkeniz dışında, geçerli yasanın gerektirdiği güvencelerle işleyebilir.</p>

<h2>Saklama süresi</h2>
<p>Hesap bilgileri, hesabınızı silene kadar saklanır. Sunucu kayıtları güvenlik ve sorun giderme için sınırlı bir süre saklanır. Analiz verileri, Google Analytics’te ayarlanan saklama süresine göre tutulur.</p>

<h2>Haklarınız</h2>
<p>Yaşadığınız yere bağlı olarak kişisel bilgilerinize erişme, bunları düzeltme, silme veya dışa aktarma, kullanımına itiraz etme veya kısıtlama ve onayınızı istediğiniz zaman geri çekme haklarına sahip olabilirsiniz. Ayrıca yerel veri koruma otoritesine şikâyette bulunabilirsiniz. Talepte bulunmak için <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a> adresine yazın.</p>

<h2>Çocuklar</h2>
<p>Site 13 yaşından küçük çocuklara, yerel yasanın daha yüksek bir yaş belirlediği yerlerde 16 yaşından küçüklere yönelik değildir ve onların kişisel bilgilerini bilerek toplamayız. Hesaplar onlara yönelik değildir.</p>

<h2>Bu politikadaki değişiklikler</h2>
<p>Site değiştikçe bu politikayı güncelleyebiliriz. Üstteki “Son güncelleme” tarihini değiştiririz ve önemli değişikliklerde sizi bilgilendirmek için makul çaba gösteririz.</p>

<h2>İletişim</h2>
<p>Bu politika hakkında sorularınız mı var? <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a> adresine yazın. Bu politikanın bir çevirisi İngilizce sürümden farklıysa İngilizce sürüm geçerlidir.</p>
