{{-- terms page content (tr). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Bu koşullar {{ config('app.name') }} (“site”) ve araçlarını kullanımınız için geçerlidir. Siteyi kullanarak bu koşulları kabul etmiş olursunuz. Kabul etmiyorsanız lütfen siteyi kullanmayın.</p>

<h2>Araçların kullanımı</h2>
<p>Araçlar kişisel ve ticari kullanım için ücretsizdir. Bir araca girdiğiniz içerik ve aracın ürettiği sonuçlar üzerindeki tüm haklar size aittir. Araçlar tarayıcınızda çalıştığı için onlarla işlemeyi seçtiğiniz verilerden siz sorumlusunuz.</p>

<h2>Kabul edilebilir kullanım</h2>
<p>Lütfen şunları yapmayın:</p>
<ul>
    <li>siteyi yasaları çiğnemek veya başkalarının haklarını ihlal etmek için kullanmak;</li>
    <li>siteyi veya altyapısını aksatmaya, aşırı yüklemeye ya da yetkisiz erişmeye çalışmak;</li>
    <li>siteyi kullanılabilirliğini etkileyecek ölçekte kazımak veya kopyalamak ya da sayfalarını kendinizinmiş gibi sunmak.</li>
</ul>

<h2>Hesaplar</h2>
<p>Hesap oluşturursanız giriş bilgilerinizi güvende tutun ve başka birinin kullandığından şüphelenirseniz bize bildirin. Hesabınızdaki etkinliklerden siz sorumlusunuz. Bu koşulları ihlal eden hesapları askıya alabilir veya kapatabiliriz. Hesabınızı istediğiniz zaman hesap ayarlarından silebilirsiniz.</p>

<h2>Sonuçlar olduğu gibi sunulur</h2>
<p>Araçların doğru olması için çok çalışıyoruz, ancak dönüştürmeler, hesaplamalar, üretilen değerler ve diğer sonuçlar hata içerebilir. Özellikle finansal, hukuki, tıbbi, emniyet veya güvenlik kararlarında önemli sonuçlara güvenmeden önce kontrol edin. Parola ve kimlik gibi üreteç değerleri tarayıcınız tarafından oluşturulur; güvenlik gereksinimlerinizi karşılayıp karşılamadığına siz karar verin.</p>
<p>Site ve araçları, doğruluk, belirli bir amaca uygunluk ve hak ihlali olmaması dahil, açık veya zımni hiçbir garanti olmaksızın “olduğu gibi” ve “mevcut olduğu şekliyle” sunulur.</p>

<h2>Sorumluluğun sınırlandırılması</h2>
<p>Yasanın izin verdiği en geniş ölçüde {{ config('app.name') }}, siteyi veya araçlarını kullanmanızdan ya da kullanamamanızdan doğan dolaylı, arızi, özel, sonuç niteliğinde veya cezai zararlardan ya da veri, kâr veya gelir kayıplarından sorumlu değildir. Bu koşullardaki hiçbir şey, geçerli yasaya göre sınırlandırılamayan sorumluluğu sınırlamaz.</p>

<h2>İçeriğimiz</h2>
<p>Sitenin tasarımı, metinleri, kodu ve markası {{ config('app.name') }} ile lisans verenlerine aittir. Sitenin herhangi bir sayfasına bağlantı verebilirsiniz.</p>

<h2>Üçüncü taraf bağlantıları ve hizmetleri</h2>
<p>Site başka web sitelerine bağlantı verebilir ve <a href="{{ route('site.privacy') }}">Gizlilik Politikamızda</a> açıklanan üçüncü taraf hizmetlerini kullanır. Diğer web sitelerinin içeriğinden veya uygulamalarından sorumlu değiliz.</p>

<h2>Değişiklikler</h2>
<p>Siteyi değiştirebilir, araç ekleyip kaldırabilir ve bu koşulları güncelleyebiliriz. Güncellediğimizde üstteki “Son güncelleme” tarihini değiştiririz. Bir değişiklikten sonra siteyi kullanmaya devam etmeniz, güncellenmiş koşulları kabul ettiğiniz anlamına gelir.</p>

<h2>İletişim</h2>
<p>Bu koşullar hakkında sorularınız mı var? <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a> adresine yazın. Bu koşulların bir çevirisi İngilizce sürümden farklıysa İngilizce sürüm geçerlidir.</p>
