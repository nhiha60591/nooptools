{{-- json-to-jsonl page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON နှင့် JSON Lines အကြား ပြောင်းလဲခြင်း</h2>
<p>BigQuery နှင့် Elasticsearch မှစ၍ OpenAI fine-tuning အထိ ကိရိယာအများအပြားက မှတ်တမ်းတစ်ခုစီကို လိုင်းတစ်ကြောင်းစီဖြင့် လိုအပ်ကြပါသည်။ JSON array ကို JSONL အဖြစ် ပြောင်းပါ၊ သို့မဟုတ် JSONL ကို ဖတ်ရလွယ်သော array အဖြစ် ပြန်ပြောင်းပါ။</p>

<h2>ဘာတွေလုပ်နိုင်လဲ?</h2>
<ul>
    <li>JSON array ကို JSONL အဖြစ် ပြောင်းပါ၊ object တစ်ခုစီကို လိုင်းတစ်ကြောင်းစီတွင် compact ပုံစံဖြင့် ထားပါ။</li>
    <li>JSONL ကို ပုံစံကျကျ ပြထားသော JSON array အဖြစ် ပြန်ပြောင်းပါ။</li>
    <li>JSONL ဖိုင်ထဲတွင် JSON မမှန်ကန်သော အတိအကျလိုင်းကို ရှာပါ။</li>
    <li>ရလဒ်ကို <code>.jsonl</code> သို့မဟုတ် <code>.json</code> အဖြစ် ဒေါင်းလုဒ်ဆွဲပါ။</li>
</ul>

<h2>အသုံးပြုနည်း</h2>
<ol>
    <li>JSON array သို့မဟုတ် JSONL ကို Input အကွက်ထဲသို့ ကူးထည့်ပါ။</li>
    <li>ပြောင်းလဲမည့်ဦးတည်ချက်ကို ရွေးပါ၊ သို့မဟုတ် Swap ကို နှိပ်ပါ။</li>
    <li>ရလဒ်ကို ကူးယူ သို့မဟုတ် ဒေါင်းလုဒ်ဆွဲပါ။</li>
</ol>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
