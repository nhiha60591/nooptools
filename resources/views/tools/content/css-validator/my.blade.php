{{-- css-validator page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>CSS ထဲရှိ အမှားများကို စစ်ဆေးပါ</h2>
<p>property အမည်တွင် စာလုံးပေါင်းမှားခြင်း သို့မဟုတ် မှားယွင်းသော တန်ဖိုးတစ်ခုသည် ဘရောက်ဇာက ထိုစာကြောင်းကို တိတ်တဆိတ် ကျော်သွားစေပါသည်။ ဤ validator သည် ပြဿနာတိုင်းကို စာကြောင်းနံပါတ်နှင့်အတူ ဖော်ပြပေးသဖြင့် production သို့ မရောက်မီ ပြင်ဆင်နိုင်ပါသည်။</p>

<h2>CSS validator က ဘာတွေကို စစ်ဆေးသလဲ</h2>
<ul>
    <li><code>color</code> အစား <code>colr</code> ကဲ့သို့ မသိသော property များ။</li>
    <li><code>width: 10 px</code> ကဲ့သို့ မမှန်ကန်သော တန်ဖိုးများ၊ သို့မဟုတ် <code>margin</code> အတွက် တန်ဖိုးအရေအတွက် လွန်ကဲနေခြင်း။</li>
    <li>မမှန်ကန်သော selector များနှင့် selector မပါသော စည်းမျဉ်းများ။</li>
    <li>ပျောက်နေသော သို့မဟုတ် အလွန်အကျွံ ပါနေသော brace များနှင့် မသိသော at-rule များ။</li>
    <li>ခေတ်မီ CSS: custom property များ၊ nesting၊ <code>@layer</code>၊ <code>@container</code> နှင့် အခြားများ။</li>
</ul>

<h2>CSS ကို ဘယ်လို စစ်ဆေးမလဲ</h2>
<ol>
    <li>သင့် stylesheet ကို Input အကွက်တွင် ကူးထည့်ပါ၊ သို့မဟုတ် <code>.css</code> ဖိုင်ကို ဖွင့်ပါ။</li>
    <li>အစီရင်ခံစာကို ဖတ်ပါ- ပြဿနာတစ်ခုစီတွင် စာကြောင်းနံပါတ် ပါဝင်ပါသည်။</li>
    <li>သင့် editor တွင် စာကြောင်းများကို ပြင်ပြီး အတည်ပြုရန် ထပ်မံကူးထည့်ပါ။</li>
</ol>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
