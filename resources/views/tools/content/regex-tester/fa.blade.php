{{-- regex-tester page content (fa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>الگو را قبل از استفاده امتحان کنید</h2>
<p>یک عبارت منظم و یک متن وارد کنید تا بلافاصله ببینید چه چیزهایی با آن تطابق دارند. هر تطابق هایلایت می‌شود و همراه با موقعیت و گروه‌هایش در فهرست نمایش داده می‌شود.</p>

<h2>روش استفاده</h2>
<ol>
    <li>الگو را بدون اسلش وارد کنید و فلگ‌های موردنیاز را روشن کنید.</li>
    <li>متنی را که می‌خواهید جست‌وجو شود جای‌گذاری کنید.</li>
    <li>در صورت تمایل، بخش <strong>جایگزینی با</strong> را پر کنید تا متن پس از جایگزینی را پیش‌نمایش ببینید.</li>
</ol>

<h2>راهنمای سریع</h2>
<table>
    <thead>
        <tr><th>الگو</th><th>تطابق با</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>یک رقم</td></tr>
        <tr><td><code>\w</code></td><td>یک حرف از a تا z، یک رقم یا زیرخط</td></tr>
        <tr><td><code>\s</code></td><td>یک فاصله، تب یا خط جدید</td></tr>
        <tr><td><code>.</code></td><td>هر نویسه‌ای به‌جز خط جدید</td></tr>
        <tr><td><code>a*</code></td><td>صفر بار یا بیشتر</td></tr>
        <tr><td><code>a+</code></td><td>یک بار یا بیشتر</td></tr>
        <tr><td><code>a?</code></td><td>صفر یا یک بار</td></tr>
        <tr><td><code>[abc]</code></td><td>یکی از این نویسه‌ها</td></tr>
        <tr><td><code>(abc)</code></td><td>گروهی که می‌توانید آن را به‌صورت <code>$1</code> دوباره استفاده کنید</td></tr>
        <tr><td><code>^</code> و <code>$</code></td><td>ابتدا و انتهای متن، یا ابتدا و انتهای هر خط با فلگ m</td></tr>
    </tbody>
</table>
