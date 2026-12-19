{{-- about page content (tr). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }}, günlük işler için küçük ve ücretsiz araçlardan oluşan bir koleksiyondur: kodu biçimlendirme ve doğrulama, birim, renk ve tarih dönüştürme, verileri kodlama ve çözme, test değerleri üretme ve metinleri düzenleme.</p>
<p>{{ config('app.name') }} (Noop Tools olarak da yazılır) bağımsız bir projedir. nopTools veya nopCommerce ile bağlantısı yoktur.</p>

<h2>Yolunuza çıkmamak için tasarlandı</h2>
<ul>
    <li><strong>Hızlı.</strong> Her araç anında açılır ve siz yazarken güncellenir. Kurulacak bir şey ya da açılacak bir hesap yok.</li>
    <li><strong>Ücretsiz.</strong> Tüm araçlar ücretsizdir ve kullanım sınırı yoktur.</li>
    <li><strong>Birçok dilde.</strong> Site {{ count(config('app.supported_locales')) }} dile çevrildi; böylece daha fazla kişi onu kendi dilinde kullanabilir.</li>
</ul>

<h2>Tasarımdan gelen gizlilik</h2>
<p>Araçlar tamamen tarayıcınızda çalışır. Girdiğiniz metin, dosya ve değerler kendi cihazınızda işlenir ve sunucularımıza asla yüklenmez. Bu sayede araçları kod, günlük kayıtları ve paylaşmak istemediğiniz diğer verilerle güvenle kullanabilirsiniz.</p>
<p>Hangi araçların faydalı olduğunu öğrenmek için Google Analytics kullanıyoruz; yasanın gerektirdiği yerlerde yalnızca onayınızla. <a href="{{ route('site.privacy') }}">Gizlilik Politikası</a> tam olarak neyin toplandığını açıklar.</p>

<h2>Bize ulaşın</h2>
<p>Bir hata mı buldunuz, kötü bir çeviri mi gördünüz ya da yeni bir araç fikriniz mi var? <a href="{{ route('site.contact') }}">İletişim sayfasından</a> bize yazın.</p>
