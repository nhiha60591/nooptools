{{-- json-to-toml page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON ကို TOML သို့ ပြောင်းရန်</h2>
<p>ဒေတာကို JSON ဖြင့် ရထားပြီး TOML config ဖိုင် လိုအပ်ပါသလား။ ဒီမှာ ကူးထည့်ပါ။ Nested object များသည် TOML table များ ဖြစ်လာပြီး object စာရင်းများသည် arrays of tables ဖြစ်လာပါသည်။</p>

<h2>ဘာတွေ လုပ်နိုင်သလဲ</h2>
<ul>
    <li>Nested object များကို <code>[tables]</code> အဖြစ် ပြောင်းပါ။</li>
    <li>Object စာရင်းများကို <code>[[arrays of tables]]</code> အဖြစ် ပြောင်းပါ။</li>
    <li>TOML က မထောက်ပံ့သော null တန်ဖိုးများကို ကျော်သွားပါ။</li>
    <li>ရလဒ်ကို <code>.toml</code> ဖိုင်အဖြစ် ဒေါင်းလုဒ်ဆွဲပါ။</li>
</ul>

<h2>အသုံးပြုနည်း</h2>
<ol>
    <li>Input အကွက်ထဲသို့ JSON object ကို ကူးထည့်ပါ။</li>
    <li>TOML output ကို စစ်ဆေးပါ။</li>
    <li>ကူးယူပါ သို့မဟုတ် ဒေါင်းလုဒ်ဆွဲပါ။</li>
</ol>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
