{{-- data-converter page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON၊ YAML၊ XML နှင့် CSV အကြား ပြောင်းလဲခြင်း</h2>
<p>script မရေးဘဲ ဒေတာများကို ဖော်မတ်အကြား ရွှေ့ပါ။ JSON API တုံ့ပြန်မှုကို config ဖိုင်အတွက် YAML သို့၊ CSV ထုတ်ယူမှုကို အက်ပ်အတွက် JSON သို့၊ သို့မဟုတ် XML feed ကို အသုံးပြုနိုင်သော JSON သို့ ပြောင်းလဲပါ။</p>

<h2>ဤပြောင်းလဲကိရိယာဖြင့် ဘာလုပ်နိုင်သလဲ?</h2>
<ul>
    <li>JSON၊ YAML၊ XML နှင့် CSV အကြား မည်သည့်ဦးတည်ရာသို့မဆို ပြောင်းလဲပါ။</li>
    <li>Swap ကို နှိပ်ပါက ထွက်ရှိမှုကို ထည့်သွင်းမှုအဖြစ် ပြန်ပြောင်းပြီး ဦးတည်ရာကို ပြောင်းပြန်လှန်ပေးပါသည်။</li>
    <li>CSV နှင့် XML မှ ဂဏန်းများနှင့် true/false တန်ဖိုးများကို JSON နှင့် YAML တွင် အမှန်တကယ် ဂဏန်းနှင့် boolean အဖြစ် ရယူပါ။</li>
    <li>CSV ဖိုင် ပုံစံမှားနေပါက အတန်းနံပါတ်ပါဝင်သော ရှင်းလင်းသည့် အမှားမက်ဆေ့ချ်ကို ကြည့်ပါ။</li>
    <li>မှန်ကန်သော extension ဖြင့် ရလဒ်ကို ဒေါင်းလုဒ်လုပ်ပါ။</li>
</ul>

<h2>ဒေတာကို ပြောင်းလဲနည်း</h2>
<ol>
    <li>သင့်ဒေတာကို Input အပိုင်းတွင် ကူးထည့်ပါ၊ သို့မဟုတ် Open file ကို နှိပ်ပါ။</li>
    <li>From နှင့် To ဖော်မတ်များကို ရွေးပါ။</li>
    <li>ရလဒ်ကို ကူးယူပါ သို့မဟုတ် ဒေါင်းလုဒ်လုပ်ပါ။</li>
</ol>

<h2>ဘယ်ဖော်မတ်ကို အသုံးပြုသင့်သလဲ?</h2>
<table>
    <thead><tr><th>ဖော်မတ်</th><th>အသင့်တော်ဆုံးအသုံးပြုမှု</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API များနှင့် web အက်ပ်များ</td></tr>
        <tr><td>YAML</td><td>လူက တည်းဖြတ်သော config ဖိုင်များ၊ ဥပမာ Docker Compose၊ Kubernetes နှင့် CI pipeline များ</td></tr>
        <tr><td>XML</td><td>အဟောင်း API များ၊ feed များနှင့် attribute ပါသော စာရွက်စာတမ်းများ</td></tr>
        <tr><td>CSV</td><td>Excel နှင့် Google Sheets ကဲ့သို့ spreadsheet များအတွက် ဇယားများ</td></tr>
    </tbody>
</table>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
