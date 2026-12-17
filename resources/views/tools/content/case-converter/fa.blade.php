{{-- case-converter page content (fa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>تبدیل حالت نام‌گذاری متن</h2>
<p>نام متغیرها، ستون‌ها و کلیدها را در چند ثانیه تغییر دهید. هر نام را در یک خط جدا وارد کنید و همه را به camelCase، snake_case، kebab-case یا حالت دیگری تبدیل کنید. مبدل حتی در ورودی‌های ترکیبی مانند <code>getUserByID</code> یا <code>HTTP response</code> کلمات را به درستی جدا می‌کند.</p>

<h2>با این مبدل حالت نام‌گذاری چه کارهایی می‌توانید انجام دهید؟</h2>
<ul>
    <li>تبدیل به camelCase، PascalCase، snake_case، kebab-case، CONSTANT_CASE، Title Case، Sentence case، حروف کوچک یا حروف بزرگ.</li>
    <li>تبدیل کل فهرست یک‌جا: هر خط به‌طور جداگانه تبدیل می‌شود.</li>
    <li>استفاده از هر زبانی، از جمله حروف با علامت diacritic.</li>
</ul>

<h2>نحوه تبدیل حالت نام‌گذاری</h2>
<ol>
    <li>متن خود را در بخش ورودی و هر نام را در یک خط جای‌گذاری کنید.</li>
    <li>حالت مورد نظر را انتخاب کنید.</li>
    <li>نتیجه را کپی کنید.</li>
</ol>

<h2>نگاهی کوتاه به حالت‌های نام‌گذاری</h2>
<table>
    <thead><tr><th>حالت</th><th>نمونه</th><th>رایج در</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>متغیرهای JavaScript و Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>نام کلاس‌ها و کامپوننت‌ها</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python، Ruby و ستون‌های پایگاه داده</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>نشانی‌های اینترنتی، کلاس‌های CSS و نام فایل‌ها</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>ثابت‌ها و متغیرهای محیطی</td></tr>
    </tbody>
</table>

<h2>نمونه</h2>
<x-tool-example :tool="$tool" />
