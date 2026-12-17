{{-- html-to-jsx page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML ကို React အတွက် JSX အဖြစ် ပြောင်းလဲပါ</h2>
<p>တင်ပလိတ်၊ ဒီဇိုင်းကိရိယာ သို့မဟုတ် အဟောင်းစာမျက်နှာတစ်ခုမှ markup ကို React component ထဲ ကူးထည့်ရာတွင် attribute ဒါဇင်ပေါင်းများစွာကို လက်ဖြင့် ပြင်ရန် လိုအပ်ပါသည်။ HTML ကို ဒီမှာ ကူးထည့်လိုက်ပါ၊ component ထဲသို့ တိုက်ရိုက်ထည့်နိုင်သော JSX ကို ရရှိပါမည်။</p>

<h2>ဒီကိရိယာဖြင့် ဘာလုပ်နိုင်သလဲ?</h2>
<ul>
    <li>Attribute အမည်များ ပြောင်းပါ- <code>class</code> ကို <code>className</code>၊ <code>for</code> ကို <code>htmlFor</code>၊ <code>tabindex</code> ကို <code>tabIndex</code> စသည်ဖြင့်။</li>
    <li>Inline style များကို style object များအဖြစ် ပြောင်းပါ။</li>
    <li><code>&lt;img /&gt;</code> နှင့် <code>&lt;input /&gt;</code> ကဲ့သို့ void tag များကို ကိုယ်တိုင်ပိတ်ပါ။</li>
    <li>root element အများအပြားကို fragment သို့မဟုတ် component တစ်ခုလုံးအဖြစ် ထုပ်ပိုးပါ။</li>
</ul>

<h2>အသုံးပြုနည်း</h2>
<ol>
    <li>Input pane ထဲသို့ HTML ကို ကူးထည့်ပါ။</li>
    <li>အဆင်သင့် component လိုချင်လျှင် Wrap in component ကို ဖွင့်ပါ။</li>
    <li>JSX ကို သင့်project ထဲသို့ ကူးယူပါ။</li>
</ol>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
