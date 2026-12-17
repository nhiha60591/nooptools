{{-- jwt-decoder page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON Web Token ကို decode လုပ်ခြင်း</h2>
<p>JWT သည် dot များဖြင့် ခွဲထားသော Base64URL အပိုင်း သုံးပိုင်း ဖြစ်ပါသည်- header, claims ပါဝင်သော payload နှင့် signature။ Token ကို paste လုပ်ပြီး header နှင့် payload ကို ပုံစံချထားသော JSON အဖြစ် ဖတ်ကြည့်ပါ၊ ထို့နောက် သက်တမ်းကုန်ဆုံးမည့် အချိန်ကိုလည်း စစ်ဆေးနိုင်ပါသည်။</p>

<h2>ဤ JWT decoder ဖြင့် ဘာလုပ်နိုင်သလဲ</h2>
<ul>
    <li>Header (algorithm နှင့် token အမျိုးအစား) နှင့် payload ကို ပုံစံချထားသော JSON အဖြစ် ဖတ်ပါ။</li>
    <li>Issued at, not before နှင့် expiry အချိန်များကို ဖတ်ရလွယ်သော ရက်စွဲအဖြစ် ကြည့်ပြီး သက်တမ်းကုန်ပြီလား၊ အသုံးပြုနိုင်သေးလား ဆိုသည့် အခြေအနေကို ရှင်းရှင်းလင်းလင်း မြင်နိုင်ပါသည်။</li>
    <li>အပြည့်အစုံ <code>Authorization</code> header ကို paste လုပ်နိုင်ပါသည်- <code>Bearer</code> prefix ကို အလိုအလျောက် ဖယ်ရှားပေးပါသည်။</li>
</ul>

<h2>JWT ကို decode လုပ်နည်း</h2>
<ol>
    <li>Token ကို Input pane ထဲသို့ paste လုပ်ပါ၊ သို့မဟုတ် Sample ကို နှိပ်ပါ။</li>
    <li>Output pane တွင် header, payload နှင့် အချိန် claims များကို ဖတ်ကြည့်ပါ။</li>
</ol>

<h2>အသုံးများသော JWT claims များ</h2>
<table>
    <thead><tr><th>Claim</th><th>အဓိပ္ပာယ်</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: ဤ token အကြောင်း ဖြစ်သူ၊ များသောအားဖြင့် user ID</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: token ကို ဖန်တီးသူ</td></tr>
        <tr><td><code>aud</code></td><td>Audience: token ၏ ရည်ရွယ်ရာ ဖြစ်သူ</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: token ကို ဖန်တီးခဲ့သော အချိန်</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: ဤအချိန်မတိုင်မီ token သည် မတရားသေးပါ</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: ဤအချိန်ကျော်လွန်ပါက token သည် မတရားတော့ပါ</td></tr>
    </tbody>
</table>
