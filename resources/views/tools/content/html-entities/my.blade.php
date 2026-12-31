{{-- html-entities page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML တွင် ကုဒ်နှင့် သင်္ကေတများကို လုံခြုံစွာ ပြသပါ</h2>
<p>ဤကိရိယာကို blog ပို့စ်တစ်ခုတွင် ကုဒ်နမူနာထည့်ရန် သို့မဟုတ် <code>&amp;amp;</code> နှင့် <code>&amp;#39;</code> ကဲ့သို့ ကုဒ်များ ပြည့်နေသော စာသားကို သန့်ရှင်းအောင်လုပ်ရန် အသုံးပြုပါ။</p>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />

<h2>အသုံးများသော entity များ</h2>
<table>
    <thead>
        <tr><th>အက္ခရာ</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>မခွဲနိုင်သော နေရာလွတ်</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>accent များကို ကုဒ်ဖြင့်ရေးဖို့ လိုပါသလား။</h2>
<p>ပုံမှန်စာမျက်နှာတွင် မလိုပါ။ UTF-8 အဖြစ် သိမ်းထားလျှင် é ကဲ့သို့ အက္ခရာများသည် မူလအတိုင်း မှန်ကန်စွာ ပြသပါသည်။ ၎င်းတို့ကို ပျက်စီးစေသော စနစ်ဟောင်းများ သို့မဟုတ် အီးမေးလ်များအတွက်သာ ကုဒ်ဖြင့်ရေးပါ။</p>
