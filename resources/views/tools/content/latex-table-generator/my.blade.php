{{-- latex-table-generator page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Spreadsheet မှ LaTeX table များ ဖန်တီးပါ</h2>
<p>LaTeX tabular ကို လက်ဖြင့် ရိုက်ရာတွင် ampersand များကို ရေတွက်ပြီး သင်္ကေတများကို escape လုပ်ရသည်။ Excel, Google Sheets သို့မဟုတ် CSV ဖိုင်မှ ဒေတာကို ကူးထည့်လိုက်ပါက သင့်စာတမ်း သို့မဟုတ် thesis အတွက် အသင့်ဖြစ်သော table ကို ရရှိမည်။</p>

<h2>ဤကိရိယာဖြင့် ဘာလုပ်နိုင်သလဲ?</h2>
<ul>
    <li>ပြည့်စုံသော <code>table</code> နှင့် <code>tabular</code> environment ကို တည်ဆောက်နိုင်သည်။</li>
    <li><code>&amp;</code>, <code>%</code>, <code>$</code>, <code>#</code>, <code>_</code> နှင့် အခြား အထူးအက္ခရာများကို escape လုပ်နိုင်သည်။</li>
    <li>ခေါင်းစီးအတန်းကို စာလုံးမှောင်အဖြစ် ပြုလုပ်ပြီး border များ ထည့်နိုင်သည်၊ သို့မဟုတ် ရိုးရှင်းစွာ ထားနိုင်သည်။</li>
    <li>ကော်လံများကို ဘယ်၊ အလယ် သို့မဟုတ် ညာ ညှိနိုင်သည်။</li>
</ul>

<h2>အသုံးပြုနည်း</h2>
<ol>
    <li>Spreadsheet မှ cell များကို ကူးယူပြီး Input pane တွင် ကူးထည့်ပါ။</li>
    <li>Alignment, ခေါင်းစီးနှင့် border များကို ရွေးချယ်ပါ။</li>
    <li>LaTeX ကို သင့်စာတမ်းထဲ ကူးထည့်ပြီး caption ကို ပြင်ဆင်ပါ။</li>
</ol>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
