{{-- html-to-markdown page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML မှ Markdown သို့ ပြောင်းလဲနည်း</h2>
<p>ဤပြောင်းလဲကိရိယာသည် HTML ကို ဖတ်ရလွယ်သော Markdown အဖြစ် ပြောင်းပေးပါသည်။ ဝက်ဘ်စာမျက်နှာ၊ အီးမေးလ် template သို့မဟုတ် CMS export ကို ကူးထည့်လိုက်ရုံဖြင့် README၊ Hugo သို့မဟုတ် Jekyll ကဲ့သို့ static site generator၊ wiki သို့မဟုတ် documentation site တွင် တိုက်ရိုက်အသုံးပြုနိုင်သော Markdown ကို ရရှိပါမည်။</p>

<h2>ဤပြောင်းလဲကိရိယာဖြင့် ဘာတွေလုပ်နိုင်သလဲ</h2>
<ul>
    <li>ခေါင်းစဉ်များ၊ paragraph များ၊ စာလုံးထူ၊ စာလုံးစောင်း၊ link များ၊ ပုံများ၊ quote များနှင့် code block များကို ပြောင်းလဲနိုင်သည်။</li>
    <li>ခွဲဝေထားသော bullet list နှင့် numbered list များကို မှန်ကန်သော indentation ဖြင့် ထိန်းသိမ်းပေးသည်။</li>
    <li>CommonMark သို့မဟုတ် GitHub Flavored Markdown (GFM) ကို ရွေးချယ်နိုင်သည်။ GFM တွင် table၊ strikethrough နှင့် task list များ ပါဝင်သည်။</li>
    <li>ကွန်ပျူတာမှ .html ဖိုင်ကို ဖွင့်ပြီး ရလဒ်ကို ကူးယူနိုင်သလို .md ဖိုင်အဖြစ် ဒေါင်းလုဒ်လုပ်နိုင်သည်။</li>
    <li>Windows၊ macOS၊ Linux၊ Android နှင့် iOS တို့တွင် ခေတ်မီ browser မည်သည့်တစ်ခုဖြင့်မဆို အသုံးပြုနိုင်သည်။</li>
</ul>

<h2>HTML မှ Markdown သို့ ပြောင်းလဲနည်း</h2>
<ol>
    <li>သင်၏ HTML ကို Input pane တွင် ကူးထည့်ပါ၊ သို့မဟုတ် Open file ကိုနှိပ်ပြီး .html ဖိုင်ကို တင်ပါ။</li>
    <li>Markdown ပုံစံကို ရွေးပါ- table နှင့် task list အတွက် GitHub Flavored၊ တင်းကျပ်သော စံနှုန်းအတွက် CommonMark ကို ရွေးပါ။</li>
    <li>သင်ရိုက်ထည့်သည်နှင့်အမျှ Markdown သည် Output pane တွင် ပေါ်လာပါမည်။</li>
    <li>ကူးယူရန် Copy ကို နှိပ်ပါ၊ သို့မဟုတ် .md ဖိုင်အဖြစ် သိမ်းရန် Download ကို နှိပ်ပါ။</li>
</ol>

<h2>ဘယ်လိုအလုပ်လုပ်သလဲ</h2>
<p>သင်၏ HTML ကို ဝက်ဘ်စာမျက်နှာများကို ဖော်ပြသည့် browser ၏ ကိုယ်ပိုင် HTML parser ဖြင့် ခွဲခြမ်းစိတ်ဖြာပါသည်။ ထို့ကြောင့် ပေရေးပွနေသော သို့မဟုတ် မပြည့်စုံသော markup ပင်ဖြစ်စေ browser က ဖတ်သကဲ့သို့ ဖတ်ပါသည်။ Script၊ style နှင့် form များကို လျစ်လျူရှုပြီး ဘာကိုမျှ run ခြင်း သို့မဟုတ် download ခြင်း မပြုပါ။</p>
<p>ပြောင်းလဲခြင်းကို သင့်စက်ပေါ်တွင်သာ လုံးဝ ပြုလုပ်ပါသည်။ သင်၏ HTML ကို ကျွန်ုပ်တို့၏ ဆာဗာများသို့ တစ်ဖန်မျှ upload မလုပ်ပါ။</p>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
