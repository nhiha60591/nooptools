{{-- paypal-fee-calculator page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal ကြေးများကို နှစ်ဖက်စလုံး တွက်ချက်ပါ</h2>
<p>ငွေပေးချေမှုတစ်ခုမှ PayPal က မည်မျှယူသည်ကို ကြည့်ပါ၊ သို့မဟုတ် ကြေးနုတ်ပြီးနောက် ပမာဏအပြည့်ရရှိရန် မည်မျှတောင်းရမည်ကို ကြည့်ပါ။</p>

<h2>အသုံးပြုနည်း</h2>
<ol>
    <li><strong>Settings</strong> အောက်တွင် <strong>Mode</strong> ကို ရွေးပါ- "Fee on amount" သို့မဟုတ် "Amount to request"။</li>
    <li><strong>ငွေပေးချေမည့်ပမာဏ</strong> သို့မဟုတ် <strong>သင်လက်ခံလိုသော ပမာဏ</strong> ကို ထည့်ပါ။</li>
    <li><strong>Payment type</strong> ကို ရွေးပါ၊ အခြားနိုင်ငံမှ ငွေပေးချေမှုများအတွက် <strong>International</strong> ကို ဖွင့်ပါ။</li>
    <li>ကြေးနှင့် သင်လက်ခံရရှိမည့်ပမာဏ သို့မဟုတ် တောင်းခံရမည့်ပမာဏကို ဖတ်ကြည့်ပါ။</li>
</ol>

<h2>PayPal ကြေးများ အကျဉ်းချုပ် (US)</h2>
<table>
    <thead>
        <tr><th>ငွေပေးချေမှုအမျိုးအစား</th><th>ကြေး</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3.49% + 0.49</td></tr>
        <tr><td>ကတ်ဖြင့် ငွေပေးချေမှု</td><td>2.99% + 0.49</td></tr>
        <tr><td>ကုန်ပစ္စည်းနှင့် ဝန်ဆောင်မှု</td><td>2.99%</td></tr>
        <tr><td>နိုင်ငံတကာ ငွေပေးချေမှုများ</td><td>+1.5%</td></tr>
    </tbody>
</table>
<p>ငွေကြေးလဲလှယ်ခများ မပါဝင်ပါ။</p>

<h2>ဥပမာ တွက်ချက်ပုံ</h2>
<p>ဖောက်သည်တစ်ဦးက PayPal Checkout မှတစ်ဆင့် 100.00 ပေးချေသည်။ PayPal က 3.98 ယူထားသဖြင့် သင့်အကောင့်သို့ 96.02 ရောက်ရှိမည်။ 100.00 အပြည့်ရရန် 104.12 ကို တောင်းပါ။</p>
<x-calculator-example :tool="$tool" />
