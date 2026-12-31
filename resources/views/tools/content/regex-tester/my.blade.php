{{-- regex-tester page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>အသုံးမပြုမီ pattern ကို စမ်းကြည့်ပါ</h2>
<p>regular expression တစ်ခုနှင့် စာသားတစ်ခုကို ရိုက်ထည့်ပြီး ဘာတွေ့ရှိသည်ကို ချက်ချင်း ကြည့်ပါ။ တွေ့ရှိမှုတစ်ခုချင်းစီကို အရောင်ခြယ်ပြပြီး ၎င်း၏ တည်နေရာနှင့် အုပ်စုများနှင့်အတူ စာရင်းပြပေးသည်။</p>

<h2>အသုံးပြုပုံ</h2>
<ol>
    <li>pattern ကို slash မပါဘဲ ရိုက်ထည့်ပြီး လိုအပ်သော flag များကို ဖွင့်ပါ။</li>
    <li>ရှာလိုသော စာသားကို ကူးထည့်ပါ။</li>
    <li>အစားထိုးပြီးနောက် စာသားကို ကြိုတင်ကြည့်လိုပါက <strong>အစားထိုးမည့်စာသား</strong> ကို ဖြည့်နိုင်သည်။</li>
</ol>

<h2>အမြန်ကိုးကားရန်</h2>
<table>
    <thead>
        <tr><th>Pattern</th><th>တွေ့ရှိမှု</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>ဂဏန်းတစ်လုံး</td></tr>
        <tr><td><code>\w</code></td><td>a မှ z အထိ အက္ခရာတစ်လုံး၊ ဂဏန်းတစ်လုံး သို့မဟုတ် underscore တစ်လုံး</td></tr>
        <tr><td><code>\s</code></td><td>space၊ tab သို့မဟုတ် စာကြောင်းဖြတ်ခြင်း</td></tr>
        <tr><td><code>.</code></td><td>စာကြောင်းဖြတ်ခြင်းမှလွဲ၍ မည်သည့်ကာရက်တာမဆို</td></tr>
        <tr><td><code>a*</code></td><td>သုည သို့မဟုတ် အကြိမ်များစွာ</td></tr>
        <tr><td><code>a+</code></td><td>တစ်ကြိမ် သို့မဟုတ် အကြိမ်များစွာ</td></tr>
        <tr><td><code>a?</code></td><td>သုည သို့မဟုတ် တစ်ကြိမ်</td></tr>
        <tr><td><code>[abc]</code></td><td>ဤကာရက်တာများထဲမှ တစ်လုံး</td></tr>
        <tr><td><code>(abc)</code></td><td><code>$1</code> အဖြစ် ပြန်သုံးနိုင်သော အုပ်စုတစ်ခု</td></tr>
        <tr><td><code>^</code> နှင့် <code>$</code></td><td>စာသား၏ အစနှင့် အဆုံး၊ သို့မဟုတ် m flag ဖြင့် စာကြောင်းတစ်ကြောင်းချင်းစီ၏ အစနှင့် အဆုံး</td></tr>
    </tbody>
</table>
