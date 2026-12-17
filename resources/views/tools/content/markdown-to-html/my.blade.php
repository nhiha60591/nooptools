{{-- markdown-to-html page content (my). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown မှ HTML သို့ ပြောင်းလဲနည်း</h2>
<p>Markdown ဖြင့် ရေးသားပြီး CMS၊ အီးမေးလ် template သို့မဟုတ် ဝဘ်စာမျက်နှာတွင် ကူးထည့်နိုင်သော သန့်ရှင်းသည့် HTML ကို ရယူပါ။ သင်ရိုက်နေစဉ်မှာပင် ရလဒ်မည်သို့ ပေါ်မည်ကို live preview က ပြသပေးပါသည်။</p>

<h2>ဤပြောင်းလဲကိရိယာဖြင့် ဘာလုပ်နိုင်သလဲ?</h2>
<ul>
    <li>GitHub-flavored Markdown ကို ပြောင်းလဲနိုင်ပါသည်- ခေါင်းစဉ်များ၊ စာရင်းများ၊ လင့်ခ်များ၊ ပုံများ၊ ဇယားများ၊ task list များနှင့် fenced code block များ။</li>
    <li>အယ်ဒီတာအောက်တွင် ပြောင်းလဲပြီးသား HTML ၏ live preview ကို ကြည့်ရှုနိုင်ပါသည်။</li>
    <li><code>.md</code> ဖိုင်ကို ဖွင့်ပြီး ရလဒ်ကို <code>.html</code> ဖိုင်အဖြစ် ဒေါင်းလုဒ်လုပ်နိုင်ပါသည်။</li>
</ul>

<h2>Markdown ကို HTML သို့ ပြောင်းလဲနည်း</h2>
<ol>
    <li>Input pane တွင် Markdown ကို ရိုက်ထည့်ပါ သို့မဟုတ် ကူးထည့်ပါ၊ သို့မဟုတ် Open file ကို နှိပ်ပါ။</li>
    <li>Preview တွင် ရလဒ်ကို စစ်ဆေးပါ။</li>
    <li>HTML ကို ကူးယူပါ သို့မဟုတ် ဒေါင်းလုဒ်လုပ်ပါ။</li>
</ol>

<h2>Markdown အကျဉ်းချုပ်လမ်းညွှန်</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>ဆန့်ကျင်ဘက် လမ်းကြောင်း လိုအပ်ပါသလား? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML မှ Markdown သို့ ပြောင်းလဲကိရိယာ</a> ကို အသုံးပြုပါ။</p>

<h2>ဥပမာ</h2>
<x-tool-example :tool="$tool" />
