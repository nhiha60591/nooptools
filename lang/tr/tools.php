<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'JSON Biçimlendirici ve Doğrulayıcı Çevrimiçi',
        'description' => 'JSON\'u biçimlendirin, doğrulayın, küçültün ve sıralayın. Hatalar tam satır ve sütunu gösterir.',
        'faq' => [
            [
                'question' => 'JSON\'um bir sunucuya gönderiliyor mu?',
                'answer' => 'Hayır. Biçimlendirme ve doğrulama tamamen tarayıcınızda çalışır.',
            ],
            [
                'question' => 'JSON\'u küçültebilir miyim?',
                'answer' => 'Evet. Tüm boşlukları kaldırmak için Mod\'u Küçült olarak ayarlayın.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz JSON',
            'location' => 'satır :line, sütun :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Görüntüleyici',
        'title' => 'JSON Görüntüleyici Çevrimiçi - JSON\'u Ağaç Olarak İnceleyin',
        'description' => 'JSON\'u daraltılabilir bir ağaç olarak görüntüleyin. Anahtar ve değerlerde arama yapın ve herhangi bir düğümün yolunu kopyalayın.',
        'faq' => [
            [
                'question' => 'JSON\'um bir sunucuya gönderiliyor mu?',
                'answer' => 'Hayır. JSON tamamen tarayıcınızda ayrıştırılır ve ağaç olarak çizilir.',
            ],
            [
                'question' => 'Bir değerin yolunu nasıl alırım?',
                'answer' => 'Ağaçtaki herhangi bir satıra tıklayın. $.users[0].name gibi yolu, kopyalamak için bir düğmeyle birlikte ağacın altında görünür.',
            ],
            [
                'question' => 'Büyük dosyaları açabilir mi?',
                'answer' => 'Evet. Başlangıçta yalnızca ilk seviyeler çizilir, daha derin seviyeler siz açtığınızda çizilir, bu sayede büyük belgeler hızlı kalır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz JSON',
            'location' => 'satır :line, sütun :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Biçimlendirici',
        'title' => 'XML Biçimlendirici ve Güzelleştirici Çevrimiçi',
        'description' => 'XML\'i girintileme tercihinizle güzel biçimde yazdırın ve doğrulayın.',
        'faq' => [
            [
                'question' => 'XML\'imi doğrular mı?',
                'answer' => 'Evet. Tarayıcınızın XML ayrıştırıcısı belgeyi kontrol eder ve ilk hatayı bildirir.',
            ],
            [
                'question' => 'Yorumlar ve CDATA korunuyor mu?',
                'answer' => 'Evet. Yorumlar, CDATA bölümleri ve işleme talimatları olduğu gibi korunur.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Biçimlendirici',
        'title' => 'SQL Biçimlendirici ve Güzelleştirici Çevrimiçi',
        'description' => 'MySQL, PostgreSQL, SQLite, SQL Server ve Oracle için SQL sorgularını biçimlendirin.',
        'faq' => [
            [
                'question' => 'Hangi SQL lehçeleri destekleniyor?',
                'answer' => 'Standart SQL, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) ve Oracle PL/SQL.',
            ],
            [
                'question' => 'Sorgumu çalıştırır mı?',
                'answer' => 'Hayır. Sorgu yalnızca tarayıcınızda yeniden biçimlendirilir ve asla çalıştırılmaz.',
            ],
        ],
        'labels' => [
            'invalid' => 'SQL biçimlendirilemedi',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS ve JS Güzelleştirici',
        'title' => 'HTML, CSS ve JavaScript Güzelleştirici Çevrimiçi',
        'description' => 'Küçültülmüş veya düzensiz HTML, CSS ve JavaScript kodunu güzelleştirin.',
        'faq' => [
            [
                'question' => 'Kod sıkıştırması açılabilir mi?',
                'answer' => 'Evet. Küçültülmüş kodu yapıştırın, okunabilir satırlar halinde yeniden girintilenir.',
            ],
            [
                'question' => 'Kodumun çalışma şeklini değiştirir mi?',
                'answer' => 'Hayır. Yalnızca boşluklar ve satır sonları değişir.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON, YAML, XML ve CSV Dönüştürücü',
        'title' => 'JSON\'u YAML, XML, CSV veya TOML\'a Çevirin (Çevrimiçi)',
        'description' => 'JSON, YAML, XML, CSV ve TOML arasında her yönde veri dönüştürün.',
        'faq' => [
            [
                'question' => 'İç içe geçmiş nesneler CSV\'ye nasıl yazılır?',
                'answer' => 'Her satır bir nesne olmalıdır. İç içe değerler, bulundukları hücreye JSON metni olarak yazılır.',
            ],
            [
                'question' => 'XML, JSON\'a nasıl eşlenir?',
                'answer' => 'Öznitelikler @ ile başlayan anahtarlar olur, tekrarlanan öğeler diziye dönüşür ve karışık metin #text içine yazılır.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Geçersiz giriş',
            'xml_unsupported' => 'XML girdisi için DOMParser destekleyen bir tarayıcı gerekir.',
            'csv_needs_rows' => 'CSV çıktısı için nesnelerden oluşan bir liste gerekir, örneğin [{"id": 1}].',
            'row' => 'satır :row',
            'toml_needs_table' => 'TOML çıktısı için en üst düzeyde bir JSON nesnesi gerekir, örneğin {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown\'dan HTML\'e',
        'title' => 'Canlı Önizlemeli Markdown\'dan HTML\'e Dönüştürücü',
        'description' => 'GitHub uyumlu Markdown\'ı HTML\'e dönüştürün ve sonucu önizleyin.',
        'faq' => [
            [
                'question' => 'Hangi Markdown türü kullanılıyor?',
                'answer' => 'GitHub uyumlu Markdown kullanılır; tablolar, görev listeleri ve kod bloklarını da içerir.',
            ],
            [
                'question' => 'Önizleme güvenli mi?',
                'answer' => 'Evet. Önizleme, betiklerin çalıştırılamadığı bir korumalı alanda gösterilir.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML\'den Markdown\'a',
        'title' => 'HTML\'den Markdown\'a Çevrimiçi Dönüştürücü',
        'description' => 'HTML\'yi tarayıcınızda temiz CommonMark veya GitHub uyumlu Markdown\'a dönüştürün.',
        'faq' => [
            [
                'question' => 'CommonMark ile GFM arasındaki fark nedir?',
                'answer' => 'CommonMark, katı bir Markdown standardıdır. GitHub Flavored Markdown bunun üzerine tablolar, üstü çizili metin ve görev listeleri ekler. CommonMark modunda tablolar ve üstü çizili metin, CommonMark\'ın izin verdiği şekilde HTML olarak korunur.',
            ],
            [
                'question' => 'Betikler ve stiller dönüştürülür mü?',
                'answer' => 'Hayır. Markdown\'ın bunlara karşılık gelen bir öğesi olmadığı için betik, stil ve form öğeleri kaldırılır.',
            ],
            [
                'question' => 'Markdown\'ı tekrar HTML\'e çevirebilir miyim?',
                'answer' => 'Evet. Canlı önizleme de gösteren Markdown\'dan HTML\'e dönüştürücüyü kullanın.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix Zaman Damgası Dönüştürücü',
        'title' => 'Unix Zaman Damgasını Tarihe Dönüştürücü',
        'description' => 'Unix zaman damgalarını tarihlere, tarihleri de zaman damgalarına çevirin; UTC ve kendi saat diliminizde.',
        'faq' => [
            [
                'question' => 'Saniye mi milisaniye mi?',
                'answer' => 'İkisi de. 12 veya daha fazla haneli sayılar milisaniye olarak okunur.',
            ],
            [
                'question' => 'Hangi tarih biçimlerini girebilirim?',
                'answer' => '2026-01-31T09:00:00Z gibi ISO 8601 biçimini ve en yaygın tarih biçimlerinin çoğunu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bir Unix zaman damgası veya tarih girin.',
            'unix_seconds' => 'Unix saniyesi',
            'unix_milliseconds' => 'Unix milisaniye',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Yerel (:zone)',
            'relative' => 'Göreli',
        ],
    ],

    'color-converter' => [
        'name' => 'Renk Dönüştürücü',
        'title' => 'Renk Dönüştürücü: HEX, RGB, HSL ve OKLCH',
        'description' => 'HEX, RGB, HSL ve OKLCH arasında renkleri saydamlık desteğiyle dönüştürün.',
        'faq' => [
            [
                'question' => 'Hangi giriş biçimleri çalışır?',
                'answer' => 'HEX (#rgb, #rrggbb, saydamlık dahil), rgb(), hsl() ve oklch() değerleri; modern veya virgüllü söz dizimiyle.',
            ],
            [
                'question' => 'OKLCH nedir?',
                'answer' => 'Eşit değişikliklerin göze eşit farklı göründüğü bir renk uzayıdır. Tüm modern tarayıcılar tarafından desteklenir.',
            ],
        ],
        'labels' => [
            'invalid' => 'Tanınmayan renk. HEX, rgb(), hsl() veya oklch() kullanın.',
        ],
    ],

    'case-converter' => [
        'name' => 'Büyük/Küçük Harf Dönüştürücü',
        'title' => 'Büyük/Küçük Harf Dönüştürücü: camelCase, snake_case, kebab-case',
        'description' => 'Metni camelCase, PascalCase, snake_case, kebab-case, Başlık Biçimi ve daha fazlasına dönüştürün.',
        'faq' => [
            [
                'question' => 'Birden çok satırı aynı anda dönüştürebilir miyim?',
                'answer' => 'Evet. Her satır ayrı ayrı dönüştürülür.',
            ],
            [
                'question' => 'Kısaltmalar işleniyor mu?',
                'answer' => 'Evet. "getUserByID" ve "HTTPResponse" doğru kelimelere ayrılır.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 Kodlama ve Çözme',
        'title' => 'Base64 Kodlayıcı ve Çözücü Çevrimiçi',
        'description' => 'Metni Base64\'e kodlayın veya Base64\'ü metne çözün; tam UTF-8 desteğiyle.',
        'faq' => [
            [
                'question' => 'URL güvenli Base64 nedir?',
                'answer' => 'Base64\'teki + ve / yerine - ve _ kullanır ve = dolgusunu kaldırır; böylece URL\'lerde kullanılabilir.',
            ],
            [
                'question' => 'Emoji ve aksanlı harfleri destekliyor mu?',
                'answer' => 'Evet. Metin önce UTF-8 olarak kodlanır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz Base64 veya sonuç UTF-8 metni değil.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL Kodlama ve Çözme',
        'title' => 'URL Kodlayıcı ve Çözücü Çevrimiçi',
        'description' => 'URL\'leri ve sorgu dizesi değerlerini yüzde kodlamasıyla kodlayın veya çözün.',
        'faq' => [
            [
                'question' => 'URL bileşeni mi yoksa tam URL mi?',
                'answer' => 'URL bileşeni, / ? & = gibi karakterleri de kodlar. Tam URL ise bu karakterleri korur, böylece URL çalışmaya devam eder.',
            ],
            [
                'question' => '+ işareti boşluk olarak çözülüyor mu?',
                'answer' => 'Evet, bir URL bileşeni çözülürken, HTML form verilerinde olduğu gibi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz yüzde kodlaması :line. satırda.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT Çözücü',
        'title' => 'JWT Çözücü: JSON Web Token İddialarını Okuyun',
        'description' => 'Bir JSON Web Token\'ın başlığını, yükünü ve son kullanma tarihini okumak için çözün.',
        'faq' => [
            [
                'question' => 'Belirteci buraya yapıştırmak güvenli mi?',
                'answer' => 'Belirteç yalnızca tarayıcınızda çözümlenir. Yine de canlı üretim belirteçlerini paylaşmaktan kaçının.',
            ],
            [
                'question' => 'İmzayı doğrular mı?',
                'answer' => 'Hayır. Doğrulama için gizli anahtar ya da genel anahtar gerekir; bu anahtarların sunucunuzdan asla çıkmaması gerekir.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bir JWT, noktalarla ayrılmış üç bölümden oluşur.',
            'invalid_part' => '":part" bölümü çözümlenemedi.',
            'header' => 'Başlık',
            'payload' => 'Yük',
            'claims' => 'Zaman bilgileri',
            'issued_at' => 'Düzenlenme zamanı',
            'not_before' => 'Bundan önce geçerli değil',
            'expires_at' => 'Son kullanma tarihi',
            'expired' => 'süresi dolmuş',
            'not_expired' => 'hâlâ geçerli',
            'signature_note' => 'İmza doğrulanmadı: doğrulama için gizli anahtar ya da genel anahtar gerekir.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID ve ULID Üretici',
        'title' => 'UUID v4, UUID v7 ve ULID Üretici',
        'description' => 'Rastgele UUID v4, zaman sıralı UUID v7 ve ULID değerlerini toplu olarak üretin.',
        'faq' => [
            [
                'question' => 'Hangi sürümü kullanmalıyım?',
                'answer' => 'UUID v7 ve ULID, oluşturulma zamanına göre sıralanır; bu da veritabanı anahtarları için uygundur. UUID v4 tamamen rastgeledir.',
            ],
            [
                'question' => 'Yeterince rastgele mi?',
                'answer' => 'Evet. Tarayıcınızın kriptografik olarak güvenli rastgele sayı üreticisini kullanırlar.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Hash Üretici',
        'title' => 'MD5, SHA-1, SHA-256 ve SHA-512 Hash Üretici',
        'description' => 'Herhangi bir metnin MD5, SHA-1, SHA-256, SHA-384 ve SHA-512 hash değerlerini üretin.',
        'faq' => [
            [
                'question' => 'Bununla parola hash\'leyebilir miyim?',
                'answer' => 'Parolaları düz hash olarak saklamayın. Bunun yerine sunucunuzda bcrypt ya da Argon2 kullanın.',
            ],
            [
                'question' => 'MD5 hâlâ güvenli mi?',
                'answer' => 'Yalnızca sağlama toplamları için. MD5 ve SHA-1, güvenlik amaçlı kullanımlarda kırılmıştır.',
            ],
        ],
        'labels' => [
            'needs_https' => 'SHA hash\'leri güvenli (HTTPS) bağlantı gerektirir. Bu sayfayı HTTPS üzerinden açın.',
        ],
    ],

    'word-counter' => [
        'name' => 'Kelime ve Karakter Sayacı',
        'title' => 'Çevrimiçi Kelime Sayacı ve Karakter Sayacı',
        'description' => 'Herhangi bir dildeki kelimeleri, karakterleri, cümleleri, paragrafları ve okuma süresini sayın.',
        'faq' => [
            [
                'question' => 'Japonca ya da Çince kelimeleri sayar mı?',
                'answer' => 'Evet. Kelimeler, tarayıcınızın dile duyarlı metin bölümleyicisi ile bulunur.',
            ],
            [
                'question' => 'Okuma süresi nasıl hesaplanır?',
                'answer' => 'Dakikada 200 kelime esas alınır ve yukarı yuvarlanır.',
            ],
        ],
        'labels' => [
            'words' => 'Kelimeler',
            'characters' => 'Karakterler',
            'characters_no_spaces' => 'Boşluksuz karakterler',
            'sentences' => 'Cümleler',
            'paragraphs' => 'Paragraflar',
            'lines' => 'Satırlar',
            'reading_time' => 'Okuma süresi',
            'minutes' => ':count dk',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML Görüntüleyici',
        'title' => 'Çevrimiçi XML Görüntüleyici - XML\'i Ağaç Olarak İnceleyin',
        'description' => 'XML\'i öznitelikleri, arama ve düğüm yollarıyla daraltılabilir bir ağaç olarak görüntüleyin. Biçimlendirme ve doğrulama da yapar.',
        'faq' => [
            [
                'question' => 'XML\'im bir sunucuya gönderiliyor mu?',
                'answer' => 'Hayır. XML tarayıcınızda ayrıştırılır ve ağaç olarak çizilir.',
            ],
            [
                'question' => 'Öznitelikler nasıl gösterilir?',
                'answer' => 'Öznitelikler @ ile başlayan anahtarlar olarak görünür, örneğin @id. Alt öğelerle karışık metin #text olarak görünür.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML Görüntüleyici',
        'title' => 'Çevrimiçi HTML Görüntüleyici - HTML\'i Önizleyin ve Düzenleyin',
        'description' => 'HTML\'i yapıştırarak nasıl göründüğünü görün ve düzgün girintilenmiş halini alın. Betikler engellendiğinden önizleme güvenlidir.',
        'faq' => [
            [
                'question' => 'HTML\'imdeki JavaScript çalışır mı?',
                'answer' => 'Hayır. Önizleme, betikleri kapalı olan korumalı bir çerçevedir; bu nedenle yapıştırılan kod çalışamaz ve bu sayfaya erişemez.',
            ],
            [
                'question' => 'HTML\'im yükleniyor mu?',
                'answer' => 'Hayır. Biçimlendirme ve önizleme, ikisi de tarayıcınızda gerçekleşir.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS Doğrulayıcı',
        'title' => 'Çevrimiçi CSS Doğrulayıcı - CSS\'te Hataları Kontrol Edin',
        'description' => 'Bilinmeyen özellikleri, geçersiz değerleri, hatalı seçicileri ve kapatılmamış parantezleri satır numaralarıyla birlikte bulun.',
        'faq' => [
            [
                'question' => 'Doğrulayıcı neyin geçerli olduğuna nasıl karar veriyor?',
                'answer' => 'Tarayıcınızın CSS motoruna danışır. Tarayıcınızın desteklemediği bir özellik ya da değer bildirilir; bu nedenle sonuçlar modern tarayıcılara göre belirlenir.',
            ],
            [
                'question' => 'Satıcı önekli bir özellik neden işaretleniyor?',
                'answer' => '-moz- gibi önekler yalnızca tek bir tarayıcıda çalışır. Mevcut tarayıcınız bunu tanımıyorsa, hâlâ gerekli olup olmadığını kontrol edebilmeniz için listelenir.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tarayıcınız CSS\'i kontrol edemiyor.',
            'missing_colon' => '"özellik: değer" bekleniyordu ancak ":text" bulundu',
            'empty_value' => '":property" özelliğinin değeri yok',
            'unknown_property' => 'Bilinmeyen özellik ":property"',
            'unknown_vendor_property' => '":property" satıcı önekli özelliği bu tarayıcı tarafından desteklenmiyor',
            'invalid_value' => '":property" için geçersiz değer: :value',
            'unknown_at_rule' => 'Bilinmeyen at-kuralı :name',
            'missing_selector' => 'Bir kuralın seçicisi eksik',
            'invalid_selector' => 'Geçersiz seçici ":selector"',
            'unexpected_brace' => 'Açık bloğu olmayan beklenmeyen "}"',
            'unexpected_text' => 'Beklenmeyen metin ":text"',
            'unclosed_block' => 'Burada açılan blok hiç kapatılmamış',
            'valid' => 'Hata bulunamadı.',
            'summary' => ':rules kural ve :declarations bildirim denetlendi.',
            'found' => ':count sorun bulundu',
            'line' => 'Satır :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel\'den HTML Tablosuna',
        'title' => 'Çevrimiçi Excel\'den HTML Tablosu Dönüştürücü',
        'description' => 'Excel veya Google E-Tablolar\'dan hücreleri ya da CSV\'yi yapıştırın, canlı önizlemeli temiz bir HTML tablosu elde edin.',
        'faq' => [
            [
                'question' => 'Bir .xlsx dosyası yükleyebilir miyim?',
                'answer' => 'Doğrudan değil. Excel\'de hücreleri seçin, kopyalayın ve buraya yapıştırın. Ayrıca bir CSV dosyasını da açabilirsiniz.',
            ],
            [
                'question' => 'HTML kaçış karakterlerine dönüştürülüyor mu?',
                'answer' => 'Evet. Hücrelerinizdeki < ve & gibi karakterler kaçış karakterlerine dönüştürülür, böylece tablo yapıştırdığınız içeriği birebir gösterir.',
            ],
        ],
        'labels' => [
            'empty' => 'Satır bulunamadı',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Sayı Tabanı Dönüştürücü',
        'title' => 'Onaltılık\'tan Ondalık\'a, Ondalık\'tan Onaltılık\'a ve İkilik Dönüştürücü',
        'description' => 'Sayıları ondalık, onaltılık, ikilik ve sekizlik arasında dönüştürün. Çok büyük ve negatif sayıları destekler.',
        'faq' => [
            [
                'question' => 'Yazdığım tabanı nasıl anlıyor?',
                'answer' => 'Önek kullanın: onaltılık için 0x, ikilik için 0b, sekizlik için 0o. Önek yoksa yalnızca rakamlar ondalık, A-F harfleri ise onaltılık kabul edilir. Ayrıca Kaynak alanından tabanı da seçebilirsiniz.',
            ],
            [
                'question' => 'Bir boyut sınırı var mı?',
                'answer' => 'Pratikte bir sınır yok. Sayılar büyük tamsayı olarak işlenir, bu yüzden her basamak korunur.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçerli bir sayı değil: :value',
            'decimal' => 'Ondalık',
            'hex' => 'Onaltılık',
            'binary' => 'İkilik',
            'octal' => 'Sekizlik',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM\'den PX\'e Dönüştürücü',
        'title' => 'REM\'den PX\'e ve PX\'den REM\'e Dönüştürücü',
        'description' => 'Herhangi bir temel yazı tipi boyutuyla rem değerlerini px\'e, px değerlerini rem\'e dönüştürün. Tek değerlerde ve tüm CSS bloklarında çalışır.',
        'faq' => [
            [
                'question' => 'Hangi temel yazı tipi boyutunu kullanmalıyım?',
                'answer' => 'Tarayıcılar varsayılan olarak 16px kullanır, yani 1rem = 16px. Siteniz html öğesinde farklı bir yazı tipi boyutu tanımladıysa bunu değiştirin.',
            ],
            [
                'question' => 'CSS yapıştırabilir miyim?',
                'answer' => 'Evet. Metindeki her rem değeri (ters yönde dönüştürürken her px değeri) çevrilir, geri kalan içerik olduğu gibi korunur.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Temel yazı tipi boyutu 0\'dan büyük olmalıdır',
        ],
    ],

    'color-shades' => [
        'name' => 'Renk Tonları Oluşturucu',
        'title' => 'HEX ile Renk Tonları, Açık Tonlar ve Koyu Tonlar Oluşturucu',
        'description' => 'Herhangi bir HEX, RGB veya HSL rengin açık tonlarını, koyu tonlarını ve gri karışımlarını %10 adımlarla oluşturun. Bir renk örneğine tıklayarak kopyalayın.',
        'faq' => [
            [
                'question' => 'Açık ton, koyu ton ve gri ton arasındaki fark nedir?',
                'answer' => 'Açık ton beyaz ekler, koyu ton siyah ekler, gri ton ise gri ekler. Her satır, rengizden saf karışıma %10 adımlarla ilerler.',
            ],
            [
                'question' => 'Hangi renk biçimlerini girebilirim?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() ve oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçerli bir renk değil. #3b82f6, rgb(59 130 246) veya hsl(217 91% 60%) deneyin.',
            'tints' => 'Açık Tonlar',
            'shades' => 'Koyu Tonlar',
            'tones' => 'Tonlar',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Görselden Base64\'e',
        'title' => 'Çevrimiçi Görselden Base64\'e Dönüştürücü',
        'description' => 'Bir görseli Base64 veri URL\'sine, CSS arka planına, HTML img etiketine veya Markdown\'a dönüştürün. Çevrimdışı çalışır.',
        'faq' => [
            [
                'question' => 'Görselim yükleniyor mu?',
                'answer' => 'Hayır. Dosya tarayıcınız tarafından okunur ve cihazınızdan asla çıkmaz.',
            ],
            [
                'question' => 'Görseli ne zaman Base64 olarak gömmeliyim?',
                'answer' => 'Küçük simgeler ve görseller için, bir istekten tasarruf etmek amacıyla. Base64, dosyadan yaklaşık üçte bir daha büyüktür; bu yüzden büyük görseller için normal dosyaları kullanmaya devam edin.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bu dosya görsel olarak okunamadı',
        ],
    ],

    'background-remover' => [
        'name' => 'Arka Plan Silici',
        'title' => 'Resim Arka Planını Çevrimiçi Ücretsiz Kaldır',
        'description' => 'Bir fotoğrafın arka planını saniyeler içinde kaldırın. Şeffaf PNG alın veya nesneyi düz bir rengin üzerine yerleştirin.',
        'faq' => [
            [
                'question' => 'Resmim yükleniyor mu?',
                'answer' => 'Yalnızca yapay zekâ yönteminde. Çoğu logo ve simge gibi düz, tek renkli arka plana sahip resimler tarayıcınızda işlenir ve cihazınızdan hiç çıkmaz. Fotoğraflar yapay zekâ modeli için HTTPS üzerinden sunucumuza gönderilir ve bir saat içinde silinir. Asla paylaşılmaz ve başka hiçbir amaçla kullanılmaz.',
            ],
            [
                'question' => 'Otomatik, Yapay zekâ ve Düz arka plan ne yapar?',
                'answer' => 'Düz arka plan, tek ve eşit bir arka plan rengini yumuşak kenarlarla kaldırır; logolar, simgeler ve grafikler için en keskin sonucu verir. Yapay zekâ, fotoğraftaki nesneyi bulur. Otomatik, resminizin kenarları tek renkse Düz arka planı, değilse Yapay zekâyı kullanır. Arka planın bir kısmı kalırsa renk toleransını artırın, nesnenin bazı kısımları kaybolursa azaltın.',
            ],
            [
                'question' => 'Hangi görseller en iyi sonucu verir?',
                'answer' => 'Arka planından net biçimde ayrılan, tek bir belirgin nesne içeren fotoğraflar; örneğin bir kişi, bir ürün veya bir evcil hayvan. İnce saç telleri ve şeffaf nesneler küçük bir rötuş gerektirebilir.',
            ],
            [
                'question' => 'Hangi biçimler ve boyutlar destekleniyor?',
                'answer' => '20 MB\'a ve 6000 × 6000 piksele kadar PNG, JPG ve WebP görseller. Sonuç her zaman görselinizle aynı boyutta bir PNG olur.',
            ],
        ],
        'labels' => [
            'unsupported' => '20 MB\'a ve 6000 × 6000 piksele kadar bir PNG, JPG veya WebP görseli kullanın',
            'rate_limited' => 'Kısa sürede çok fazla görsel gönderildi. Lütfen bir dakika bekleyip tekrar deneyin',
            'timeout' => 'Bu işlem çok uzun sürüyor. Lütfen tekrar deneyin veya daha küçük bir görsel kullanın',
            'failed' => 'Bu görselin arka planı kaldırılamadı. Lütfen başka bir görsel deneyin',
            'network' => 'Sunucuya ulaşılamadı. Bağlantınızı kontrol edip tekrar deneyin',
            'method_solid' => 'Düz arka plan · tarayıcınızda',
            'method_ai' => 'Yapay zekâ',
        ],
    ],

    'image-compressor' => [
        'name' => 'Resim Sıkıştırıcı',
        'title' => 'Resimleri Online Sıkıştır - JPG, PNG ve WebP Dosya Boyutunu Küçült',
        'description' => 'JPG, PNG ve WebP resimlerini tarayıcınızda küçültün. Bir kalite seçin ve ne kadar yer kazandığınızı görün. Hiçbir şey yüklenmez.',
        'faq' => [
            [
                'question' => 'Resmim yükleniyor mu?',
                'answer' => 'Hayır. Resim tarayıcınızda sıkıştırılır ve cihazınızdan hiçbir zaman çıkmaz.',
            ],
            [
                'question' => 'Akıllı seçeneği ne yapar?',
                'answer' => 'JPG fotoğrafları JPG olarak tutar, PNG ekran görüntüleri ve grafikler gibi diğer her şeyi WebP olarak kaydeder. WebP, PNG\'den çok daha küçüktür ve saydamlığı korur.',
            ],
            [
                'question' => 'Hangi kaliteyi kullanmalıyım?',
                'answer' => 'Web\'deki fotoğraflar için %70–80 iyi bir dengedir: dosya çok daha küçülür ve fark zor fark edilir. Küçük resimler için daha düşük, yakınlaştırılacak resimler için daha yüksek bir değer seçin.',
            ],
            [
                'question' => 'Resmim neden küçülmedi?',
                'answer' => 'Zaten iyi sıkıştırılmış. Yeniden sıkıştırmak yer kazandırmayacaksa orijinal dosya size geri verilir.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tarayıcınız bu resmi açamıyor. PNG, JPG, GIF veya WebP dosyası deneyin',
            'size_change' => 'önceki boyut :from (:percent)',
            'already_small' => 'zaten iyi sıkıştırılmış, orijinal korundu',
        ],
    ],

    'image-resizer' => [
        'name' => 'Resim Boyutlandırıcı',
        'title' => 'Resimleri Online Yeniden Boyutlandır - Genişlik ve Yüksekliği Piksel Olarak Değiştir',
        'description' => 'JPG, PNG veya WebP resmini istediğiniz genişlik ve yüksekliğe piksel olarak getirin, isterseniz oranlarını koruyun. Tarayıcınızda çalışır.',
        'faq' => [
            [
                'question' => 'Oranları nasıl korurum?',
                'answer' => 'Yalnızca genişliği veya yalnızca yüksekliği girin, diğerini 0 bırakın. Diğer değer sizin için hesaplanır. İkisi de girilmiş ve Oranları koru seçiliyse, resim bu boyutun içine sığdırılır.',
            ],
            [
                'question' => 'Resmi büyütebilir miyim?',
                'answer' => 'Evet, her kenarda 10.000 piksele kadar. Büyütmek ayrıntı ekleyemez, bu yüzden küçük bir resim daha yumuşak görünür.',
            ],
            [
                'question' => 'Hangi formatta alırım?',
                'answer' => 'Resminizle aynı formatta: JPG, JPG olarak; PNG, PNG olarak; WebP, WebP olarak kalır. GIF gibi diğer formatlar PNG olarak kaydedilir.',
            ],
            [
                'question' => 'Resmim yükleniyor mu?',
                'answer' => 'Hayır. Resim tarayıcınızda yeniden boyutlandırılır ve cihazınızdan hiçbir zaman çıkmaz.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tarayıcınız bu resmi açamıyor. PNG, JPG, GIF veya WebP dosyası deneyin',
            'size_required' => 'Genişlik, yükseklik veya her ikisini girin',
            'too_large' => 'Sonuç her kenarda en fazla :max piksel olabilir',
            'original_size' => 'önceki boyut :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Resim Dönüştürücü',
        'title' => 'Resim Dönüştürücü - PNG, JPG ve WebP\'yi Online Dönüştür',
        'description' => 'Resimleri tarayıcınızda PNG, JPG ve WebP arasında dönüştürün: WebP\'den PNG\'ye, PNG\'den JPG\'ye, JPG\'den WebP\'ye ve daha fazlası. Hiçbir şey yüklenmez.',
        'faq' => [
            [
                'question' => 'Hangi formatları dönüştürebilirim?',
                'answer' => 'PNG, JPG, GIF, WebP, SVG, BMP ve AVIF dahil tarayıcınızın açabildiği her resmi PNG, JPG veya WebP formatına dönüştürebilirsiniz.',
            ],
            [
                'question' => 'Saydamlığa ne olur?',
                'answer' => 'PNG ve WebP saydamlığı korur. JPG saydamlığı saklayamaz, bu yüzden saydam alanlar seçtiğiniz arka plan rengiyle doldurulur.',
            ],
            [
                'question' => 'Kalite neyi değiştirir?',
                'answer' => 'JPG ve WebP\'nin ne kadar güçlü sıkıştırılacağını. Düşük kalite daha küçük dosya verir. PNG kayıpsız olduğu için kalite ayarı ona uygulanmaz.',
            ],
            [
                'question' => 'Animasyonlu GIF\'ler destekleniyor mu?',
                'answer' => 'Yalnızca ilk kare dönüştürülür.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tarayıcınız bu görseli açamıyor. PNG, JPG, GIF veya WebP dosyası deneyin',
            'format_unsupported' => 'tarayıcınız bu biçimde kaydedemiyor, PNG olarak kaydedildi',
        ],
    ],

    'image-rotator' => [
        'name' => 'Görseli Döndür ve Çevir',
        'title' => 'Resim Döndürme Online - Görseli 90° Döndür ve Çevir',
        'description' => 'Bir görseli 90°, 180° veya 270° döndürün, yatay ya da dikey çevirerek aynalayın. Tarayıcınızda çalışır, hiçbir şey yüklenmez.',
        'faq' => [
            [
                'question' => 'Fotoğrafım neden yan duruyor?',
                'answer' => 'Telefonlar cihazın hangi yönde tutulduğunu fotoğraftan ayrı olarak saklar ve bazı uygulamalar bu bilgiyi yok sayar. Fotoğrafı burada döndürüp indirerek sorunu kalıcı olarak çözebilirsiniz.',
            ],
            [
                'question' => 'Bir görseli nasıl aynalarım?',
                'answer' => 'Soldaki ile sağdakini ayna gibi değiştirmek için Yatay çevir seçeneğini açın. Dikey çevir görseli baş aşağı çevirir.',
            ],
            [
                'question' => 'Döndürmek kaliteyi düşürür mü?',
                'answer' => 'PNG görseller her pikseli korur. JPG ve WebP yüksek kalitede yeniden kaydedilir, bu yüzden fark çok zor fark edilir.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tarayıcınız bu görseli açamıyor. PNG, JPG, GIF veya WebP dosyası deneyin',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64\'ten Görsele',
        'title' => 'Çevrimiçi Base64\'ten Görsele Çözücü',
        'description' => 'Görseli önizlemek, boyutunu görmek ve dosya olarak indirmek için Base64 veya veri URL\'si yapıştırın.',
        'faq' => [
            [
                'question' => 'data:image/... öneki gerekli mi?',
                'answer' => 'Hayır. Düz Base64 de çalışır. Görsel türü, dosyanın ilk baytlarından algılanır.',
            ],
            [
                'question' => 'Hangi biçimler destekleniyor?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO ve AVIF; tarayıcınız bunları gösterebildiği sürece.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bu geçerli bir Base64 değil',
            'not_image' => 'Bu Base64, tarayıcınızın gösterebileceği bir görsel içermiyor',
        ],
    ],

    'binary-to-text' => [
        'name' => 'İkiliden Metne',
        'title' => 'Çevrimiçi İkiliden Metne ve ASCII Dönüştürücü',
        'description' => 'İkili, onaltılık, sekizlik veya ondalık ASCII kodlarını metne ve tersine dönüştürün. UTF-8 ve emoji desteklenir.',
        'faq' => [
            [
                'question' => 'Ondalık biçimi ne işe yarar?',
                'answer' => 'Karakter kodlarını okur ve yazar; örneğin "Hi" için 72 105. Bunlar İngilizce metin için ASCII kodları, diğer her şey için ise Unicode kod noktalarıdır.',
            ],
            [
                'question' => 'Baytlar arasında boşluk gerekli mi?',
                'answer' => 'Hayır. 0100100001101001 gibi uzun bir dizi otomatik olarak 8 bitlik baytlara ayrılır.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" bu biçim için geçerli değil',
            'byte_range' => '":token" bir bayttan (255) büyük',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Metni Şifrele ve Çöz',
        'title' => 'AES-256 ile Metni Çevrimiçi Şifreleme ve Çözme',
        'description' => 'Metni bir parolayla AES-256-GCM kullanarak şifreleyin, ardından aynı parolayla çözün.',
        'faq' => [
            [
                'question' => 'Şifreleme ne kadar güçlü?',
                'answer' => 'AES-256-GCM kullanır. Anahtar, parolanızdan PBKDF2-SHA-256 ile 250.000 tur ve rastgele bir tuz kullanılarak üretilir; bu yüzden en çok uzun bir parola önemlidir.',
            ],
            [
                'question' => 'Çıktı her seferinde neden farklı?',
                'answer' => 'Her seferinde yeni bir rastgele tuz ve IV kullanılır; bu yüzden aynı metin asla aynı sonuca şifrelenmez. Sonuçların hepsi çözülebilir.',
            ],
            [
                'question' => 'Başka araçlarla oluşturulan metni çözebilir miyim?',
                'answer' => 'Yalnızca bu araçla oluşturulmuş metni. Diğer araçlar farklı biçimler kullanır.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tarayıcınız burada şifrelemeyi desteklemiyor. Güvenli (https) bir sayfa kullanın.',
            'password_required' => 'Bir parola girin',
            'invalid' => 'Bu, bu araçla şifrelenmiş bir metin değil',
            'wrong_password' => 'Yanlış parola veya metin değiştirilmiş',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Rastgele Emoji Oluşturucu',
        'title' => 'Rastgele Emoji Oluşturucu - Rastgele Emoji Seçin',
        'description' => 'Tüm kategorilerden ya da yalnızca yüz ifadeleri, hayvanlar, yiyecekler, bayraklar ve daha fazlasından rastgele emojiler alın.',
        'faq' => [
            [
                'question' => 'Seçimler gerçekten rastgele mi?',
                'answer' => 'Evet. Tarayıcınızın güvenli rastgele sayı üretecini kullanırlar.',
            ],
            [
                'question' => 'Bazı emojiler neden farklı görünüyor?',
                'answer' => 'Her sistem emojileri kendi yazı tipiyle çizdiği için Apple, Android ve Windows üzerinde hafifçe farklı görünürler.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA Kod Üretici',
        'title' => '2FA Kod Üretici - Gizli Anahtardan 2FA Kodu Alın (TOTP)',
        'description' => 'Bir 2FA gizli anahtarını veya otpauth:// bağlantısını yapıştırın, geçerli 6 haneli iki adımlı doğrulama kodunu alın. Kodlar tarayıcınızda üretilir ve otomatik olarak yenilenir.',
        'faq' => [
            [
                'question' => '2FA gizli anahtarım bir yere gönderiliyor mu?',
                'answer' => 'Hayır. Kodlar tarayıcınızda Web Crypto API ile hesaplanır. Gizli anahtarınız sunucularımıza gönderilmez ve saklanmaz.',
            ],
            [
                'question' => '2FA gizli anahtarımı nerede bulabilirim?',
                'answer' => 'İki adımlı doğrulamayı açtığınızda çoğu site bir QR kodu ve anahtarı gösteren "Taranamıyor mu?" bağlantısı sunar. Anahtar, A–Z harflerinden ve 2–7 rakamlarından oluşan bir dizedir.',
            ],
            [
                'question' => 'Kodum neden reddediliyor?',
                'answer' => 'Kodlar zamana bağlıdır, bu yüzden cihazınızın saatinin doğru olduğundan emin olun. Site standart dışı ayarlar kullanıyorsa hane sayısını, süreyi ve algoritmayı da kontrol edin.',
            ],
            [
                'question' => 'Birden fazla hesap için kullanabilir miyim?',
                'answer' => 'Evet. Tüm kodları aynı anda görmek için her gizli anahtarı veya otpauth:// bağlantısını ayrı bir satıra yazın.',
            ],
            [
                'question' => 'Bunu kimlik doğrulama uygulaması yerine kullanmalı mıyım?',
                'answer' => 'Bir gizli anahtarı test etmek, hesap kurmak veya telefonunuz yanınızda olmadığında kod almak için kullanın. Günlük girişlerde gizli anahtarlarınızı bir kimlik doğrulama uygulamasında veya parola yöneticisinde saklayın.',
            ],
        ],
        'labels' => [
            'empty' => 'Kodu görmek için soldaki alana bir 2FA gizli anahtarı veya otpauth:// bağlantısı yapıştırın.',
            'next' => 'Sonraki:',
            'refreshes' => 'Yeni kod :seconds saniye içinde',
            'invalid_secret' => 'Geçerli bir 2FA gizli anahtarı değil: :value. A–Z harflerini ve 2–7 rakamlarını kullanın.',
            'invalid_uri' => 'Bu otpauth:// bağlantısı okunamadı.',
            'hotp_unsupported' => 'Yalnızca zamana dayalı (otpauth://totp) kodlar desteklenir.',
            'needs_https' => 'Tarayıcınız bu aracı yalnızca güvenli (https) bir sayfada çalıştırmaya izin verir.',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR Kod Oluşturucu',
        'title' => 'Ücretsiz QR Kod Oluşturucu - SVG veya PNG Olarak QR Kod Oluşturun',
        'description' => 'Bir bağlantıyı, metni, Wi-Fi giriş bilgilerini veya kartvizit bilgisini QR koduna dönüştürün. Renkleri, boyutu ve hata düzeltme seviyesini seçin, ardından SVG veya PNG olarak indirin. Üyelik yok, filigran yok.',
        'faq' => [
            [
                'question' => 'Bu QR kodlarının süresi dolar mı?',
                'answer' => 'Hayır. Metin bir sunucuda değil, doğrudan QR kodun içinde saklanır; bu yüzden içerik geçerli olduğu sürece çalışır. Kapatılabilecek bir takip yönlendirmesi yoktur.',
            ],
            [
                'question' => 'SVG mi PNG mi indirmeliyim?',
                'answer' => 'SVG, her boyutta keskin kalan bir vektör görüntüdür; baskı ve tasarım araçları için en iyisidir. PNG ise belgeler, sohbetler ve web siteleri gibi her yerde çalışan bir piksel görüntüsüdür.',
            ],
            [
                'question' => 'Hangi hata düzeltme seviyesini seçmeliyim?',
                'answer' => 'Orta seviye çoğu kullanım için uygundur. Kod küçük basılacaksa, kirlenebilecekse veya üzerine logo konacaksa Yüksek\'i seçin. Düşük seviye, ekranda gösterilecek uzun metinler için en küçük kodu üretir.',
            ],
            [
                'question' => 'Bir QR koduna ne kadar metin sığar?',
                'answer' => 'Düşük seviyede en fazla 2.953 bayt metin veya 7.089 rakam sığar. Ne kadar çok veri eklerseniz kod o kadar yoğunlaşır ve taranması zorlaşır, bu yüzden bağlantıları kısa tutun.',
            ],
            [
                'question' => 'Renkleri değiştirebilir miyim?',
                'answer' => 'Evet. Herhangi bir HEX renk girebilirsiniz, ancak kodu açık renk bir arka plan üzerinde koyu ve güçlü bir kontrastla tutun. Birçok tarayıcı, koyu arka plandaki açık renkli kodları okuyamaz.',
            ],
            [
                'question' => 'Metnim bir yere gönderiliyor mu?',
                'answer' => 'Hayır. QR kod tarayıcınızda oluşturulur; bu nedenle Wi-Fi parolaları dahil metin hiçbir zaman sunucularımıza ulaşmaz.',
            ],
            [
                'question' => 'Logomu ekleyebilir miyim?',
                'answer' => 'Evet. Logo yanındaki Dosya aç düğmesine tıklayın ve bir görsel seçin. Görsel kodun ortasına yerleştirilir ve kod, taranabilir kalması için Yüksek hata düzeltme seviyesine geçer. Logo boyutunu %30 veya altında tutun ve kodu telefonunuzla test edin.',
            ],
        ],
        'labels' => [
            'details' => 'Sürüm :version · :modules × :modules modül',
            'too_long' => 'Bu metin bir QR kodu için çok uzun. Bu hata düzeltme seviyesinde sınır :limit bayttır. Metni kısaltın veya daha düşük bir seviye seçin.',
            'invalid_color' => '":value" geçerli bir renk değil. #000000 gibi bir HEX kodu kullanın.',
            'logo_level' => 'Yüksek hata düzeltme (logo)',
            'invalid_logo' => 'Logo; PNG, JPG veya SVG gibi bir görsel dosyası olmalıdır.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Vietnam Banka QR Kod Oluşturucu',
        'title' => 'Vietnam Banka QR Kod Oluşturucu - Banka Havalesi QR Kodu Oluşturun (Statik veya Dinamik)',
        'description' => 'Vietnam\'daki her bankacılık uygulamasının okuyabileceği bir banka havalesi QR kodu oluşturun. Bankayı seçin, hesap numarasını girin; dinamik QR kod için tutarı ve havale açıklamasını ekleyin.',
        'faq' => [
            [
                'question' => 'Statik ve dinamik QR kod arasındaki fark nedir?',
                'answer' => 'Statik QR kod yalnızca bankanızı ve hesap numaranızı içerir, bu yüzden tutarı ödeme yapan kişi kendisi yazar. Bir kez yazdırıp her ödeme için kullanabilirsiniz. Dinamik QR kod ayrıca tutarı da içerir, bu yüzden ödeme yapan kişi yalnızca havaleyi onaylar. Her sipariş veya fatura için yeni bir tane oluşturun.',
            ],
            [
                'question' => 'Hangi uygulamalar okuyabilir?',
                'answer' => 'Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB ve VPBank dahil olmak üzere NAPAS 247 havalelerini destekleyen Vietnam\'daki tüm bankacılık uygulamaları ile MoMo ve ZaloPay gibi cüzdanlar.',
            ],
            [
                'question' => 'Dinamik QR kodun süresi dolar mı?',
                'answer' => 'Hayır. Burada "dinamik", kodun tutarı içerdiği anlamına gelir; çevrimiçi olarak saklandığı anlamına gelmez. Bilgiler kodun içindedir, bu yüzden hesap açık olduğu sürece çalışır.',
            ],
            [
                'question' => 'Havale açıklamamdaki aksanlar neden kaldırılıyor?',
                'answer' => 'Bankalar havale açıklamasında yalnızca aksansız harfleri, rakamları ve boşlukları kabul eder, bu yüzden "Thanh toán" ifadesi "Thanh toan" olur. Açıklama en fazla 50 karakter olabilir.',
            ],
            [
                'question' => 'Hesap sahibinin adını girmem gerekir mi?',
                'answer' => 'Hayır. Ödeme yapan kişinin bankacılık uygulaması adı banka ve hesap numarasından sorgular ve havale onaylanmadan önce gösterir, böylece ödeme yapan kişi kontrol edebilir.',
            ],
            [
                'question' => 'Banka bilgilerim herhangi bir yere gönderiliyor mu?',
                'answer' => 'Hayır. QR kod tarayıcınızda oluşturulur, bu yüzden hesap numaranız, tutar ve açıklama sunucularımıza hiçbir zaman ulaşmaz.',
            ],
            [
                'question' => 'İşlem kimliği ne işe yarar?',
                'answer' => 'Her ödemeyi eşleştirebilmeniz için bir sipariş, fatura veya rezervasyon numarası girmekte kullanın. QR kodun referans alanında saklanır ve ayrıca havale açıklamasının başına eklenir, çünkü çoğu banka hesap özetinde yalnızca açıklamayı gösterir. Yalnızca harf ve rakam kullanın, en fazla 25 karakter.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Bankacılık uygulamanızdaki hesap numaranız, boşluksuz. Kart numaranız değil.',
            'hint_type_static' => 'Yalnızca hesabınızı içerir. Tutarı ödeme yapan kişi yazar, böylece bir kez yazdırıp tekrar kullanabilirsiniz.',
            'hint_type_dynamic' => 'Tutarı içerir, bu yüzden ödeme yapan kişi yalnızca onaylar. Her ödeme için yeni bir kod oluşturun.',
            'hint_transaction_id' => 'Ödemeyi eşleştirmek için bir sipariş veya fatura numarası. Havale açıklamasının başına eklenir.',
            'hint_note' => 'Havalede gösterilir. Aksanlar otomatik olarak kaldırılır.',
            'placeholder_account' => 'örn. 0123456789',
            'placeholder_amount' => 'örn. 250000',
            'placeholder_transaction_id' => 'örn. DH1024',
            'placeholder_note' => 'örn. Sipariş ödemesi',
            'any_amount' => 'Tutar ödeme yapan kişi tarafından girilir',
            'invalid_account' => 'Geçerli bir hesap numarası girin: en fazla 19 harf veya rakam.',
            'invalid_bank' => 'Listeden bir banka seçin.',
            'invalid_amount' => 'Dinamik QR kod için bir tutar girin veya tutarı ödeme yapan kişinin girmesi için Statik\'i seçin.',
            'note_too_long' => 'İşlem kimliği ve havale açıklaması birlikte en fazla :max karakter olabilir.',
            'invalid_transaction_id' => 'İşlem kimliği yalnızca harf ve rakam içerebilir, en fazla :max karakter.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Sayıyı Yazıya Çevir',
        'title' => 'Çevrimiçi Sayıyı Yazıya Çevirme Aracı',
        'description' => 'Sayıları İngilizce, İspanyolca, Vietnamca veya Japonca olarak ondalık kısımlar dahil yazıyla yazın.',
        'faq' => [
            [
                'question' => 'Ne kadar büyük bir sayı yazılabilir?',
                'answer' => '30 haneye kadar, istediğiniz sayıda ondalık basamakla.',
            ],
            [
                'question' => 'Ondalık kısımlar nasıl okunur?',
                'answer' => 'Ondalık noktadan sonra her rakam tek tek okunur; örneğin 3,14 için "üç virgül bir dört".',
            ],
        ],
        'labels' => [
            'invalid' => 'Sayı değil: :value',
            'too_large' => 'Sayılar en fazla :digits haneli olabilir',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML Doğrulayıcı',
        'title' => 'Çevrimiçi TOML Doğrulayıcı - TOML Sözdizimini Kontrol Edin',
        'description' => 'Cargo.toml veya pyproject.toml gibi TOML dosyalarında sözdizimi hatalarını, tam satır ve sütun bilgisiyle kontrol edin.',
        'faq' => [
            [
                'question' => 'Hangi TOML sürümü destekleniyor?',
                'answer' => 'TOML 1.0, Cargo, Poetry, uv ve diğer birçok araçta kullanılan güncel sürüm.',
            ],
            [
                'question' => 'Dosyam yükleniyor mu?',
                'answer' => 'Hayır. Dosya tarayıcınızda çözümlenir.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz TOML',
            'location' => 'satır :line, sütun :column',
            'valid' => 'Geçerli TOML.',
            'summary' => ':tables tablo ve :keys anahtar.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript Doğrulayıcı',
        'title' => 'Çevrimiçi JavaScript Doğrulayıcı - JS Sözdizimini Kontrol Edin',
        'description' => 'Tam satır ve sütun bilgisiyle JavaScript sözdizimi hatalarını bulun. Kodunuz yalnızca çözümlenir, asla çalıştırılmaz.',
        'faq' => [
            [
                'question' => 'Kodum çalışıyor mu?',
                'answer' => 'Hayır. Kod yalnızca acorn ayrıştırıcısıyla çözümlenir, içindeki hiçbir şey çalıştırılmaz.',
            ],
            [
                'question' => 'Hata ya da stil kontrolü yapıyor mu?',
                'answer' => 'Hayır. Yalnızca sözdizimini kontrol eder: parantezler, virgüller, anahtar sözcükler vb. Hataları ve stil sorunlarını ESLint gibi bir linter bulur.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz JavaScript',
            'location' => 'satır :line, sütun :column',
            'valid' => 'Sözdizimi hatası bulunamadı.',
            'summary' => 'Kod :type olarak çözümlendi, üst düzeyde :statements deyim var.',
            'module' => 'bir modül',
            'script' => 'bir betik',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua Beautifier',
        'title' => 'Lua Biçimlendirici ve Düzenleyici Çevrimiçi',
        'description' => 'Tutarlı girinti ve boşluklarla Lua kodunu biçimlendirin. Popüler bir Lua biçimlendiricisi olan StyLua kullanır.',
        'faq' => [
            [
                'question' => 'Hangi Lua sürümleri destekleniyor?',
                'answer' => 'Lua 5.1 ile 5.4 arası ve Luau (Roblox).',
            ],
            [
                'question' => 'Kodum yükleniyor mu?',
                'answer' => 'Hayır. StyLua, WebAssembly olarak tarayıcınızda çalışır, bu yüzden kodunuz cihazınızda kalır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Lua biçimlendirilemedi',
            'location' => 'satır :line, sütun :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON - JSONL Dönüştürücü',
        'title' => 'JSON\'dan JSONL (JSON Lines) Dönüştürücü Çevrimiçi',
        'description' => 'Bir JSON dizisini her satırda bir nesne olacak şekilde JSON Lines\'a dönüştürün ya da JSONL\'yi tekrar JSON dizisine çevirin.',
        'faq' => [
            [
                'question' => 'JSONL nedir?',
                'answer' => 'JSON Lines, her satırda bir JSON değeri bulunan metin tabanlı bir biçimdir. Satır satır okunabildiği için günlük kayıtlarında, veri dışa aktarımlarında ve makine öğrenmesi veri kümelerinde kullanılır.',
            ],
            [
                'question' => 'JSON\'um dizi değilse ne olur?',
                'answer' => 'Tek bir nesne tek bir satır olur.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz JSON',
            'location' => 'satır :line, sütun :column',
            'invalid_line' => 'Satır :line üzerinde geçersiz JSON',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML - JSON Dönüştürücü',
        'title' => 'TOML\'dan JSON\'a Dönüştürücü Çevrimiçi',
        'description' => 'Yapılandırma dosyalarındaki TOML\'u JSON\'a dönüştürün. Tablolar, tablo dizileri ve tarihler desteklenir.',
        'faq' => [
            [
                'question' => 'TOML tarihleri nasıl dönüştürülür?',
                'answer' => 'Tarih ve saatler ISO 8601 metinlerine dönüştürülür, çünkü JSON\'un tarih türü yoktur.',
            ],
            [
                'question' => 'Dosyam yükleniyor mu?',
                'answer' => 'Hayır. Dönüştürme işlemi tarayıcınızda çalışır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz TOML',
            'location' => 'satır :line, sütun :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON - TOML Dönüştürücü',
        'title' => 'JSON\'dan TOML\'a Dönüştürücü Çevrimiçi',
        'description' => 'Yapılandırma dosyaları için JSON\'u TOML\'a dönüştürün. İç içe nesneler tablolara dönüşür.',
        'faq' => [
            [
                'question' => 'null değerleri ne olur?',
                'answer' => 'TOML\'da null yoktur, bu yüzden null değerli anahtarlar dışarıda bırakılır.',
            ],
            [
                'question' => 'JSON neden bir nesne olmalı?',
                'answer' => 'Bir TOML belgesi her zaman anahtarlardan oluşan bir tablodur, bu yüzden JSON\'un en üst düzeyi dizi ya da tek bir değer değil, bir nesne olmalıdır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz JSON',
            'location' => 'satır :line, sütun :column',
            'needs_object' => 'En üst düzey bir JSON nesnesi olmalıdır, örneğin {"name": "app"}.',
            'cannot_convert' => 'TOML\'a dönüştürülemiyor',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML - JSX Dönüştürücü',
        'title' => 'React için HTML\'den JSX\'e Dönüştürücü',
        'description' => 'React için HTML\'i JSX\'e dönüştürün: className, htmlFor, style nesneleri, camelCase öznitelikler ve kendiliğinden kapanan etiketler.',
        'faq' => [
            [
                'question' => 'Ne değiştiriyor?',
                'answer' => 'class, className olur; for, htmlFor olur; satır içi stiller nesnelere dönüşür; tabindex gibi öznitelikler camelCase olur; boş etiketler kendiliğinden kapatılır ve yorumlar JSX yorumlarına dönüşür.',
            ],
            [
                'question' => 'HTML çalıştırılıyor mu?',
                'answer' => 'Hayır. HTML etkisiz bir şablonda ayrıştırılır, bu yüzden komut dosyaları ve olay işleyicileri hiçbir zaman çalışmaz.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown Tablo Oluşturucu',
        'title' => 'Excel veya CSV\'den Markdown Tablo Oluşturucu',
        'description' => 'Excel, Google E-Tablolar veya CSV\'den hücreleri yapıştırın, düzgün hizalanmış bir Markdown tablosu alın.',
        'faq' => [
            [
                'question' => 'Tablo nerelerde çalışır?',
                'answer' => 'GitHub, GitLab, Notion, Obsidian ve GitHub uyumlu Markdown tablolarını destekleyen tüm yerlerde.',
            ],
            [
                'question' => 'Hücrelerimdeki | karakteri ne olacak?',
                'answer' => 'Tabloyu bozmaması için \\| olarak kaçış karakteriyle yazılır.',
            ],
        ],
        'labels' => [
            'empty' => 'Satır bulunamadı',
            'column' => 'Sütun :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX Tablo Oluşturucu',
        'title' => 'Excel veya CSV\'den LaTeX Tablo Oluşturucu',
        'description' => 'Bir e-tablodan veya CSV\'den hücreleri yapıştırın, özel karakterleri kaçışlanmış bir LaTeX tabular elde edin.',
        'faq' => [
            [
                'question' => 'Özel karakterler işleniyor mu?',
                'answer' => 'Evet. Tablonun derlenebilmesi için &, %, $, # ve _ gibi karakterler kaçışlanır.',
            ],
            [
                'question' => 'Kenarlıkları kaldırabilir miyim?',
                'answer' => 'Evet. Başlığın altında tek çizgili temiz bir tablo için Kenarlıklar seçeneğini kapatın.',
            ],
        ],
        'labels' => [
            'empty' => 'Satır bulunamadı',
            'caption' => 'Tablo başlığı',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'İnç\'ten Piksel\'e Dönüştürücü',
        'title' => 'İnç\'ten Piksel\'e (ve Piksel\'den İnç\'e) Dönüştürücü',
        'description' => 'Ekranlar, baskı ve görsel boyutları için istediğiniz DPI değerinde inç ile piksel arasında iki yönlü dönüştürme yapın.',
        'faq' => [
            [
                'question' => 'Hangi DPI değerini kullanmalıyım?',
                'answer' => 'CSS ve çoğu ekran için 96, eski Mac\'ler ve bazı tasarım araçları için 72, baskı için 300.',
            ],
            [
                'question' => 'Çok sayıda değer dönüştürebilir miyim?',
                'answer' => 'Evet. Her satıra bir değer girin.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI değeri 0\'dan büyük olmalıdır',
            'invalid' => 'Sayı değil: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Romen Rakamı Dönüştürücü',
        'title' => 'Dövmeler için Romen Rakamı ve Tarih Dönüştürücü',
        'description' => 'Sayıları Romen rakamlarına ve tekrar geri dönüştürün; dövmeler ve gravürler için tarihleri Romen rakamlarına çevirin.',
        'faq' => [
            [
                'question' => 'Tarihi Romen rakamlarıyla nasıl yazarım?',
                'answer' => 'Noktalar, eğik çizgiler veya tire ile girin, örneğin 12.25.2020. Her bölüm dönüştürülür ve ayraçlar korunur: XII.XXV.MMXX.',
            ],
            [
                'question' => 'En büyük sayı nedir?',
                'answer' => 'Standart Romen rakamlarındaki en büyük sayı olan 3999 (MMMCMXCIX).',
            ],
        ],
        'labels' => [
            'range' => ':value aralık dışında. Roma rakamları 1 ile 3999 arasındadır.',
            'invalid' => 'Sayı veya Roma rakamı değil: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Oynatma Hızı Hesaplayıcı',
        'title' => 'Videolar ve Podcast\'ler için Oynatma Hızı Hesaplayıcı',
        'description' => 'Bir video, kurs veya podcast\'in 1,25×, 1,5×, 2× ya da başka bir hızda ne kadar süreceğini öğrenin.',
        'faq' => [
            [
                'question' => 'Hangi zaman biçimlerini girebilirim?',
                'answer' => '1:23:45, 23:45, saniye cinsinden bir sayı veya 1s 20dk 30sn.',
            ],
            [
                'question' => 'Bir oynatma listesini toplayabilir miyim?',
                'answer' => 'Her satıra bir süre girin; her biri yeni hızda ayrı ayrı gösterilsin.',
            ],
        ],
        'labels' => [
            'invalid' => 'Süre değil: :value',
            'saves' => ':time kazandırır',
            'adds' => ':time ekler',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON Çok Satırlı Metin',
        'title' => 'JSON Çok Satırlı Metin Dönüştürücü - JSON için Metin Kaçışı',
        'description' => 'Çok satırlı metni \\n ve kaçışlı tırnak işaretleriyle bir JSON metnine dönüştürün ya da bir JSON metnini yeniden düz metne çevirin.',
        'faq' => [
            [
                'question' => 'JSON metinleri neden birden fazla satıra yayılamaz?',
                'answer' => 'JSON, metinlerde ham satır sonlarına izin vermez. Bunların \\n olarak, tırnak işaretlerinin ise \\" olarak yazılması gerekir.',
            ],
            [
                'question' => 'Geri dönüştürebilir miyim?',
                'answer' => 'Evet. JSON metnini yeniden normal metne çevirmek için Çöz seçeneğini seçin ya da Değiştir düğmesine basın.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bu geçerli bir JSON metni değil',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Çok Satırdan Tek Satıra',
        'title' => 'Çok Satırdan Tek Satıra Dönüştürücü - Satırları Çevrimiçi Birleştirin',
        'description' => 'Birden fazla satırı bir boşluk, virgül veya başka bir ayırıcıyla tek satırda birleştirin.',
        'faq' => [
            [
                'question' => 'Virgülle ayrılmış bir liste oluşturabilir miyim?',
                'answer' => 'Evet. Ayırıcı olarak Virgül ya da Virgül + boşluk seçin.',
            ],
            [
                'question' => 'Satırları Kırp ne işe yarar?',
                'answer' => 'Her satırın başındaki ve sonundaki boşlukları kaldırır ve boş satırları siler.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Küçük Metin Oluşturucu',
        'title' => 'Küçük Metin Oluşturucu - ᴛɪɴʏ Metin, Üst Simge ve Alt Simge',
        'description' => 'Küçük harfli, üst simge ve alt simge karakterlerle küçük metin oluşturun; istediğiniz yere yapıştırın.',
        'faq' => [
            [
                'question' => 'Bazı harfler neden normal kalıyor?',
                'answer' => 'Unicode, her harfin küçük biçimini içermez; özellikle alt simgelerde bu geçerlidir. Bu harfler olduğu gibi bırakılır.',
            ],
            [
                'question' => 'Nerede kullanabilirim?',
                'answer' => 'Sosyal medya biyografilerinde, kullanıcı adlarında, sohbetlerde ve belgelerde. Bu bir yazı tipi değil, düz Unicode metindir.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Küçük büyük harf',
            'superscript' => 'Üst simge',
            'subscript' => 'Alt simge',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Dikey Metin Oluşturucu',
        'title' => 'Dikey Metin Oluşturucu - Metni Yukarıdan Aşağıya Yazın',
        'description' => 'Metni dikey olarak, yukarıdan aşağıya yazın. Her satır soldan sağa ya da sağdan sola bir sütun olur.',
        'faq' => [
            [
                'question' => 'Birden fazla sütun nasıl oluşturulur?',
                'answer' => 'Her sütunu ayrı bir giriş satırına yazın.',
            ],
            [
                'question' => 'Japonca ve Çince ile çalışır mı?',
                'answer' => 'Evet. Geleneksel dikey düzen için Sağdan sola seçeneğini seçin.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Glitch Metin Oluşturucu',
        'title' => 'Glitch Metin Oluşturucu - Ürkütücü Zalgo Metni',
        'description' => 'Metni, üst üste binen Unicode işaretleriyle ürkütücü glitch (Zalgo) metnine dönüştürün. Nereye isterseniz kopyalayıp yapıştırın.',
        'faq' => [
            [
                'question' => 'Glitch metni nasıl çalışır?',
                'answer' => 'Her harfin üstüne, ortasına ve altına Unicode birleştirici işaretleri eklenir. Bu işaretler üst üste biner ve yakındaki satırlara taşar.',
            ],
            [
                'question' => 'Her yerde görünür mü?',
                'answer' => 'Çoğu uygulama bunu gösterir, ancak bazı siteler birleştirici işaretleri sınırlandırır ya da kaldırır. En iyi sonuç için Düşük yoğunluk seçeneğini kullanın.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Okunabilirlik Puanı',
        'title' => 'Flesch-Kincaid Okuma Seviyesi ve Okunabilirlik Hesaplayıcı',
        'description' => 'İngilizce metnin Flesch Okuma Kolaylığı puanını ve Flesch-Kincaid sınıf seviyesini öğrenin.',
        'faq' => [
            [
                'question' => 'İyi bir puan nedir?',
                'answer' => 'Genel okuyucular için Okuma Kolaylığı 60 veya üzeri, ya da sınıf seviyesi 8 veya daha düşük olmayı hedefleyin.',
            ],
            [
                'question' => 'Diğer dillerde çalışır mı?',
                'answer' => 'Formüller İngilizce için geliştirilmiştir. Diğer diller için sonuçlar güvenilir değildir.',
            ],
        ],
        'labels' => [
            'no_words' => 'Lütfen biraz İngilizce metin girin',
            'reading_ease' => 'Flesch Okuma Kolaylığı',
            'grade_level' => 'Flesch-Kincaid Sınıf Seviyesi',
            'sentences' => 'Cümleler',
            'words' => 'Kelimeler',
            'syllables' => 'Heceler',
            'words_per_sentence' => 'Cümle başına kelime',
            'syllables_per_word' => 'Kelime başına hece',
            'very_easy' => 'Çok kolay',
            'easy' => 'Kolay',
            'fairly_easy' => 'Oldukça kolay',
            'standard' => 'Sade İngilizce',
            'fairly_difficult' => 'Oldukça zor',
            'difficult' => 'Zor',
            'very_difficult' => 'Çok zor',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Rastgele Renk Oluşturucu',
        'title' => 'Rastgele Renk Oluşturucu - HEX, RGB ve HSL',
        'description' => 'Herhangi bir renkten ya da yalnızca pastel, canlı veya koyu tonlardan HEX, RGB veya HSL biçiminde rastgele renkler oluşturun.',
        'faq' => [
            [
                'question' => 'Renkler nasıl seçilir?',
                'answer' => 'Ton, doygunluk ve parlaklık, seçtiğiniz tonun aralığında rastgele belirlenir.',
            ],
            [
                'question' => 'Tek bir rengi kopyalayabilir miyim?',
                'answer' => 'Evet. Değerini kopyalamak için bir renk örneğine tıklayın.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Rastgele Hatırlanabilir Parola Oluşturucu',
        'title' => 'Rastgele Hatırlanabilir Parola Oluşturucu - Rastgele Parola Cümleleri',
        'description' => 'Hatırlaması ve yazması kolay rastgele kelimelerden oluşan güçlü parolalar oluşturun.',
        'faq' => [
            [
                'question' => 'Bu parolalar güvenli mi?',
                'answer' => 'Evet, yeterince uzun olduklarında. Her kelime yaklaşık 8,8 bit rastgelelik ekler; bir sayı içeren 5 kelime yaklaşık 51 bit verir. Önemli hesaplar için 6 veya daha fazla kelime kullanın.',
            ],
            [
                'question' => 'Parolalar bir yere gönderiliyor mu?',
                'answer' => 'Hayır. Parolalar, tarayıcınızın güvenli rastgele sayı üreteci kullanılarak tarayıcınızda oluşturulur.',
            ],
        ],
        'labels' => [
            'strength' => 'Her parolanın yaklaşık :bits bit rastgelelik değeri vardır.',
        ],
    ],

    'username-generator' => [
        'name' => 'Kullanıcı Adı Oluşturucu',
        'title' => 'Oyunlar ve Twitch için Rastgele Kullanıcı Adı Oluşturucu',
        'description' => 'Oyunlar, Twitch, sosyal medya veya test hesapları için benzersiz kullanıcı adları oluşturun.',
        'faq' => [
            [
                'question' => 'Adlar nasıl oluşturuluyor?',
                'answer' => 'Rastgele bir sıfat ve bir isim birleştirilir; daha benzersiz olmaları için isteğe bağlı bir sayı eklenebilir.',
            ],
            [
                'question' => 'Bu adlar kullanılabilir mi?',
                'answer' => 'Adlar rastgele oluşturulur, bu yüzden kullanmak istediğiniz sitede kontrol edin.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Evet mi Hayır mı Oluşturucu',
        'title' => 'Evet mi Hayır mı Oluşturucu - Rastgele Karar Verici',
        'description' => 'Karar veremiyor musunuz? "Belki" seçeneğiyle rastgele bir evet veya hayır cevabı alın.',
        'faq' => [
            [
                'question' => 'Cevap gerçekten rastgele mi?',
                'answer' => 'Evet. Her cevabın çıkma olasılığı eşittir ve tarayıcınızın güvenli rastgele sayı üreteci ile seçilir.',
            ],
            [
                'question' => 'Belki diyebilir mi?',
                'answer' => 'Evet. "Belki" seçeneğini ekleyin.',
            ],
        ],
        'labels' => [
            'yes' => 'Evet',
            'no' => 'Hayır',
            'maybe' => 'Belki',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Doğruluk mu Cesaret mi Oluşturucu',
        'title' => 'Doğruluk mu Cesaret mi Oluşturucu - Rastgele Sorular ve Cesaret Görevleri',
        'description' => 'Partiler ve oyun geceleri için rastgele doğruluk soruları ve cesaret görevleri alın. Aile dostudur.',
        'faq' => [
            [
                'question' => 'Sorular aile dostu mu?',
                'answer' => 'Evet. Tüm sorular ve cesaret görevleri arkadaşlar ve aile için uygundur.',
            ],
            [
                'question' => 'Sorular hangi dilde?',
                'answer' => 'Sorular ve cesaret görevleri İngilizce\'dir.',
            ],
        ],
        'labels' => [
            'truth' => 'Doğruluk',
            'dare' => 'Cesaret',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Rastgele Tekerleme',
        'title' => 'Rastgele Tekerleme Oluşturucu',
        'description' => 'Telaffuzunuzu geliştirmek veya arkadaşlarınızı zorlamak için rastgele klasik bir İngilizce tekerleme alın.',
        'faq' => [
            [
                'question' => 'Bunları nasıl kullanmalıyım?',
                'answer' => 'Her birini üç kez, her seferinde biraz daha hızlı söyleyin. Konuşma pratiği ve sunumlardan önce ısınmak için harikadırlar.',
            ],
            [
                'question' => 'Hangi dilde?',
                'answer' => 'Bunlar klasik İngilizce dil sürçmeceleridir.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Rastgele Atasözü Üretici',
        'title' => 'Rastgele Atasözü Üretici - İngilizce Atasözleri',
        'description' => 'Ilham, ders veya yazı yazma fikirleri için rastgele geleneksel bir İngilizce atasözü alın.',
        'faq' => [
            [
                'question' => 'Atasözleri nereden geliyor?',
                'answer' => 'Bunlar iyi bilinen geleneksel İngilizce sözlerdir.',
            ],
            [
                'question' => 'Başka bir tane alabilir miyim?',
                'answer' => 'Evet. Yeni bir atasözü için Üret düğmesine tıklayın.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Rastgele Bilgi Yarışması Üretici',
        'title' => 'Cevaplarıyla Rastgele Bilgi Yarışması Soruları',
        'description' => 'Bilgi yarışmaları ve oyun geceleri için cevaplarıyla rastgele genel kültür soruları alın.',
        'faq' => [
            [
                'question' => 'Hangi konular kapsanıyor?',
                'answer' => 'Bilim, coğrafya, doğa, insan vücudu, sayılar ve daha fazlası.',
            ],
            [
                'question' => 'Sorular hangi dilde?',
                'answer' => 'Sorular İngilizce.',
            ],
        ],
        'labels' => [
            'question' => 'Soru',
            'answer' => 'Cevap',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Rastgele Kelime Üretici',
        'title' => 'Rastgele Kelime Üretici - İsimler, Fransızca ve İspanyolca Kelimeler',
        'description' => 'Rastgele İngilizce isimler, sıfatlar veya fiiller ya da Fransızca ve İspanyolca kelimeler anlamlarıyla birlikte alın.',
        'faq' => [
            [
                'question' => 'Rastgele kelimeleri ne için kullanabilirim?',
                'answer' => 'Çizim konuları, yazı fikirleri, kelime oyunları, isimler ve dil pratiği için.',
            ],
            [
                'question' => 'Fransızca ve İspanyolca kelimelerin çevirileri var mı?',
                'answer' => 'Evet. Her biri parantez içinde İngilizce anlamını gösterir.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Rastgele Japon İsmi Üretici',
        'title' => 'Kanjili Rastgele Japon İsmi Üretici',
        'description' => 'Yaygın soyadları ve adları kullanarak, kanji yazılı rastgele Japon isimlerini romaji okunuşlarıyla birlikte alın.',
        'faq' => [
            [
                'question' => 'Bunlar gerçek Japon isimleri mi?',
                'answer' => 'Evet. Yaygın Japon soyadlarını ve popüler adları bir araya getirirler.',
            ],
            [
                'question' => 'Neden soyad önce geliyor?',
                'answer' => 'Japonca\'da soyad önce gelir. Parantez içindeki romaji ise İngilizce\'de yaygın olan ad-önce sırasını kullanır.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Fantastik İsim Üretici',
        'title' => 'Fantastik İsim Üretici - Cüce, Büyücü, Vampir ve D&D İsimleri',
        'description' => 'Elfler, cüceler, büyücüler, vampirler, dragonborn, tieflingler, tanrılar ve daha fazlası gibi fantastik karakterler için isimler oluşturun.',
        'faq' => [
            [
                'question' => 'İsimler benzersiz mi?',
                'answer' => 'Heceler ve unvanlardan oluşturulurlar, bu yüzden çok sayıda yeni kombinasyon elde edersiniz.',
            ],
            [
                'question' => 'Bu isimleri oyunumda veya kitabımda kullanabilir miyim?',
                'answer' => 'Evet. İsimler üretilmiştir, bu yüzden onları istediğiniz gibi kullanabilirsiniz.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Yer Adı Üretici',
        'title' => 'Fantastik Kasaba, Krallık ve Okul Adı Üretici',
        'description' => 'Yer adları, krallıklar, simge yapılar, büyü okulları ve okulları ile hikâye mekânı fikirleri üretin.',
        'faq' => [
            [
                'question' => 'Hikâye mekânı nedir?',
                'answer' => 'Bir hikâyenin nerede geçtiğine dair tek satırlık bir fikir; örneğin yüz yıldır yağmur yağmamış uçan bir şehir gibi.',
            ],
            [
                'question' => 'Adları oyunumda veya kitabımda kullanabilir miyim?',
                'answer' => 'Evet. Adlar üretilmiş olduğu için istediğiniz gibi kullanabilirsiniz.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Kitap Başlığı Üretici',
        'title' => 'Kitap Başlığı Üretici - Fantastik, Gizem, Romantik ve Bilim Kurgu',
        'description' => 'Fantastik, gizem, romantik, bilim kurgu ve gerilim hikâyeleri için kitap başlığı fikirleri edinin.',
        'faq' => [
            [
                'question' => 'Bunlar gerçek kitapların başlıkları mı?',
                'answer' => 'Hayır. Şablonlardan oluşturulurlar, ancak kısa bir başlık tesadüfen var olan bir kitapla aynı olabilir.',
            ],
            [
                'question' => 'Bir tür seçebilir miyim?',
                'answer' => 'Evet ya da karışık bir liste için Herhangi biri seçeneğini seçebilirsiniz.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Cadılar Bayramı Kostüm Üretici',
        'title' => 'Rastgele Cadılar Bayramı Kostüm Fikri Üretici',
        'description' => 'Tek bir kişi veya tüm bir grup için rastgele Cadılar Bayramı kostüm fikirleri edinin.',
        'faq' => [
            [
                'question' => 'Ne tür fikirler veriyor?',
                'answer' => 'Bir sürpriz unsur ile klasik bir karakter; örneğin disko vampiri ya da uykulu mumya gibi.',
            ],
            [
                'question' => 'Grup kostümleri var mı?',
                'answer' => 'Evet. Arkadaşlar ve aileler için fikirler almak üzere Grup kostümü seçeneğini açın.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Rastgele Spor Üretici',
        'title' => 'Rastgele Spor Üretici',
        'description' => 'Oyunlar, beden eğitimi dersleri, çizim konuları veya yeni bir şey denemek için rastgele sporlar seçin.',
        'faq' => [
            [
                'question' => 'Kaç spor var?',
                'answer' => 'Okçuluktan yogaya kadar 60\'tan fazla.',
            ],
            [
                'question' => 'Tekrar etmeden seçebilir mi?',
                'answer' => 'Evet. Her liste bir sporu asla tekrarlamaz.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Uzunluk Dönüştürücü',
        'title' => 'Uzunluk Dönüştürücü: Metre, Feet, İnç, Mil ve Daha Fazlası',
        'description' => 'Metrik ve İngiliz birimleri arasında dönüştürme yapın: milimetre, santimetre, metre, kilometre, inç, feet, yard, mil ve deniz mili.',
        'faq' => [
            [
                'question' => 'Bir inçte kaç santimetre vardır?',
                'answer' => 'Tam olarak 2,54. İnç, 1959\'dan beri 25,4 mm olarak tanımlanmaktadır.',
            ],
            [
                'question' => 'Tek bir listede birimleri karıştırabilir miyim?',
                'answer' => 'Evet. Bir sayının ardına 6 ft veya 12 in gibi bir birim ekleyin; o satır bu birimden dönüştürülür.',
            ],
        ],
        'labels' => [
            'invalid' => 'Sayı değil: :value',
            'invalid_unit' => 'Bilinmeyen birim: :value',
            'unknown_unit' => 'Dönüştürülecek ve dönüştürülecek birimi seçin',
        ],
    ],

    'weight-converter' => [
        'name' => 'Ağırlık Dönüştürücü',
        'title' => 'Ağırlık Dönüştürücü: Kilogram, Pound, Ons, Stone ve Daha Fazlası',
        'description' => 'Ağırlık ve kütleyi gram, kilogram, ton, ons, pound, stone, ABD ve İngiliz tonu ile karat arasında dönüştürün.',
        'faq' => [
            [
                'question' => 'Bir kilogramda kaç pound vardır?',
                'answer' => 'Yaklaşık 2,2046. Bir pound tam olarak 0,45359237 kg\'dır.',
            ],
            [
                'question' => 'US ton ile UK ton arasındaki fark nedir?',
                'answer' => 'US (short) ton 2.000 lb, yaklaşık 907 kg\'dır. UK (long) ton ise 2.240 lb, yaklaşık 1.016 kg\'dır. Metrik ton ise 1.000 kg\'dır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Sayı değil: :value',
            'invalid_unit' => 'Bilinmeyen birim: :value',
            'unknown_unit' => 'Dönüştürülecek ve dönüştürülen birimi seçin',
        ],
    ],

    'volume-converter' => [
        'name' => 'Hacim Dönüştürücü',
        'title' => 'Hacim Dönüştürücü: Litre, Galon, Bardak, Fluid Ounce ve Daha Fazlası',
        'description' => 'Sıvı ve mutfak hacimlerini mililitre, litre, metreküp, çay kaşığı, yemek kaşığı, bardak, pint, quart ile US veya UK galon arasında dönüştürün.',
        'faq' => [
            [
                'question' => 'US ve UK galonları aynı mı?',
                'answer' => 'Hayır. Bir US galon yaklaşık 3,785 L, bir UK (imperial) galon ise yaklaşık 4,546 L\'dir. Pint ve fluid ounce değerleri de farklıdır, bu yüzden doğru birimi seçin.',
            ],
            [
                'question' => 'Hangi bardak kullanılıyor?',
                'answer' => 'US geleneksel bardağı, bir US galonun 1/16\'sı, yaklaşık 236,6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Sayı değil: :value',
            'invalid_unit' => 'Bilinmeyen birim: :value',
            'unknown_unit' => 'Dönüştürülecek ve dönüştürülen birimi seçin',
        ],
    ],

    'area-converter' => [
        'name' => 'Alan Dönüştürücü',
        'title' => 'Alan Dönüştürücü: Metrekare, Fit Kare, Dönüm, Hektar ve Daha Fazlası',
        'description' => 'Alanı milimetrekare, santimetrekare, metrekare ve kilometrekare, hektar, inç kare, fit, yard ve mil kare ile dönüm arasında dönüştürün.',
        'faq' => [
            [
                'question' => 'Bir metrekarede kaç fit kare vardır?',
                'answer' => 'Yaklaşık 10,764.',
            ],
            [
                'question' => 'Bir dönüm ne kadar büyüktür?',
                'answer' => '43.560 fit kare, yaklaşık 4.047 m² veya 0,405 hektar.',
            ],
        ],
        'labels' => [
            'invalid' => 'Sayı değil: :value',
            'invalid_unit' => 'Bilinmeyen birim: :value',
            'unknown_unit' => 'Dönüştürülecek ve dönüştürülen birimi seçin',
        ],
    ],

    'time-converter' => [
        'name' => 'Zaman Dönüştürücü',
        'title' => 'Zaman Birimi Dönüştürücü: Saniye, Dakika, Saat, Gün, Yıl ve Daha Fazlası',
        'description' => 'Süreleri nanosaniye, milisaniye, saniye, dakika, saat, gün, hafta, ay, yıl, on yıl ve yüzyıl arasında dönüştürün.',
        'faq' => [
            [
                'question' => 'Burada bir ay veya bir yıl ne kadar sürer?',
                'answer' => 'Ortalama Gregoryen yılı 365,2425 gündür, bir ay ise bunun on ikide biri, yaklaşık 30,44 gündür. Tam takvim süreleri için gün birimini kullanın.',
            ],
            [
                'question' => 'Bir zaman damgasını tarihe dönüştürebilir miyim?',
                'answer' => 'Bunun için Unix Zaman Damgası Dönüştürücü\'yü kullanın. Bu araç sürelerin uzunluğunu dönüştürür.',
            ],
        ],
        'labels' => [
            'invalid' => 'Sayı değil: :value',
            'invalid_unit' => 'Bilinmeyen birim: :value',
            'unknown_unit' => 'Dönüştürülecek ve dönüştürülen birimi seçin',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Sıcaklık Dönüştürücü',
        'title' => 'Sıcaklık Dönüştürücü: Celsius, Fahrenheit, Kelvin ve Rankine',
        'description' => 'Sıcaklıkları Celsius, Fahrenheit, Kelvin ve Rankine arasında dönüştürün.',
        'faq' => [
            [
                'question' => 'Celsius\'tan Fahrenheit\'a dönüşüm formülü nedir?',
                'answer' => '°F = °C × 9/5 + 32. Örneğin, 20 °C, 68 °F\'dir.',
            ],
            [
                'question' => 'Negatif sıcaklıkları dönüştürebilir miyim?',
                'answer' => 'Evet. -40 gibi eksi işaretini girin. -40\'ta Celsius ve Fahrenheit ölçekleri birbirine eşit olur.',
            ],
        ],
        'labels' => [
            'invalid' => 'Sayı değil: :value',
            'invalid_unit' => 'Bilinmeyen birim: :value',
            'unknown_unit' => 'Dönüştürmek için kaynak ve hedef birimi seçin',
        ],
    ],

    'speed-converter' => [
        'name' => 'Hız Dönüştürücü',
        'title' => 'Hız Dönüştürücü: km/s, mil/s, m/s, Knot ve Mach',
        'description' => 'Hızı metre/saniye, kilometre/saat, mil/saat, knot, fit/saniye ve Mach arasında dönüştürün.',
        'faq' => [
            [
                'question' => 'km/s değerini mil/s\'ye nasıl dönüştürürüm?',
                'answer' => '1,609344\'e bölün. Örneğin, 100 km/s yaklaşık 62,14 mil/s eder.',
            ],
            [
                'question' => 'Burada Mach 1 hangi hıza karşılık gelir?',
                'answer' => '343 m/s; kuru havada 20 °C\'deki ses hızıdır. Gerçek değer sıcaklık ve rakıma göre değişir.',
            ],
        ],
        'labels' => [
            'invalid' => 'Sayı değil: :value',
            'invalid_unit' => 'Bilinmeyen birim: :value',
            'unknown_unit' => 'Dönüştürmek için kaynak ve hedef birimi seçin',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Veri Depolama Dönüştürücü',
        'title' => 'Veri Depolama Dönüştürücü: Bayt, KB, MB, GB, TB ve GiB',
        'description' => 'Dosya ve disk boyutlarını bit, bayt, kilobayt, megabayt, gigabayt ve terabayt ile bunların ikili karşılıkları KiB, MiB, GiB ve TiB arasında dönüştürün.',
        'faq' => [
            [
                'question' => 'Neden 1 TB\'lık diskim yaklaşık 931 GB gösteriyor?',
                'answer' => 'Disk üreticileri ondalık birimleri kullanır (1 TB = 10¹² bayt), birçok sistem ise ikili birimleri gösterir (1 TiB = 2⁴⁰ bayt). 1 TB, yaklaşık 0,909 TiB\'dir ve "931 GB" olarak gösterilir.',
            ],
            [
                'question' => 'Küçük b ile büyük B arasındaki fark nedir?',
                'answer' => 'Küçük b bit, büyük B ise 8 bitten oluşan bayttır. Ağ hızları genellikle bit cinsinden verilir.',
            ],
        ],
        'labels' => [
            'invalid' => 'Sayı değil: :value',
            'invalid_unit' => 'Bilinmeyen birim: :value',
            'unknown_unit' => 'Dönüştürmek için kaynak ve hedef birimi seçin',
        ],
    ],

    'currency-converter' => [
        'name' => 'Döviz Çevirici',
        'title' => 'Döviz Çevirici: USD, EUR, GBP, JPY, VND ve 60 para birimi',
        'description' => 'ABD doları, euro, sterlin, yen ve Vietnam dongu dahil 60 para birimi arasında, her gün güncellenen kurlarla para çevirin.',
        'faq' => [
            [
                'question' => 'Döviz kurları ne sıklıkla güncellenir?',
                'answer' => 'Günde bir kez. Bunlar alış ve satış fiyatının ortasındaki piyasa ortalama kurlarıdır; bankanız veya kartınız biraz farklı bir kur uygulayabilir.',
            ],
            [
                'question' => 'Bir çeviriyi paylaşabilir miyim?',
                'answer' => 'Evet. Sayfa adresi tutarı ve para birimlerini saklar; yer imlerine ekleyebilir veya bağlantıyı gönderebilirsiniz.',
            ],
        ],
        'labels' => [
            'amount' => 'Tutar',
            'rate_updated' => 'Piyasa ortalama kuru · güncelleme :date',
            'common_amounts' => 'Sık kullanılan tutarlar',
            'other_currencies' => 'Diğer para birimlerinde',
            'invalid' => 'Tutar değil: :value',
            'rates_unavailable' => 'Döviz kurları yüklenemedi. Bağlantınızı kontrol edip tekrar deneyin.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy Ücret Hesaplayıcı',
        'title' => 'Etsy Ücret Hesaplayıcı - Etsy Ücretleri, Kâr ve Başabaş Fiyatı',
        'description' => 'Etsy listeleme, işlem, ödeme işleme ve Offsite Ads ücretlerini hesaplayın; her satıştaki kârınızı ve marjınızı görün.',
        'faq' => [
            [
                'question' => 'Etsy satış başına hangi ücretleri alır?',
                'answer' => '0,20 $ listeleme ücreti, ürün fiyatı ile kargo üzerinden %6,5 işlem ücreti ve ABD\'de %3 + 0,25 $ olan ödeme işleme ücreti. Satışı bir reklam getirirse Offsite Ads %12 veya %15 ekler.',
            ],
            [
                'question' => 'Maliyet olarak ne girmeliyim?',
                'answer' => 'Ürünün size maliyet olan her şey: malzeme, ambalaj ve ödediğiniz kargo ücreti. Geçerli değilse kargo veya maliyetleri 0 bırakın.',
            ],
            [
                'question' => 'Başabaş fiyatı nedir?',
                'answer' => 'Satışın tüm Etsy ücretlerini ve maliyetlerinizi karşıladığı, yani kârınızın sıfır olduğu en düşük ürün fiyatıdır.',
            ],
            [
                'question' => 'Ücretler her zaman kesin midir?',
                'answer' => 'Etsy\'nin yayımladığı standart oranlara dayanır. Bazı ülkeler düzenleyici işletme ücreti veya kur dönüştürme ücreti ekler, satış vergisi ise dahil değildir; kesin tutar için Etsy ödeme hesabınızı kontrol edin.',
            ],
        ],
        'fields' => [
            'price' => 'Ürün fiyatı',
            'shipping' => 'Tahsil edilen kargo ücreti',
            'costs' => 'Maliyetleriniz',
        ],
        'labels' => [
            'order_total' => 'Sipariş toplamı',
            'total_fees' => 'Toplam ücretler',
            'of_order' => 'Siparişin :percent',
            'costs' => 'Maliyetleriniz',
            'profit' => 'Kâr',
            'margin' => 'Marj',
            'break_even' => 'Başabaş fiyatı',
            'break_even_hint' => 'Zarar etmeden satış yapabileceğiniz en düşük fiyat',
            'listing_fee' => 'Listeleme ücreti',
            'transaction_fee' => 'İşlem ücreti',
            'processing_fee' => 'Ödeme işleme',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify Ücret Hesaplayıcı',
        'title' => 'Shopify Ücret Hesaplayıcı - İşlem Ücretleri ve Sipariş Başına Kâr',
        'description' => 'Basic, Grow ve Advanced planlarında Shopify Payments kart ücretlerini ve üçüncü taraf işlem ücretlerini hesaplayın; sipariş başına kârınızı görün.',
        'faq' => [
            [
                'question' => 'Shopify satış başına ne kadar komisyon alır?',
                'answer' => 'ABD\'de Shopify Payments ile çevrimiçi kart ödemeleri Basic planda %2,9 + 0,30 $, Grow planda %2,7 + 0,30 $, Advanced planda %2,5 + 0,30 $ tutarındadır.',
            ],
            [
                'question' => 'Üçüncü taraf işlem ücreti nedir?',
                'answer' => 'PayPal gibi başka bir ödeme sağlayıcısı kullanırsanız Shopify, sağlayıcının kendi ücretine ek olarak Basic planda %2, Grow planda %1, Advanced planda %0,6 ücret alır.',
            ],
            [
                'question' => 'Aylık plan ücreti dahil mi?',
                'answer' => 'Hayır. Hesaplayıcı her siparişteki ücretleri gösterir. Sipariş başına maliyetini görmek için aylık plan ücretinizi sipariş sayınıza bölün.',
            ],
        ],
        'fields' => [
            'price' => 'Ürün fiyatı',
            'shipping' => 'Tahsil edilen kargo ücreti',
            'costs' => 'Maliyetleriniz',
        ],
        'labels' => [
            'order_total' => 'Sipariş toplamı',
            'total_fees' => 'Toplam ücretler',
            'of_order' => 'Siparişin :percent oranı',
            'costs' => 'Maliyetleriniz',
            'profit' => 'Kâr',
            'margin' => 'Marj',
            'break_even' => 'Başabaş fiyatı',
            'break_even_hint' => 'Zarar etmeden satılabilecek en düşük fiyat',
            'card_fee' => 'Kart komisyonu',
            'third_party_fee' => 'Üçüncü taraf komisyonu',
            'paypal_fee' => 'PayPal komisyonu',
            'gateway_note' => 'Ödeme sağlayıcınızın kendi ücretleri dahil değildir.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay Komisyon Hesaplayıcı',
        'title' => 'eBay Komisyon Hesaplayıcı - Nihai Değer Komisyonu ve Kâr',
        'description' => 'eBay nihai değer komisyonunu, sipariş başına ücreti ve Promoted Listings maliyetlerini hesaplayın; kârınızı ve başabaş fiyatınızı görün.',
        'faq' => [
            [
                'question' => 'eBay nihai değer komisyonu ne kadar?',
                'answer' => 'ABD\'deki çoğu kategoride alıcının ödediği toplamın %13,6\'sıdır (7.500 $\'a kadar), bu tutarın üzerinde ise %2,35\'tir. Bazı kategorilerde farklı oranlar geçerlidir, bu yüzden oranı değiştirebilirsiniz.',
            ],
            [
                'question' => 'Sipariş başına ücret nedir?',
                'answer' => '10 $ ve altındaki siparişler için 0,30 $, daha yüksek tutarlı siparişler için 0,40 $.',
            ],
            [
                'question' => 'Promoted Listings nasıl hesaplanır?',
                'answer' => 'Reklam oranınızı girin. Hesaplayıcı bu oranı sipariş toplamı üzerinden uygular; öne çıkarılan bir satış da bu şekilde faturalandırılır.',
            ],
            [
                'question' => 'Satış vergisi dahil mi?',
                'answer' => 'Hayır. eBay, tahsil ettiği satış vergisi üzerinden de nihai değer komisyonu alır, bu yüzden gerçek komisyonunuz biraz daha yüksek olabilir.',
            ],
        ],
        'fields' => [
            'price' => 'Ürün fiyatı',
            'shipping' => 'Tahsil edilen kargo ücreti',
            'costs' => 'Maliyetleriniz',
        ],
        'labels' => [
            'order_total' => 'Sipariş toplamı',
            'total_fees' => 'Toplam komisyonlar',
            'of_order' => 'Siparişin :percent oranı',
            'costs' => 'Maliyetleriniz',
            'profit' => 'Kâr',
            'margin' => 'Marj',
            'break_even' => 'Başabaş fiyatı',
            'break_even_hint' => 'Zarar etmeden satılabilecek en düşük fiyat',
            'final_value_fee' => 'Nihai değer komisyonu',
            'per_order_fee' => 'Sipariş başına ücret',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal Komisyon Hesaplayıcı',
        'title' => 'PayPal Komisyon Hesaplayıcı - Komisyonlar ve Ne Kadar İstemeli',
        'description' => 'PayPal\'ın bir ödemeden ne kadar kestiğini veya komisyonlar düşüldükten sonra tam bir tutar almak için ne kadar talep etmeniz gerektiğini görün.',
        'faq' => [
            [
                'question' => 'PayPal ne kadar komisyon alır?',
                'answer' => 'ABD\'de PayPal Checkout ödemelerinde %3,49 + 0,49 $, kartlı ödemelerde %2,99 + 0,49 $, mal ve hizmet ödemelerinde %2,99 komisyon alınır. Uluslararası ödemelerde %1,5 ek ücret uygulanır.',
            ],
            [
                'question' => 'Tam olarak istediğim tutarı nasıl alabilirim?',
                'answer' => '"İstenecek tutar" seçeneğini seçin ve almak istediğiniz tutarı girin. Hesaplayıcı, komisyonlar düşüldükten sonra bu tutarı elde etmeniz için talep etmeniz gereken tutarı bulur.',
            ],
            [
                'question' => 'Hangi ödeme türünü seçmeliyim?',
                'answer' => 'Web sitenizdeki bir PayPal düğmesiyle yapılan ödemeler için PayPal ile Ödeme, PayPal üzerinden kartla yapılan ödemeler için kartla ödeme, bir PayPal hesabından size gönderilen ödemeler için ise mal ve hizmet seçeneğini seçin.',
            ],
        ],
        'fields' => [
            'amount' => 'Ödeme tutarı',
            'target' => 'Almak istediğiniz tutar',
        ],
        'labels' => [
            'payment' => 'Ödeme',
            'fee' => 'PayPal komisyonu',
            'you_receive' => 'Eline geçen tutar',
            'request' => 'İstenecek tutar',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Kâr Marjı Hesaplayıcı',
        'title' => 'Kâr Marjı Hesaplayıcı - Marj, Maliyet Üzerine Kâr ve Satış Fiyatı',
        'description' => 'Maliyet ve fiyattan kârı, marjı ve maliyet üzerine kâr oranını hesaplayın ya da hedef marj veya hedef kâr oranı için satış fiyatını bulun.',
        'faq' => [
            [
                'question' => 'Marj ile maliyet üzerine kâr oranı (markup) arasındaki fark nedir?',
                'answer' => 'Marj, kârın satış fiyatındaki payıdır. Markup ise kârın maliyetteki payıdır. Maliyeti 40 $ olan ve 100 $\'a satılan bir ürünün marjı %60, markup oranı %150\'dir.',
            ],
            [
                'question' => 'Hedef marj için fiyatı nasıl bulurum?',
                'answer' => '"Marjdan fiyat" seçeneğini seçin, maliyeti ve istediğiniz marjı girin. Fiyat = maliyet ÷ (1 − marj) formülüyle bulunur.',
            ],
            [
                'question' => 'Marj neden %100 olamaz?',
                'answer' => '%100 marj, ürünün maliyetinin sıfır olduğu anlamına gelir. Gerçek bir maliyetten yola çıkıldığında hiçbir fiyat bu marja ulaşamaz.',
            ],
        ],
        'fields' => [
            'cost' => 'Maliyet',
            'price' => 'Satış fiyatı',
            'margin' => 'Hedef marj',
            'markup' => 'Hedef markup',
        ],
        'labels' => [
            'margin_too_high' => 'Marj %100\'ün altında olmalıdır',
            'cost' => 'Maliyet',
            'price' => 'Fiyat',
            'profit' => 'Kâr',
            'margin' => 'Marj',
            'markup' => 'Markup',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Kredi Hesaplama',
        'title' => 'Kredi Hesaplama - Aylık Taksit, Faiz ve Ödeme Süresi',
        'description' => 'Bir kredinin aylık taksitini, toplam faizini ve toplam maliyetini hesaplayın; ek ödemelerin krediyi nasıl kısalttığını görün.',
        'faq' => [
            [
                'question' => 'Aylık taksit nasıl hesaplanır?',
                'answer' => 'Standart amortisman formülünü kullanır: taksit = P × r ÷ (1 − (1 + r)^−n). Burada P kredi tutarı, r aylık faiz oranı (yıllık oran ÷ 12) ve n ay sayısıdır.',
            ],
            [
                'question' => 'Aylık ek ödeme ne işe yarar?',
                'answer' => 'Ek tutarın tamamı doğrudan anaparadan düşer, bu yüzden her ay daha az faiz işler. Kredi daha erken biter ve toplamda daha az öder­siniz.',
            ],
            [
                'question' => 'Masrafları, sigortayı veya vergileri içerir mi?',
                'answer' => 'Hayır. Sabit faiz oranıyla yalnızca anapara ve faizi kapsar. Kredi masraflarını, sigortayı veya emlak vergisini ayrıca ekleyin.',
            ],
            [
                'question' => 'Faiz oranı %0 ise ne olur?',
                'answer' => 'Kredi tutarı doğrudan ay sayısına bölünür ve faiz uygulanmaz.',
            ],
        ],
        'fields' => [
            'amount' => 'Kredi tutarı',
            'rate' => 'Yıllık faiz oranı',
            'term_years' => 'Kredi vadesi (yıl)',
            'term_months' => 'Kredi vadesi (ay)',
            'extra' => 'Aylık ek ödeme',
        ],
        'labels' => [
            'term_required' => 'En az 1 aylık bir kredi vadesi girin',
            'term_too_long' => 'Kredi vadesi en fazla 100 yıl olabilir',
            'monthly_payment' => 'Aylık taksit',
            'includes_extra' => 'Ek :amount dahil',
            'total_interest' => 'Toplam faiz',
            'of_total' => 'Toplam ödemenin :percent kadarı',
            'interest_saved' => ':amount daha az faiz',
            'total_paid' => 'Toplam ödeme',
            'payoff_time' => 'Ödeme süresi',
            'payments' => 'Aylık :count taksit',
            'time_saved' => ':time daha erken',
            'principal' => 'Kredi tutarı',
            'interest' => 'Faiz',
            'note' => 'Sabit faiz oranı, aylık ödemeler ve masraf olmadığı varsayılır.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Konut Kredisi Hesaplama',
        'title' => 'Konut Kredisi Hesaplama - Vergi ve Sigortalı Aylık Taksit',
        'description' => 'Konut fiyatı, peşinat, faiz oranı ve vadeye göre emlak vergisi, sigorta ve aidat dahil aylık konut kredisi taksidinizi hesaplayın.',
        'faq' => [
            [
                'question' => 'Aylık taksite neler dahildir?',
                'answer' => 'Kredinin anapara ve faizi, ayrıca yıllık emlak vergisi ile konut sigortasının on ikide biri ve varsa aylık site aidatı.',
            ],
            [
                'question' => 'Ne kadar peşinat gerekir?',
                'answer' => 'Kredi verene ve kredi türüne bağlıdır. %20 yaygındır çünkü genellikle özel ipotek sigortasından (PMI) kaçınmayı sağlar, ancak birçok kredi daha azını kabul eder.',
            ],
            [
                'question' => 'PMI dahil mi?',
                'answer' => 'Hayır. Peşinatınız %20\'nin altındaysa kredi veren PMI ekleyebilir. Dahil etmek için yıllık maliyetini konut sigortası alanına ekleyin.',
            ],
            [
                'question' => 'Değişken faizli konut kredilerinde çalışır mı?',
                'answer' => 'Tüm vade boyunca sabit faiz oranı varsayılır. Değişken faizli konut kredisinde yalnızca güncel orana göre taksit tutarı gösterilir.',
            ],
        ],
        'fields' => [
            'price' => 'Konut fiyatı',
            'down_payment' => 'Peşinat',
            'rate' => 'Yıllık faiz oranı',
            'term_years' => 'Kredi vadesi (yıl)',
            'property_tax' => 'Yıllık emlak vergisi',
            'insurance' => 'Yıllık konut sigortası',
            'hoa' => 'Aylık site/aidat ücreti (HOA)',
        ],
        'labels' => [
            'down_payment_too_high' => 'Peşinat en fazla %100 olabilir',
            'term_required' => 'En az 1 yıllık bir kredi vadesi girin',
            'monthly_payment' => ': Aylık taksit',
            'principal_interest' => 'Anapara ve faiz',
            'of_payment' => 'Taksitin :percent',
            'loan_amount' => 'Kredi tutarı',
            'down_payment_amount' => ':amount peşinat',
            'total_interest' => 'Toplam faiz',
            'over_term' => 'Toplam :count aylık taksit boyunca',
            'property_tax' => 'Emlak vergisi',
            'insurance' => 'Konut sigortası',
            'hoa' => 'Site/aidat ücreti (HOA)',
            'taxes_fees' => 'Vergiler, sigorta ve HOA',
            'note' => 'Sabit faiz oranı varsayılır. Özel mortgage sigortası (PMI) ve kapanış masrafları dahil değildir.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Bileşik Faiz Hesaplama',
        'title' => 'Bileşik Faiz Hesaplama - Birikim ve Yatırım Getirisi',
        'description' => 'Başlangıç tutarının ve aylık katkıların bileşik faizle nasıl büyüdüğünü görün; yıllık, üç aylık, aylık veya günlük bileşikleme seçin.',
        'faq' => [
            [
                'question' => 'Bileşik faiz nedir?',
                'answer' => 'Bakiyenize eklenen ve sonrasında kendisi de faiz getiren faizdir. Zamanla faizin faizi, yatırdığınız tutarlardan daha hızlı büyür.',
            ],
            [
                'question' => 'Bileşikleme sıklığı neyi değiştirir?',
                'answer' => 'Faizin ne sıklıkla eklendiğini. Ne kadar sık eklenirse aynı oranla o kadar çok kazanırsınız: Aylık bileşiklenen %7, yıllık efektif %7,23 eder.',
            ],
            [
                'question' => 'Katkılar ne zaman eklenir?',
                'answer' => 'Her ayın sonunda. Her katkı, kalan aylar boyunca faiz getirir.',
            ],
            [
                'question' => 'Vergileri veya enflasyonu içeriyor mu?',
                'answer' => 'Hayır. Sonuç; vergi, masraf ve enflasyon öncesi bakiyedir.',
            ],
        ],
        'fields' => [
            'principal' => 'Başlangıç tutarı',
            'contribution' => 'Aylık katkı',
            'rate' => 'Yıllık faiz oranı',
            'years' => 'Yıl',
        ],
        'labels' => [
            'years_too_long' => 'En fazla 100 yıl girin',
            'final_balance' => 'Son bakiye',
            'interest_earned' => 'Kazanılan faiz',
            'of_balance' => 'Son bakiyenin :percent kadarı',
            'total_contributions' => 'Toplam katkı',
            'effective_rate' => 'Efektif yıllık faiz oranı',
            'effective_rate_hint' => 'Bileşik getiri dahil oran',
            'principal' => 'Başlangıç tutarı',
            'contributions' => 'Aylık katkı',
            'interest' => 'Faiz',
            'note' => 'Katkılar her ayın sonunda eklenir. Vergiler, ücretler ve enflasyon dahil değildir.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Birikim Hedefi Hesaplama',
        'title' => 'Birikim Hedefi Hesaplama - Her Ay Ne Kadar Biriktirmeli?',
        'description' => 'Mevcut birikiminizi ve onun getireceği faizi de hesaba katarak, belirli bir tarihe kadar birikim hedefinize ulaşmak için her ay ne kadar biriktirmeniz gerektiğini öğrenin.',
        'faq' => [
            [
                'question' => 'Aylık yatırılacak tutar nasıl hesaplanır?',
                'answer' => 'Mevcut birikiminiz son tarihe kadar faizle büyür. Hesaplayıcı, bu tutarların kazandığı faiz de dahil olmak üzere hedefin geri kalanını karşılayan eşit aylık tutarı bulur.',
            ],
            [
                'question' => 'Faiz yoksa ne yapmalıyım?',
                'answer' => '%0 girin. Bu durumda aylık tutar, hâlâ ihtiyaç duyulan miktarın ay sayısına bölünmesiyle bulunur.',
            ],
            [
                'question' => 'Aylık tutar neden 0 çıkıyor?',
                'answer' => 'Mevcut birikiminiz kazandığı faizle kendi başına hedefe ulaşıyor, bu yüzden ek para yatırmanız gerekmiyor.',
            ],
        ],
        'fields' => [
            'goal' => 'Birikim hedefi',
            'current' => 'Mevcut birikim',
            'rate' => 'Yıllık faiz oranı',
            'years' => 'Hedefe ulaşma süresi (yıl)',
        ],
        'labels' => [
            'years_required' => 'En az 1 yıl girin',
            'years_too_long' => 'En fazla 100 yıl girin',
            'monthly_deposit' => 'Aylık yatırılacak tutar',
            'for_months' => ':count ay boyunca',
            'total_deposits' => 'Toplam yatırılan tutar',
            'interest_earned' => 'Kazanılan faiz',
            'final_balance' => 'Son bakiye',
            'reached_without_deposits' => 'Mevcut birikiminiz hedefe kendi başına ulaşıyor',
            'current' => 'Mevcut birikim',
            'deposits' => 'Aylık yatırımlar',
            'interest' => 'Faiz',
            'note' => 'Faiz aylık olarak bileşikleştirilir ve para her ayın sonunda yatırılır.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'ROI Hesaplama',
        'title' => 'ROI Hesaplama - Yatırım Getirisi ve Yıllık ROI',
        'description' => 'Yatırılan tutar, geri dönen tutar ve elde tutma süresinden yatırım getirisini, kâr veya zararı ve yıllıklandırılmış ROI\'yi hesaplayın.',
        'faq' => [
            [
                'question' => 'ROI nasıl hesaplanır?',
                'answer' => 'ROI = (geri dönen tutar − yatırılan tutar) ÷ yatırılan tutar. 10.000 yatırıp 15.000 geri alan bir yatırımın ROI\'si %50\'dir.',
            ],
            [
                'question' => 'Yıllıklandırılmış ROI nedir?',
                'answer' => 'Aynı sonucu veren yıllık büyüme oranıdır, CAGR olarak da bilinir: (geri dönen ÷ yatırılan)^(1 ÷ yıl) − 1. Farklı sürelerle elde tutulan yatırımları karşılaştırmanızı sağlar.',
            ],
            [
                'question' => 'ROI negatif olabilir mi?',
                'answer' => 'Evet. Yatırdığınızdan daha azını geri alırsanız ROI negatif olur ve kaybettiğiniz oranı gösterir.',
            ],
        ],
        'fields' => [
            'invested' => 'Yatırılan tutar',
            'returned' => 'Geri dönen tutar',
            'years' => 'Elde tutma süresi (yıl)',
        ],
        'labels' => [
            'invested_required' => 'Yatırılan tutarı girin',
            'roi' => 'ROI',
            'gain' => 'Kazanç',
            'annualized_roi' => 'Yıllık ROI',
            'annualized_hint' => 'Görmek için elde tutma süresini yıl olarak girin',
            'multiple' => 'Para çarpanı',
            'returned' => 'Geri dönen tutar',
            'invested' => 'Yatırılan tutar',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Sanal Piyano',
        'title' => 'Sanal Piyano - Klavyenizle Online Piyano Çalın',
        'description' => 'Tarayıcınızda fare, dokunmatik ekran, bilgisayar klavyesi veya MIDI klavye ile piyano çalın; çaldığınız her notanın ve akorun adını görün.',
        'faq' => [
            [
                'question' => 'Piyano çalmak için hangi bilgisayar tuşları kullanılır?',
                'answer' => 'A, S, D, F, G, H, J, K, L ve ; tuşları beyaz tuşları, W, E, T, Y, U, O ve P tuşları siyah tuşları çalar. Z ve X tuşları oktavı aşağı ve yukarı kaydırır.',
            ],
            [
                'question' => 'Bazı akorlar bilgisayar klavyemde neden ses vermiyor?',
                'answer' => 'Birçok bilgisayar klavyesi, üç veya daha fazla tuşun bazı kombinasyonlarına aynı anda basıldığını algılayamaz. Dokunmatik ekranda veya MIDI klavyede böyle bir sınır yoktur.',
            ],
            [
                'question' => 'Gerçek bir dijital piyanoyu bağlayabilir miyim?',
                'answer' => 'Evet; piyanonuzda USB veya Bluetooth MIDI varsa ve tarayıcınız Web MIDI\'yi destekliyorsa (Chrome, Edge ve Firefox destekler) bağlayabilirsiniz. Tarayıcı desteklemiyorsa bağlan düğmesi gizlenir.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Piyano klavyesi',
            'playing' => 'Çaldığınız',
            'octave' => 'Bilgisayar tuşları şuradan başlar:',
            'octave_down' => 'Bir oktav aşağı',
            'octave_up' => 'Bir oktav yukarı',
            'connect_midi' => 'MIDI klavyeyi bağla',
            'midi_connected' => 'Bağlandı: :name',
            'midi_none' => 'MIDI klavye bulunamadı. Bir tane takın, otomatik olarak bağlanır.',
            'midi_denied' => 'Tarayıcı MIDI erişimini engelledi. Site ayarlarından izin verip tekrar deneyin.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Piyano Akor Bulucu',
        'title' => 'Piyano Akor Bulucu - Akorlar, Notalar ve Çevrimler',
        'description' => 'Herhangi bir akorun hangi piyano tuşlarından oluştuğunu görün. Kök sesi, akor türünü ve çevrimi seçin; notaları, akor sembolünü ve sesini alın.',
        'faq' => [
            [
                'question' => 'Çevrim (inversiyon) nedir?',
                'answer' => 'Aynı akorun en altında farklı bir notanın bulunmasıdır. Do majör akoru, ana konumda Do–Mi–Sol, birinci çevrimde Mi–Sol–Do, ikinci çevrimde Sol–Do–Mi şeklindedir.',
            ],
            [
                'question' => 'C/E içindeki eğik çizgi ne anlama gelir?',
                'answer' => 'Eğik çizgiden sonraki harf en alttaki notadır. C/E, en altında Mi bulunan bir Do majör akorudur; yani birinci çevrimidir.',
            ],
            [
                'question' => 'Bir siyah tuş neden bir akorda Re♭, başka bir akorda Do♯ olarak adlandırılır?',
                'answer' => 'Tuş aynıdır. Ad, akora göre değişir; çünkü akordaki her notanın kendi harfi vardır. Akor bulucu, en az diyez ve bemol gerektiren kök adını seçer.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Piyano klavyesi',
            'inversion_missing' => 'Bu akorun burada 3. çevrimi yok, bu yüzden 2. çevrim gösteriliyor.',
            'play_chord' => 'Akoru çal',
            'play_notes' => 'Nota nota çal',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Piyano Gam Bulucu',
        'title' => 'Piyano Gam Bulucu - Gamlar, Notalar ve Parmak Numaraları',
        'description' => 'Piyanoda majör, minör, pentatonik, blues ve modal gamların tuşlarını, notalarını ve parmak numaralarını görün; her birini dinleyin.',
        'faq' => [
            [
                'question' => 'Parmak numaraları ne anlama gelir?',
                'answer' => 'Her iki elde de sayım baş parmaktan başlar: 1 baş parmak, 2 işaret parmağı, 3 orta parmak, 4 yüzük parmağı, 5 serçe parmaktır.',
            ],
            [
                'question' => 'Tek doğru parmak düzeni bu mu?',
                'answer' => 'Hayır. Bu, bir oktav çıkış için yaygın olarak öğretilen bir parmak düzenidir; inmek için tersten çalın. Bazı gamlarda öğretmenler ve kitaplar farklı düzenler önerir, daha uzun geçişlerde de en üst notadaki parmak değişir.',
            ],
            [
                'question' => 'Minör gamlar arasındaki fark nedir?',
                'answer' => 'Doğal minör, ton işaretindeki notaları kullanır. Armonik minör 7. notayı yükseltir. Melodik minör 6. ve 7. notayı yükseltir; geleneksel olarak çıkarken böyle, inerken doğal minör olarak çalınır. Burada ise iki yönde de aynı çalınır.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Piyano klavyesi',
            'notes' => 'Notalar',
            'degrees' => 'Dereceler',
            'finger_numbers' => '1 baş parmak, 5 ise serçe parmaktır.',
            'no_fingering' => 'Parmak numaraları majör, doğal minör ve armonik minör gamlar için gösterilir.',
            'play_scale' => 'Gamı çal',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Piyano Nota Çalışması',
        'title' => 'Piyano Nota Çalışması - Nota Okumayı Pratik Edin',
        'description' => 'Piyano notalarını okumayı öğrenin. Sol veya fa anahtarı portesinde bir nota görün, tuşuna basın ve doğruluğunuzu ile serinizi takip edin.',
        'faq' => [
            [
                'question' => 'Puan nasıl hesaplanır?',
                'answer' => 'Yalnızca her notadaki ilk denemeniz sayılır. İpucu kullanmak yanlış sayılır, notayı atlamak ise puanı değiştirmez.',
            ],
            [
                'question' => 'Oktav önemli mi?',
                'answer' => 'Evet. Porte üzerindeki her yer tam olarak tek bir tuşa karşılık gelir; bu yüzden başka bir oktavdaki doğru harf yanlış sayılır. Yolunuzu bulmanıza yardımcı olmak için klavyedeki her Do (C) tuşu etiketlenmiştir.',
            ],
            [
                'question' => 'Cevabı kendi piyanomda verebilir miyim?',
                'answer' => 'Evet, bunu destekleyen Chrome, Edge veya Firefox gibi bir tarayıcıda MIDI ile bağlanmış bir dijital piyano ile yapabilirsiniz.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Piyano klavyesi',
            'staff' => 'Okunacak tek notalı porte',
            'prompt' => 'Bu nota hangi tuş?',
            'correct_answer' => 'Doğru, bu :note',
            'wrong_answer' => 'Bu :note idi. Tekrar deneyin.',
            'score' => 'İlk deneme',
            'accuracy' => 'Doğruluk',
            'streak' => 'Seri',
            'best_streak' => 'En iyi seri',
            'hint' => 'Tuşu göster',
            'skip' => 'Atla',
            'reset' => 'Baştan başla',
            'connect_midi' => 'MIDI klavyesini bağla',
            'midi_connected' => 'Bağlandı: :name',
            'midi_none' => 'MIDI klavye bulunamadı. Bir tane takın, kendiliğinden bağlanır.',
            'midi_denied' => 'Tarayıcı MIDI erişimini engelledi. Site ayarlarından izin verip tekrar deneyin.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronom',
        'title' => 'Çevrimiçi Metronom - Tempo Tuşlu Ücretsiz BPM Metronomu',
        'description' => '30 ile 250 BPM arasında vurgulu ilk vuruş, alt bölümler ve tempo tuşu olan çevrimiçi metronom ile düzenli tempoyu koruyun.',
        'faq' => [
            [
                'question' => 'BPM ne demek?',
                'answer' => 'Dakikadaki vuruş sayısı. 60 BPM\'de her saniye bir vuruş, 120 BPM\'de iki vuruş vardır.',
            ],
            [
                'question' => 'Bir şarkının temposunu nasıl bulurum?',
                'answer' => 'Her vuruşta Tap\'e basın. Birkaç dokunuştan sonra metronom ortalama tempoyu gösterir. Yeniden başlamak için iki saniye bekleyin.',
            ],
            [
                'question' => 'Hangi tempoda çalışmalıyım?',
                'answer' => 'Yavaş gelse bile hata yapmadığınız bir hızla başlayın. Pasajı arka arkaya birkaç kez temiz çalabildiğinizde hızı 2 ile 5 BPM artırın.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => '1 BPM daha yavaş',
            'faster' => '1 BPM daha hızlı',
            'start' => 'Başlat',
            'stop' => 'Durdur',
            'tap' => 'Tempoyu vurarak belirle',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Yüzde Hesaplama',
        'title' => 'Yüzde Hesaplama - Yüzdesini Bulma, Artış ve İndirim',
        'description' => 'Bir sayının yüzdesini, bir sayının diğerinin yüzde kaçı olduğunu, yüzde değişimi veya indirim ya da zam sonrası fiyatı hesaplayın.',
        'faq' => [
            [
                'question' => 'Bir sayının yüzdesi nasıl hesaplanır?',
                'answer' => 'Sayıyı yüzdeyle çarpıp 100\'e bölün. 150\'nin %20\'si: 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Yüzde artış nasıl hesaplanır?',
                'answer' => 'Eski sayıyı yeni sayıdan çıkarın, eski sayıya bölün ve 100 ile çarpın. 80\'den 100\'e artış (100 − 80) ÷ 80 × 100 = %25\'tir.',
            ],
            [
                'question' => '%20 artıştan sonra %20 azalış neden başlangıç değerine döndürmez?',
                'answer' => 'Her yüzde farklı bir sayı üzerinden hesaplanır. 100\'e %20 eklenince 120 olur, 120\'nin %20\'si 24\'tür; sonuç 96 olur.',
            ],
        ],
        'fields' => [
            'percent' => 'Yüzde',
            'number' => 'Sayı',
            'part' => 'Parça',
            'whole' => 'Bütün',
            'from_value' => 'Eski sayı',
            'to_value' => 'Yeni sayı',
        ],
        'labels' => [
            'result' => 'Sonuç',
            'remaining' => 'Kalan',
            'increase' => 'Artış',
            'decrease' => 'Azalış',
            'difference' => 'Fark',
            'added' => 'Eklenen',
            'saved' => 'Düşülen',
            'percent' => 'Yüzde',
            'number' => 'Sayı',
            'part' => 'Parça',
            'whole' => 'Bütün',
            'from_value' => 'Eski sayı',
            'to_value' => 'Yeni sayı',
            'formula' => 'Formül',
            'whole_required' => 'Bütün 0 olamaz',
            'from_required' => 'Eski sayı 0 olamaz',
        ],
    ],

    'age-calculator' => [
        'name' => 'Yaş Hesaplama',
        'title' => 'Yaş Hesaplama - Yıl, Ay ve Gün Olarak Tam Yaş',
        'description' => 'Doğum tarihinizden yıl, ay ve gün olarak tam yaşınızı, yaşadığınız toplam gün sayısını ve bir sonraki doğum gününüze kalan süreyi öğrenin.',
        'faq' => [
            [
                'question' => 'Yaş nasıl hesaplanır?',
                'answer' => 'Doğum tarihinden itibaren önce tam yıllar, sonra tam aylar, ardından kalan günler sayılır. Artık yıllar ve ayların farklı uzunlukları dikkate alınır.',
            ],
            [
                'question' => 'Başka bir tarihteki yaşımı bulabilir miyim?',
                'answer' => 'Evet. İkinci tarihi, doğum tarihinden sonraki geçmiş ya da gelecek herhangi bir gün olarak değiştirin.',
            ],
            [
                'question' => '29 Şubat\'ta doğduysam ne olur?',
                'answer' => '29 Şubat olmayan yıllarda bu hesaplama aracı doğum gününüzü 28 Şubat olarak sayar.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Doğum tarihi',
            'on_date' => 'Bu tarihteki yaş',
        ],
        'labels' => [
            'age' => 'Yaş',
            'next_birthday' => 'Sonraki doğum gününe kalan süre',
            'born_on' => 'Doğum tarihi',
            'total_months' => 'Toplam ay',
            'total_weeks' => 'Toplam hafta',
            'total_days' => 'Toplam gün',
            'total_hours' => 'Toplam saat',
            'next_age' => 'Sonraki doğum gününde yaş',
            'date_required' => 'İki tarihi de girin',
            'birth_after' => 'Doğum tarihi diğer tarihten önce olmalıdır',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'VKİ Hesaplama',
        'title' => 'VKİ Hesaplama - kg veya lb ile Vücut Kitle İndeksi',
        'description' => 'Boy ve kilonuzdan vücut kitle indeksinizi (VKİ) hesaplayın, kategorisini görün ve boyunuza uygun sağlıklı kilo aralığını öğrenin.',
        'faq' => [
            [
                'question' => 'VKİ nasıl hesaplanır?',
                'answer' => 'VKİ, kilogram cinsinden kilonuzun metre cinsinden boyunuzun karesine bölünmesiyle bulunur. 65 kg ve 1,70 m için sonuç 65 ÷ (1,70 × 1,70) = 22,5 olur.',
            ],
            [
                'question' => 'Hangi kategorileri seçmeliyim?',
                'answer' => 'DSÖ kategorileri uluslararası düzeyde kullanılır. Asya-Pasifik kategorilerinde fazla kilo 23\'ten, obezite 25\'ten başlar; çünkü birçok Asya toplumunda sağlık riskleri daha düşük VKİ değerlerinde ortaya çıkar.',
            ],
            [
                'question' => 'VKİ herkes için doğru mudur?',
                'answer' => 'Hayır. Kası yağdan ayırt edemez, bu yüzden sporcular ve yaşlılar için yanıltıcı olabilir. Hamilelik için uygun değildir, çocuklar için ise yaşa ve cinsiyete göre eğri tabloları gerekir. Sağlığınızı doğru değerlendirebilecek kişi bir hekimdir.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Boy (cm)',
            'weight_kg' => 'Kilo (kg)',
            'height_ft' => 'Boy (fit)',
            'height_in' => 'Boy (inç)',
            'weight_lb' => 'Kilo (pound)',
        ],
        'labels' => [
            'bmi' => 'VKİ',
            'healthy_weight' => 'Sağlıklı kilo aralığı',
            'for_your_height' => 'boyunuz için',
            'underweight' => 'Zayıf',
            'healthy' => 'Sağlıklı kilo',
            'overweight' => 'Fazla kilolu',
            'obese' => 'Obezite',
            'size_required' => 'Boyunuzu ve kilonuzu girin',
            'height_unlikely' => 'Boyu kontrol edin. 50 ile 300 cm arasında olmalıdır',
            'note' => 'Yalnızca yetişkinler içindir. VKİ bir tarama ölçütüdür, tanı değildir.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Resim Kırpma',
        'title' => 'Online Resim Kırpma - Ücretsiz Fotoğraf Kırpıcı',
        'description' => 'Bir kutuyu sürükleyerek JPG, PNG veya WebP resmini kırpın; kare, 16:9 ve 4:5 gibi sabit oranları ya da piksel cinsinden tam bir boyutu kullanın. Tarayıcınızda çalışır.',
        'faq' => [
            [
                'question' => 'Tam bir boyuta nasıl kırparım?',
                'answer' => 'Genişliği ve yüksekliği piksel olarak yazın, ardından kutuyu saklamak istediğiniz bölüme sürükleyin.',
            ],
            [
                'question' => 'Kırpmak kaliteyi düşürür mü?',
                'answer' => 'Sakladığınız bölümün boyutu değiştirilmez. PNG kayıpsız kalır, JPG veya WebP ise yüksek kalitede yeniden kaydedilir.',
            ],
            [
                'question' => 'Görselim yükleniyor mu?',
                'answer' => 'Hayır. Görsel tarayıcınızda kırpılır ve cihazınızdan asla çıkmaz.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Kırpma alanı: taşımak için sürükleyin veya ok tuşlarını kullanın',
            'unsupported' => 'Tarayıcınız bu görseli açamıyor. PNG, JPG, GIF veya WebP dosyası deneyin',
            'original_size' => 'önceki boyut: :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Parola Oluşturucu',
        'title' => 'Güçlü Parola Oluşturucu - Rastgele ve Güvenli',
        'description' => 'Güçlü rastgele parolalar oluşturun. Uzunluğu ve büyük harf, küçük harf, rakam ve sembol kullanılıp kullanılmayacağını seçin. Tarayıcınızda oluşturulur.',
        'faq' => [
            [
                'question' => 'Parola ne kadar uzun olmalı?',
                'answer' => 'En az 12 karakter kullanın, önemli hesaplar için 16 veya daha fazla olsun. Fazladan uzunluk, fazladan sembolden daha çok güç katar.',
            ],
            [
                'question' => 'Bu parolaları kullanmak güvenli mi?',
                'answer' => 'Evet. Tarayıcınızın kriptografik rastgele sayı üretecinden gelirler, asla gönderilmez veya saklanmaz. Kullandığınız parolayı bir parola yöneticisine kaydedin.',
            ],
            [
                'question' => 'Birbirine benzeyen karakterler nedir?',
                'answer' => 'Kolay karıştırılan karakterlerdir: I, l ve 1 ile O, o ve 0. Parolayı biri elle okuyacaksa veya yazacaksa bunları hariç tutun.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'En az bir karakter türünü açın',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem Ipsum Oluşturucu',
        'title' => 'Lorem Ipsum Oluşturucu - Yer Tutucu Metin',
        'description' => 'Paragraf, cümle veya kelime sayısına göre düz metin ya da HTML paragraf etiketleriyle lorem ipsum yer tutucu metni oluşturun.',
        'faq' => [
            [
                'question' => 'Lorem ipsum nedir?',
                'answer' => 'Gerçek metin hazır olmadan önce bir sayfa düzenini doldurmak için kullanılan karıştırılmış Latince metindir. MÖ 45\'te Cicero\'nun yazdığı bir esere dayanır.',
            ],
            [
                'question' => 'Neden gerçek metin kullanmayayım?',
                'answer' => 'Okunabilir metin dikkati anlamına çeker. Yer tutucu metin ise insanların düzeni, yazı tiplerini ve boşlukları değerlendirmesini sağlar.',
            ],
            [
                'question' => 'HTML olarak alabilir miyim?',
                'answer' => 'Evet. Her paragrafı <p> etiketleriyle sarmak için HTML etiketleri seçeneğini açın.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Metin Karşılaştırma Aracı',
        'title' => 'Metin Farkı - İki Metni Online Karşılaştırın',
        'description' => 'İki metni karşılaştırın, nelerin eklendiğini, silindiğini veya değiştiğini satır satır ve kelime kelime görün. Metniniz tarayıcınızda kalır.',
        'faq' => [
            [
                'question' => 'Renkler ne anlama geliyor?',
                'answer' => 'Kırmızı satırlar yalnızca özgün metinde, yeşil satırlar yalnızca değiştirilmiş metinde bulunur. Bir satırın içinde farklı olan kelimeler daha belirgin vurgulanır.',
            ],
            [
                'question' => 'Boşlukları veya büyük harfleri yok sayabilir miyim?',
                'answer' => 'Evet. Boşlukları yoksay veya Büyük/küçük harfi yoksay seçeneğini açın; yalnızca bu yönden farklı olan satırlar aynı sayılır.',
            ],
            [
                'question' => 'Kopyala bana ne verir?',
                'answer' => 'Git ve yama araçlarının kullandığı biçim olan birleşik diff verir; silinen satırlar − ile, eklenen satırlar + ile gösterilir.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'İlk sürümü buraya yapıştırın',
            'placeholder_changed' => 'İkinci sürümü buraya yapıştırın',
            'empty' => 'Farkları görmek için bir metnin iki sürümünü yapıştırın.',
            'identical' => 'Metinler aynı',
            'added' => 'Eklenen satırlar: :count',
            'removed' => 'Silinen satırlar: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Regex Test Aracı',
        'title' => 'Regex Test Aracı - Düzenli İfadeleri Online Test Edin',
        'description' => 'Düzenli ifadeyi metninizde test edin. Her eşleşmeyi konumu ve gruplarıyla birlikte vurgulanmış görün, değiştirme sonucunu önizleyin.',
        'faq' => [
            [
                'question' => 'Hangi regex sözdizimini kullanıyor?',
                'answer' => 'Tarayıcınızın çalıştırdığı JavaScript sözdizimini. Çoğu desen PHP, Python ve Java\'da da aynı çalışır, ancak lookbehind ve adlandırılmış gruplar gibi bazı özellikler farklıdır.',
            ],
            [
                'question' => 'Değiştirmede grupları nasıl kullanırım?',
                'answer' => 'İlk grup için $1, ikinci grup için $2, adlandırılmış grup için $<name> ve eşleşmenin tamamı için $& yazın.',
            ],
            [
                'question' => 'Neden deseninin çok uzun sürdüğünü söylüyor?',
                'answer' => '(a+)+ gibi iç içe tekrarlar, motorun çok büyük sayıda kombinasyonu denemesine neden olabilir. Sayfa donmasın diye test 2 saniye sonra durdurulur.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'örn. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Aranacak metni yapıştırın',
            'placeholder_replacement' => 'örn. $1',
            'hint_pattern' => 'Çevresinde eğik çizgi olmadan yazın. Bayrakları yukarıdan seçin.',
            'hint_replacement' => 'İsteğe bağlı. Değiştirme sonrasındaki metni görmek için doldurun.',
            'empty' => 'Eşleşmeleri görmek için bir desen girin.',
            'match_count' => 'Eşleşme sayısı: :count',
            'replaced' => 'Değiştirdikten sonra',
            'too_slow' => 'Bu desen çok uzun sürüyor. Örneğin iç içe tekrarları kaldırarak basitleştirin.',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML, CSS ve JavaScript Küçültücü',
        'title' => 'HTML, CSS ve JS Küçültücü - Kodu Online Küçültün',
        'description' => 'HTML, CSS veya JavaScript kodundaki yorumları ve fazla boşlukları kaldırarak sayfaların daha hızlı yüklenmesini sağlayın. Kod tarayıcınızda işlenir.',
        'faq' => [
            [
                'question' => 'Küçültme kodumun çalışma şeklini değiştirir mi?',
                'answer' => 'Hayır. Bu araç yalnızca tarayıcıların yok saydığı yorumları ve boşlukları kaldırır. Değişkenleri yeniden adlandırmaz ve kodunuzu yeniden yazmaz.',
            ],
            [
                'question' => 'Küçültülmüş kodu tekrar okunabilir hale getirebilir miyim?',
                'answer' => 'Evet, satır sonlarını ve girintiyi yeniden eklemek için Kod Düzenleyici\'yi kullanın. Yorumlar kalıcı olarak silinir, bu yüzden orijinal dosyanızı saklayın.',
            ],
            [
                'question' => 'JavaScript sonucu neden diğer küçültücülerden daha büyük?',
                'answer' => 'Terser gibi derleme araçları değişken adlarını da kısaltır ve ifadeleri yeniden yazar. Bu daha fazla tasarruf sağlar ancak adlara dayanan kodu bozabilir.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Bu JavaScript kodunda söz dizimi hatası var',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML Biçimlendirici',
        'title' => 'YAML Biçimlendirici ve Doğrulayıcı - Girintiyi Online Düzeltin',
        'description' => 'YAML\'ı tutarlı girintiyle biçimlendirin, hatalara karşı kontrol edin ve anahtarlarını sıralayın. Yorumlar, tırnaklar ve sayılar yazdığınız gibi kalır.',
        'faq' => [
            [
                'question' => 'Yorumlarım korunuyor mu?',
                'answer' => 'Evet. Yorumlar ait oldukları anahtarın veya değerin yanında kalır. Boş satırlar kaldırılır.',
            ],
            [
                'question' => 'Biçimlendirme değerlerimi değiştirir mi?',
                'answer' => 'Hayır. 1.10, yes ve 0o14 gibi değerler yazdığınız şekilde geri yazılır, tırnak içindeki metinler de tırnaklı kalır.',
            ],
            [
                'question' => 'YAML neden sekme karakterini kabul etmez?',
                'answer' => 'YAML standardı girinti için yalnızca boşluğa izin verir. Her sekmeyi boşluklarla değiştirin, ardından yeniden biçimlendirin.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geçersiz YAML',
            'comments_removed' => 'Bu dosyada yorumlar korunamadı',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Cron İfadesi Açıklayıcı',
        'title' => 'Cron İfadesi Açıklayıcı - Anlamı ve Sonraki Çalışma Zamanları',
        'description' => 'Bir cron zamanlamasını yapıştırın; her alanın ne anlama geldiğini ve saat diliminizde bir sonraki çalışma zamanlarını görün.',
        'faq' => [
            [
                'question' => 'Beş alan ne anlama geliyor?',
                'answer' => 'Soldan sağa: dakika, saat, ayın günü, ay ve haftanın günü. Yıldız işareti her değer anlamına gelir.',
            ],
            [
                'question' => '*/15 ne anlama gelir?',
                'answer' => 'En düşük değerden başlayarak her 15 birimde bir. Dakika alanında saatin 0, 15, 30 ve 45. dakikaları anlamına gelir.',
            ],
            [
                'question' => 'İşim neden beklemediğim günlerde çalışıyor?',
                'answer' => 'Hem ayın gününü hem de haftanın gününü belirtirseniz, cron yalnızca ikisi birden eşleştiğinde değil, herhangi biri eşleştiğinde çalışır.',
            ],
        ],
        'labels' => [
            'minute' => 'Dakika',
            'hour' => 'Saat',
            'day' => 'Ayın günü',
            'month' => 'Ay',
            'weekday' => 'Haftanın günü',
            'every_minute' => 'her dakika',
            'every_hour' => 'her saat',
            'every_day' => 'her gün',
            'every_month' => 'her ay',
            'every_weekday' => 'haftanın her günü',
            'either_day' => 'Ayın günü veya haftanın günü eşleştiğinde çalışır.',
            'next_runs' => 'Sonraki çalışmalar',
            'never' => 'Bu zamanlama hiç çalışmaz, çünkü böyle bir tarih yoktur.',
            'five_fields' => 'Bir cron zamanlaması 5 alan gerektirir: ":line"',
            'seconds_field' => 'Bu, saniye alanı olan bir zamanlamaya benziyor. İlk alanı kaldırın ve 5 alan kullanın: ":line"',
            'invalid_field' => ':field: ":value" geçerli değil',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML Varlık Kodlayıcı ve Çözücü',
        'title' => 'HTML Varlık Kodlayıcı ve Çözücü - Çevrimiçi HTML Escape',
        'description' => '<, > ve & gibi karakterleri metin olarak görünmeleri için HTML varlıklarına dönüştürün veya varlıkları tekrar normal karakterlere çevirin.',
        'faq' => [
            [
                'question' => 'HTML\'i ne zaman kodlamam gerekir?',
                'answer' => 'Bir sayfada kodun veya özel karakterlerin metin olarak görünmesini istediğinizde. Kodlama yapılmazsa tarayıcı <b> ifadesini göstermek yerine etiket olarak okur.',
            ],
            [
                'question' => 'Hangi karakterler her zaman kodlanır?',
                'answer' => 'HTML\'de anlamı olan beş karakter: &, <, >, " ve \'. Aksanlı harfleri, simgeleri ve emojileri de kodlamak için seçeneği açın.',
            ],
            [
                'question' => 'Kodlama kullanıcı girdisini güvenli yapar mı?',
                'answer' => 'Etiketler arasındaki metin ve tırnak içindeki öznitelikler için güvenlidir. Script, stil veya bağlantıların içinde yeterli değildir; orada kullandığınız çerçevenin kendi kaçış yöntemini kullanın.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Yinelenen Satırları Sil',
        'title' => 'Yinelenen Satırları Çevrimiçi Sil - Listeyi Temizle',
        'description' => 'Listedeki tekrar eden satırları silin ve her birinin ilkini özgün sırayla koruyun. E-postalar, anahtar kelimeler ve günlükler için kullanışlıdır.',
        'faq' => [
            [
                'question' => 'Bir satırın hangi kopyası korunur?',
                'answer' => 'İlki. Kalan satırlar aynı sırada kalır.',
            ],
            [
                'question' => 'Aynı görünen iki satır neden birlikte korunuyor?',
                'answer' => 'Büyük harf veya boşluk bakımından farklı olabilirler. Aynı sayılmaları için Büyük/küçük harfi yok say ve Satırları kırp seçeneklerini açın.',
            ],
            [
                'question' => 'Boyut sınırı var mı?',
                'answer' => 'Sabit bir sınır yok. Her şey tarayıcınızda çalıştığı için yüz binlerce satırlık listeler çoğu bilgisayarda sorunsuz çalışır.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Satırları Sırala',
        'title' => 'Satırları Çevrimiçi Alfabetik Sırala - A\'dan Z\'ye, Uzunluk, Rastgele',
        'description' => 'Bir listeyi alfabetik sıraya koyun, ters çevirin, satır uzunluğuna göre sıralayın veya rastgele karıştırın.',
        'faq' => [
            [
                'question' => 'Sayılar nasıl sıralanır?',
                'answer' => 'Sayıları değerine göre sırala açıkken "item 2", "item 10" öncesine gelir. Rakam rakam karşılaştırmak için kapatın.',
            ],
            [
                'question' => 'Aksanlı harfler nasıl sıralanır?',
                'answer' => 'Siteyi görüntülediğiniz dilin alfabesine göre sıralanır; böylece é veya ñ gibi harfler ana dili konuşan bir okuyucunun beklediği yere gelir.',
            ],
            [
                'question' => 'Bir listeyi birden fazla kez karıştırabilir miyim?',
                'answer' => 'Evet. Başka bir sıra seçip tekrar Karıştır\'a basın ya da metni düzenleyin; yeni bir rastgele sıra elde edersiniz.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Süslü Yazı Oluşturucu',
        'title' => 'Süslü Yazı Oluşturucu - Kopyala Yapıştır Yazı Tipleri',
        'description' => 'Düz metni kalın, italik, el yazısı, gotik ve diğer stillere dönüştürüp sosyal medya biyografilerinde, gönderilerde ve sohbetlerde kullanın.',
        'faq' => [
            [
                'question' => 'Bunlar gerçek yazı tipleri mi?',
                'answer' => 'Hayır. Bunlar biçimlendirilmiş harflere benzeyen özel Unicode karakterleridir, bu yüzden nereye yapıştırırsanız yapıştırın görünümlerini korurlar.',
            ],
            [
                'question' => 'Neden boş kutular görüyorum?',
                'answer' => 'Cihazınızda veya uygulamanızda bu karakterleri içeren bir yazı tipi yok. Başka bir stil deneyin; kalın ve italik en çok yerde çalışır.',
            ],
            [
                'question' => 'Dezavantajları var mı?',
                'answer' => 'Ekran okuyucular bu harfleri atlayabilir veya tek tek okuyabilir, arama da bunları her zaman bulamaz. Bunları süs için kullanın, önemli bilgiler için kullanmayın.',
            ],
        ],
        'labels' => [
            'bold' => 'Kalın',
            'italic' => 'İtalik',
            'bold_italic' => 'Kalın italik',
            'sans_bold' => 'Modern kalın',
            'sans_italic' => 'Modern italik',
            'script' => 'El yazısı',
            'bold_script' => 'Kalın el yazısı',
            'gothic' => 'Gotik',
            'double_struck' => 'Çift çizgili',
            'monospace' => 'Daktilo',
            'circled' => 'Daireler',
            'squared' => 'Kareler',
            'wide' => 'Geniş',
            'strikethrough' => 'Üstü çizili',
            'underline' => 'Altı çizili',
            'upside_down' => 'Ters çevrilmiş',
            'copy' => 'Kopyala',
            'copied' => 'Kopyalandı!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Favicon Oluşturucu',
        'title' => 'Favicon Oluşturucu - Görselden favicon.ico ve Uygulama Simgeleri Oluştur',
        'description' => 'Bir logoyu veya fotoğrafı favicon.ico dosyasına ve bir web sitesinin ihtiyaç duyduğu tüm simge boyutlarına dönüştürün, eklemek için gereken HTML koduyla birlikte.',
        'faq' => [
            [
                'question' => 'İndirilen pakette neler var?',
                'answer' => 'favicon.ico (16, 32 ve 48 piksel), 16 ile 512 piksel arasında PNG simgeler, bir Apple touch icon, bir web manifest dosyası ve HTML kodunu içeren bir ZIP.',
            ],
            [
                'question' => 'Hangi görselle başlamalıyım?',
                'answer' => 'En az 512 × 512 piksel boyutunda, basit şekilli kare bir görsel. Küçük ayrıntılar ve uzun yazılar 16 pikselde kaybolur.',
            ],
            [
                'question' => 'Eski favicon\'um neden hâlâ görünüyor?',
                'answer' => 'Tarayıcılar favicon\'ları uzun süre saklar. Yenisini görmek için sayfayı gizli pencerede açın veya önbelleği temizleyin.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Bu dosya görsel olarak okunamadı',
            'small_image' => 'Bu görsel yalnızca :size piksel. Büyük simgeler bulanık görünebilir, mümkünse en az 512 × 512 kullanın.',
            'html_heading' => 'Bunu <head> içine ekleyin',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Çark Çevirici',
        'title' => 'Çark Çevirici - Rastgele İsim Seçmek İçin Çarkı Çevir',
        'description' => 'İsimleri veya seçenekleri ekleyin, çarkı çevirin ve rastgele birini seçmesine izin verin. Çekilişler, sınıflar, oyunlar ve kararlar için.',
        'faq' => [
            [
                'question' => 'Çark adil mi?',
                'answer' => 'Evet. Her çevirmede her seçeneğin şansı eşittir. Kazanan, çark dönmeye başlamadan önce tarayıcınızın güvenli rastgele sayı üretecisi tarafından seçilir.',
            ],
            [
                'question' => 'Bir seçeneğin şansını artırabilir miyim?',
                'answer' => 'Evet. Onu birden fazla satıra ekleyin, her satır kendi diliminini alır.',
            ],
            [
                'question' => 'Birden fazla farklı kazananı nasıl seçerim?',
                'answer' => '"Her çevirmeden sonra kazananı çıkar" seçeneğini açın, böylece kimse iki kez kazanamaz.',
            ],
        ],
        'labels' => [
            'entry' => 'Seçenek :number',
            'entries' => 'Girişler (her satıra bir tane)',
            'spin' => 'Çevir',
            'winner' => 'Kazanan',
            'history' => 'Önceki sonuçlar',
            'need_two' => 'Çevirmek için en az iki giriş ekleyin.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Saat Dilimi Dönüştürücü',
        'title' => 'Saat Dilimi Dönüştürücü - Dünyanın Dört Bir Yanındaki Saatleri Karşılaştırın',
        'description' => 'Bir tarih ve saati başka bir saat dilimine dönüştürün, büyük şehirlerde saatin kaç olduğunu görün. Yaz saati uygulaması dahildir.',
        'faq' => [
            [
                'question' => 'Yaz saati uygulaması hesaba katılıyor mu?',
                'answer' => 'Evet. Dönüştürücü, bugünün değil, seçtiğiniz tarihte her şehirde geçerli olan kuralları kullanır.',
            ],
            [
                'question' => 'UTC nedir?',
                'answer' => 'Eş Güdümlü Evrensel Zaman; tüm saat dilimlerinin ölçüldüğü standarttır. UTC+7, UTC\'den 7 saat ileridir.',
            ],
            [
                'question' => 'Şehrim listede yok. Ne seçmeliyim?',
                'answer' => 'Aynı saat diliminde bulunan bir şehri seçin. Çoğu ülke için başkent veya en büyük şehir iyi bir seçimdir.',
            ],
        ],
        'fields' => [
            'date' => 'Tarih',
            'time' => 'Saat',
        ],
        'labels' => [
            'difference' => 'Saat farkı',
            'ahead' => '`:city` :hours ileride',
            'behind' => '`:city` :hours geride',
            'same_time' => 'Aynı saat',
            'skipped' => 'Bu anda saatler ileri alınıyor, bu nedenle bu saat ilk saat diliminde mevcut değil. Bir sonraki geçerli saat kullanıldı.',
            'date_required' => 'Bir tarih ve saat girin',
        ],
    ],

    'vat-calculator' => [
        'name' => 'KDV Hesaplayıcı',
        'title' => 'KDV Hesaplayıcı - KDV Ekleyin veya Çıkarın (KDV ve GST)',
        'description' => 'Bir fiyata KDV ekleyin ya da KDV dahil bir fiyattaki net tutarı ve vergiyi bulun. GST ve satış vergisi dahil her oranla çalışır.',
        'faq' => [
            [
                'question' => 'Bir fiyattan KDV\'yi nasıl çıkarırım?',
                'answer' => 'Fiyatı 1 artı oran değerine bölün. %20 KDV ile 120 ÷ 1,20 = 100 olur, yani KDV 20\'dir.',
            ],
            [
                'question' => 'Neden toplamdan doğrudan %20 çıkaramıyorum?',
                'answer' => 'Çünkü KDV, toplamın değil net fiyatın %20\'sidir. 120\'nin %20\'si 24\'tür, ancak içindeki KDV yalnızca 20\'dir.',
            ],
            [
                'question' => 'Hangi oranı kullanmalıyım?',
                'answer' => 'Oranlar ülkeye ve ürüne göre değişir. Güncel oranı vergi dairenizden kontrol edin.',
            ],
        ],
        'fields' => [
            'price' => 'Fiyat',
            'vat_rate' => 'KDV oranı',
        ],
        'labels' => [
            'net' => 'KDV hariç fiyat',
            'vat' => 'KDV',
            'gross' => 'KDV dahil fiyat',
            'price_required' => 'Bir fiyat girin',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Vietnam Maaş Hesaplayıcı',
        'title' => 'Vietnam Brütten Nete Maaş Hesaplama 2027',
        'description' => 'Vietnam\'daki bir maaşı brütten nete ya da netten brüte çevirin; 2027 sigorta oranları, aile indirimleri ve gelir vergisi dahildir.',
        'faq' => [
            [
                'question' => 'Vietnam\'da net maaş nasıl hesaplanır?',
                'answer' => 'Net maaş, brüt maaştan zorunlu sigorta (%10,5) ve gelir vergisi düşüldükten sonra kalan tutardır. Vergi, sigorta ve aile indirimleri düşüldükten sonra kalan tutar üzerinden alınır.',
            ],
            [
                'question' => 'Aile indirimleri nelerdir?',
                'answer' => 'Kendiniz için ayda 15,5 milyon VND, kayıtlı her bakmakla yükümlü olunan kişi için 6,2 milyon VND.',
            ],
            [
                'question' => 'Sigorta maaşı nedir?',
                'answer' => 'Şirketinizin sosyal sigorta için bildirdiği maaştır. Brüt maaşınızdan düşükse bu tutarı girin. Maaşın tamamını kullanmak için 0 bırakın.',
            ],
        ],
        'fields' => [
            'salary' => 'Aylık maaş (VND)',
            'dependents' => 'Bakmakla yükümlü olunan kişi sayısı',
            'insurance_salary' => 'Sigorta maaşı (VND, 0 = maaşın tamamı)',
        ],
        'labels' => [
            'gross' => 'Brüt maaş',
            'net' => 'Net maaş',
            'insurance' => 'Sigorta',
            'social' => 'Sosyal sigorta',
            'health' => 'Sağlık sigortası',
            'unemployment' => 'İşsizlik sigortası',
            'income' => 'Vergi öncesi gelir',
            'personal_deduction' => 'Kişisel indirim',
            'dependents_deduction' => 'Bakmakla yükümlü olunan kişi indirimi',
            'taxable' => 'Vergiye tabi gelir',
            'tax' => 'Gelir vergisi',
            'note' => '3 ay veya daha uzun iş sözleşmesi olan vergi mükellefi yerleşikler için, 1 Ocak 2027\'den itibaren geçerli kurallara göre yapılan bir tahmindir. Vergiden muaf ödenekler dahil değildir.',
            'salary_required' => 'Bir maaş girin',
            'salary_too_high' => 'Bu maaş hesaplanamayacak kadar yüksek',
            'insurance_too_high' => 'Sigorta maaşı bu maaş için çok yüksek',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Bahşiş Hesaplama',
        'title' => 'Bahşiş Hesaplama - Hesabı Bahşişle Bölüşün',
        'description' => 'Hesaptaki bahşişi ve hesabı bölüştüğünüzde kişi başına düşen tutarı hesaplayın.',
        'faq' => [
            [
                'question' => 'Ne kadar bahşiş vermeliyim?',
                'answer' => 'Ülkeye göre değişir. ABD\'de restoranlarda %15 ile %20 arası olağandır; birçok başka ülkede ise servis ücrete dahildir ya da küçük bir tutar yeterlidir.',
            ],
            [
                'question' => 'Bahşişi vergiden önceki mi sonraki tutar üzerinden vermeliyim?',
                'answer' => 'İkisi de olur. Vergiden önceki tutar geleneksel tercihtir ve biraz daha düşük bahşiş çıkarır.',
            ],
            [
                'question' => 'Yukarı yuvarlama ne işe yarar?',
                'answer' => 'Her pay bir sonraki tam tutara yükseltilir ve aradaki fark bahşişe eklenir.',
            ],
        ],
        'fields' => [
            'bill' => 'Hesap',
            'tip_percent' => 'Bahşiş',
            'people' => 'Kişi sayısı',
        ],
        'labels' => [
            'per_person' => 'Kişi başı ödeme',
            'tip' => 'Bahşiş',
            'bill' => 'Hesap',
            'total' => 'Bahşişli toplam',
            'people' => 'Kişi sayısı',
            'tip_per_person' => 'Kişi başı bahşiş',
            'bill_required' => 'Hesap tutarını girin',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'GPA Hesaplama',
        'title' => 'GPA Hesaplama - Kredilere Göre Not Ortalaması',
        'description' => 'Harf notlarından 4.0 üzerinden not ortalamanızı veya sayısal notların herhangi bir ölçekte ağırlıklı ortalamasını hesaplayın.',
        'faq' => [
            [
                'question' => 'GPA nasıl hesaplanır?',
                'answer' => 'Her notun puanını dersin kredisiyle çarpın, sonuçları toplayın ve toplam krediye bölün.',
            ],
            [
                'question' => 'Her harf notu kaç puandır?',
                'answer' => 'A 4, B 3, C 2, D 1 ve F 0 puandır. Artı 0,3 ekler, eksi 0,3 düşer; ancak A+ da 4 sayılır.',
            ],
            [
                'question' => '10, 20 veya 100 üzerinden notlar için kullanabilir miyim?',
                'answer' => 'Evet. Sayısal notları seçin ve tüm notları aynı ölçekte girin. Sonuç da bu ölçekte olur.',
            ],
        ],
        'labels' => [
            'course' => 'Ders',
            'credits' => 'Kredi',
            'grade' => 'Not',
            'add' => 'Ders ekle',
            'remove' => 'Dersi kaldır',
            'gpa' => 'GPA',
            'average' => 'Ortalama',
            'total_credits' => 'Toplam kredi',
            'empty' => 'En az bir ders için not seçin.',
        ],
    ],

    'online-timer' => [
        'name' => 'Online Zamanlayıcı',
        'title' => 'Online Zamanlayıcı, Kronometre ve Pomodoro - Sesli ve Ücretsiz',
        'description' => 'Sesli geri sayım zamanlayıcısı, tur zamanlı kronometre ve odaklanarak çalışmak için Pomodoro zamanlayıcısı, hepsi tek sayfada.',
        'faq' => [
            [
                'question' => 'Zamanlayıcı başka bir sekmede çalışmaya devam eder mi?',
                'answer' => 'Evet. Başka sekmeleri kullanırken de saymaya devam eder ve çalar, kalan süre sekme başlığında görünür. Sekmeyi kapatmayın ve bilgisayarın uykuya geçmesine izin vermeyin.',
            ],
            [
                'question' => 'Neden ses duymuyorum?',
                'answer' => 'Sesin açık olduğunu, sekmenin sessize alınmadığını ve ses seviyesinin yüksek olduğunu kontrol edin. Telefonda ayrıca sessiz modu kapatın.',
            ],
            [
                'question' => 'Pomodoro tekniği nedir?',
                'answer' => '25 dakika çalışır, 5 dakika dinlenirsiniz. Dört oturumdan sonra 15 dakikalık daha uzun bir mola verirsiniz.',
            ],
        ],
        'labels' => [
            'hours' => 'Saat',
            'minutes' => 'Dakika',
            'seconds' => 'Saniye',
            'minutes_short' => 'dk',
            'start' => 'Başlat',
            'pause' => 'Duraklat',
            'lap' => 'Tur',
            'skip' => 'Atla',
            'finished' => 'Süre doldu!',
            'focus' => 'Odaklanma',
            'short_break' => 'Kısa mola',
            'long_break' => 'Uzun mola',
            'sessions' => 'Tamamlanan oturumlar',
            'lap_time' => 'Tur süresi',
            'total_time' => 'Toplam süre',
        ],
    ],
];
