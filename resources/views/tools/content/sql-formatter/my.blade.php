{{-- sql-formatter page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>SQL query ကို ဖော်မတ်ချခြင်း</h2>
<p>သင့်ကုဒ်၊ ORM log သို့မဟုတ် နှေးကွေးသော query အစီရင်ခံစာထဲမှ လိုင်းတစ်ကြောင်းတည်းရှိသော ရှည်လျားသည့် query ကို ကူးထည့်ပြီး clause တစ်ခုစီကို လိုင်းတစ်ကြောင်းစီဖြင့် သပ်ရပ်သော SQL အဖြစ် ရယူပါ။ ဖတ်ရလွယ်သော SQL ကို စစ်ဆေးရန်၊ debug လုပ်ရန်နှင့် pull request ထဲသို့ ကူးထည့်ရန် ပိုလွယ်ကူပါသည်။</p>

<h2>ဤ SQL ဖော်မတ်ကိရိယာဖြင့် ဘာလုပ်နိုင်သလဲ</h2>
<ul>
    <li>Standard SQL၊ MySQL၊ PostgreSQL၊ SQLite၊ SQL Server သို့မဟုတ် Oracle PL/SQL အတွက် ဖော်မတ်ချပါ။</li>
    <li>Keyword များကို UPPERCASE သို့မဟုတ် lowercase ဖြင့် ရေးနိုင်သည်၊ သို့မဟုတ် ရိုက်ထားသည့်အတိုင်း ထားနိုင်သည်။</li>
    <li>space 2 ခု၊ space 4 ခု သို့မဟုတ် tab ဖြင့် indent ပြုလုပ်နိုင်သည်။</li>
    <li>semicolon ဖြင့် ခြားထားသော statement အများအပြားကို တစ်ကြိမ်တည်း ဖော်မတ်ချနိုင်သည်။</li>
</ul>

<h2>SQL ကို ဖော်မတ်ချနည်း</h2>
<ol>
    <li>သင့် SQL ကို Input ဧရိယာထဲသို့ ကူးထည့်ပါ၊ သို့မဟုတ် <code>.sql</code> ဖိုင်ကို တင်ရန် Open file ကို နှိပ်ပါ။</li>
    <li>သင့် database အသုံးပြုသော dialect၊ keyword case နှင့် indent ကို ရွေးပါ။</li>
    <li>ရလဒ်ကို ကူးယူပါ၊ သို့မဟုတ် <code>.sql</code> ဖိုင်အဖြစ် ဒေါင်းလုဒ်ဆွဲပါ။</li>
</ol>

<h2>သိထားသင့်သည်များ</h2>
<p>ဤဖော်မတ်ကိရိယာသည် whitespace နှင့် keyword အက္ခရာအကြီးအသေးကိုသာ ပြောင်းလဲပါသည်။ သင့် query ကို ဘယ်တော့မှ မrun ပါ၊ မည်သည့် database နှင့်မျှ ချိတ်ဆက်ခြင်းလည်း မရှိပါ၊ ထို့ကြောင့် ဇယားများ သို့မဟုတ် column များ ရှိ/မရှိကို မသိနိုင်ပါ။</p>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
