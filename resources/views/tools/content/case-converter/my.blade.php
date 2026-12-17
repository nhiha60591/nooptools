{{-- case-converter page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>အမည်ပုံစံများကို ပြောင်းလဲခြင်း</h2>
<p>ကိန်းရှင်များ၊ ကော်လံများနှင့် key များကို စက္ကန့်အနည်းငယ်အတွင်း အမည်ပြောင်းပါ။ အမည်တစ်ခုချင်းစီကို တစ်ကြောင်းစီ ကူးထည့်ပြီး camelCase၊ snake_case၊ kebab-case သို့မဟုတ် အခြားပုံစံတစ်ခုသို့ တစ်ခါတည်း ပြောင်းနိုင်ပါသည်။ <code>getUserByID</code> သို့မဟုတ် <code>HTTP response</code> ကဲ့သို့ ရောနှောထားသော စာသားတွင်လည်း စကားလုံးများကို မှန်ကန်စွာ ခွဲပေးပါသည်။</p>

<h2>ဤအက္ခရာပုံစံပြောင်းကိရိယာဖြင့် ဘာလုပ်နိုင်သလဲ</h2>
<ul>
    <li>camelCase၊ PascalCase၊ snake_case၊ kebab-case၊ CONSTANT_CASE၊ Title Case၊ Sentence case၊ lowercase သို့မဟုတ် UPPERCASE သို့ ပြောင်းပါ။</li>
    <li>စာရင်းတစ်ခုလုံးကို တစ်ခါတည်း ပြောင်းပါ- စာကြောင်းတစ်ကြောင်းချင်းစီကို သီးခြားစီ ပြောင်းပေးပါသည်။</li>
    <li>အက်ဆင့်ပါသော အက္ခရာများအပါအဝင် မည်သည့်ဘာသာစကားကိုမဆို အသုံးပြုနိုင်ပါသည်။</li>
</ul>

<h2>အက္ခရာပုံစံကို ပြောင်းနည်း</h2>
<ol>
    <li>သင့်စာသားကို Input အကွက်တွင် အမည်တစ်ခုချင်းစီကို တစ်ကြောင်းစီ ကူးထည့်ပါ။</li>
    <li>ပုံစံကို ရွေးပါ။</li>
    <li>ရလဒ်ကို ကူးယူပါ။</li>
</ol>

<h2>အမည်ပုံစံများ အကျဉ်းချုပ်</h2>
<table>
    <thead><tr><th>ပုံစံ</th><th>ဥပမာ</th><th>အများဆုံးသုံးသည့်နေရာ</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript နှင့် Java ကိန်းရှင်များ</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Class နှင့် component အမည်များ</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python၊ Ruby နှင့် database ကော်လံများ</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL များ၊ CSS class များနှင့် ဖိုင်အမည်များ</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Constant များနှင့် environment variable များ</td></tr>
    </tbody>
</table>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
