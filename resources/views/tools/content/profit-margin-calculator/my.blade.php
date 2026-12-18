{{-- profit-margin-calculator page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margin၊ markup နှင့် ရောင်းဈေး တစ်နေရာတည်းတွင်</h2>
<p>ကုန်ပစ္စည်းတစ်ခု၏ ကုန်ကျစရိတ်နှင့် ရောင်းဈေးကို ထည့်ပြီး အမြတ်၊ margin နှင့် markup ကို ကြည့်ပါ။ ဒါမှမဟုတ် ပစ်မှတ် margin သို့မဟုတ် markup မှစပြီး သင့်တော်သော ရောင်းဈေးကို ရှာပါ။</p>

<h2>အသုံးပြုပုံ</h2>
<ol>
    <li><strong>Settings</strong> အောက်တွင် <strong>Mode</strong> တစ်ခု ရွေးပါ။</li>
    <li>ပစ္စည်း၏ <strong>ကုန်ကျစရိတ်</strong>ကို ထည့်ပါ။</li>
    <li>Mode အလိုက် <strong>ရောင်းဈေး</strong>၊ <strong>ပစ်မှတ် margin</strong> သို့မဟုတ် <strong>ပစ်မှတ် markup</strong> ကို ထည့်ပါ။</li>
    <li>ရလဒ်ကို ဖတ်ပါ။ ရိုက်ထည့်ရင်းနဲ့ အလိုအလျောက် ပြောင်းလဲပါမည်။</li>
</ol>

<h2>ဖော်မြူလာများ</h2>
<table>
    <thead>
        <tr><th>ရလဒ်</th><th>ဖော်မြူလာ</th></tr>
    </thead>
    <tbody>
        <tr><td>အမြတ်</td><td>ဈေးနှုန်း − ကုန်ကျစရိတ်</td></tr>
        <tr><td>Margin</td><td>(ဈေးနှုန်း − ကုန်ကျစရိတ်) ÷ ဈေးနှုန်း</td></tr>
        <tr><td>Markup</td><td>(ဈေးနှုန်း − ကုန်ကျစရိတ်) ÷ ကုန်ကျစရိတ်</td></tr>
        <tr><td>Margin မှ ရောင်းဈေး</td><td>ကုန်ကျစရိတ် ÷ (1 − margin)</td></tr>
        <tr><td>Markup မှ ရောင်းဈေး</td><td>ကုန်ကျစရိတ် × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>ဥပမာ တွက်ချက်ပုံ</h2>
<p>ပစ္စည်းတစ်ခု၏ ကုန်ကျစရိတ်မှာ 40.00 ဖြစ်ပြီး 100.00 ဖြင့် ရောင်းပါသည်။ အမြတ်မှာ 60.00 ဖြစ်ပြီး margin 60% နှင့် markup 150% ရှိပါသည်။</p>
<x-calculator-example :tool="$tool" />

<h2>Margin လား၊ markup လား။</h2>
<p>ဈေးနှုန်းတူလျှင် margin သည် markup ထက် အမြဲနိမ့်ပါသည်။ Markup 50% သည် margin 33.33% သာ ဖြစ်သောကြောင့် ဈေးနှုန်းပစ်မှတ်က ဘယ်ဟာကို ဆိုလိုသည်ကို သေချာစစ်ပါ။</p>
