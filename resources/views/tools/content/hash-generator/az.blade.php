{{-- hash-generator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>MD5, SHA-1, SHA-256 və SHA-512 hash-lərini yaradın</h2>
<p>Hash funksiyası istənilən mətni sabit uzunluqlu barmaq izinə çevirir. Eyni giriş həmişə eyni hash verir, hətta bir hərfin dəyişməsi tamamilə fərqli hash yaradır. Faylları və sətirləri müqayisə etmək, yükləmələri yoxlamaq və ya keş açarları yaratmaq üçün hash-lərdən istifadə edin.</p>

<h2>Bu hash generatoru ilə nə edə bilərsiniz?</h2>
<ul>
    <li>Mətninizin MD5, SHA-1, SHA-256, SHA-384 və SHA-512 hash-lərini eyni anda əldə edin.</li>
    <li>İstənilən dildə və emoji ilə hash yaradın: mətn əvvəlcə əksər proqramlaşdırma dillərində olduğu kimi UTF-8 formatında kodlaşdırılır.</li>
    <li>Hash-ləri kiçik və ya böyük hərflərlə onaltılıq (hexadecimal) formatda göstərin.</li>
</ul>

<h2>Hash necə yaradılır</h2>
<ol>
    <li>Mətninizi Giriş bölməsinə yapışdırın və ya Faylı aç düyməsinə klikləyin.</li>
    <li>Lazım olan hash-i Çıxış bölməsindən kopyalayın.</li>
</ol>

<h2>Hansı hash-dən istifadə etməliyəm?</h2>
<p>Təhlükəsizliklə bağlı hər şey üçün SHA-256 və ya daha güclü alqoritmdən istifadə edin. MD5 və SHA-1 təhlükəsizlik məqsədləri üçün zəifdir, lakin sürətli yoxlama məbləği (checksum) kimi hələ də yararlıdır. Parolları saxlamaq üçün bu hash-lərdən heç birini tək başına istifadə etməyin: bcrypt və ya Argon2 kimi yavaş parol hash alqoritmindən istifadə edin.</p>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />
