{{-- yaml-formatter page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>ယုံကြည်စိတ်ချရသော သပ်ရပ်သည့် YAML</h2>
<p>YAML သည် indentation ပေါ်တွင် မူတည်သောကြောင့် space တစ်ခု မှားရုံနှင့် configuration ဖိုင်တစ်ခုလုံး ပျက်သွားနိုင်သည်။ ဤ tool သည် ဖိုင်ကို စစ်ဆေးပြီး တန်ဖိုးတစ်ခုမျှ မပြောင်းလဲဘဲ indentation ညီညာစွာဖြင့် ပြန်ရေးပေးသည်။</p>

<h2>YAML ကို format လုပ်နည်း</h2>
<ol>
    <li>သင့် YAML ကို paste လုပ်ပါ၊ သို့မဟုတ် ဖိုင်တစ်ခု ဖွင့်ပါ။</li>
    <li>space 2 ခု သို့မဟုတ် 4 ခု ကို ရွေးပါ။</li>
    <li>key များကို အက္ခရာစဉ်အတိုင်း စီလိုပါက <strong>Key များကို စီရန်</strong> ကို ဖွင့်ပါ။</li>
    <li>ရလဒ်ကို copy လုပ်ပါ သို့မဟုတ် download လုပ်ပါ။ ဖိုင်တွင် အမှားရှိပါက အမှားရှိသည့် line နှင့် column ကို တွေ့ရပါမည်။</li>
</ol>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />

<h2>YAML တွင် မကြာခဏ ဖြစ်တတ်သော အမှားများ</h2>
<ul>
    <li>space အစား tab ကို သုံးခြင်း</li>
    <li><code>name:Demo</code> ကဲ့သို့ colon နောက်ရှိ space ကို ချန်ထားခြင်း</li>
    <li><code>1.10</code> ကဲ့သို့ version ကို ကိုးကားအမှတ်မပါဘဲ ရေးခြင်း၊ ထိုသို့ရေးလျှင် program များစွာက ၎င်းကို ဂဏန်း 1.1 အဖြစ် ဖတ်တတ်သည်</li>
</ul>
