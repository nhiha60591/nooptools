{{-- markdown-table-generator page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Spreadsheet မှ Markdown table များ ဖန်တီးပါ</h2>
<p>Markdown table များကို လက်ဖြင့်ရေးရာတွင် နှေးကွေးပြီး အမှားဖြစ်လွယ်ပါသည်။ Excel သို့မဟုတ် Google Sheets မှ cell များကို ကူးယူပြီး ဤနေရာတွင် ကူးထည့်လိုက်ပါက စာသားပုံစံဖြင့် သပ်ရပ်စွာ ညှိထားပြီး GitHub တွင်လည်း ပုံမှန်ပေါ်သော table ရရှိပါမည်။</p>

<h2>ဤကိရိယာဖြင့် ဘာလုပ်နိုင်သလဲ?</h2>
<ul>
    <li>Spreadsheet cell များ သို့မဟုတ် CSV ကို ကူးထည့်နိုင်သည်။</li>
    <li>စာသားအဖြစ်ဖတ်ရလွယ်အောင် ကော်လံများကို padding ဖြင့် ညှိနိုင်သည်။</li>
    <li>ကော်လံများကို ဘယ်၊ အလယ် သို့မဟုတ် ညာ ညှိနိုင်သည်။</li>
    <li>cell အတွင်းရှိ <code>|</code> အက္ခရာများကို escape လုပ်နိုင်သည်။</li>
</ul>

<h2>အသုံးပြုနည်း</h2>
<ol>
    <li>Spreadsheet မှ cell များကို ကူးယူပြီး Input အကွက်တွင် ကူးထည့်ပါ။</li>
    <li>ညှိမည့်ပုံစံနှင့် ပထမအတန်းကို header အဖြစ် သတ်မှတ်မလား ရွေးချယ်ပါ။</li>
    <li>ရလဒ် Markdown ကို သင်၏ README၊ issue သို့မဟုတ် မှတ်စုများသို့ ကူးယူပါ။</li>
</ol>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
