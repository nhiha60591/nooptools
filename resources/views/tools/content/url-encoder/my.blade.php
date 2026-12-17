{{-- url-encoder page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>URL များကို encode နှင့် decode လုပ်ခြင်း</h2>
<p>URL တွင် အက္ခရာအချို့သာ ပါဝင်နိုင်ပါသည်။ နေရာလွတ်၊ အသံထွက်အမှတ်အသားများနှင့် <code>&amp;</code> သို့မဟုတ် <code>=</code> ကဲ့သို့ သင်္ကေတများကို percent-encode လုပ်ရပါမည်။ ဥပမာ နေရာလွတ်သည် <code>%20</code> ဖြစ်လာပါသည်။ query string အတွက် တန်ဖိုးများကို encode လုပ်ရန် သို့မဟုတ် encode လုပ်ထားသော URL ကို ဖတ်ရန် decode လုပ်ရန် ဤကိရိယာကို အသုံးပြုပါ။</p>

<h2>ဤကိရိယာဖြင့် ဘာလုပ်နိုင်သလဲ</h2>
<ul>
    <li>တန်ဖိုးတစ်ခု (URL component) သို့မဟုတ် URL တစ်ခုလုံးကို encode လုပ်နိုင်သည်။</li>
    <li>form data တွင် နေရာလွတ်အတွက် သုံးထားသော <code>+</code> အပါအဝင် percent-encode လုပ်ထားသော စာသားကို decode လုပ်နိုင်သည်။</li>
    <li>စာကြောင်းစာရင်းကို encode သို့မဟုတ် decode လုပ်နိုင်သည်။ စာကြောင်းတစ်ကြောင်းချင်းစီကို သီးခြားလုပ်ဆောင်ပါသည်။</li>
    <li>လုပ်ဆောင်ခဲ့သည့်အရာကို ပြန်လှည့်ရန် Swap ကို နှိပ်နိုင်သည်။</li>
</ul>

<h2>URL ကို encode သို့မဟုတ် decode လုပ်နည်း</h2>
<ol>
    <li>သင့်စာသား သို့မဟုတ် URL ကို Input အပိုင်းတွင် ကူးထည့်ပါ။</li>
    <li>Encode သို့မဟုတ် Decode နှင့် URL component သို့မဟုတ် Full URL ကို ရွေးချယ်ပါ။</li>
    <li>ရလဒ်ကို ကူးယူပါ။</li>
</ol>

<h2>URL component လား Full URL လား?</h2>
<p>ရှာဖွေရေးစကားလုံးကဲ့သို့ URL အတွင်းသို့ ထည့်မည့် တန်ဖိုးအတွက် <strong>URL component</strong> ကို ရွေးပါ။ ၎င်းသည် <code>/</code>, <code>?</code> နှင့် <code>&amp;</code> အပါအဝင် အထူးသင်္ကေတအားလုံးကို encode လုပ်ပါသည်။ လိပ်စာတစ်ခုလုံးအတွက် <strong>Full URL</strong> ကို ရွေးပါ။ ၎င်းသည် URL ၏ဖွဲ့စည်းပုံကို ဖော်ပြသော သင်္ကေတများကို ထားရှိပေးသဖြင့် လင့်ခ်သည် ဆက်လက်အလုပ်လုပ်ပါသည်။</p>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
