<?php

return [
    'json-formatter' => [
        'name' => 'JSON ဖော်မတ်ကိရိယာ',
        'title' => 'JSON ဖော်မတ်ချသည့်နှင့် စစ်ဆေးသည့် အွန်လိုင်းကိရိယာ',
        'description' => 'JSON ကို ဖော်မတ်ချခြင်း၊ မှန်ကန်မှု စစ်ဆေးခြင်း၊ ချုံ့ခြင်းနှင့် စီခြင်း။ အမှားများကို တိကျသော စာကြောင်းနှင့် ကော်လံ အတိအကျ ပြသပေးသည်။',
        'faq' => [
            [
                'question' => 'ကျွန်ုပ်၏ JSON ကို ဆာဗာသို့ ပို့ပါသလား။',
                'answer' => 'မပို့ပါ။ ဖော်မတ်ချခြင်းနှင့် စစ်ဆေးခြင်းကို သင့်ဘရောက်ဇာအတွင်းတွင်သာ လုပ်ဆောင်ပါသည်။',
            ],
            [
                'question' => 'JSON ကို ချုံ့နိုင်ပါသလား။',
                'answer' => 'ရပါသည်။ Mode ကို Minify သို့ သတ်မှတ်လိုက်ပါက နေရာလွတ်အားလုံးကို ဖယ်ရှားပေးပါမည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'မမှန်ကန်သော JSON',
            'location' => 'စာကြောင်း :line၊ ကော်လံ :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON ကြည့်ရှုကိရိယာ',
        'title' => 'JSON ကြည့်ရှုကိရိယာ အွန်လိုင်း - JSON ကို သစ်ပင်ပုံစံဖြင့် လေ့လာပါ',
        'description' => 'JSON ကို ခေါက်သိမ်းနိုင်သော သစ်ပင်ပုံစံဖြင့် ကြည့်ရှုပါ။ key နှင့် value များကို ရှာဖွေပြီး မည်သည့် node ၏ path ကိုမဆို ကူးယူနိုင်ပါသည်။',
        'faq' => [
            [
                'question' => 'ကျွန်ုပ်၏ JSON ကို ဆာဗာသို့ ပို့ပါသလား။',
                'answer' => 'မပို့ပါ။ JSON ကို သင့်ဘရောက်ဇာအတွင်းတွင်သာ ခွဲခြမ်းစိတ်ဖြာပြီး သစ်ပင်ပုံအဖြစ် ဆွဲပြပါသည်။',
            ],
            [
                'question' => 'တန်ဖိုး၏ path ကို ဘယ်လို ရယူရမလဲ။',
                'answer' => 'သစ်ပင်ပေါ်ရှိ အတန်းမည်သည့်တစ်ခုကိုမဆို နှိပ်ပါ။ $.users[0].name ကဲ့သို့ ၎င်း၏ path ကို သစ်ပင်အောက်တွင် ပေါ်လာပြီး ကူးယူရန် ခလုတ်ပါရှိပါသည်။',
            ],
            [
                'question' => 'ဖိုင်ကြီးများကို ဖွင့်နိုင်ပါသလား။',
                'answer' => 'ရပါသည်။ အစပိုင်းတွင် အပေါ်အဆင့်များကိုသာ ဆွဲပြပြီး နက်သော အဆင့်များကို ဖွင့်သည့်အခါမှ ဆွဲပြသဖြင့် စာရွက်ကြီးများတွင်ပင် မြန်ဆန်စွာ အလုပ်လုပ်ပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'မမှန်ကန်သော JSON',
            'location' => 'စာကြောင်း :line၊ ကော်လံ :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML ဖော်မတ်ကိရိယာ',
        'title' => 'XML ဖော်မတ်ချသည့်နှင့် လှပအောင်ပြင်သည့် အွန်လိုင်းကိရိယာ',
        'description' => 'မိမိရွေးချယ်သော indentation ဖြင့် XML ကို လှလှပပ ဖော်မတ်ချပြီး စစ်ဆေးပါ။',
        'faq' => [
            [
                'question' => 'ကျွန်ုပ်၏ XML ကို စစ်ဆေးပေးပါသလား။',
                'answer' => 'ရပါသည်။ သင့်ဘရောက်ဇာ၏ XML parser က စာရွက်စာတမ်းကို စစ်ဆေးပြီး ပထမဆုံးအမှားကို အစီရင်ခံပါသည်။',
            ],
            [
                'question' => 'မှတ်ချက်များနှင့် CDATA ကို ထိန်းသိမ်းပေးပါသလား။',
                'answer' => 'ရပါသည်။ မှတ်ချက်များ၊ CDATA အပိုင်းများနှင့် processing instruction များကို မူလအတိုင်း ထိန်းသိမ်းထားပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'မမှန်ကန်သော XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL ဖော်မတ်ကိရိယာ',
        'title' => 'SQL ဖော်မတ်ချသည့်နှင့် လှပအောင်ပြင်သည့် အွန်လိုင်းကိရိယာ',
        'description' => 'MySQL၊ PostgreSQL၊ SQLite၊ SQL Server နှင့် Oracle အတွက် SQL query များကို ဖော်မတ်ချပါ။',
        'faq' => [
            [
                'question' => 'မည်သည့် SQL dialect များကို ထောက်ပံ့ပါသလဲ။',
                'answer' => 'Standard SQL၊ MySQL၊ PostgreSQL၊ SQLite၊ SQL Server (T-SQL) နှင့် Oracle PL/SQL တို့ဖြစ်ပါသည်။',
            ],
            [
                'question' => 'ကျွန်ုပ်၏ query ကို run ပေးပါသလား။',
                'answer' => 'မပေးပါ။ Query ကို သင့်ဘရောက်ဇာအတွင်းတွင်သာ ဖော်မတ်ပြန်စီပြီး ဘယ်တော့မှ မ run ပါ။',
            ],
        ],
        'labels' => [
            'invalid' => 'SQL ကို ဖော်မတ်မချနိုင်ပါ',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML၊ CSS နှင့် JS လှပအောင်ပြင်ကိရိယာ',
        'title' => 'HTML၊ CSS နှင့် JavaScript လှပအောင်ပြင်သည့် အွန်လိုင်းကိရိယာ',
        'description' => 'ချုံ့ထားသော သို့မဟုတ် ရှုပ်ထွေးနေသော HTML၊ CSS နှင့် JavaScript code များကို လှပအောင်ပြင်ပါ။',
        'faq' => [
            [
                'question' => 'Code ကို ချုံ့မှုဖြေပေးပါသလား။',
                'answer' => 'ဟုတ်ကဲ့။ ချုံ့ထားသော ကုဒ်ကို ကူးထည့်လိုက်ရုံဖြင့် ဖတ်ရလွယ်ကူသော စာကြောင်းများအဖြစ် အလိုအလျောက် ညွှန်းပြီး ပြင်ဆင်ပေးပါမည်။',
            ],
            [
                'question' => 'ဤကိရိယာက ကျွန်ုပ်၏ ကုဒ်အလုပ်လုပ်ပုံကို ပြောင်းလဲစေမလား။',
                'answer' => 'မပြောင်းပါ။ နေရာလွတ်များနှင့် စာကြောင်းခွဲများသာ ပြောင်းလဲပါသည်။',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON၊ YAML၊ XML နှင့် CSV ပြောင်းလဲကိရိယာ',
        'title' => 'JSON ကို YAML၊ XML၊ CSV သို့မဟုတ် TOML သို့ အွန်လိုင်းတွင် ပြောင်းလဲပါ',
        'description' => 'JSON၊ YAML၊ XML၊ CSV နှင့် TOML အကြား ဒေတာများကို မည်သည့်ဦးတည်ရာသို့မဆို ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'ဘောင်ဝင်ထားသော အရာဝတ္ထုများကို CSV တွင် မည်သို့ရေးသလဲ',
                'answer' => 'အတန်းတစ်ခုစီသည် အရာဝတ္ထု ဖြစ်ရပါမည်။ ဘောင်ဝင်တန်ဖိုးများကို ၎င်းတို့၏ အကွက်အတွင်း JSON စာသားအဖြစ် ရေးသားပါမည်။',
            ],
            [
                'question' => 'XML ကို JSON သို့ မည်သို့ ကိုက်ညီစေသလဲ',
                'answer' => 'Attribute များသည် @ ဖြင့်စသော key များဖြစ်လာပြီး ထပ်ခါတလဲလဲ element များသည် array များဖြစ်လာကာ ရောနှော စာသားများကို #text တွင် ထည့်ပါမည်။',
            ],
        ],
        'labels' => [
            'invalid_input' => 'မှားယွင်းသော ထည့်သွင်းမှု',
            'xml_unsupported' => 'XML ထည့်သွင်းမှုအတွက် DOMParser ပါဝင်သော browser လိုအပ်ပါသည်။',
            'csv_needs_rows' => 'CSV ထုတ်ရန် အရာဝတ္ထုများ၏ စာရင်း လိုအပ်ပါသည်၊ ဥပမာ [{"id": 1}]။',
            'row' => 'အတန်း :row',
            'toml_needs_table' => 'TOML ထုတ်ရန် အဆင့်ထိပ်ဆုံးတွင် JSON အရာဝတ္ထု လိုအပ်ပါသည်၊ ဥပမာ {"name": "app"}။',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown မှ HTML',
        'title' => 'Live Preview ပါဝင်သော Markdown မှ HTML ပြောင်းလဲကိရိယာ',
        'description' => 'GitHub-flavored Markdown ကို HTML သို့ ပြောင်းလဲပြီး ရလဒ်ကို ကြိုတင်ကြည့်ရှုပါ။',
        'faq' => [
            [
                'question' => 'မည်သည့် Markdown ပုံစံကို အသုံးပြုသနည်း',
                'answer' => 'GitHub-flavored Markdown ဖြစ်ပြီး ဇယားများ၊ task list များနှင့် fenced code block များ ပါဝင်ပါသည်။',
            ],
            [
                'question' => 'ကြိုတင်ကြည့်ရှုမှု ဘေးကင်းသလား',
                'answer' => 'ဟုတ်ကဲ့။ ကြိုတင်ကြည့်ရှုမှုကို script များ မလုပ်ဆောင်နိုင်သော sandbox တွင် ပြသပါသည်။',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML မှ Markdown',
        'title' => 'HTML မှ Markdown ပြောင်းလဲကိရိယာ အွန်လိုင်း',
        'description' => 'HTML ကို သန့်ရှင်းသော CommonMark သို့မဟုတ် GitHub-flavored Markdown သို့ သင်၏ browser တွင် ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'CommonMark နှင့် GFM ကြား ကွာခြားချက်မှာ အဘယ်နည်း',
                'answer' => 'CommonMark သည် တင်းကျပ်သော Markdown စံဖြစ်ပါသည်။ GitHub Flavored Markdown သည် ၎င်းအပေါ် ဇယား၊ strikethrough နှင့် task list များကို ထပ်ထည့်ထားသည်။ CommonMark မုဒ်တွင် ဇယားနှင့် strikethrough များကို HTML အဖြစ် ထိန်းသိမ်းထားပြီး CommonMark က ၎င်းကို ခွင့်ပြုပါသည်။',
            ],
            [
                'question' => 'script နှင့် style များကို ပြောင်းလဲမည်လား',
                'answer' => 'မပြောင်းပါ။ Markdown တွင် ညီမျှသော အရာမရှိသောကြောင့် script၊ style နှင့် form element များကို ဖယ်ရှားပါမည်။',
            ],
            [
                'question' => 'Markdown ကို ပြန်လည် HTML သို့ ပြောင်းနိုင်သလား',
                'answer' => 'ပြောင်းနိုင်ပါသည်။ Markdown မှ HTML ပြောင်းလဲကိရိယာကို အသုံးပြုပါ၊ ၎င်းသည် live preview ကိုလည်း ပြသပါသည်။',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix Timestamp ပြောင်းလဲကိရိယာ',
        'title' => 'Unix Timestamp မှ ရက်စွဲ ပြောင်းလဲကိရိယာ',
        'description' => 'Unix timestamp များကို ရက်စွဲများသို့ နှင့် ရက်စွဲများကို timestamp များသို့ UTC နှင့် သင်၏ အချိန်ဇုန်ဖြင့် ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'စက္ကန့်လား၊ မီလီစက္ကန့်လား',
                'answer' => 'နှစ်မျိုးလုံး ဖြစ်ပါသည်။ ဂဏန်း ၁၂ လုံး သို့မဟုတ် ထို့ထက်ပိုသော ဂဏန်းများကို မီလီစက္ကန့်အဖြစ် ဖတ်ပါသည်။',
            ],
            [
                'question' => 'မည်သည့် ရက်စွဲပုံစံများ ထည့်နိုင်သလဲ',
                'answer' => 'ISO 8601 ဥပမာ 2026-01-31T09:00:00Z နှင့် အသုံးများသော ရက်စွဲပုံစံအများစု။',
            ],
        ],
        'labels' => [
            'invalid' => 'Unix timestamp သို့မဟုတ် ရက်စွဲ ထည့်ပါ။',
            'unix_seconds' => 'Unix စက္ကန့်',
            'unix_milliseconds' => 'Unix မီလီစက္ကန့်',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'ဒေသခံ (:zone)',
            'relative' => 'ဆွေမျိုးတော် (Relative)',
        ],
    ],

    'color-converter' => [
        'name' => 'အရောင်ပြောင်းကိရိယာ',
        'title' => 'အရောင်ပြောင်းကိရိယာ- HEX, RGB, HSL နှင့် OKLCH',
        'description' => 'HEX, RGB, HSL နှင့် OKLCH အကြား အရောင်များကို ကြည်လင်မှုနှင့်တကွ ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'ဘယ်လို input format တွေ အလုပ်ဖြစ်သလဲ။',
                'answer' => 'HEX (#rgb, #rrggbb၊ alpha ပါသော), rgb(), hsl() နှင့် oklch() ကို ခေတ်မီ syntax သို့မဟုတ် comma syntax ဖြင့် ရေးနိုင်ပါသည်။',
            ],
            [
                'question' => 'OKLCH ဆိုတာ ဘာလဲ။',
                'answer' => 'အရောင်အာကာသတစ်ခုဖြစ်ပြီး တူညီသောပြောင်းလဲမှုများသည် မျက်စိအတွက် တူညီစွာ ကွာခြားသလို ပေါ်စေပါသည်။ ခေတ်မီ browser အားလုံးက ထောက်ပံ့ပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'မသိသောအရောင်ဖြစ်သည်။ HEX, rgb(), hsl() သို့မဟုတ် oklch() ကို သုံးပါ။',
        ],
    ],

    'case-converter' => [
        'name' => 'အက္ခရာပုံစံပြောင်းကိရိယာ',
        'title' => 'အက္ခရာပုံစံပြောင်းကိရိယာ- camelCase, snake_case, kebab-case',
        'description' => 'စာသားကို camelCase, PascalCase, snake_case, kebab-case, Title Case နှင့် အခြားပုံစံများသို့ ပြောင်းပါ။',
        'faq' => [
            [
                'question' => 'စာကြောင်းများစွာကို တစ်ကြိမ်တည်း ပြောင်းလို့ရပါသလား။',
                'answer' => 'ရပါတယ်။ စာကြောင်းတစ်ကြောင်းချင်းစီကို သီးခြား ပြောင်းလဲပါသည်။',
            ],
            [
                'question' => 'အတိုကောက်စာလုံးများကို ကိုင်တွယ်ပေးပါသလား။',
                'answer' => 'ပေးပါတယ်။ "getUserByID" နှင့် "HTTPResponse" ကို မှန်ကန်သော စကားလုံးများအဖြစ် ခွဲပေးပါသည်။',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 Encode & Decode',
        'title' => 'Base64 Encoder & Decoder အွန်လိုင်း',
        'description' => 'စာသားကို Base64 သို့ ကုဒ်ပြောင်းရန် သို့မဟုတ် Base64 ကို စာသားသို့ ပြန်ဖြေရန်၊ UTF-8 ကို အပြည့်အဝ ထောက်ပံ့ပါသည်။',
        'faq' => [
            [
                'question' => 'URL-safe Base64 ဆိုတာ ဘာလဲ။',
                'answer' => '+ နှင့် / အစား - နှင့် _ ကို သုံးပြီး = padding ကို ဖျက်ထားသောကြောင့် URL များအတွင်း ထည့်သုံးနိုင်ပါသည်။',
            ],
            [
                'question' => 'Emoji နှင့် အသံတင်အက္ခရာများကို ထောက်ပံ့ပါသလား။',
                'answer' => 'ပေးပါတယ်။ စာသားကို အရင် UTF-8 ဖြင့် ကုဒ်ပြောင်းပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 မမှန်ကန်ပါ၊ သို့မဟုတ် ရလဒ်သည် UTF-8 စာသား မဟုတ်ပါ။',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL Encode & Decode',
        'title' => 'URL Encoder & Decoder အွန်လိုင်း',
        'description' => 'URL နှင့် query string တန်ဖိုးများကို percent-encode သို့မဟုတ် decode လုပ်ပါ။',
        'faq' => [
            [
                'question' => 'URL component လား၊ URL အပြည့်အစုံလား။',
                'answer' => 'URL component ဖြစ်ပါက / ? & = စသော အက္ခရာများကိုပါ ကုဒ်ပြောင်းပါသည်။ URL အပြည့်အစုံဖြစ်ပါက URL အလုပ်ဆက်လုပ်နိုင်စေရန် ထိုအက္ခရာများကို ထားရှိပါသည်။',
            ],
            [
                'question' => '+ ကို space အဖြစ် decode လုပ်ပါသလား။',
                'answer' => 'လုပ်ပါတယ်။ HTML form data ကဲ့သို့ URL component ကို decode လုပ်သည့်အခါ ဖြစ်ပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'လိုင်း :line တွင် percent-encoding မမှန်ကန်ပါ။',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT Decoder',
        'title' => 'JWT Decoder- JSON Web Token Claims ကို ဖတ်ရန်',
        'description' => 'JSON Web Token ၏ header, payload နှင့် သက်တမ်းကုန်ဆုံးချိန်ကို ဖတ်ရှုရန် decode လုပ်ပါ။',
        'faq' => [
            [
                'question' => 'Token ကို ဤနေရာတွင် paste လုပ်ရာတွင် လုံခြုံပါသလား။',
                'answer' => 'တိုကင်ကို သင့်browser ထဲမှာသာ decode လုပ်ပါတယ်။ သို့သော် production တိုကင်တွေကို မျှဝေခြင်းကို ရှောင်ပါ။',
            ],
            [
                'question' => 'signature ကို စစ်ဆေးပေးလား။',
                'answer' => 'မဟုတ်ပါ။ စစ်ဆေးရန် secret သို့မဟုတ် public key လိုအပ်ပြီး ၎င်းတို့ကို သင့်ဆာဗာမှ ဘယ်တော့မှ မထွက်စေသင့်ပါ။',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT တွင် dot များဖြင့် ခွဲထားသော အပိုင်း သုံးပိုင်း ရှိပါသည်။',
            'invalid_part' => 'Could not decode the :part.',
            'header' => 'Header',
            'payload' => 'Payload',
            'claims' => 'အချိန် claims',
            'issued_at' => 'Issued at',
            'not_before' => 'Not before',
            'expires_at' => 'Expires at',
            'expired' => 'သက်တမ်းကုန်ပြီ',
            'not_expired' => 'သက်တမ်းကျန်သေးသည်',
            'signature_note' => 'Signature ကို စစ်ဆေးထားခြင်း မရှိပါ- စစ်ဆေးရန် secret သို့မဟုတ် public key လိုအပ်ပါသည်။',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID & ULID Generator',
        'title' => 'UUID v4၊ UUID v7 & ULID Generator',
        'description' => 'အချိန်အလိုက် စီသော UUID v7 နှင့် ULID တန်ဖိုးများအပြင် ကျပန်း UUID v4 တန်ဖိုးများကို အစုလိုက် ထုတ်ပေးပါ။',
        'faq' => [
            [
                'question' => 'ဘယ် version ကို သုံးသင့်သလဲ။',
                'answer' => 'UUID v7 နှင့် ULID တို့သည် ဖန်တီးချိန်အလိုက် စီပေးသဖြင့် database key များအတွက် သင့်လျော်ပါသည်။ UUID v4 သည် အပြည့်အဝ ကျပန်းဖြစ်ပါသည်။',
            ],
            [
                'question' => 'ကျပန်းဆန်မှု လုံလောက်ရဲ့လား။',
                'answer' => 'ဟုတ်ကဲ့။ သင့် browser ၏ cryptographically secure ကျပန်းထုတ်လုပ်ကိရိယာကို အသုံးပြုပါသည်။',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Hash Generator',
        'title' => 'MD5၊ SHA-1၊ SHA-256 & SHA-512 Hash Generator',
        'description' => 'စာသားမည်သည့်အရာမဆို MD5၊ SHA-1၊ SHA-256၊ SHA-384 နှင့် SHA-512 hash များကို ထုတ်ပေးပါ။',
        'faq' => [
            [
                'question' => 'ဒီကိရိယာနဲ့ password တွေကို hash လုပ်လို့ရလား။',
                'answer' => 'Password များကို ရိုးရိုး hash အဖြစ် သိမ်းဆည်းခြင်း မပြုပါနှင့်။ သင့်ဆာဗာတွင် bcrypt သို့မဟုတ် Argon2 ကို အစားထိုးသုံးပါ။',
            ],
            [
                'question' => 'MD5 ကို ယနေ့ဖြင့် también လုံခြုံသေးလား။',
                'answer' => 'checksum အတွက်သာ သုံးနိုင်ပါသည်။ MD5 နှင့် SHA-1 တို့သည် လုံခြုံရေးဆိုင်ရာ အသုံးပြုမှုများအတွက် ချိုးဖောက်ခံရပြီးဖြစ်ပါသည်။',
            ],
        ],
        'labels' => [
            'needs_https' => 'SHA hash များသည် လုံခြုံသော (HTTPS) ချိတ်ဆက်မှု လိုအပ်ပါသည်။ ဤစာမျက်နှာကို HTTPS ဖြင့် ဖွင့်ပါ။',
        ],
    ],

    'word-counter' => [
        'name' => 'Word & Character Counter',
        'title' => 'Word Counter & Character Counter အွန်လိုင်း',
        'description' => 'မည်သည့်ဘာသာစကားမဆို စကားလုံး၊ အက္ခရာ၊ ဝါက်ကျ၊ စာပိုဒ်နှင့် ဖတ်ချိန်ကို ရေတွက်ပါ။',
        'faq' => [
            [
                'question' => 'ဂျပန် သို့မဟုတ် တရုတ်စကားလုံးများကိုလည်း ရေတွက်ပေးလား။',
                'answer' => 'ဟုတ်ကဲ့။ စကားလုံးများကို သင့် browser ၏ ဘာသာစကားကို နားလည်သော text segmenter ဖြင့် ရှာဖွေပါသည်။',
            ],
            [
                'question' => 'ဖတ်ချိန်ကို ဘယ်လို တွက်ချက်သလဲ။',
                'answer' => 'တစ်မိနစ်လျှင် စကားလုံး ၂၀၀ နှုန်းဖြင့် တွက်ပြီး အပေါ်သို့ ပြည့်စေပါသည်။',
            ],
        ],
        'labels' => [
            'words' => 'စကားလုံးများ',
            'characters' => 'အက္ခရာများ',
            'characters_no_spaces' => 'space မပါသော အက္ခရာများ',
            'sentences' => 'ဝါက်ကျများ',
            'paragraphs' => 'စာပိုဒ်များ',
            'lines' => 'စာကြောင်းများ',
            'reading_time' => 'ဖတ်ရန်ကြာချိန်',
            'minutes' => ':count မိနစ်',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML Viewer',
        'title' => 'XML Viewer အွန်လိုင်း - XML ကို သစ်ပင်ပုံစံဖြင့် ကြည့်ရှုပါ',
        'description' => 'XML ကို ခေါက်သိမ်းနိုင်သော သစ်ပင်ပုံစံဖြင့် attribute များ၊ ရှာဖွေမှုနှင့် node လမ်းကြောင်းများနှင့်အတူ ကြည့်ရှုပါ။ ပုံစံချခြင်းနှင့် စစ်ဆေးခြင်းလည်း ပြုလုပ်နိုင်ပါသည်။',
        'faq' => [
            [
                'question' => 'ကျွန်ုပ်၏ XML ကို ဆာဗာသို့ ပို့ပါသလား။',
                'answer' => 'မပို့ပါ။ XML ကို သင့်ဘရောက်ဇာတွင်သာ ခွဲခြမ်းစိတ်ဖြာပြီး သစ်ပင်ပုံအဖြစ် ဆွဲထုတ်ပါသည်။',
            ],
            [
                'question' => 'Attribute များကို မည်သို့ ပြသပါသလား။',
                'answer' => 'Attribute များကို @id ကဲ့သို့ @ ဖြင့် စသော key များအဖြစ် ပြသပါသည်။ child element များနှင့် ရောနှော‌ပါသော စာသားကို #text အဖြစ် ပြသပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'XML မမှန်ကန်ပါ',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML Viewer',
        'title' => 'HTML Viewer အွန်လိုင်း - HTML ကို နမူနာကြည့်ရှုပြီး သပ်ရပ်စွာ ပုံစံချပါ',
        'description' => 'HTML ကို ကူးထည့်ပါက ပုံဖော်ပြထားခြင်းကို ကြည့်ရှုနိုင်ပြီး သပ်သပ်ရပ်ရပ် indent ချထားသည်ကို ရရှိပါမည်။ Script များကို ပိတ်ထားသဖြင့် နမူနာကြည့်ရှုမှုသည် လုံခြုံပါသည်။',
        'faq' => [
            [
                'question' => 'HTML ထဲရှိ JavaScript သည် အလုပ်လုပ်ပါသလား။',
                'answer' => 'မလုပ်ဆောင်ပါ။ နမူနာကြည့်ရှုမှုသည် script ပိတ်ထားသော sandbox frame ဖြစ်ပြီး ကူးထည့်ထားသော code သည် အလုပ်မလုပ်နိုင်ဘဲ ဤစာမျက်နှာသို့လည်း မရောက်နိုင်ပါ။',
            ],
            [
                'question' => 'ကျွန်ုပ်၏ HTML ကို တင်သွင်းပါသလား။',
                'answer' => 'မတင်ပါ။ ပုံစံချခြင်းနှင့် နမူနာကြည့်ရှုခြင်း နှစ်ခုလုံးကို သင့်ဘရောက်ဇာတွင်သာ လုပ်ဆောင်ပါသည်။',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS Validator',
        'title' => 'CSS Validator အွန်လိုင်း - CSS အမှားများကို စစ်ဆေးပါ',
        'description' => 'မသိသော property များ၊ မမှန်ကန်သော တန်ဖိုးများ၊ မှားယွင်းသော selector များနှင့် မပိတ်ရသေးသော brace များကို စာကြောင်းနံပါတ်များနှင့်အတူ ရှာဖွေပါ။',
        'faq' => [
            [
                'question' => 'စစ်ဆေးကိရိယာသည် မှန်ကန်မှုကို မည်သို့ ဆုံးဖြတ်သနည်း။',
                'answer' => 'သင့်ဘရောက်ဇာ၏ CSS engine ကို မေးမြန်းပါသည်။ သင့်ဘရောက်ဇာက မပံ့ပိုးသော property သို့မဟုတ် တန်ဖိုးကို အစီရင်ခံပါသဖြင့် ရလဒ်များသည် ခေတ်မီဘရောက်ဇာများကို အခြေခံပါသည်။',
            ],
            [
                'question' => 'Vendor prefix ပါသော property ကို ဘာကြောင့် အမှတ်အသားပြုသနည်း။',
                'answer' => '-moz- ကဲ့သို့ prefix များသည် ဘရောက်ဇာတစ်ခုတည်းတွင်သာ အလုပ်လုပ်ပါသည်။ သင့်လက်ရှိဘရောက်ဇာက မသိပါက ၎င်းကို စာရင်းပြုလုပ်ပေးသဖြင့် ယခုမလိုအပ်တော့ကြောင်း စစ်ဆေးနိုင်ပါသည်။',
            ],
        ],
        'labels' => [
            'unsupported' => 'သင့်ဘရောက်ဇာသည် CSS ကို စစ်ဆေးနိုင်ခြင်းမရှိပါ။',
            'missing_colon' => '"property: value" ဟု မျှော်လင့်ထားသော်လည်း ":text" ကို တွေ့ရှိသည်',
            'empty_value' => '":property" တွင် တန်ဖိုး မရှိပါ',
            'unknown_property' => 'မသိသော property ":property"',
            'unknown_vendor_property' => 'ဤဘရောက်ဇာတွင် ":property" vendor-prefixed property ကို မပံ့ပိုးပါ',
            'invalid_value' => '":property" အတွက် မမှန်ကန်သော တန်ဖိုး: :value',
            'unknown_at_rule' => 'မသိသော at-rule :name',
            'missing_selector' => 'စည်းမျဉ်းတစ်ခုတွင် selector မပါဝင်ပါ',
            'invalid_selector' => 'မမှန်ကန်သော selector ":selector"',
            'unexpected_brace' => 'ဖွင့်ထားသော block မရှိဘဲ "}" ကို မမျှော်လင့်ဘဲ တွေ့ရှိသည်',
            'unexpected_text' => 'မမျှော်လင့်သော စာသား ":text"',
            'unclosed_block' => 'ဤနေရာတွင် ဖွင့်ထားသော block ကို ဘယ်တော့မှ မပိတ်ထားပါ',
            'valid' => 'အမှားမတွေ့ပါ။',
            'summary' => ':rules စည်းမျဉ်းနှင့် :declarations ကြေညာချက်များကို စစ်ဆေးပြီးပါပြီ။',
            'found' => 'အမှား :count ခု တွေ့ရှိသည်',
            'line' => 'လိုင်း :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel မှ HTML ဇယား',
        'title' => 'Excel မှ HTML ဇယား ပြောင်းလဲကိရိယာ အွန်လိုင်း',
        'description' => 'Excel သို့မဟုတ် Google Sheets မှ cell များ သို့မဟုတ် CSV ကို ကူးထည့်ပြီး ကြိုတင်ကြည့်ရှုနိုင်သော သပ်ရပ်သည့် HTML ဇယားကို ရယူပါ။',
        'faq' => [
            [
                'question' => 'ကျွန်ုပ် .xlsx ဖိုင်ကို တင်နိုင်သလား။',
                'answer' => 'တိုက်ရိုက်မရပါ။ Excel တွင် cell များကို ရွေးပြီး ကူးယူကာ ဤနေရာတွင် ကူးထည့်ပါ။ CSV ဖိုင်ကိုလည်း ဖွင့်နိုင်ပါသည်။',
            ],
            [
                'question' => 'HTML ကို escape လုပ်ထားသလား။',
                'answer' => 'ဟုတ်ကဲ့။ cell ထဲရှိ < နှင့် & ကဲ့သို့သော စာလုံးများကို escape လုပ်ထားသဖြင့် ဇယားသည် သင်ကူးထည့်ခဲ့သည့်အတိုင်း ပြသပါမည်။',
            ],
        ],
        'labels' => [
            'empty' => 'အတန်း မတွေ့ပါ',
        ],
    ],

    'number-base-converter' => [
        'name' => 'နံပါတ် base ပြောင်းလဲကိရိယာ',
        'title' => 'Hex မှ Decimal၊ Decimal မှ Hex နှင့် Binary ပြောင်းလဲကိရိယာ',
        'description' => 'ဒဿမ၊ hexadecimal၊ binary နှင့် octal အကြား နံပါတ်များကို ပြောင်းလဲပါ။ အလွန်ကြီးမားသော နှင့် အနုတ်နံပါတ်များကိုလည်း ကိုင်တွယ်နိုင်ပါသည်။',
        'faq' => [
            [
                'question' => 'သင်ရိုက်ထားသော base ကို ဘယ်လို သိသလဲ။',
                'answer' => 'နောက်ဆက်တွဲ သုံးပါ: hex အတွက် 0x၊ binary အတွက် 0b၊ octal အတွက် 0o။ မပါပါက ဂဏန်းသက်သက်ဆိုလျှင် ဒဿမ ဖြစ်ပြီး A-F အက္ခရာများဆိုလျှင် hex ဖြစ်ပါသည်။ From တွင် base ကိုလည်း ရွေးနိုင်ပါသည်။',
            ],
            [
                'question' => 'အရွယ်အစား ကန့်သတ်ချက် ရှိသလား။',
                'answer' => 'လက်တွေ့ ကန့်သတ်ချက် မရှိပါ။ နံပါတ်များကို big integer အဖြစ် ကိုင်တွယ်သဖြင့် ဂဏန်းတိုင်းကို ထိန်းသိမ်းထားပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'မှန်ကန်သော နံပါတ် မဟုတ်ပါ: :value',
            'decimal' => 'ဒဿမ',
            'hex' => 'Hexadecimal',
            'binary' => 'Binary',
            'octal' => 'Octal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM မှ PX ပြောင်းလဲကိရိယာ',
        'title' => 'REM မှ PX နှင့် PX မှ REM ပြောင်းလဲကိရိယာ',
        'description' => 'မည်သည့် base font size ဖြင့်မဆို rem ကို px သို့၊ px ကို rem သို့ ပြောင်းလဲပါ။ တစ်ခုတည်းသော တန်ဖိုးများနှင့် CSS block တစ်ခုလုံးတွင်လည်း အလုပ်လုပ်ပါသည်။',
        'faq' => [
            [
                'question' => 'base font size ဘယ်လောက် သုံးသင့်သလဲ။',
                'answer' => 'Browser များသည် မူလအနေဖြင့် 16px ကို သုံးသဖြင့် 1rem = 16px ဖြစ်ပါသည်။ သင့်ဝဘ်ဆိုဒ်က html element တွင် မတူသော font size သတ်မှတ်ထားပါက ပြောင်းလဲပါ။',
            ],
            [
                'question' => 'CSS ကို ကူးထည့်နိုင်သလား။',
                'answer' => 'ဟုတ်ကဲ့။ စာသားထဲရှိ rem တန်ဖိုး (အခြားနည်းဖြင့် ပြောင်းသည့်အခါ px တန်ဖိုး) အားလုံးကို ပြောင်းလဲပြီး ကျန်သည်များကို မပြောင်းလဲဘဲ ထားပါသည်။',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Base font size သည် 0 ထက် ကြီးရမည်',
        ],
    ],

    'color-shades' => [
        'name' => 'အရောင် အရိပ်အရောင် ထုတ်လုပ်ကိရိယာ',
        'title' => 'HEX မှ အရောင် အရိပ်၊ အဖြူရောင်ရောနှော နှင့် အညိုရောင်ရောနှော ထုတ်လုပ်ကိရိယာ',
        'description' => 'မည်သည့် HEX၊ RGB သို့မဟုတ် HSL အရောင်ကိုမဆို 10% အဆင့်ဖြင့် အဖြူရောင်ရောနှော၊ အရိပ်နှင့် အညိုရောင်ရောနှော ပြုလုပ်ပါ။ swatch ကို နှိပ်ပြီး ကူးယူနိုင်ပါသည်။',
        'faq' => [
            [
                'question' => 'tint၊ shade နှင့် tone ကြား ကွာခြားချက် ဘာလဲ။',
                'answer' => 'Tint သည် အဖြူ ထည့်ခြင်း၊ shade သည် အမည်း ထည့်ခြင်း၊ tone သည် မီးခိုးရောင် ထည့်ခြင်း ဖြစ်ပါသည်။ အတန်းတစ်ခုစီသည် သင့်အရောင်မှ သန့်စင်သော ရောစပ်မှုအထိ 10% အဆင့်ဖြင့် သွားပါသည်။',
            ],
            [
                'question' => 'ဘယ် အရောင်ဖော်မတ်များကို ထည့်နိုင်သလဲ။',
                'answer' => 'HEX (#3b82f6)၊ rgb()၊ hsl() နှင့် oklch()။',
            ],
        ],
        'labels' => [
            'invalid' => 'မှန်ကန်သော အရောင် မဟုတ်ပါ။ #3b82f6၊ rgb(59 130 246) သို့မဟုတ် hsl(217 91% 60%) ကို စမ်းကြည့်ပါ။',
            'tints' => 'Tints',
            'shades' => 'Shades',
            'tones' => 'အရောင်အဆင့်များ',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Image to Base64',
        'title' => 'Image to Base64 Converter အွန်လိုင်း',
        'description' => 'ပုံတစ်ပုံကို Base64 data URL၊ CSS background၊ HTML img tag သို့မဟုတ် Markdown အဖြစ် ပြောင်းလဲပါ။ အင်တာနက်မရှိဘဲလည်း အလုပ်လုပ်ပါသည်။',
        'faq' => [
            [
                'question' => 'ကျွန်ုပ်၏ပုံကို အပ်လုဒ်လုပ်သလား။',
                'answer' => 'မလုပ်ပါ။ ဖိုင်ကို သင့်browser က ဖတ်ပြီး သင့်စက်ထဲမှ ဘယ်တော့မှ မထွက်ပါ။',
            ],
            [
                'question' => 'ပုံကို Base64 အဖြစ် inline ထည့်သင့်သည် အချိန်က ဘယ်အချိန်လဲ။',
                'answer' => 'ငယ်သော icon နှင့် ပုံငယ်များအတွက် request တစ်ခုကို ချွေတာရန် ဖြစ်ပါသည်။ Base64 သည် ဖိုင်ထက် အခန်း သုံးပုံတစ်ပုံခန့် ပိုကြီးသောကြောင့် ပုံကြီးများအတွက် ပုံမှန်ဖိုင်များကိုသာ ဆက်သုံးပါ။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဤဖိုင်ကို ပုံအဖြစ် ဖတ်၍ မရပါ',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 to Image',
        'title' => 'Base64 to Image Decoder အွန်လိုင်း',
        'description' => 'Base64 သို့မဟုတ် data URL ကို ကူးထည့်ပြီး ပုံကို အစမ်းကြည့်ရှုကာ အရွယ်အစားကို ကြည့်၍ ဖိုင်အဖြစ် ဒေါင်းလုဒ်လုပ်ပါ။',
        'faq' => [
            [
                'question' => 'data:image/... prefix လိုအပ်သလား။',
                'answer' => 'မလိုအပ်ပါ။ Base64 သက်သက်ဖြင့်လည်း အလုပ်လုပ်ပါသည်။ ပုံအမျိုးအစားကို ဖိုင်၏ ပထမ bytes များမှ ရှာဖွေသိရှိပါသည်။',
            ],
            [
                'question' => 'ဘယ်ဖော်မတ်တွေ ထောက်ပံ့လဲ။',
                'answer' => 'PNG၊ JPEG၊ GIF၊ WebP၊ SVG၊ BMP၊ ICO နှင့် AVIF တို့ဖြစ်ပြီး သင့် browser က ပြသနိုင်သရွေ့ ရပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဤသည်မှာ မှန်ကန်သော Base64 မဟုတ်ပါ',
            'not_image' => 'ဤ Base64 တွင် သင့် browser ပြသနိုင်သော ပုံ မပါဝင်ပါ',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binary to Text',
        'title' => 'Binary to Text & ASCII Converter အွန်လိုင်း',
        'description' => 'Binary၊ hex၊ octal သို့မဟုတ် decimal ASCII code များကို စာသားသို့ နှင့် ပြန်ပြောင်းပါ။ UTF-8 နှင့် emoji ကိုလည်း ထောက်ပံ့ပါသည်။',
        'faq' => [
            [
                'question' => 'Decimal ဖော်မတ်က ဘာလုပ်သလဲ။',
                'answer' => 'ဤသည်က "Hi" အတွက် 72 105 ကဲ့သို့ စာလုံး code များကို ဖတ်ပြီး ရေးပေးပါသည်။ အင်္ဂလိပ်စာအတွက် ASCII code များ ဖြစ်ပြီး ကျန်စာသားများအတွက် Unicode code point များ ဖြစ်ပါသည်။',
            ],
            [
                'question' => 'Bytes များကြား space လိုအပ်သလား။',
                'answer' => 'မလိုအပ်ပါ။ 0100100001101001 ကဲ့သို့ ရှည်သော စာကြောင်းကို 8-bit bytes များအဖြစ် အလိုအလျောက် ခွဲပေးပါသည်။',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" သည် ဤဖော်မတ်အတွက် မှန်ကန်မှု မရှိပါ',
            'byte_range' => '":token" သည် byte တစ်ခု (255) ထက် ကြီးနေပါသည်',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Encrypt & Decrypt Text',
        'title' => 'AES-256 ဖြင့် စာသားကို အွန်လိုင်းတွင် Encrypt နှင့် Decrypt လုပ်ပါ',
        'description' => 'AES-256-GCM ကို အသုံးပြု၍ စကားဝှက်ဖြင့် စာသားကို encrypt လုပ်ပြီး တူညီသော စကားဝှက်ဖြင့် decrypt ပြန်လုပ်ပါ။',
        'faq' => [
            [
                'question' => 'Encryption ခိုင်မာမှု ဘယ်လောက်လဲ။',
                'answer' => 'AES-256-GCM ကို အသုံးပြုပါသည်။ Key ကို သင့်စကားဝှက်မှ PBKDF2-SHA-256 ဖြင့် 250,000 အကြိမ်နှင့် random salt ဖြင့် ထုတ်ပါသည်၊ ထို့ကြောင့် စကားဝှက်ရှည်ရှည်ဖြစ်ခြင်းက အရေးအကြီးဆုံးဖြစ်ပါသည်။',
            ],
            [
                'question' => 'အဘယ်ကြောင့် output ကို အကြိမ်တိုင်း ကွဲပြားနေသလဲ။',
                'answer' => 'အကြိမ်တိုင်း random salt နှင့် IV အသစ် သုံးသောကြောင့် တူညီသော စာသားသည် တူညီသော ရလဒ်သို့ ဘယ်တော့မှ encrypt မဖြစ်ပါ။ ရလဒ်အားလုံးကို decrypt လုပ်နိုင်ပါသည်။',
            ],
            [
                'question' => 'အခြား tool များမှ ပြုလုပ်ထားသော စာသားကို decrypt လုပ်နိုင်သလား။',
                'answer' => 'ဤ tool မှ ပြုလုပ်ထားသော စာသားကိုသာ ရပါသည်။ အခြား tool များသည် ကွဲပြားသော ဖော်မတ်များကို သုံးပါသည်။',
            ],
        ],
        'labels' => [
            'unsupported' => 'သင့် browser သည် ဤနေရာတွင် encryption ကို မထောက်ပံ့ပါ။ လုံခြုံသော (https) စာမျက်နှာကို သုံးပါ။',
            'password_required' => 'စကားဝှက်ထည့်ပါ',
            'invalid' => 'ဤသည်မှာ ဤ tool ဖြင့် encrypt လုပ်ထားသော စာသား မဟုတ်ပါ',
            'wrong_password' => 'စကားဝှက် မှားနေပါသည်၊ သို့မဟုတ် စာသားကို ပြောင်းလဲထားပါသည်',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Random Emoji Generator',
        'title' => 'Random Emoji Generator - ကျပန်းအီမိုဂျီရွေးချယ်ပေးသည့်ကိရိယာ',
        'description' => 'Random Emoji Generator - ကျပန်းအီမိုဂျီရွေးချယ်ပေးသည့်ကိရိယာ',
        'faq' => [
            [
                'question' => 'ရွေးချယ်မှုတွေဟာ တကယ်ကျပန်းဖြစ်ပါသလား။',
                'answer' => 'ဟုတ်ကဲ့။ သင့်browser ရဲ့ လုံခြုံသော ကျပန်းနံပါတ်ထုတ်ပေးသည့်စနစ်ကို အသုံးပြုပါတယ်။',
            ],
            [
                'question' => 'အီမိုဂျီအချို့ ဘာကြောင့် ကွဲပြားနေတာလဲ။',
                'answer' => 'စနစ်တိုင်းက အီမိုဂျီကို ကိုယ်ပိုင်ဖောင့်ဖြင့် ဆွဲထုတ်သောကြောင့် Apple၊ Android နှင့် Windows တို့တွင် အနည်းငယ်ကွဲပြားစွာ ပေါ်ပါတယ်။',
            ],
        ],
    ],

    'number-to-words' => [
        'name' => 'ဂဏန်းမှ စာသားသို့',
        'title' => 'ဂဏန်းမှ စာသားသို့ ပြောင်းပေးသည့် အွန်လိုင်းကိရိယာ',
        'description' => 'ဂဏန်းများကို အင်္ဂလိပ်၊ စပိန်၊ ဗီယက်နမ်သို့မဟုတ် ဂျပန်ဘာသာဖြင့် ဒဿမပါဝင်လျှင်ပါ စာလုံးဖြင့် ရေးပေးပါသည်။',
        'faq' => [
            [
                'question' => 'ဘယ်လောက်ကြီးသော ဂဏန်းကို ရေးပေးနိုင်သလဲ။',
                'answer' => 'အများဆုံး ဂဏန်း ၃၀ လုံးအထိ ဖြစ်ပြီး ဒဿမနေရာ အရေအတွက် ကန့်သတ်ချက်မရှိပါ။',
            ],
            [
                'question' => 'ဒဿမကို ဘယ်လို ဖတ်သလဲ။',
                'answer' => 'ဒဿမမှတ်အပြီးတွင် ဂဏန်းတစ်လုံးချင်းစီ ဖတ်ပါသည်။ ဥပမာ 3.14 ကို "three point one four" ဟု ဖတ်ပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဂဏန်း မဟုတ်ပါ: :value',
            'too_large' => 'ဂဏန်းတွင် အများဆုံး :digits လုံးသာ ပါနိုင်ပါသည်',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML Validator',
        'title' => 'TOML Validator အွန်လိုင်း - TOML ဝါကျပုံစံစစ်ဆေးရန်',
        'description' => 'Cargo.toml သို့မဟုတ် pyproject.toml ကဲ့သို့ TOML ဖိုင်များကို ဝါကျပုံစံအမှားများ အတိအကျ လိုင်းနှင့် ကော်လံနံပါတ်ဖြင့် စစ်ဆေးပေးပါသည်။',
        'faq' => [
            [
                'question' => 'မည်သည့် TOML ဗားရှင်းကို ထောက်ပံ့သလဲ။',
                'answer' => 'TOML 1.0 ဖြစ်ပြီး Cargo၊ Poetry၊ uv နှင့် အခြားကိရိယာအများစုတွင် အသုံးပြုနေသော လက်ရှိဗားရှင်းဖြစ်ပါသည်။',
            ],
            [
                'question' => 'ကျွန်ုပ်၏ဖိုင်ကို အပ်လုဒ်လုပ်ပါသလား။',
                'answer' => 'မလုပ်ပါ။ ဖိုင်ကို သင့် browser အတွင်းမှာသာ ခွဲခြမ်းစိတ်ဖြာပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'မမှန်ကန်သော TOML',
            'location' => 'လိုင်း :line၊ ကော်လံ :column',
            'valid' => 'မှန်ကန်သော TOML။',
            'summary' => 'ဇယား :tables ခုနှင့် ကီး :keys ခု။',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript Validator',
        'title' => 'JavaScript Validator အွန်လိုင်း - JS ဝါကျပုံစံစစ်ဆေးရန်',
        'description' => 'JavaScript ဝါကျပုံစံအမှားများကို အတိအကျ လိုင်းနှင့် ကော်လံနံပါတ်ဖြင့် ရှာပေးပါသည်။ သင့်ကုဒ်ကို ခွဲခြမ်းစိတ်ဖြာသာ လုပ်ပြီး ဘယ်တော့မှ မrun ပါ။',
        'faq' => [
            [
                'question' => 'ကျွန်ုပ်၏ကုဒ် run ပါသလား။',
                'answer' => 'မ run ပါ။ acorn parser ဖြင့် ခွဲခြမ်းစိတ်ဖြာသာ လုပ်သဖြင့် အတွင်းရှိ မည်သည့်အရာမျှ မ run ပါ။',
            ],
            [
                'question' => 'bug သို့မဟုတ် style ကို စစ်ဆေးပေးပါသလား။',
                'answer' => 'မစစ်ပါ။ ကွင်းအက်ကွက်၊ ကော်မာ၊ keyword စသည့် ဝါကျပုံစံကိုသာ စစ်ပါသည်။ ESLint ကဲ့သို့ linter က bug နှင့် style ပြဿနာများကို ရှာပေးပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'မမှန်ကန်သော JavaScript',
            'location' => 'လိုင်း :line၊ ကော်လံ :column',
            'valid' => 'ဝါကျပုံစံအမှား မတွေ့ပါ။',
            'summary' => 'ထိပ်တန်း statement :statements ခုပါသော :type အဖြစ် ခွဲခြမ်းစိတ်ဖြာပြီးပါပြီ။',
            'module' => 'module',
            'script' => 'script',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua Beautifier',
        'title' => 'Lua Beautifier နှင့် Formatter အွန်လိုင်း',
        'description' => 'ပုံမှန် indentation နှင့် spacing ဖြင့် Lua code ကို ဖော်မတ်လုပ်ပါ။ လူသိများသော Lua formatter ဖြစ်သည့် StyLua ကို အသုံးပြုသည်။',
        'faq' => [
            [
                'question' => 'ဘယ် Lua ဗားရှင်းတွေကို ထောက်ပံ့လဲ။',
                'answer' => 'Lua 5.1 မှ 5.4 နှင့် Luau (Roblox) အထိ ထောက်ပံ့သည်။',
            ],
            [
                'question' => 'ကျွန်တော့် code ကို upload လုပ်လိုက်သလား။',
                'answer' => 'မလုပ်ပါ။ StyLua သည် သင့် browser ထဲတွင် WebAssembly အဖြစ် အလုပ်လုပ်သဖြင့် code သည် သင့်စက်ထဲမှာပဲ ရှိနေပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'Lua ကို ဖော်မတ်လုပ်၍ မရပါ',
            'location' => 'လိုင်း :line၊ ကော်လံ :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON မှ JSONL Converter',
        'title' => 'JSON မှ JSONL (JSON Lines) Converter အွန်လိုင်း',
        'description' => 'JSON array ကို JSON Lines အဖြစ် တစ်ကြောင်းလျှင် object တစ်ခုစီဖြင့် ပြောင်းပါ၊ သို့မဟုတ် JSONL ကို JSON array အဖြစ် ပြန်ပြောင်းပါ။',
        'faq' => [
            [
                'question' => 'JSONL ဆိုတာ ဘာလဲ။',
                'answer' => 'JSON Lines သည် တစ်ကြောင်းလျှင် JSON တန်ဖိုး တစ်ခုပါဝင်သော စာသားဖော်မတ် ဖြစ်သည်။ တစ်ကြောင်းချင်းဖတ်နိုင်သဖြင့် log များ၊ data export များနှင့် machine-learning dataset များတွင် အသုံးပြုကြသည်။',
            ],
            [
                'question' => 'JSON သည် array မဟုတ်ရင် ဘာဖြစ်မလဲ။',
                'answer' => 'object တစ်ခုတည်းဆိုရင် လိုင်းတစ်ကြောင်းတည်းဖြစ်သွားမည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON မမှန်ကန်ပါ',
            'location' => 'လိုင်း :line၊ ကော်လံ :column',
            'invalid_line' => 'လိုင်း :line တွင် JSON မမှန်ကန်ပါ',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML မှ JSON Converter',
        'title' => 'TOML မှ JSON Converter အွန်လိုင်း',
        'description' => 'TOML config ဖိုင်များကို JSON သို့ ပြောင်းပါ။ Table များ၊ table array များနှင့် ရက်စွဲများကို အားလုံး ထောက်ပံ့သည်။',
        'faq' => [
            [
                'question' => 'TOML ရက်စွဲများကို ဘယ်လို ပြောင်းလဲလဲ။',
                'answer' => 'ရက်စွဲနှင့် အချိန်များသည် ISO 8601 string များ ဖြစ်လာသည်၊ အကြောင်းမှာ JSON တွင် date type မရှိသောကြောင့် ဖြစ်သည်။',
            ],
            [
                'question' => 'ကျွန်တော့် ဖိုင်ကို upload လုပ်လိုက်သလား။',
                'answer' => 'မလုပ်ပါ။ ပြောင်းလဲမှုကို သင့် browser ထဲတွင် လုပ်ဆောင်သည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML မမှန်ကန်ပါ',
            'location' => 'လိုင်း :line၊ ကော်လံ :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON မှ TOML Converter',
        'title' => 'JSON မှ TOML Converter အွန်လိုင်း',
        'description' => 'config ဖိုင်များအတွက် JSON ကို TOML သို့ ပြောင်းပါ။ Nested object များသည် table များ ဖြစ်လာသည်။',
        'faq' => [
            [
                'question' => 'null တန်ဖိုးတွေကို ဘာလုပ်လဲ။',
                'answer' => 'TOML တွင် null မရှိသဖြင့် null တန်ဖိုးရှိသော key များကို ချန်ထားခဲ့သည်။',
            ],
            [
                'question' => 'JSON သည် object ဖြစ်ရမည် အကြောင်းရင်းကား။',
                'answer' => 'TOML document သည် အမြဲတမ်း key များ၏ table ဖြစ်သဖြင့် JSON ၏ အပေါ်ဆုံးအဆင့်သည် array သို့မဟုတ် တန်ဖိုးတစ်ခုတည်း မဟုတ်ဘဲ object ဖြစ်ရမည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON မမှန်ကန်ပါ',
            'location' => 'လိုင်း :line၊ ကော်လံ :column',
            'needs_object' => 'အပေါ်ဆုံးအဆင့်သည် JSON object ဖြစ်ရမည်၊ ဥပမာ {"name": "app"}။',
            'cannot_convert' => 'TOML သို့ ပြောင်း၍ မရပါ',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML မှ JSX Converter',
        'title' => 'HTML မှ JSX ပြောင်းလဲကိရိယာ (React အတွက်)',
        'description' => 'HTML ကို React အတွက် JSX သို့ ပြောင်းပါ- className၊ htmlFor၊ style object များ၊ camelCase attribute များနှင့် self-closing tag များ။',
        'faq' => [
            [
                'question' => 'ဘာတွေ ပြောင်းလဲသွားမလဲ။',
                'answer' => 'class ကို className သို့၊ for ကို htmlFor သို့ ပြောင်းပါသည်။ inline style များကို object များအဖြစ် ပြောင်းပြီး tabindex ကဲ့သို့ attribute များကို camelCase ဖြစ်စေပါသည်။ void tag များကို self-close လုပ်ပြီး comment များကို JSX comment အဖြစ် ပြောင်းပါသည်။',
            ],
            [
                'question' => 'HTML ကို run လုပ်ပေးပါသလား။',
                'answer' => 'မလုပ်ပါ။ inert template ထဲတွင် parse လုပ်သဖြင့် script များနှင့် event handler များ ဘယ်တော့မှ အလုပ်မလုပ်ပါ။',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown Table ဖန်တီးကိရိယာ',
        'title' => 'Excel သို့မဟုတ် CSV မှ Markdown Table ဖန်တီးကိရိယာ',
        'description' => 'Excel၊ Google Sheets သို့မဟုတ် CSV မှ cell များကို ကူးထည့်လိုက်ပါက သပ်သပ်ရပ်ရပ် ညှိထားသော Markdown table ရရှိမည်။',
        'faq' => [
            [
                'question' => 'ဤ table ကို ဘယ်မှာ အသုံးပြုနိုင်မလဲ။',
                'answer' => 'GitHub၊ GitLab၊ Notion၊ Obsidian နှင့် GitHub-flavored Markdown table ကို ထောက်ခံသည့် နေရာတိုင်းတွင် အသုံးပြုနိုင်ပါသည်။',
            ],
            [
                'question' => 'ကျွန်ုပ်၏ cell များထဲရှိ | အက္ခရာကော ဘယ်လိုလုပ်မလဲ။',
                'answer' => '၎င်းကို table မပျက်စေရန် \\| အဖြစ် escape လုပ်ပေးပါသည်။',
            ],
        ],
        'labels' => [
            'empty' => 'အတန်း မတွေ့ပါ',
            'column' => 'ကော်လံ :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX Table ဖန်တီးကိရိယာ',
        'title' => 'Excel သို့မဟုတ် CSV မှ LaTeX Table ဖန်တီးကိရိယာ',
        'description' => 'Spreadsheet သို့မဟုတ် CSV မှ cell များကို ကူးထည့်လိုက်ပါက အထူးအက္ခရာများ escape လုပ်ထားသော LaTeX tabular ရရှိမည်။',
        'faq' => [
            [
                'question' => 'အထူးအက္ခရာများကို ကိုင်တွယ်ပေးပါသလား။',
                'answer' => 'ပေးပါသည်။ table compile ဖြစ်စေရန် &၊ %၊ $၊ # နှင့် _ ကဲ့သို့ အက္ခရာများကို escape လုပ်ပေးပါသည်။',
            ],
            [
                'question' => 'ဘောင်များကို ဖယ်ရှားနိုင်ပါသလား။',
                'answer' => 'ရပါသည်။ Borders ကို ပိတ်လိုက်ပါက header အောက်တွင် မျဉ်းတစ်ကြောင်းသာ ပါသော သန့်ရှင်းသည့် table ရရှိမည်။',
            ],
        ],
        'labels' => [
            'empty' => 'အတန်း မတွေ့ပါ',
            'caption' => 'Table ခေါင်းစဉ်',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'လက်မ မှ ပစ်ဇယ် ပြောင်းလဲကိရိယာ',
        'title' => 'လက်မ မှ ပစ်ဇယ် (နှင့် ပစ်ဇယ် မှ လက်မ) ပြောင်းလဲကိရိယာ',
        'description' => 'မျက်နှာပြင်၊ ပုံနှိပ်နှင့် ပုံအရွယ်အစားများအတွက် မည်သည့် DPI ဖြင့်မဆို လက်မနှင့် ပစ်ဇယ်ကြား ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'ဘယ် DPI ကို အသုံးပြုသင့်သလဲ။',
                'answer' => 'CSS နှင့် အများစု မျက်နှာပြင်များအတွက် 96၊ အဟောင်း Mac နှင့် ဒီဇိုင်းကိရိယာအချို့အတွက် 72၊ ပုံနှိပ်ခြင်းအတွက် 300 ဖြစ်သည်။',
            ],
            [
                'question' => 'တန်ဖိုးများစွာကို ပြောင်းလဲနိုင်ပါသလား။',
                'answer' => 'ရပါသည်။ တစ်ကြောင်းလျှင် တန်ဖိုးတစ်ခု ရိုက်ထည့်ပါ။',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI သည် 0 ထက် ကြီးရမည်',
            'invalid' => 'ဂဏန်း မဟုတ်ပါ- :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'ရောမဂဏန်း ပြောင်းလဲကိရိယာ',
        'title' => 'ရောမဂဏန်း ပြောင်းလဲကိရိယာနှင့် တက်တူး အတွက် ရက်စွဲ ပြောင်းလဲကိရိယာ',
        'description' => 'ဂဏန်းများကို ရောမဂဏန်းသို့ နှင့် ပြန်ပြောင်းပါ။ တက်တူးနှင့် ထွင်းထုခြင်းအတွက် ရက်စွဲများကို ရောမဂဏန်းသို့ ပြောင်းပါ။',
        'faq' => [
            [
                'question' => 'ရက်စွဲကို ရောမဂဏန်းဖြင့် ဘယ်လိုရေးမလဲ။',
                'answer' => '12.25.2020 ကဲ့သို့ အစက်၊ ဆလက်ရှ် သို့မဟုတ် ဒက်ရှ်ဖြင့် ရိုက်ထည့်ပါ။ အပိုင်းတစ်ခုချင်းစီကို ပြောင်းပြီး ခြားနားချက်များကို ထားရှိပေးပါသည်- XII.XXV.MMXX။',
            ],
            [
                'question' => 'အကြီးဆုံးဂဏန်းက ဘာလဲ။',
                'answer' => '3999 (MMMCMXCIX) ဖြစ်ပြီး ၎င်းသည် စံရောမဂဏန်းတွင် အကြီးဆုံးဂဏန်း ဖြစ်သည်။',
            ],
        ],
        'labels' => [
            'range' => '၎င်းတန်ဖိုး :value သည် အကွာအဝေးပြင်ပ ဖြစ်နေသည်။ ရောမဂဏန်းများသည် ၁ မှ ၃၉၉၉ အထိသာ ရေးနိုင်သည်။',
            'invalid' => 'ဂဏန်း သို့မဟုတ် ရောမဂဏန်း မဟုတ်ပါ: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Playback Speed Calculator',
        'title' => 'ဗီဒီယိုနှင့် ပေါ့ဒ်ကတ်စ်များအတွက် Playback Speed Calculator',
        'description' => 'ဗီဒီယို၊ သင်တန်းများ သို့မဟုတ် ပေါ့ဒ်ကတ်စ်တစ်ခုသည် 1.25×၊ 1.5×၊ 2× သို့မဟုတ် အခြားမြန်နှုန်းဖြင့် ဘယ်လောက်ကြာမလဲ ရှာပါ။',
        'faq' => [
            [
                'question' => 'ဘယ်လို အချိန်ပုံစံများကို ထည့်နိုင်ပါသလဲ။',
                'answer' => '1:23:45၊ 23:45၊ စက္ကန့်အရေအတွက် သို့မဟုတ် 1h 20m 30s ဖြစ်နိုင်ပါသည်။',
            ],
            [
                'question' => 'ဖွဲ့စည်းထားသော အသံဖိုင်စာရင်းကို ပေါင်းနိုင်ပါသလား။',
                'answer' => 'မြန်နှုန်းအသစ်ဖြင့် တစ်ခုချင်းစီကို ကြည့်ရန် တစ်ကြောင်းလျှင် တစ်ခုစီ ထည့်ပါ။',
            ],
        ],
        'labels' => [
            'invalid' => 'ကြာချိန် မဟုတ်ပါ: :value',
            'saves' => 'သက်သာချိန် :time',
            'adds' => 'တိုးချိန် :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON Multiline String',
        'title' => 'JSON Multiline String Converter - JSON အတွက် စာသား Escape လုပ်ခြင်း',
        'description' => 'စာကြောင်းများစွာကို \\n နှင့် escape လုပ်ထားသော quote များပါသည့် JSON string အဖြစ်ပြောင်းရန်၊ သို့မဟုတ် JSON string ကို ပြန်လည် စာသားအဖြစ် ပြောင်းရန်။',
        'faq' => [
            [
                'question' => 'JSON string များသည် စာကြောင်းများ ဖြတ်ခွင့်မရှိသနည်း။',
                'answer' => 'JSON တွင် string ထဲ၌ လိုင်းခွဲမှုများကို တိုက်ရိုက် ခွင့်မပြုပါ။ ၎င်းတို့ကို \\n အဖြစ်၊ quote များကို \\" အဖြစ် ရေးရမည်။',
            ],
            [
                'question' => 'ပြန်ပြောင်းနိုင်ပါသလား။',
                'answer' => 'ဟုတ်ကဲ့။ Decode ကို ရွေးပါ သို့မဟုတ် Swap ကို နှိပ်ပြီး JSON string ကို ပုံမှန်စာသားအဖြစ် ပြန်ပြောင်းပါ။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဤသည် မှန်ကန်သော JSON string မဟုတ်ပါ',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Multiline to Single Line',
        'title' => 'Multiline to Single Line Converter - အွန်လိုင်းတွင် စာကြောင်းများ ပေါင်းရန်',
        'description' => 'စာကြောင်းများစွာကို နေရာလွတ်၊ ကော်မာ သို့မဟုတ် မည်သည့် ခြားနားချက်ဖြင့်မဆို တစ်ကြောင်းတည်းအဖြစ် ပေါင်းပါ။',
        'faq' => [
            [
                'question' => 'ကော်မာ ခြားထားသော စာရင်း ပြုလုပ်နိုင်ပါသလား။',
                'answer' => 'ဟုတ်ကဲ့။ ခြားနားချက်အဖြစ် Comma သို့မဟုတ် Comma + space ကို ရွေးပါ။',
            ],
            [
                'question' => 'Trim lines ဆိုတာ ဘာလုပ်ပေးသလဲ။',
                'answer' => 'စာကြောင်းတစ်ကြောင်းစီ၏ အစနှင့် အဆုံးရှိ နေရာလွတ်များကို ဖယ်ရှားပြီး အလွတ်စာကြောင်းများကို ဖျက်ပေးပါသည်။',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Small Text Generator',
        'title' => 'Small Text Generator - ᴛɪɴʏ Text, Superscript & Subscript',
        'description' => 'small caps၊ superscript နှင့် subscript စာလုံးများဖြင့် စာသားသေးသေးလေးများ ပြုလုပ်ပြီး နေရာမရွေး ကူးထည့်နိုင်ပါသည်။',
        'faq' => [
            [
                'question' => 'အချို့စာလုံးများ ပုံမှန်အတိုင်း ရှိနေသည် အကြောင်းမှာ အဘယ်နည်း။',
                'answer' => 'Unicode တွင် စာလုံးတိုင်းအတွက် သေးငယ်သော ပုံစံ မရှိပါ၊ အထူးသဖြင့် subscript တွင်ဖြစ်သည်။ ထိုစာလုံးများကို မူလအတိုင်း ထားပါသည်။',
            ],
            [
                'question' => 'ဘယ်နေရာမှာ အသုံးပြုနိုင်သလဲ။',
                'answer' => 'လူမှုမီဒီယာ ကိုယ်ရေးမှတ်စု၊ အသုံးပြုသူအမည်၊ ချတ်များနှင့် စာရွက်စာတမ်းများတွင် အသုံးပြုနိုင်ပါသည်။ ၎င်းသည် ဖောင့်မဟုတ်ဘဲ ရိုးရိုး Unicode စာသား ဖြစ်သည်။',
            ],
        ],
        'labels' => [
            'small_caps' => 'Small caps',
            'superscript' => 'Superscript',
            'subscript' => 'Subscript',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Vertical Text Generator',
        'title' => 'Vertical Text Generator - စာသားကို အပေါ်မှအောက်သို့ ရေးရန်',
        'description' => 'စာသားကို ဒေါင်လိုက် အပေါ်မှ အောက်သို့ ရေးပါ။ စာကြောင်းတစ်ကြောင်းစီသည် ဘယ်မှ ညာ သို့မဟုတ် ညာမှ ဘယ်သို့ ကော်လံတစ်ခု ဖြစ်လာပါသည်။',
        'faq' => [
            [
                'question' => 'အတန်းများစွာ ဘယ်လို ဖန်တီးရမလဲ။',
                'answer' => 'အတန်းတစ်ခုစီကို စာကြောင်းတစ်ကြောင်းချင်းစီ ရိုက်ထည့်ပါ။',
            ],
            [
                'question' => 'ဂျပန်နှင့် တရုတ်စာနဲ့ အလုပ်လုပ်သလား။',
                'answer' => 'ဟုတ်ကဲ့။ ရိုးရာ ဒေါင်လိုက်ပုံစံအတွက် ယာဘက်မှ ဝဘက်သို့ ကို ရွေးပါ။',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Glitch စာသား ဖန်တီးစနစ်',
        'title' => 'Glitch စာသား ဖန်တီးစနစ် - ကြောက်စရာ Zalgo စာသား',
        'description' => 'စာသားကို Unicode အမှတ်အသားများ ဆင့်ပွားထားသော ကြောက်စရာ glitch (Zalgo) စာသားအဖြစ် ပြောင်းပါ။ မည်သည့်နေရာတွင်မဆို ကူးယူ၍ ကပ်ထည့်နိုင်ပါသည်။',
        'faq' => [
            [
                'question' => 'Glitch စာသား ဘယ်လို အလုပ်လုပ်သလဲ။',
                'answer' => 'Unicode ပေါင်းစပ်အမှတ်အသားများကို စာလုံးတစ်လုံးစီ၏ အပေါ်၊ အလယ်နှင့် အောက်တွင် ထည့်ပေးပါသည်။ ၎င်းတို့သည် ပုံဆင့်ပွားပြီး အနီးရှိ စာကြောင်းများဆီသို့ ကျော်လွှမ်းသွားပါသည်။',
            ],
            [
                'question' => 'အားလုံးမှာ ပြသလား။',
                'answer' => 'အက်ပ်အများစုတွင် ပြသပေးသော်လည်း အချို့ဆိုက်များသည် ပေါင်းစပ်အမှတ်အသားများကို ကန့်သတ်သို့မဟုတ် ဖယ်ရှားထားနိုင်ပါသည်။ အကောင်းဆုံးရလဒ်အတွက် Low intensity ကို အသုံးပြုပါ။',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'ဖတ်ရှုနိုင်မှု အမှတ်',
        'title' => 'Flesch-Kincaid အဆင့်နှင့် ဖတ်ရှုနိုင်မှု တွက်ချက်စက်',
        'description' => 'Flesch Reading Ease အမှတ်နှင့် အင်္ဂလိပ်စာသား၏ Flesch-Kincaid အဆင့်ကို ရယူပါ။',
        'faq' => [
            [
                'question' => 'ကောင်းသော အမှတ်ဆိုတာ ဘာလဲ။',
                'answer' => 'ယေဘုယျ ဖတ်ရှုသူများအတွက် Reading Ease 60 သို့မဟုတ် ထို့ထက်မြင့်ရန်၊ သို့မဟုတ် အဆင့် 8 သို့မဟုတ် ထို့ထက်နိမ့်ရန် ရည်ရွယ်ပါ။',
            ],
            [
                'question' => 'အခြားဘာသာစကားများနဲ့ အလုပ်လုပ်သလား။',
                'answer' => 'ဤပုံသေနည်းများကို အင်္ဂလိပ်အတွက် ဖန်တီးထားခြင်း ဖြစ်ပြီး အခြားဘာသာစကားများအတွက် ရလဒ်များသည် ယုံကြည်စိတ်ချရမည် မဟုတ်ပါ။',
            ],
        ],
        'labels' => [
            'no_words' => 'အင်္ဂလိပ်စာသား အချို့ ရိုက်ထည့်ပါ',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Flesch-Kincaid Grade Level',
            'sentences' => 'စာကြောင်းများ',
            'words' => 'စကားလုံးများ',
            'syllables' => 'ရှစ်လုံးပိုင်း အသံများ',
            'words_per_sentence' => 'စာကြောင်းတစ်ကြောင်းလျှင် စကားလုံးများ',
            'syllables_per_word' => 'စကားလုံးတစ်လုံးလျှင် အသံပိုင်းများ',
            'very_easy' => 'အလွန်လွယ်ကူသော',
            'easy' => 'လွယ်ကူသော',
            'fairly_easy' => 'အတော်လွယ်ကူသော',
            'standard' => 'ရိုးရှင်းသော အင်္ဂလိပ်',
            'fairly_difficult' => 'အတော်ခက်ခဲသော',
            'difficult' => 'ခက်ခဲသော',
            'very_difficult' => 'အလွန်ခက်ခဲသော',
        ],
    ],

    'random-color-generator' => [
        'name' => 'ကျပန်းအရောင် ဖန်တီးစနစ်',
        'title' => 'ကျပန်းအရောင် ဖန်တီးစနစ် - HEX, RGB & HSL',
        'description' => 'ကျပန်းအရောင်များကို HEX၊ RGB သို့မဟုတ် HSL အဖြစ် ဖန်တီးပါ။ မည်သည့်အရောင်မှ သို့မဟုတ် pastel၊ တောက်ပသော သို့မဟုတ် မှောင်သော အသွေးအရောင်များမှ ရွေးနိုင်ပါသည်။',
        'faq' => [
            [
                'question' => 'အရောင်ကို ဘယ်လို ရွေးသလဲ။',
                'answer' => 'သင်ရွေးထားသော အသွေးအရောင်အကွာအဝေးအတွင်း Hue၊ saturation နှင့် lightness ကို ကျပန်းရွေးချယ်ပါသည်။',
            ],
            [
                'question' => 'အရောင်တစ်ခုကို ကူးယူနိုင်သလား။',
                'answer' => 'ဟုတ်ကဲ့။ နမူနာအရောင်ပြားကို နှိပ်ပြီး တန်ဖိုးကို ကူးယူပါ။',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'မှတ်မိလွယ်သော စကားဝှက်ဖန်တီးကိရိယာ',
        'title' => 'မှတ်မိလွယ်သော စကားဝှက်ဖန်တီးကိရိယာ - ကျပန်းစကားလုံးစကားဝှက်များ',
        'description' => 'ရိုက်ရလွယ်ပြီး မှတ်မိလွယ်သော ကျပန်းစကားလုံးများဖြင့် ခိုင်မာသည့် စကားဝှက်များကို ဖန်တီးပါ။',
        'faq' => [
            [
                'question' => 'ဒီစကားဝှက်တွေ လုံခြုံလား။',
                'answer' => 'ဟုတ်ကဲ့၊ ရှည်လောက်ပါက လုံခြုံပါသည်။ စကားလုံးတစ်လုံးစီက ခန့်မှန်းခြေ ၈.၈ bits ကျပန်းဆုံးဖြတ်မှုကို ထည့်ပေးပါသည်။ ဂဏန်းတစ်ခုပါသော စကားလုံး ၅ လုံးက ခန့်မှန်းခြေ ၅၁ bits ရပါသည်။ အရေးကြီးသော အကောင့်များအတွက် စကားလုံး ၆ လုံး သို့မဟုတ် ထို့ထက်ပို၍ သုံးပါ။',
            ],
            [
                'question' => 'ဒီစကားဝှက်တွေကို တခြားနေရာသို့ ပို့ပါသလား။',
                'answer' => 'မပို့ပါ။ သင့်ဘရောက်ဆာထဲမှ လုံခြုံသော ကျပန်းနံပါတ်ထုတ်ပေးသည့် စနစ်ဖြင့် browser အတွင်းမှာတင် ဖန်တီးပါသည်။',
            ],
        ],
        'labels' => [
            'strength' => 'စကားဝှက်တစ်ခုစီတွင် ခန့်မှန်းခြေ :bits bits ကျပန်းဆုံးဖြတ်မှု ရှိပါသည်။',
        ],
    ],

    'username-generator' => [
        'name' => 'အသုံးပြုသူအမည်ဖန်တီးကိရိယာ',
        'title' => 'ဂိမ်းနှင့် Twitch အတွက် ကျပန်းအသုံးပြုသူအမည်ဖန်တီးကိရိယာ',
        'description' => 'ဂိမ်း၊ Twitch၊ လူမှုမီဒီယာ သို့မဟုတ် စမ်းသပ်အကောင့်များအတွက် ထူးခြားသော အသုံးပြုသူအမည်များကို ဖန်တီးပါ။',
        'faq' => [
            [
                'question' => 'အမည်တွေကို ဘယ်လို ဖန်တီးလဲ။',
                'answer' => 'ကျပန်း နာမဝိသေသနနှင့် နာမ်တစ်ခုကို ပေါင်းစပ်ပြီး ပိုထူးခြားစေရန် ရွေးချယ်နိုင်သော နံပါတ်ကို ထည့်ပေးပါသည်။',
            ],
            [
                'question' => 'ဒီအမည်တွေ သုံးလို့ရလား။',
                'answer' => 'ကျပန်းဖြစ်သောကြောင့် သုံးမည့် site တွင် စစ်ဆေးပါ။',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'ဟုတ်၊ မဟုတ်၊ ဖန်တီးကိရိယာ',
        'title' => 'ဟုတ်ကဲ့/မဟုတ်ဘူး ဆုံးဖြတ်ပေးကိရိယာ - ကျပန်းဆုံးဖြတ်ချက်ချသူ',
        'description' => 'ဆုံးဖြတ်မရဖြစ်နေသလား။ "ပေါ့ဆတယ်" ကို ရွေးချယ်စရာအဖြစ်ပါလျက် ကျပန်း ဟုတ်ကဲ့ သို့မဟုတ် မဟုတ်ဘူး အဖြေကို ရယူပါ။',
        'faq' => [
            [
                'question' => 'အဖြေက တကယ် ကျပန်းလား။',
                'answer' => 'ဟုတ်ကဲ့။ အဖြေတိုင်းသည် အခွင့်အလမ်း ညီမျှပြီး သင့်ဘရောက်ဆာ၏ လုံခြုံသော ကျပန်းနံပါတ်စနစ်ဖြင့် ရွေးချယ်ပါသည်။',
            ],
            [
                'question' => '"ပေါ့ဆတယ်" လို့ ပြောနိုင်လား။',
                'answer' => 'ပြောနိုင်ပါတယ်။ "Maybe" ကို Include ပြီး ဖွင့်ပါ။',
            ],
        ],
        'labels' => [
            'yes' => 'ဟုတ်ကဲ့',
            'no' => 'မဟုတ်ဘူး',
            'maybe' => 'ပေါ့ဆတယ်',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'အမှန်ဖြေ သို့မဟုတ် စိန်ခေါ်မှု ဖန်တီးကိရိယာ',
        'title' => 'အမှန်ဖြေ သို့မဟုတ် စိန်ခေါ်မှု ဖန်တီးကိရိယာ - ကျပန်းမေးခွန်းများနှင့် စိန်ခေါ်ချက်များ',
        'description' => 'ပါတီများနှင့် ဂိမ်းညများအတွက် ကျပန်းအမှန်ဖြေမေးခွန်းများနှင့် စိန်ခေါ်ချက်များကို ရယူပါ။ မိသားစုနှင့် သင့်တော်သည်။',
        'faq' => [
            [
                'question' => 'မေးခွန်းများသည် မိသားစုနှင့် သင့်တော်ပါသလား။',
                'answer' => 'ဟုတ်ကဲ့။ မေးခွန်းနှင့် စိန်ခေါ်ချက်အားလုံးသည် သူငယ်ချင်းနှင့် မိသားစုအတွက် သင့်တော်ပါသည်။',
            ],
            [
                'question' => 'မေးခွန်းများက ဘာသာစကား ဘာလဲ။',
                'answer' => 'မေးခွန်းနှင့် စိန်ခေါ်ချက်များသည် အင်္ဂလိပ်ဘာသာဖြင့် ဖြစ်ပါသည်။',
            ],
        ],
        'labels' => [
            'truth' => 'အမှန်ဖြေ',
            'dare' => 'စိန်ခေါ်ချက်',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'ကျပန်း လျှာထွေးစကား',
        'title' => 'ကျပန်း လျှာထွေးစကား ဖန်တီးကိရိယာ',
        'description' => 'အထွေအထူ ဖတ်ရာတွင် အသံထွက်ကို လေ့ကျင့်ရန် သို့မဟုတ် သူငယ်ချင်းများကို စိန်ခေါ်ရန် ကျပန်း အင်္ဂလိပ်လျှာထွေးစကား တစ်ခုကို ရယူပါ။',
        'faq' => [
            [
                'question' => 'ဘယ်လို အသုံးပြုရမလဲ။',
                'answer' => 'တစ်ခုစီကို သုံးကြိမ် ပြောပါ၊ အကြိမ်တိုင်း ပိုမြန်အောင် ပြောပါ။ စကားပြောလေ့ကျင့်ခြင်းနှင့် မိန့်ခွန်းမပြောမီ နွေးဆွေးခြင်းအတွက် အလွန်ကောင်းပါသည်။',
            ],
            [
                'question' => 'ဘာသာစကား ဘာလဲ။',
                'answer' => 'ဤတို့မှာ ဂန္တဝင် အင်္ဂလိပ် လျှာလှည့် စကားပုံများ ဖြစ်ပါသည်။',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'ကျပန်းစကားပုံ ဖန်တီးကိရိယာ',
        'title' => 'ကျပန်းစကားပုံ ဖန်တီးကိရိယာ - အင်္ဂလိပ် စကားပုံများ',
        'description' => 'စိတ်ကူးအဖြစ်၊ သင်ခန်းစာအဖြစ် သို့မဟုတ် စာရေးဆရာ အကြံပြုချက်အဖြစ် အသုံးပြုရန် ရိုးရာ အင်္ဂလိပ် စကားပုံတစ်ခုကို ကျပန်းရယူပါ။',
        'faq' => [
            [
                'question' => 'စကားပုံများသည် ဘယ်ကလာသလဲ။',
                'answer' => 'ထိုစကားပုံများမှာ လူသိများသော ရိုးရာ အင်္ဂလိပ် စကားများ ဖြစ်ပါသည်။',
            ],
            [
                'question' => 'နောက်တစ်ခု ထပ်ရနိုင်မလား။',
                'answer' => 'ရနိုင်ပါသည်။ စကားပုံအသစ်ရရန် Generate ကို နှိပ်ပါ။',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'ကျပန်းပဟေဠိ ဖန်တီးကိရိယာ',
        'title' => 'မေးခွန်းနှင့် အဖြေများပါသော ကျပန်းပဟေဠိမေးခွန်းများ',
        'description' => 'ဉာဏ်စမ်းပွဲများနှင့် ဂိမ်းည များအတွက် အထွေထွေဗဟုသုတ ပဟေဠိမေးခွန်းများကို အဖြေများနှင့်အတူ ကျပန်းရယူပါ။',
        'faq' => [
            [
                'question' => 'ဘယ်အကြောင်းအရာတွေ ပါဝင်သလဲ။',
                'answer' => 'သိပ္ပံ၊ ပထဝီဝင်၊ သဘာဝ၊ လူ့ခန္ဓာကိုယ်၊ ဂဏန်းများနှင့် အခြားအရာများ ပါဝင်ပါသည်။',
            ],
            [
                'question' => 'မေးခွန်းများသည် ဘာသာစကား မည်သည့်ဘာသာဖြင့် ဖြစ်သလဲ။',
                'answer' => 'မေးခွန်းများသည် အင်္ဂလိပ်ဘာသာဖြင့် ဖြစ်ပါသည်။',
            ],
        ],
        'labels' => [
            'question' => 'မေးခွန်း',
            'answer' => 'အဖြေ',
        ],
    ],

    'random-word-generator' => [
        'name' => 'ကျပန်းစကားလုံး ဖန်တီးကိရိယာ',
        'title' => 'ကျပန်းစကားလုံး ဖန်တီးကိရိယာ - နာမ်များ၊ ပြင်သစ်နှင့် စပိန်စကားလုံးများ',
        'description' => 'စကားလုံးများ၏ အဓိပ္ပာယ်နှင့်အတူ ကျပန်း အင်္ဂလိပ် နာမ်၊ နာမဝိသေသန သို့မဟုတ် ကြိယာများ၊ သို့မဟုတ် ပြင်သစ်နှင့် စပိန်စကားလုံးများကို ရယူပါ။',
        'faq' => [
            [
                'question' => 'ကျပန်းစကားလုံးများကို ဘာအတွက် အသုံးပြုနိုင်သလဲ။',
                'answer' => 'ပုံဆွဲရန် အကြံဉာဏ်များ၊ စာရေးရန် အိုင်ဒီယာများ၊ စကားလုံးဂိမ်းများ၊ အမည်များနှင့် ဘာသာစကား လေ့ကျင့်ခန်းများအတွက် အသုံးပြုနိုင်ပါသည်။',
            ],
            [
                'question' => 'ပြင်သစ်နှင့် စပိန်စကားလုံးများတွင် ဘာသာပြန်များ ရှိပါသလား။',
                'answer' => 'ရှိပါသည်။ စကားလုံးတိုင်းတွင် ကွင်းထဲတွင် အင်္ဂလိပ်အဓိပ္ပာယ်ကို ပြသထားပါသည်။',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'ကျပန်း ဂျပန်အမည် ဖန်တီးကိရိယာ',
        'title' => 'ကန်ဂျိပါသော ကျပန်း ဂျပန်အမည် ဖန်တီးကိရိယာ',
        'description' => 'မိသားစုအမည်နှင့် ကိုယ်ပိုင်အမည် အသုံးများသော အမည်များကို အသုံးပြု၍ ကန်ဂျိ ပုံစံဖြင့် ဂျပန်အမည်များနှင့် ၎င်းတို့၏ ရိုမာဂျီ အသံထွက်ကို ကျပန်းရယူပါ။',
        'faq' => [
            [
                'question' => 'ဤအမည်များသည် အမှန်တကယ် ဂျပန်အမည်များလား။',
                'answer' => 'ဟုတ်ကဲ့။ ၎င်းတို့သည် အသုံးများသော ဂျပန်မိသားစုအမည်များနှင့် လူကြိုက်များသော ကိုယ်ပိုင်အမည်များကို ပေါင်းစပ်ထားပါသည်။',
            ],
            [
                'question' => 'မိသားစုအမည်ကို ဘာကြောင့် ရှေ့ဆုံးတွင် ထားသလဲ။',
                'answer' => 'ဂျပန်ဘာသာတွင် မိသားစုအမည်သည် ရှေ့ဆုံးတွင် ရောက်ပါသည်။ ကွင်းထဲရှိ ရိုမာဂျီသည် အင်္ဂလိပ်တွင် အသုံးများသော ကိုယ်ပိုင်အမည်ကို ရှေ့ထားသည့် စီစဉ်ပုံကို အသုံးပြုထားပါသည်။',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'ဖန်တဇီ အမည် ဖန်တီးကိရိယာ',
        'title' => 'ဖန်တဇီ အမည် ဖန်တီးကိရိယာ - ကုဋ္ဌား၊ ဝိဇ္ဇာ၊ ဝှံပိုင်ယာ နှင့် D&D အမည်များ',
        'description' => 'ဖန်တဇီ ဇာတ်ကောင်များအတွက် အမည်များ ဖန်တီးပါ - ဧလ်ဖ်၊ ကုဋ္ဌား၊ ဝိဇ္ဇာ၊ ဝှံပိုင်ယာ၊ ဒရာဂွန်ဘော်န်၊ တိဖ်လင်၊ နတ်ဘုရားများနှင့် အခြားများ။',
        'faq' => [
            [
                'question' => 'အမည်များသည် ထူးခြားပါသလား။',
                'answer' => 'ဝေါဟာရ အပိုင်းများနှင့် ဘွဲ့အမည်များဖြင့် တည်ဆောက်ထားသဖြင့် အသစ်အဆန်း ပေါင်းစပ်မှုများ အများအပြား ရရှိပါသည်။',
            ],
            [
                'question' => 'ကစားပွဲ သို့မဟုတ် စာအုပ်တွင် အသုံးပြုနိုင်ပါသလား။',
                'answer' => 'ရနိုင်ပါသည်။ အမည်များကို ထုတ်ပေးထားသဖြင့် သင်နှစ်သက်သည့်နည်းဖြင့် အသုံးပြုနိုင်ပါသည်။',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'နေရာအမည် ဖန်တီးကိရိယာ',
        'title' => 'ဖန်တဇီမြို့၊ နိုင်ငံတော်နှင့် ကျောင်းအမည် ဖန်တီးကိရိယာ',
        'description' => 'မြို့များ၊ နိုင်ငံတော်များ၊ အထင်ကရနေရာများ၊ မှော်ပညာကျောင်းများနှင့် ကျောင်းများအတွက် နာမည်များနှင့် ဇာတ်လမ်းနေရာသတ်မှတ်ချက် အိုင်ဒီယာများ ဖန်တီးပါ။',
        'faq' => [
            [
                'question' => 'ဇာတ်လမ်းနေရာသတ်မှတ်ချက်ဆိုတာ ဘာလဲ။',
                'answer' => 'ဇာတ်လမ်းတစ်ပုဒ် ဖြစ်ပျက်ရာနေရာအတွက် တစ်ကြောင်းတည်းသော အိုင်ဒီယာ ဖြစ်ပါတယ်။ ဥပမာ - တစ်ရာ အတွင်း မိုးမရွာခဲ့သော မြေပေါ်လွင့်မြို့တစ်မြို့ ဖြစ်နိုင်ပါတယ်။',
            ],
            [
                'question' => 'ဂိမ်း သို့မဟုတ် စာအုပ်ထဲမှာ ဒီနာမည်တွေကို သုံးလို့ရမလား။',
                'answer' => 'ရပါတယ်။ ဒီနာမည်တွေဟာ စက်ဖြင့် ဖန်တီးထားတာဖြစ်လို့ သင်နှစ်သက်သလို အလွတ်သုံးနိုင်ပါတယ်။',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'စာအုပ်ခေါင်းစဉ် ဖန်တီးစနစ်',
        'title' => 'စာအုပ်ခေါင်းစဉ် ဖန်တီးစနစ် - စိတ်ကူးယဉ်၊ စုံစမ်းဝှက်ဆှက်၊ အချစ်ဇာတ်လမ်းနှင့် သိပ္ပံ ဝတ္ထု',
        'description' => 'စိတ်ကူးယဉ်၊ စုံစမ်းဝှက်ဆှက်၊ အချစ်ဇာတ်လမ်း၊ သိပ္ပံဝတ္ထုနှင့် သရဲ/ထိတ်လန့်ဖွယ် ဇာတ်လမ်းများအတွက် စာအုပ်ခေါင်းစဉ် အိုင်ဒီယာများ ရယူပါ။',
        'faq' => [
            [
                'question' => 'ဒီခေါင်းစဉ်တွေဟာ တကယ့်စာအုပ်တွေရဲ့ ခေါင်းစဉ်တွေ ဟုတ်ပါသလား။',
                'answer' => 'မဟုတ်ပါ။ ပုံစံများမှ ဖန်တီးထားခြင်း ဖြစ်ပါတယ်။ သို့သော် တိုတောင်းသော ခေါင်းစဉ်တစ်ခုသည် ရှိပြီးသား စာအုပ်တစ်အုပ်နှင့် တိုက်ဆိုင်နိုင်ပါတယ်။',
            ],
            [
                'question' => 'ဇာတ်လမ်းအမျိုးအစား ရွေးလို့ရမလား။',
                'answer' => 'ရပါတယ်။ သို့မဟုတ် ရောထားသော အမျိုးအစားအတွက် Any ကို ရွေးနိုင်ပါတယ်။',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Halloween ဝတ်စုံ ဖန်တီးစနစ်',
        'title' => 'မကျွန်း ဝတ်စုံ အိုင်ဒီယာ ကျပန်း ဖန်တီးစနစ်',
        'description' => 'တစ်ဦးတည်း သို့မဟုတ် အုပ်စုတစ်စုလုံးအတွက် ကျပန်း Halloween ဝတ်စုံ အိုင်ဒီယာများ ရယူပါ။',
        'faq' => [
            [
                'question' => 'ဘယ်လိုအိုင်ဒီယာမျိုး ပေးပါသလဲ။',
                'answer' => 'ထူးခြားသော ပြောင်းလဲမှုတစ်ခုနှင့် classic ဇာတ်ကောင်တစ်ခု ပေါင်းထားတာ ဖြစ်ပါတယ်။ ဥပမာ - ဒစ္စကို သွေးစုပ်သရဲ သို့မဟုတ် အိပ်ချင်နေသော မောင်းကြီး (mummy) ဖြစ်ပါတယ်။',
            ],
            [
                'question' => 'အုပ်စုဝတ်စုံများ ပါသလား။',
                'answer' => 'ပါပါတယ်။ Group costume ကို ဖွင့်ပါက သူငယ်ချင်းများနှင့် မိသားစုများအတွက် အိုင်ဒီယာများ ရရှိပါမည်။',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'ကျပန်းအားကစား ဖန်တီးစနစ်',
        'title' => 'ကျပန်းအားကစား ဖန်တီးစနစ်',
        'description' => 'ဂိမ်းများ၊ ခန္ဓာကိုယ်ပညာသင်ခန်းစာများ၊ ပုံဆွဲရန် အကြံပြုချက်များ သို့မဟုတ် အသစ်တစ်ခု ကြိုးစားရန်အတွက် ကျပန်းအားကစားများ ရွေးပါ။',
        'faq' => [
            [
                'question' => 'အားကစား ဘယ်လောက်ရှိပါသလဲ။',
                'answer' => '၆၀ ကျော်ရှိပါတယ်။ လေ့ကျင့်တဲ့ လေးနှင့် yoga အထိ ပါဝင်ပါတယ်။',
            ],
            [
                'question' => 'ထပ်တလဲလဲမဖြစ်အောင် ရွေးပေးနိုင်မလား။',
                'answer' => 'ရပါတယ်။ စာရင်းတစ်ခုစီတွင် အားကစားတစ်ခု ထပ်မလာပါ။',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'အတိုင်းအတာ ပြောင်းလဲစက်',
        'title' => 'အတိုင်းအတာ ပြောင်းလဲစက် - မီတာ၊ ฟุต၊ လက်မ၊ မိုင်နှင့် အခြား',
        'description' => 'မက်ထရစ်နှင့် အင်ပီရီယယ် အတိုင်းအတာများကြား ပြောင်းလဲပါ - မီလီမီတာ၊ စင်တီမီတာ၊ မီတာ၊ ကီလိုမီတာ၊ လက်မ၊ ฟุต၊ ားဒ်၊ မိုင်နှင့် နော်တီကယ်မိုင်။',
        'faq' => [
            [
                'question' => '၁ လက်မတွင် စင်တီမီတာ ဘယ်နှစ်ခုရှိလဲ။',
                'answer' => 'တိကျစွာ ၂.၅၄ ဖြစ်ပါတယ်။ လက်မကို ၁၉၅၉ ခုနှစ်မှစ၍ ၂၅.၄ မီလီမီတာအဖြစ် သတ်မှတ်ထားပါတယ်။',
            ],
            [
                'question' => 'စာရင်းတစ်ခုတည်းတွင် ယူနစ်များ ရောနှော၍ ရလား။',
                'answer' => 'ရပါတယ်။ ဂဏန်းနောက်တွင် ယူနစ်ထည့်ပါ၊ ဥပမာ 6 ft သို့မဟုတ် 12 in ဖြစ်ပြီး ထိုလိုင်းကို ထိုယူနစ်မှ ပြောင်းလဲပါမည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဂဏန်းမဟုတ်ပါ - :value',
            'invalid_unit' => 'မသိသော ယူနစ် - :value',
            'unknown_unit' => 'ပြောင်းလဲမည့် ယူနစ်နှင့် ပြောင်းရမည့် ယူနစ်ကို ရွေးပါ',
        ],
    ],

    'weight-converter' => [
        'name' => 'အလေးချိန် ပြောင်းလဲစက်',
        'title' => 'အလေးချိန် ပြောင်းလဲစက်: ကီလိုဂရမ်၊ ပေါင်၊ အောင်စ်၊ စတုန်း အများ',
        'description' => 'အလေးချိန်နှင့် ဒြပ်ထု ကို ဂရမ်၊ ကီလိုဂရမ်၊ တန်၊ အောင်စ်၊ ပေါင်၊ စတုန်း၊ US နှင့် UK တန်များနှင့် ကာရက်များကြား ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'ကီလိုဂရမ်တစ်ခုတွင် ပေါင် ဘယ်နှစ်ခုရှိလဲ။',
                'answer' => 'ခန့်မှန်းခြေ 2.2046 ဖြစ်ပြီး ပေါင် (pound) တစ်ခုသည် တိကျစွာ 0.45359237 kg ဖြစ်သည်။',
            ],
            [
                'question' => 'US ton နှင့် UK ton ကြား ကွာခြားချက်ကား အဘယ်နည်း။',
                'answer' => 'US (short) ton သည် 2,000 lb ခန့် ဖြစ်ပြီး ခန့်မှန်းခြေ 907 kg ဖြစ်သည်။ UK (long) ton သည် 2,240 lb ခန့် ဖြစ်ပြီး ခန့်မှန်းခြေ 1,016 kg ဖြစ်သည်။ မက်ထရစ် တန် (metric tonne) သည် 1,000 kg ဖြစ်သည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဂဏန်း မဟုတ်ပါ: :value',
            'invalid_unit' => 'မသိသော ယူနစ်: :value',
            'unknown_unit' => 'ပြောင်းလဲမည့် မူလနှင့် ရည်မှန်းယူနစ်များကို ရွေးချယ်ပါ',
        ],
    ],

    'volume-converter' => [
        'name' => 'ထုထည် ပြောင်းလဲကိရိယာ',
        'title' => 'ထုထည် ပြောင်းလဲကိရိယာ- လီတာ၊ ဂါလန်၊ ကပ်၊ ဖလိုးအောင်စ်နှင့် အခြား',
        'description' => 'လီတာ၊ ဂါလန်၊ ကပ်၊ ဖလိုးအောင်စ်နှင့် အခြားအရာများကို ပြောင်းလဲရန် ဆေးဝါး အတွက်ထုထည်ကို မီလီလီတာ၊ လီတာ၊ ကုဗမီတာ၊ လက်ဖက်ရည်ဇွန်း၊ ထမင်းဇွန်း၊ ကပ်၊ ပိုင့်၊ ကွာတ်၊ နှင့် US သို့မဟုတ် UK ဂါလန်များအကြား ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'US ဂါလန်နှင့် UK ဂါလန်သည် တူညီပါသလား။',
                'answer' => 'မတူပါ။ US ဂါလန်သည် ခန့်မှန်းခြေ 3.785 L ဖြစ်ပြီး UK (imperial) ဂါလန်သည် ခန့်မှန်းခြေ 4.546 L ဖြစ်သည်။ ပိုင့်နှင့် ဖလိုးအောင်စ်များလည်း ကွာခြားသဖြင့် သင့်လျော်သည်ကို ရွေးချယ်ပါ။',
            ],
            [
                'question' => 'မည်သည့် ကပ်ကို အသုံးပြုသနည်း။',
                'answer' => 'US ရိုးရာ ကပ် ဖြစ်ပြီး US ဂါလန်၏ 1/16 ဖြစ်သည်၊ ခန့်မှန်းခြေ 236.6 mL ဖြစ်သည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဂဏန်း မဟုတ်ပါ: :value',
            'invalid_unit' => 'မသိသော ယူနစ်: :value',
            'unknown_unit' => 'ပြောင်းလဲမည့် မူလနှင့် ရည်မှန်းယူနစ်များကို ရွေးချယ်ပါ',
        ],
    ],

    'area-converter' => [
        'name' => 'ဧရိယာ ပြောင်းလဲကိရိယာ',
        'title' => 'ဧရိယာ ပြောင်းလဲကိရိယာ- စတုရန်းမီတာ၊ စတုရန်းပေ၊ ایကာ၊ ဟက်တာနှင့် အခြား',
        'description' => 'မီလီမီတာ၊ စင်တီမီတာ၊ မီတာနှင့် ကီလိုမီတာ စတုရန်းယူနစ်၊ ဟက်တာ၊ စတုရန်းလက်မ၊ ပေ၊ ကွင်း၊ မိုင်နှင့် အက်ကာများအကြား ဧရိယာကို ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'စတုရန်းမီတာတစ်ခုတွင် စတုရန်းပေ မည်မျှရှိသနည်း။',
                'answer' => 'ခန့်မှန်းခြေ 10.764 ဖြစ်သည်။',
            ],
            [
                'question' => 'အက်ကာ (acre) တစ်ခု အရွယ်အစား မည်မျှရှိသနည်း။',
                'answer' => 'စတုရန်းပေ 43,560 ဖြစ်ပြီး ခန့်မှန်းခြေ 4,047 m² သို့မဟုတ် 0.405 ဟက်တာ ဖြစ်သည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဂဏန်း မဟုတ်ပါ: :value',
            'invalid_unit' => 'မသိသော ယူနစ်: :value',
            'unknown_unit' => 'ပြောင်းလဲမည့် မူလနှင့် ရည်မှန်းယူနစ်များကို ရွေးချယ်ပါ',
        ],
    ],

    'time-converter' => [
        'name' => 'အချိန် ပြောင်းလဲကိရိယာ',
        'title' => 'အချိန်ယူနစ် ပြောင်းလဲကိရိယာ- စက္ကန့်၊ မိနစ်၊ နာရီ၊ ရက်၊ နှစ်နှင့် အခြား',
        'description' => 'နာနိုစက္ကန့်၊ မီလီစက္ကန့်၊ စက္ကန့်၊ မိနစ်၊ နာရီ၊ ရက်၊ အပတ်၊ လ၊ နှစ်၊ ဆယ်စုနှစ်နှင့် ရာစုများအကြား ကြာချိန်ကို ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'ဤနေရာတွင် လတစ်လ သို့မဟုတ် တစ်နှစ် ကြာချိန် မည်မျှရှိသနည်း။',
                'answer' => 'ဂရီဂေါ်ရီယန် ပျမ်းမျှနှစ်တစ်နှစ်သည် 365.2425 ရက်ဖြစ်ပြီး လတစ်လသည် ထိုအရေအတွက်၏ တစ် essentially ဆယ့်နှစ်ပုံတစ်ပုံ ခန့်မှန်းခြေ 30.44 ရက် ဖြစ်သည်။ တိကျသော ပြက္ခဒိန် ကာလများအတွက် ရက်ကို အသုံးပြုပါ။',
            ],
            [
                'question' => 'timestamp ကို ရက်စွဲအဖြစ် ပြောင်းလဲနိုင်ပါသလား။',
                'answer' => 'ထိုအတွက် Unix Timestamp Converter ကို အသုံးပြုပါ။ ဤကိရိယာသည် ကြာချိန်များကိုသာ ပြောင်းလဲပါသည်။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဂဏန်း မဟုတ်ပါ: :value',
            'invalid_unit' => 'မသိသော ယူနစ်: :value',
            'unknown_unit' => 'ပြောင်းလဲမည့် မူလနှင့် ရည်မှန်းယူနစ်များကို ရွေးချယ်ပါ',
        ],
    ],

    'temperature-converter' => [
        'name' => 'အပူချိန် ပြောင်းလဲကိရိယာ',
        'title' => 'အပူချိန် ပြောင်းလဲကိရိယာ- ဆဲလ်စီယပ်၊ ဖာရင်ဟိုက်၊ ကဲလ်ဗင်နှင့် ရန်ကင်း',
        'description' => 'ဆဲလ်စီယပ်၊ ဖာရင်ဟိုက်၊ ကဲလ်ဗင်နှင့် ရန်ကင်းအကြား အပူချိန်ကို ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'ဆဲလ်စီယပ်မှ ဖာရင်ဟိုက်သို့ ပြောင်းရန် томьလာ အဘယ်နည်း။',
                'answer' => '°F = °C × 9/5 + 32 ဖြစ်ပါတယ်။ ဥပမာ၊ 20 °C သည် 68 °F ဖြစ်ပါတယ်။',
            ],
            [
                'question' => 'အပူချိန်နုတ်တန်ဖိုးတွေကို ပြောင်းလဲနိုင်လား။',
                'answer' => 'ရနိုင်ပါတယ်။ -40 ကဲ့သို့ နုတ်လက္ခဏာ (minus sign) ထည့်ပါ။ -40 မှာ ဆဲလ်စီးယပ်စကေးနဲ့ ဖာရင်ဟိုက်စကေး တူညီသွားပါတယ်။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဂဏန်းမဟုတ်ပါ: :value',
            'invalid_unit' => 'မသိသော ယူနစ်: :value',
            'unknown_unit' => 'ပြောင်းမယ့်ယူနစ်နဲ့ ပြောင်းရမည့်ယူနစ်ကို ရွေးပါ',
        ],
    ],

    'speed-converter' => [
        'name' => 'အမြန်နှုန်းပြောင်းစက်',
        'title' => 'အမြန်နှုန်းပြောင်းစက်: km/h၊ mph၊ m/s၊ Knots နှင့် Mach',
        'description' => 'မီတာ/စက္ကန့်၊ ကီလိုမီတာ/နာရီ၊ မိုင်/နာရီ၊ knots၊ ပေ/စက္ကန့် နှင့် Mach ကြားတွင် အမြန်နှုန်းကို ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'km/h ကို mph သို့ ဘယ်လိုပြောင်းရမလဲ။',
                'answer' => '1.609344 ဖြင့် စားပါ။ ဥပမာ၊ 100 km/h သည် ခန့်မှန်းခြေ 62.14 mph ဖြစ်ပါတယ်။',
            ],
            [
                'question' => 'ဒီမှာ Mach 1 သည် ဘယ်လောက်အမြန်နှုန်းလဲ။',
                'answer' => '343 m/s ဖြစ်ပါတယ်၊ ၎င်းသည် 20 °C ရှိ အခြောက်သွေ့သော လေထဲတွင် အသံအမြန်နှုန်းဖြစ်ပါတယ်။ အမှန်တကယ်တန်ဖိုးသည် အပူချိန်နှင့် အမြင့်ပေါ်မူတည်၍ ပြောင်းလဲပါတယ်။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဂဏန်းမဟုတ်ပါ: :value',
            'invalid_unit' => 'မသိသော ယူနစ်: :value',
            'unknown_unit' => 'ပြောင်းမယ့်ယူနစ်နဲ့ ပြောင်းရမည့်ယူနစ်ကို ရွေးပါ',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'ဒေတာသိုလှောင်မှုပြောင်းစက်',
        'title' => 'ဒေတာသိုလှောင်မှုပြောင်းစက်: Bytes၊ KB၊ MB၊ GB၊ TB နှင့် GiB',
        'description' => 'ဖိုင်နှင့် disk အရွယ်အစားများကို bits၊ bytes၊ kilobytes၊ megabytes၊ gigabytes နှင့် terabytes အကြား၊ ထို့အပြင် binary ဗားရှင်းများဖြစ်သော KiB၊ MiB၊ GiB နှင့် TiB အကြား ပြောင်းလဲပါ။',
        'faq' => [
            [
                'question' => 'ကျွန်ုပ်၏ 1 TB drive က ဘာကြောင့် ခန့်မှန်းခြေ 931 GB ပြသနေသလဲ။',
                'answer' => 'Drive ထုတ်လုပ်သူများက decimal ယူနစ် (1 TB = 10¹² bytes) ကို သုံးကြပြီး စနစ်အများစုက binary ယူနစ် (1 TiB = 2⁴⁰ bytes) ကို ပြသကြပါတယ်။ 1 TB သည် ခန့်မှန်းခြေ 0.909 TiB ဖြစ်ပြီး "931 GB" ဟု ပြသပါတယ်။',
            ],
            [
                'question' => 'b နှင့် B ကြား ကွာခြားချက်က ဘာလဲ။',
                'answer' => 'အသေးစာလုံး b သည် bit ဖြစ်ပြီး အကြီးစာလုံး B သည် byte ဖြစ်ပါတယ်၊ ၎င်းမှာ bits 8 ခုပါပါတယ်။ ကွန်ရက်အမြန်နှုန်းများကို ပုံမှန်အားဖြင့် bits ဖြင့် ဖော်ပြပါတယ်။',
            ],
        ],
        'labels' => [
            'invalid' => 'ဂဏန်းမဟုတ်ပါ: :value',
            'invalid_unit' => 'မသိသော ယူနစ်: :value',
            'unknown_unit' => 'ပြောင်းမယ့်ယူနစ်နဲ့ ပြောင်းရမည့်ယူနစ်ကို ရွေးပါ',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy ကြေးတွက်စက်',
        'title' => 'Etsy ကြေးတွက်စက် - Etsy ကြေးများ၊ အမြတ်နှင့် အရင်းပြန်ရသော စျေးနှုန်း',
        'description' => 'Etsy စာရင်းသွင်းကြေး၊ ငွေလွှဲအရောင်းကြေး၊ ငွေပေးချေမှု လုပ်ဆောင်ကြေးနှင့် Offsite Ads ကြေးများကို တွက်ချက်ပြီး ရောင်းချမှုတိုင်းမှ သင့်အမြတ်နှင့် အမြတ်ရာခိုင်နှုန်းကို ကြည့်ပါ။',
        'faq' => [
            [
                'question' => 'Etsy က ရောင်းချမှုတစ်ခုစီအတွက် ဘာကြေးတွေ ကောက်ခံသလဲ။',
                'answer' => 'စာရင်းသွင်းကြေး $0.20၊ ကုန်ပစ္စည်းစျေးနှုန်းနှင့် ပို့ဆောင်ခကို ပေါင်းထားသော ပမာဏအပေါ် 6.5% အရောင်းအဝယ်ကြေး၊ နှင့် ငွေပေးချေမှု လုပ်ဆောင်ကြေး (US တွင် 3% + $0.25) တို့ ဖြစ်သည်။ ကြော်ငြာမှတစ်ဆင့် ရောင်းရလျှင် Offsite Ads ကြေး 12% သို့မဟုတ် 15% ထပ်တိုးသည်။',
            ],
            [
                'question' => 'ကျွန်ုပ်၏ ကုန်ကျစရိတ်အဖြစ် ဘာကို ထည့်ရမလဲ။',
                'answer' => 'ပစ္စည်းအတွက် သင်ကုန်ကျသမျှ ဖြစ်သည့် ကုန်ကြမ်း၊ ထုပ်ပိုးမှုနှင့် သင်ပေးရသော စာပို့ခတို့ကို ထည့်ပါ။ မသက်ဆိုင်လျှင် ပို့ဆောင်ခ သို့မဟုတ် ကုန်ကျစရိတ်ကို 0 အဖြစ် ထားပါ။',
            ],
            [
                'question' => 'အရင်းပြန်ရသော စျေးနှုန်း (break-even) ဆိုတာ ဘာလဲ။',
                'answer' => 'ရောင်းချမှုက Etsy ကြေးအားလုံးနှင့် သင့်ကုန်ကျစရိတ်ကို ကာမိပြီး အမြတ်သုညဖြစ်စေသော အနိမ့်ဆုံး ပစ္စည်းစျေးနှုန်း ဖြစ်သည်။',
            ],
            [
                'question' => 'ကြေးများက အမြဲတိကျလား။',
                'answer' => 'Etsy ထုတ်ပြန်ထားသော စံနှုန်းထားများအတိုင်း တွက်ချက်ထားသည်။ တချို့နိုင်ငံများတွင် ထိန်းညှိရေး လည်ပတ်ကြေး သို့မဟုတ် ငွေလဲလှယ်ကြေး ထပ်ပါနိုင်ပြီး အရောင်းအခွန်ကို မပါဝင်ပါ။ နောက်ဆုံးပမာဏကို သင့် Etsy ငွေပေးချေမှုအကောင့်တွင် စစ်ဆေးပါ။',
            ],
        ],
        'fields' => [
            'price' => 'ပစ္စည်းစျေးနှုန်း',
            'shipping' => 'ကောက်ခံသော ပို့ဆောင်ခ',
            'costs' => 'သင့်ကုန်ကျစရိတ်',
        ],
        'labels' => [
            'order_total' => 'အော်ဒါစုစုပေါင်း',
            'total_fees' => 'ကြေးစုစုပေါင်း',
            'of_order' => 'အော်ဒါ၏ :percent',
            'costs' => 'သင့်ကုန်ကျစရိတ်',
            'profit' => 'အမြတ်',
            'margin' => 'အမြတ်ရာခိုင်နှုန်း',
            'break_even' => 'အရင်းပြန်ရသော စျေးနှုန်း',
            'break_even_hint' => 'အရှုံးမရှိသော အနိမ့်ဆုံးစျေး',
            'listing_fee' => 'စာရင်းသွင်းကြေး',
            'transaction_fee' => 'အရောင်းအဝယ်ကြေး',
            'processing_fee' => 'ငွေပေးချေမှု လုပ်ဆောင်ကြေး',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify ကြေးတွက်စက်',
        'title' => 'Shopify ကြေးတွက်စက် - အော်ဒါတစ်ခုချင်းစီ၏ အရောင်းအဝယ်ကြေးနှင့် အမြတ်',
        'description' => 'Basic၊ Grow နှင့် Advanced အစီအစဉ်များတွင် Shopify Payments ကတ်ကြေးနှင့် ပြင်ပအဖွဲ့အစည်း အရောင်းအဝယ်ကြေးများကို တွက်ချက်ပြီး အော်ဒါတစ်ခုချင်းစီ၏ အမြတ်ကို ကြည့်ပါ။',
        'faq' => [
            [
                'question' => 'Shopify က ရောင်းချမှုတစ်ခုစီမှ ဘယ်လောက်ယူသလဲ။',
                'answer' => 'US တွင် Shopify Payments ဖြင့် အွန်လိုင်းကတ်ငွေပေးချေမှုအတွက် Basic တွင် 2.9% + $0.30၊ Grow တွင် 2.7% + $0.30၊ Advanced တွင် 2.5% + $0.30 ကုန်ကျသည်။',
            ],
            [
                'question' => 'ပြင်ပအဖွဲ့အစည်း အရောင်းအဝယ်ကြေးဆိုတာ ဘာလဲ။',
                'answer' => 'PayPal ကဲ့သို့ အခြားငွေပေးချေမှု ဝန်ဆောင်မှုပေးသူကို သုံးလျှင် ထိုဝန်ဆောင်မှုပေးသူ၏ ကြေးအပြင် Shopify က Basic တွင် 2%၊ Grow တွင် 1%၊ Advanced တွင် 0.6% ကောက်ခံသည်။',
            ],
            [
                'question' => 'လစဉ်အစီအစဉ်စျေးနှုန်း ပါဝင်သလား။',
                'answer' => 'မပါပါ။ တွက်စက်က အော်ဒါတစ်ခုချင်းစီ၏ ကြေးများကို ပြသည်။ အော်ဒါတစ်ခုလျှင် ကုန်ကျစရိတ်ကို သိရန် လစဉ်အစီအစဉ်စျေးနှုန်းကို သင့်အော်ဒါအရေအတွက်ဖြင့် စားပါ။',
            ],
        ],
        'fields' => [
            'price' => 'ပစ္စည်းစျေးနှုန်း',
            'shipping' => 'ကောက်ခံသော ပို့ဆောင်ခ',
            'costs' => 'သင့်ကုန်ကျစရိတ်',
        ],
        'labels' => [
            'order_total' => 'အော်ဒါစုစုပေါင်း',
            'total_fees' => 'ကြေးစုစုပေါင်း',
            'of_order' => 'အော်ဒါ၏ :percent',
            'costs' => 'သင့်ကုန်ကျစရိတ်များ',
            'profit' => 'အမြတ်',
            'margin' => 'အမြတ်ရာခိုင်နှုန်း',
            'break_even' => 'အရင်းပြန်ရသည့် ဈေးနှုန်း',
            'break_even_hint' => 'အရှုံးမရှိသော အနိမ့်ဆုံးဈေးနှုန်း',
            'card_fee' => 'ကတ်ကြေး',
            'third_party_fee' => 'ကိုယ်စားလှယ်ဝန်ဆောင်မှု ကြေး',
            'paypal_fee' => 'PayPal ကြေး',
            'gateway_note' => 'သင့်ငွေပေးချေမှုဝန်ဆောင်မှုပေးသူ၏ ကိုယ်ပိုင်ကြေးများကို ထည့်မတွက်ထားပါ။',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay ကြေး တွက်စက်',
        'title' => 'eBay ကြေး တွက်စက် - Final Value ကြေးနှင့် အမြတ်',
        'description' => 'eBay ၏ final value ကြေး၊ အော်ဒါတစ်ခုချင်းကြေးနှင့် Promoted Listings ကုန်ကျစရိတ်ကို တွက်ပြီး သင့်အမြတ်နှင့် အရင်းပြန်ရသည့် ဈေးနှုန်းကို ကြည့်ပါ။',
        'faq' => [
            [
                'question' => 'eBay final value ကြေးသည် မည်မျှလဲ။',
                'answer' => 'US ရှိ အမျိုးအစားအများစုတွင် ဝယ်သူပေးချေသော စုစုပေါင်း၏ ၁၃.၆% ဖြစ်ပြီး $7,500 အထိ ကောက်ခံသည်။ ထိုထက်ကျော်လျှင် ၂.၃၅% ဖြစ်သည်။ အချို့အမျိုးအစားများတွင် အခြားနှုန်းများ သုံးသောကြောင့် နှုန်းကို ပြောင်းနိုင်သည်။',
            ],
            [
                'question' => 'အော်ဒါတစ်ခုချင်းကြေးဆိုသည်မှာ ဘာလဲ။',
                'answer' => '$10 နှင့်အောက် အော်ဒါများအတွက် $0.30 နှင့် ပိုကြီးသော အော်ဒါများအတွက် $0.40 ဖြစ်သည်။',
            ],
            [
                'question' => 'Promoted Listings ကို ဘယ်လိုတွက်သလဲ။',
                'answer' => 'သင့်ကြော်ငြာနှုန်းကို ထည့်ပါ။ ကြော်ငြာထားသော ရောင်းချမှုကို ကောက်ခံပုံအတိုင်း တွက်စက်က အော်ဒါစုစုပေါင်းပေါ်တွင် ကောက်ခံပါသည်။',
            ],
            [
                'question' => 'အရောင်းခွန် ပါဝင်သလား။',
                'answer' => 'မပါဝင်ပါ။ eBay သည် ကောက်ခံသော အရောင်းခွန်ပေါ်တွင်လည်း final value ကြေး ကောက်ခံသောကြောင့် သင့်အမှန်တကယ်ကြေးသည် အနည်းငယ် ပိုမြင့်နိုင်သည်။',
            ],
        ],
        'fields' => [
            'price' => 'ပစ္စည်းဈေးနှုန်း',
            'shipping' => 'ကောက်ခံသော ပို့ဆောင်ခ',
            'costs' => 'သင့်ကုန်ကျစရိတ်များ',
        ],
        'labels' => [
            'order_total' => 'အော်ဒါစုစုပေါင်း',
            'total_fees' => 'ကြေးများ စုစုပေါင်း',
            'of_order' => 'အော်ဒါ၏ :percent',
            'costs' => 'သင့်ကုန်ကျစရိတ်များ',
            'profit' => 'အမြတ်',
            'margin' => 'အမြတ်ရာခိုင်နှုန်း',
            'break_even' => 'အရင်းပြန်ရသည့် ဈေးနှုန်း',
            'break_even_hint' => 'အရှုံးမရှိသော အနိမ့်ဆုံးဈေးနှုန်း',
            'final_value_fee' => 'Final value ကြေး',
            'per_order_fee' => 'အော်ဒါတစ်ခုချင်းကြေး',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal ကြေး တွက်စက်',
        'title' => 'PayPal ကြေး တွက်စက် - ကြေးများနှင့် မည်မျှတောင်းရမည်',
        'description' => 'PayPal က ငွေပေးချေမှုတစ်ခုမှ မည်မျှယူသည်ကို ကြည့်ပါ၊ သို့မဟုတ် ကြေးနုတ်ပြီးနောက် အတိအကျရရှိရန် မည်မျှတောင်းရမည်ကို ကြည့်ပါ။',
        'faq' => [
            [
                'question' => 'PayPal က ဘယ်လောက်ကောက်သလဲ။',
                'answer' => 'US တွင် PayPal Checkout ငွေပေးချေမှုများသည် 3.49% + $0.49၊ ကတ်ငွေပေးချေမှုများ 2.99% + $0.49 နှင့် ကုန်ပစ္စည်းနှင့်ဝန်ဆောင်မှု ငွေပေးချေမှုများ 2.99% ဖြစ်သည်။ နိုင်ငံတကာ ငွေပေးချေမှုများတွင် 1.5% ထပ်ပေါင်းသည်။',
            ],
            [
                'question' => 'တိကျသော ပမာဏကို ဘယ်လိုလက်ခံရရှိနိုင်မလဲ။',
                'answer' => '"တောင်းခံရမည့်ပမာဏ" ကို ရွေးပြီး သင်လက်ခံလိုသော ပမာဏကို ထည့်ပါ။ ကြေးများနုတ်ပြီးနောက် ထိုပမာဏရရှိစေရန် တောင်းခံရမည့်ပမာဏကို ဂဏန်းတွက်စက်က ရှာပေးပါမည်။',
            ],
            [
                'question' => 'ငွေပေးချေမှုအမျိုးအစား ဘယ်ဟာကို ရွေးသင့်သလဲ။',
                'answer' => 'သင့်ဝက်ဘ်ဆိုက်ရှိ PayPal ခလုတ်မှတစ်ဆင့် ငွေပေးချေလျှင် PayPal Checkout၊ PayPal မှတစ်ဆင့် ကတ်ဖြင့်ပေးချေလျှင် ကတ်ငွေပေးချေမှု၊ PayPal အကောင့်မှ သင့်ထံပို့သော ငွေပေးချေမှုများအတွက် ကုန်စည်နှင့်ဝန်ဆောင်မှု ကို ရွေးပါ။',
            ],
        ],
        'fields' => [
            'amount' => 'ငွေပေးချေမည့်ပမာဏ',
            'target' => 'သင်လက်ခံလိုသော ပမာဏ',
        ],
        'labels' => [
            'payment' => 'ငွေပေးချေမှု',
            'fee' => 'PayPal ကြေး',
            'you_receive' => 'သင်လက်ခံရရှိမည့်ပမာဏ',
            'request' => 'တောင်းခံရမည့်ပမာဏ',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'အမြတ်ကြေးတွက်ချက်စက်',
        'title' => 'အမြတ်ကြေးတွက်ချက်စက် - အမြတ်ပါဝင်မှု၊ မတ်ကပ်နှင့် ရောင်းဈေး',
        'description' => 'ကုန်ကျစရိတ်နှင့် ဈေးနှုန်းမှ အမြတ်၊ အမြတ်ပါဝင်မှုနှင့် မတ်ကပ်ကို တွက်ချက်ပါ၊ ဒါမှမဟုတ် ပစ်မှတ်အမြတ်ပါဝင်မှု သို့မဟုတ် မတ်ကပ်အတွက် ရောင်းဈေးကို ရှာပါ။',
        'faq' => [
            [
                'question' => 'အမြတ်ပါဝင်မှု (margin) နှင့် မတ်ကပ် (markup) ကွာခြားချက်က ဘာလဲ။',
                'answer' => 'Margin ဆိုသည်မှာ ရောင်းဈေးထဲရှိ အမြတ်ရာခိုင်နှုန်းဖြစ်သည်။ Markup ဆိုသည်မှာ ကုန်ကျစရိတ်အပေါ် အမြတ်ရာခိုင်နှုန်းဖြစ်သည်။ $40 ကုန်ကျသော ပစ္စည်းကို $100 ဖြင့်ရောင်းလျှင် margin 60% နှင့် markup 150% ရှိသည်။',
            ],
            [
                'question' => 'ပစ်မှတ် margin အတွက် ဈေးနှုန်းကို ဘယ်လိုရှာမလဲ။',
                'answer' => '"Margin မှ ဈေးနှုန်း" ကိုရွေးပြီး ကုန်ကျစရိတ်နှင့် လိုချင်သော margin ကို ထည့်ပါ။ ဈေးနှုန်းမှာ ကုန်ကျစရိတ် ÷ (1 − margin) ဖြစ်သည်။',
            ],
            [
                'question' => 'Margin က ၁၀၀% မဖြစ်နိုင်တာ ဘာကြောင့်လဲ။',
                'answer' => 'Margin ၁၀၀% ဆိုသည်မှာ ပစ္စည်းအတွက် ကုန်ကျစရိတ်မရှိဟု ဆိုလိုသဖြင့် အမှန်တကယ်ကုန်ကျစရိတ်မှ မည်သည့်ဈေးနှုန်းဖြင့်မျှ ရောက်နိုင်မည်မဟုတ်ပါ။',
            ],
        ],
        'fields' => [
            'cost' => 'ကုန်ကျစရိတ်',
            'price' => 'ရောင်းဈေး',
            'margin' => 'ပစ်မှတ် margin',
            'markup' => 'ပစ်မှတ် markup',
        ],
        'labels' => [
            'margin_too_high' => 'Margin သည် ၁၀၀% အောက်ဖြစ်ရမည်',
            'cost' => 'ကုန်ကျစရိတ်',
            'price' => 'ဈေးနှုန်း',
            'profit' => 'အမြတ်',
            'margin' => 'Margin',
            'markup' => 'Markup',
        ],
    ],
];
