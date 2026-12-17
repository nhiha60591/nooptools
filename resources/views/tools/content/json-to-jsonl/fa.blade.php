{{-- json-to-jsonl page content (fa). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>تبدیل میان JSON و JSON Lines</h2>
<p>بسیاری از ابزارها، از BigQuery و Elasticsearch تا fine-tuning در OpenAI، به یک رکورد JSON در هر خط نیاز دارند. یک آرایهٔ JSON را به JSONL تبدیل کنید، یا JSONL را دوباره به یک آرایهٔ خوانا تبدیل کنید.</p>

<h2>با آن چه کار می‌توانید انجام دهید؟</h2>
<ul>
    <li>تبدیل یک آرایهٔ JSON به JSONL، با یک شیء فشرده در هر خط.</li>
    <li>تبدیل JSONL به یک آرایهٔ JSON با قالب‌بندی خوانا.</li>
    <li>پیدا کردن خط دقیقِ دارای JSON نامعتبر در یک فایل JSONL.</li>
    <li>دانلود نتیجه به‌صورت <code>.jsonl</code> یا <code>.json</code>.</li>
</ul>

<h2>نحوهٔ استفاده</h2>
<ol>
    <li>یک آرایهٔ JSON یا JSONL را در بخش ورودی قرار دهید.</li>
    <li>جهت تبدیل را انتخاب کنید، یا دکمهٔ Swap را فشار دهید.</li>
    <li>نتیجه را کپی یا دانلود کنید.</li>
</ol>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
