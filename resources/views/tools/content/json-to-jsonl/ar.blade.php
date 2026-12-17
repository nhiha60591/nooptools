{{-- json-to-jsonl page content (ar). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>التحويل بين JSON وJSON Lines</h2>
<p>تتطلّب أدوات كثيرة، من BigQuery وElasticsearch إلى الضبط الدقيق (fine-tuning) في OpenAI، سجلّ JSON واحدًا في كل سطر. حوّل مصفوفة JSON إلى JSONL، أو أعد JSONL إلى مصفوفة سهلة القراءة.</p>

<h2>ماذا يمكنك أن تفعل بها؟</h2>
<ul>
    <li>تحويل مصفوفة JSON إلى JSONL، بكائن مضغوط واحد في كل سطر.</li>
    <li>إعادة JSONL إلى مصفوفة JSON منسّقة.</li>
    <li>تحديد السطر الذي يحتوي على JSON غير صالح في ملف JSONL بدقة.</li>
    <li>تنزيل النتيجة بصيغة <code>.jsonl</code> أو <code>.json</code>.</li>
</ul>

<h2>طريقة الاستخدام</h2>
<ol>
    <li>الصق مصفوفة JSON أو JSONL في لوحة الإدخال.</li>
    <li>اختر اتجاه التحويل، أو اضغط زر التبديل.</li>
    <li>انسخ النتيجة أو نزّلها.</li>
</ol>

<h2>مثال</h2>
<x-tool-example :tool="$tool" />
