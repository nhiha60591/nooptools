<?php

return [
    'json-formatter' => [
        'name' => 'JSON ፎርማተር',
        'title' => 'JSON ፎርማተር እና ማረጋገጫ በመስመር ላይ',
        'description' => 'JSON ን ቅረጽ፣ አረጋግጥ፣ አሳጥረው እና ደርድር። ስህተቶች ትክክለኛውን መስመር እና አምድ ያሳያሉ።',
        'faq' => [
            [
                'question' => 'የኔ JSON ወደ ሰርቨር ይላካል?',
                'answer' => 'አይላክም። ቅርጸት መስጠትና ማረጋገጥ ሙሉ በሙሉ በአሳሽዎ ውስጥ ይከናወናሉ።',
            ],
            [
                'question' => 'JSON ን ማሳጠርም እችላለሁ?',
                'answer' => 'አዎ። ሁሉንም ክፍተቶች ለማስወገድ ሁነታን ወደ Minify ያዋቅሩ።',
            ],
        ],
        'labels' => [
            'invalid' => 'ልክ ያልሆነ JSON',
            'location' => 'መስመር :line, አምድ :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON መመልከቻ',
        'title' => 'JSON መመልከቻ በመስመር ላይ - JSON ን እንደ ዛፍ ዳስስ',
        'description' => 'JSON ን እንደ ሊሰበሰብ የሚችል ዛፍ ተመልከት። ቁልፎችንና እሴቶችን ፈልግ እና የማንኛውም ኖድ መንገድ (path) ቅዳ።',
        'faq' => [
            [
                'question' => 'የኔ JSON ወደ ሰርቨር ይላካል?',
                'answer' => 'አይላክም። JSON ሙሉ በሙሉ በአሳሽዎ ውስጥ ተተንትኖ እንደ ዛፍ ይሳላል።',
            ],
            [
                'question' => 'የአንድን እሴት መንገድ እንዴት አገኛለሁ?',
                'answer' => 'በዛፉ ውስጥ ማንኛውንም ረድፍ ጠቅ ያድርጉ። እንደ $.users[0].name ያለው መንገዱ ከዛፉ በታች ይታያል፤ ለመቅዳትም ቁልፍ አለው።',
            ],
            [
                'question' => 'ትላልቅ ፋይሎችን መክፈት ይችላል?',
                'answer' => 'አዎ። መጀመሪያ የላይኞቹ ደረጃዎች ብቻ ይሳላሉ፤ ጥልቅ ደረጃዎች ሲከፍቷቸው ይሳላሉ፤ ስለዚህ ትላልቅ ሰነዶች ፈጣን ሆነው ይቆያሉ።',
            ],
        ],
        'labels' => [
            'invalid' => 'ልክ ያልሆነ JSON',
            'location' => 'መስመር :line, አምድ :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML ፎርማተር',
        'title' => 'XML ፎርማተር እና ውበት ሰጪ በመስመር ላይ',
        'description' => 'XML ን በመረጡት ገብ (indentation) አሳምረው ያትሙ እና ያረጋግጡ።',
        'faq' => [
            [
                'question' => 'XML ን ያረጋግጣል?',
                'answer' => 'አዎ። የአሳሽዎ XML ተንታኝ ሰነዱን ይፈትሻል እና የመጀመሪያውን ስህተት ያሳያል።',
            ],
            [
                'question' => 'አስተያየቶችና CDATA ይቀመጣሉ?',
                'answer' => 'አዎ። አስተያየቶች፣ CDATA ክፍሎችና የሂደት መመሪያዎች እንዳሉ ይቀመጣሉ።',
            ],
        ],
        'labels' => [
            'invalid' => 'ልክ ያልሆነ XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL ፎርማተር',
        'title' => 'SQL ፎርማተር እና ውበት ሰጪ በመስመር ላይ',
        'description' => 'ለ MySQL፣ PostgreSQL፣ SQLite፣ SQL Server እና Oracle የSQL ጥያቄዎችን ቅረጽ።',
        'faq' => [
            [
                'question' => 'የትኞቹ የSQL ዘዬዎች ይደገፋሉ?',
                'answer' => 'መደበኛ SQL፣ MySQL፣ PostgreSQL፣ SQLite፣ SQL Server (T-SQL) እና Oracle PL/SQL።',
            ],
            [
                'question' => 'ጥያቄዬን ያስፈጽማል?',
                'answer' => 'አይ። ጥያቄው በአሳሽዎ ውስጥ ቅርጸቱ ብቻ ይቀየራል እና በጭራሽ አይፈጸምም።',
            ],
        ],
        'labels' => [
            'invalid' => 'SQL ን ቅርጸት መስጠት አልተቻለም',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML፣ CSS እና JS ውበት ሰጪ',
        'title' => 'HTML፣ CSS እና JavaScript ውበት ሰጪ በመስመር ላይ',
        'description' => 'የተጨመቀ ወይም የተዘበራረቀ HTML፣ CSS እና JavaScript ኮድን አሳምር።',
        'faq' => [
            [
                'question' => 'ኮድን መዘርጋት (un-minify) ይችላል?',
                'answer' => 'አዎ። የተጨመቀ ኮድ ለጥፈው ሲያስገቡ ወደ ሊነበቡ መስመሮች በራስ-ሰር ይደረደራል።',
            ],
            [
                'question' => 'ይህ የኮዴን አሰራር ይለውጠዋል?',
                'answer' => 'አይለውጠውም። የሚለወጡት ክፍተቶች (whitespace) እና የመስመር ሰባሪዎች ብቻ ናቸው።',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON, YAML, XML እና CSV መቀየሪያ',
        'title' => 'JSON ን ወደ YAML, XML, CSV ወይም TOML በመስመር ላይ ይቀይሩ',
        'description' => 'በJSON, YAML, XML, CSV እና TOML መካከል ውሂብን በየትኛውም አቅጣጫ ይቀይሩ።',
        'faq' => [
            [
                'question' => 'የተደራረቡ ነገሮች (nested objects) ወደ CSV እንዴት ይጻፋሉ?',
                'answer' => 'እያንዳንዱ ረድፍ ነገር (object) መሆን አለበት። የተደራረቡ እሴቶች በሴላቸው ውስጥ እንደ JSON ጽሑፍ ይጻፋሉ።',
            ],
            [
                'question' => 'XML ወደ JSON እንዴት ይተረጎማል?',
                'answer' => 'ባህሪያት (attributes) በ@ የሚጀምሩ ቁልፎች ይሆናሉ፣ የሚደጋገሙ ኤለመንቶች ድርድር (arrays) ይሆናሉ፣ የተቀላቀለ ጽሑፍ ደግሞ #text ውስጥ ይገባል።',
            ],
        ],
        'labels' => [
            'invalid_input' => 'ልክ ያልሆነ ግብዓት',
            'xml_unsupported' => 'XML ግብዓት DOMParser ያለው አሳሽ ያስፈልገዋል።',
            'csv_needs_rows' => 'CSV ውጤት የነገሮች ዝርዝር ያስፈልገዋል፣ ለምሳሌ [{"id": 1}]።',
            'row' => 'ረድፍ :row',
            'toml_needs_table' => 'TOML ውጤት በከፍተኛ ደረጃ የJSON ነገር ያስፈልገዋል፣ ለምሳሌ {"name": "app"}።',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown ወደ HTML',
        'title' => 'Markdown ወደ HTML መቀየሪያ ቀጥታ ቅድመ-እይታ ያለው',
        'description' => 'GitHub-flavored Markdown ን ወደ HTML ቀይረው ውጤቱን ቅድመ-እይታ ያድርጉ።',
        'faq' => [
            [
                'question' => 'የትኛው የMarkdown ዘይቤ ጥቅም ላይ ይውላል?',
                'answer' => 'GitHub-flavored Markdown፣ ሰንጠረዦችን፣ የተግባር ዝርዝሮችን እና የታጠሩ የኮድ ብሎኮችን ጨምሮ።',
            ],
            [
                'question' => 'ቅድመ-እይታው ደህንነቱ የተጠበቀ ነው?',
                'answer' => 'አዎ። ቅድመ-እይታው ስክሪፕቶች መሮጥ በማይችሉበት ሳንድቦክስ ውስጥ ይታያል።',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML ወደ Markdown',
        'title' => 'HTML ወደ Markdown መቀየሪያ በመስመር ላይ',
        'description' => 'HTML ን ወደ ንጹህ CommonMark ወይም GitHub-flavored Markdown በአሳሽዎ ውስጥ ይቀይሩ።',
        'faq' => [
            [
                'question' => 'በCommonMark እና GFM መካከል ያለው ልዩነት ምንድን ነው?',
                'answer' => 'CommonMark ጥብቅ የMarkdown መስፈርት ነው። GitHub Flavored Markdown በእሱ ላይ ሰንጠረዦችን፣ strikethrough እና የተግባር ዝርዝሮችን ይጨምራል። በCommonMark ሁነታ ሰንጠረዦችና strikethrough እንደ HTML ይቀመጣሉ፣ CommonMark ይህንን ይፈቅዳል።',
            ],
            [
                'question' => 'ስክሪፕቶችና ስታይሎች ይቀየራሉ?',
                'answer' => 'አይቀየሩም። ስክሪፕት፣ ስታይል እና ፎርም ኤለመንቶች ይወገዳሉ፣ ምክንያቱም Markdown ለእነሱ ተመሳሳይ የለውም።',
            ],
            [
                'question' => 'Markdown ወደ HTML መመለስ እችላለሁን?',
                'answer' => 'አዎ። ቀጥታ ቅድመ-እይታም የሚያሳየውን Markdown ወደ HTML መቀየሪያ ይጠቀሙ።',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix Timestamp መቀየሪያ',
        'title' => 'Unix Timestamp ወደ ቀን መቀየሪያ',
        'description' => 'Unix timestamps ወደ ቀኖች እና ቀኖችን ወደ timestamps በUTC እና በእርስዎ የሰዓት ዞን ይቀይሩ።',
        'faq' => [
            [
                'question' => 'ሰከንድ ወይስ ሚሊሰከንድ?',
                'answer' => 'ሁለቱም። 12 ወይም ከዚያ በላይ አሃዝ ያላቸው ቁጥሮች እንደ ሚሊሰከንድ ይነበባሉ።',
            ],
            [
                'question' => 'ምን አይነት የቀን ቅርጸቶች ማስገባት እችላለሁ?',
                'answer' => 'እንደ 2026-01-31T09:00:00Z ያለው ISO 8601፣ እና አብዛኞቹ የተለመዱ የቀን ቅርጸቶች።',
            ],
        ],
        'labels' => [
            'invalid' => 'Unix timestamp ወይም ቀን ያስገቡ።',
            'unix_seconds' => 'Unix ሰከንዶች',
            'unix_milliseconds' => 'ዩኒክስ ሚሊሰከንዶች',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'አካባቢያዊ (:zone)',
            'relative' => 'አንጻራዊ',
        ],
    ],

    'color-converter' => [
        'name' => 'የቀለም መለወጫ',
        'title' => 'የቀለም መለወጫ፡ HEX, RGB, HSL እና OKLCH',
        'description' => 'በHEX፣ RGB፣ HSL እና OKLCH መካከል ቀለሞችን ይቀይሩ፣ ግልጽነትንም ጨምሮ።',
        'faq' => [
            [
                'question' => 'ምን አይነት የግቤት ቅርጸቶች ይሰራሉ?',
                'answer' => 'HEX (#rgb, #rrggbb, ከአልፋ ጋር)፣ rgb(), hsl() እና oklch() በዘመናዊ ወይም በነጠላ ሰረዝ አጻጻፍ።',
            ],
            [
                'question' => 'OKLCH ምንድን ነው?',
                'answer' => 'ቀለሞች እኩል ለውጥ ሲደረግባቸው ለዓይን እኩል የሚለያዩበት የቀለም ስፔስ ነው። ዘመናዊ አሳሾች ሁሉ ይደግፉታል።',
            ],
        ],
        'labels' => [
            'invalid' => 'ቀለሙ አልታወቀም። HEX፣ rgb(), hsl() ወይም oklch() ይጠቀሙ።',
        ],
    ],

    'case-converter' => [
        'name' => 'የፊደል ቅያሪ መለወጫ',
        'title' => 'የፊደል ቅያሪ መለወጫ፡ camelCase, snake_case, kebab-case',
        'description' => 'ጽሑፍን ወደ camelCase፣ PascalCase፣ snake_case፣ kebab-case፣ Title Case እና ሌሎችም ይቀይሩ።',
        'faq' => [
            [
                'question' => 'በአንድ ጊዜ ብዙ መስመሮችን መቀየር እችላለሁ?',
                'answer' => 'አዎ። እያንዳንዱ መስመር ለብቻው ይቀየራል።',
            ],
            [
                'question' => 'ምህጻረ ቃላት ይስተናገዳሉ?',
                'answer' => 'አዎ። "getUserByID" እና "HTTPResponse" ወደ ትክክለኛ ቃላት ይከፈላሉ።',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 ኢንኮድ እና ዲኮድ',
        'title' => 'Base64 ኢንኮደር እና ዲኮደር በመስመር ላይ',
        'description' => 'ጽሑፍን ወደ Base64 ማስቀየር ወይም Base64ን ወደ ጽሑፍ መመለስ ይችላሉ፤ ሙሉ UTF-8 ድጋፍ አለው።',
        'faq' => [
            [
                'question' => 'URL-safe Base64 ምንድን ነው?',
                'answer' => 'በ+ እና / ፋንታ - እና _ ይጠቀማል እንዲሁም የ= መሙያውን ያስወግዳል፤ ስለዚህ በURL ውስጥ ይመቻል።',
            ],
            [
                'question' => 'ኢሞጂ እና ዘዬ ፊደላትን ይደግፋል?',
                'answer' => 'አዎ። ጽሑፉ መጀመሪያ ወደ UTF-8 ይቀየራል።',
            ],
        ],
        'labels' => [
            'invalid' => 'ልክ ያልሆነ Base64 ነው፣ ወይም ውጤቱ UTF-8 ጽሑፍ አይደለም።',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL ኢንኮድ እና ዲኮድ',
        'title' => 'URL ኢንኮደር እና ዲኮደር በመስመር ላይ',
        'description' => 'URLዎችንና የጥያቄ ሕብረቁምፊ እሴቶችን በመቶኛ ኢንኮድ ያድርጉ ወይም ዲኮድ ያድርጉ።',
        'faq' => [
            [
                'question' => 'የURL ክፍል ነው ወይስ ሙሉ URL?',
                'answer' => 'የURL ክፍል / ? & = የመሳሰሉ ምልክቶችንም ኢንኮድ ያደርጋል። ሙሉ URL ግን URLው እንዲሰራ እነዚህን ያስቀራል።',
            ],
            [
                'question' => '+ እንደ ክፍተት ይዲኮድ?',
                'answer' => 'አዎ፣ የURL ክፍል ሲዲኮድ፣ ልክ በHTML ቅጽ መረጃ ላይ እንደሚሆነው።',
            ],
        ],
        'labels' => [
            'invalid' => 'በመስመር :line ላይ ልክ ያልሆነ የመቶኛ ኢንኮዲንግ።',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT ዲኮደር',
        'title' => 'JWT ዲኮደር፡ የJSON Web Token ይዘቶችን ያንብቡ',
        'description' => 'JSON Web Tokenን ራስጌውን፣ ፔይሎዱን እና የማለቂያ ጊዜውን ለማንበብ ዲኮድ ያድርጉ።',
        'faq' => [
            [
                'question' => 'ቶከኑን እዚህ መለጠፍ ደህንነቱ የተጠበቀ ነው?',
                'answer' => 'ቶከኑ የሚፈታው በአሳሽዎ ውስጥ ብቻ ነው። ቢሆንም፣ የቀጥታ የምርት ቶከኖችን ከማጋራት ይቆጠቡ።',
            ],
            [
                'question' => 'ፊርማውን ያረጋግጣል?',
                'answer' => 'አይ። ማረጋገጥ ሚስጥራዊ ቁልፉ ወይም የህዝብ ቁልፉ ያስፈልገዋል፣ እነዚህም ከአገልጋይዎ ፈጽሞ መውጣት የለባቸውም።',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT በነጥቦች የተለዩ ሦስት ክፍሎች አሉት።',
            'invalid_part' => 'የ:part ን መፍታት አልተቻለም።',
            'header' => 'ርዕስ (Header)',
            'payload' => 'ክፍያ (Payload)',
            'claims' => 'የጊዜ ይዘቶች',
            'issued_at' => 'የተሰጠበት ጊዜ',
            'not_before' => 'ከዚህ ጊዜ በፊት የማይሰራ',
            'expires_at' => 'የሚያልቅበት ጊዜ',
            'expired' => 'ጊዜው አልፎበታል',
            'not_expired' => 'አሁንም የሚሰራ',
            'signature_note' => 'ፊርማው አልተረጋገጠም፦ ማረጋገጥ ሚስጥራዊ ቁልፉ ወይም የህዝብ ቁልፉ ያስፈልገዋል።',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID እና ULID ጀነሬተር',
        'title' => 'UUID v4፣ UUID v7 እና ULID ጀነሬተር',
        'description' => 'በጅምላ በዘፈቀደ የUUID v4፣ በጊዜ የተደረደረ UUID v7 እና ULID እሴቶችን ይፍጠሩ።',
        'faq' => [
            [
                'question' => 'የትኛውን ስሪት መጠቀም አለብኝ?',
                'answer' => 'UUID v7 እና ULID የሚደረደሩት በተፈጠሩበት ጊዜ ነው፣ ይህም ለዳታቤዝ ቁልፎች ተስማሚ ነው። UUID v4 ሙሉ በሙሉ በዘፈቀደ ነው።',
            ],
            [
                'question' => 'በቂ በዘፈቀደ ናቸው?',
                'answer' => 'አዎ። የአሳሽዎን በክሪፕቶግራፊ ደህንነቱ የተጠበቀ የዘፈቀደ ቁጥር ጀነሬተር ይጠቀማሉ።',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'ሃሽ ጀነሬተር',
        'title' => 'MD5፣ SHA-1፣ SHA-256 እና SHA-512 ሃሽ ጀነሬተር',
        'description' => 'ማንኛውንም ጽሑፍ የMD5፣ SHA-1፣ SHA-256፣ SHA-384 እና SHA-512 ሃሽ ይፍጠሩ።',
        'faq' => [
            [
                'question' => 'ይህን ተጠቅሜ የይለፍ ቃል ማመስጠር እችላለሁ?',
                'answer' => 'የይለፍ ቃላትን እንደ ቀላል ሃሽ አታስቀምጡ። በምትኩ በአገልጋይዎ ላይ bcrypt ወይም Argon2 ይጠቀሙ።',
            ],
            [
                'question' => 'MD5 አሁንም ደህና ነው?',
                'answer' => 'ለቼክሰም ብቻ። MD5 እና SHA-1 ለደህንነት አገልግሎት ተሰብረዋል።',
            ],
        ],
        'labels' => [
            'needs_https' => 'SHA ሃሽ ደህንነቱ የተጠበቀ (HTTPS) ግንኙነት ያስፈልገዋል። ይህን ገጽ በHTTPS ይክፈቱ።',
        ],
    ],

    'word-counter' => [
        'name' => 'ቃል እና ቁምፊ ቆጣሪ',
        'title' => 'የቃላት ቆጣሪ እና የቁምፊ ቆጣሪ በመስመር ላይ',
        'description' => 'በማንኛውም ቋንቋ ቃላትን፣ ቁምፊዎችን፣ ዓረፍተ ነገሮችን፣ አንቀጾችን እና የንባብ ጊዜን ይቁጠሩ።',
        'faq' => [
            [
                'question' => 'ጃፓንኛ ወይም ቻይንኛ ቃላትን ይቆጥራል?',
                'answer' => 'አዎ። ቃላት የሚለዩት በአሳሽዎ ቋንቋ-ዐዋቂ የጽሑፍ ከፋይ ነው።',
            ],
            [
                'question' => 'የንባብ ጊዜ እንዴት ይሰላል?',
                'answer' => 'በደቂቃ 200 ቃላት፣ ወደ ላይ ተጠጋግቶ።',
            ],
        ],
        'labels' => [
            'words' => 'ቃላት',
            'characters' => 'ቁምፊዎች',
            'characters_no_spaces' => 'ክፍተቶች ሳይጨምር ቁምፊዎች',
            'sentences' => 'ዓረፍተ ነገሮች',
            'paragraphs' => ' paragraphs',
            'lines' => 'Lines',
            'reading_time' => 'Reading time',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML Viewer',
        'title' => 'XML Viewer Online - Explore XML as a Tree',
        'description' => 'View XML as a collapsible tree with attributes, search and node paths. Also formats and validates.',
        'faq' => [
            [
                'question' => 'Is my XML sent to a server?',
                'answer' => 'No. The XML is parsed and drawn as a tree in your browser.',
            ],
            [
                'question' => 'How are attributes shown?',
                'answer' => 'Attributes appear as keys that start with @, such as @id. Text mixed with child elements appears as #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'Invalid XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML Viewer',
        'title' => 'HTML Viewer Online - Preview & Beautify HTML',
        'description' => 'Paste HTML to see it rendered and get it neatly indented. Scripts are blocked, so the preview is safe.',
        'faq' => [
            [
                'question' => 'Does JavaScript in my HTML run?',
                'answer' => 'No. The preview is a sandboxed frame with scripts turned off, so pasted code cannot run or reach this page.',
            ],
            [
                'question' => 'Is my HTML uploaded?',
                'answer' => 'No. Formatting and the preview both happen in your browser.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS Validator',
        'title' => 'CSS Validator Online - Check CSS for Errors',
        'description' => 'Find unknown properties, invalid values, bad selectors and unclosed braces, with line numbers.',
        'faq' => [
            [
                'question' => 'How does the validator decide what is valid?',
                'answer' => 'It asks your browser\'s CSS engine. A property or value your browser does not support is reported, so results follow modern browsers.',
            ],
            [
                'question' => 'Why is a vendor-prefixed property flagged?',
                'answer' => 'Prefixes such as -moz- only work in one browser. If your current browser does not know it, it is listed so you can check it is still needed.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Your browser cannot check CSS.',
            'missing_colon' => 'Expected "property: value" but found ":text"',
            'empty_value' => '":property" has no value',
            'unknown_property' => 'Unknown property ":property"',
            'unknown_vendor_property' => 'Vendor-prefixed property ":property" is not supported by this browser',
            'invalid_value' => 'Invalid value for ":property": :value',
            'unknown_at_rule' => 'Unknown at-rule :name',
            'missing_selector' => 'A rule is missing its selector',
            'invalid_selector' => 'Invalid selector ":selector"',
            'unexpected_brace' => 'Unexpected "}" with no open block',
            'unexpected_text' => 'Unexpected text ":text"',
            'unclosed_block' => 'Block opened here is never closed',
            'valid' => 'No errors found.',
            'summary' => ':rules rules and :declarations declarations checked.',
            'found' => 'ተገኝተዋል :count ችግሮች',
            'line' => 'መስመር :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'ኤክሴል ወደ HTML ሰንጠረዥ',
        'title' => 'ኤክሴል ወደ HTML ሰንጠረዥ መቀየሪያ በመስመር ላይ',
        'description' => 'ከኤክሴል ወይም ከጎግል ሺትስ፣ ወይም ከCSV ሴሎችን ይለጥፉ፤ ቀጥታ ቅድመ-እይታ ያለው ንጹህ የHTML ሰንጠረዥ ያገኛሉ።',
        'faq' => [
            [
                'question' => 'የ.xlsx ፋይል መጫን እችላለሁ?',
                'answer' => 'በቀጥታ አይደለም። በኤክሴል ውስጥ ሴሎቹን ይምረጡ፣ ይቅዱና እዚህ ይለጥፉ። የCSV ፋይልንም መክፈት ይችላሉ።',
            ],
            [
                'question' => 'HTML ተሸፋፍኗል?',
                'answer' => 'አዎ። በሴሎችዎ ውስጥ እንደ < እና & ያሉ ቁምፊዎች ይሸፋፈናሉ፤ ስለዚህ ሰንጠረዡ እርስዎ የለጠፉትን በትክክል ያሳያል።',
            ],
        ],
        'labels' => [
            'empty' => 'ምንም ረድፍ አልተገኘም',
        ],
    ],

    'number-base-converter' => [
        'name' => 'የቁጥር መሠረት መቀየሪያ',
        'title' => 'ሄክስ ወደ ዴሲማል፣ ዴሲማል ወደ ሄክስ እና ቢነሪ መቀየሪያ',
        'description' => 'ቁጥሮችን በዴሲማል፣ በሄክሳዴሲማል፣ በቢነሪ እና በኦክታል መካከል ይቀይሩ። በጣም ትላልቅ እና አሉታዊ ቁጥሮችንም ያስተናግዳል።',
        'faq' => [
            [
                'question' => 'የገባሁትን መሠረት እንዴት ያውቀዋል?',
                'answer' => 'ቅድመ-ቅጥያ ይጠቀሙ፦ ሄክስ 0x፣ ቢነሪ 0b፣ ኦክታል 0o። ቅድመ-ቅጥያ ከሌለ ቁጥሮች ብቻ ከሆኑ ዴሲማል ማለት ነው፤ ፊደላት A-F ከሆኑ ደግሞ ሄክስ ማለት ነው። በFrom ውስጥም መሠረቱን መምረጥ ይችላሉ።',
            ],
            [
                'question' => 'የመጠን ገደብ አለ?',
                'answer' => 'በተግባር ምንም ገደብ የለም። ቁጥሮቹ እንደ ትላልቅ ኢንቲጀሮች ይያዛሉ፤ ስለዚህ እያንዳንዱ አሃዝ ይቀመጣል።',
            ],
        ],
        'labels' => [
            'invalid' => 'ትክክለኛ ቁጥር አይደለም፦ :value',
            'decimal' => 'ዴሲማል',
            'hex' => 'ሄክሳዴሲማል',
            'binary' => 'ቢነሪ',
            'octal' => 'ኦክታል',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM ወደ PX መቀየሪያ',
        'title' => 'REM ወደ PX እና PX ወደ REM መቀየሪያ',
        'description' => 'rem ወደ px እና px ወደ rem በማንኛውም መሠረታዊ የፊደል መጠን ይቀይሩ። ለነጠላ እሴቶችም ሆነ ለሙሉ የCSS ብሎኮች ይሰራል።',
        'faq' => [
            [
                'question' => 'ምን የመሠረት ፊደል መጠን ልጠቀም?',
                'answer' => 'አሳሾች በነባሪ 16px ይጠቀማሉ፤ ስለዚህ 1rem = 16px ነው። ጣቢያዎ በhtml ኤለመንት ላይ ሌላ የፊደል መጠን ካዘጋጀ ይቀይሩት።',
            ],
            [
                'question' => 'CSS መለጠፍ እችላለሁ?',
                'answer' => 'አዎ። በጽሑፉ ውስጥ ያለ እያንዳንዱ rem እሴት (ወይም በሌላ አቅጣጫ ሲቀይሩ px እሴት) ይቀየራል፤ የቀረው ይቀመጣል።',
            ],
        ],
        'labels' => [
            'invalid_base' => 'የመሠረት ፊደል መጠን ከ 0 በላይ መሆን አለበት',
        ],
    ],

    'color-shades' => [
        'name' => 'የቀለም ጥላዎች ማመንጫ',
        'title' => 'የቀለም ጥላዎች፣ ቀላል ጥላዎች እና ቶኖች ከHEX ማመንጫ',
        'description' => 'ከማንኛውም HEX፣ RGB ወይም HSL ቀለም በ10% ደረጃዎች ቀላል ጥላዎችን፣ ጥላዎችን እና ቶኖችን ይስሩ። ናሙናውን ጠቅ በማድረግ ይቅዱት።',
        'faq' => [
            [
                'question' => 'በቀላል ጥላ፣ በጥላ እና በቶን መካከል ያለው ልዩነት ምንድን ነው?',
                'answer' => 'ቲንት ነጭ ይጨምራል፣ ጥላ ጥቁር ይጨምራል፣ ቶን ደግሞ ግራጫ ይጨምራል። እያንዳንዱ ረድፍ ከቀለምዎ ወደ ንጹህ ድብልቁ በ10% ደረጃዎች ይሄዳል።',
            ],
            [
                'question' => 'ምን ዓይነት የቀለም ቅርጸቶችን ማስገባት እችላለሁ?',
                'answer' => 'HEX (#3b82f6)፣ rgb()፣ hsl() እና oklch()።',
            ],
        ],
        'labels' => [
            'invalid' => 'ትክክለኛ ቀለም አይደለም። #3b82f6፣ rgb(59 130 246) ወይም hsl(217 91% 60%) ለመሞከር ይሞክሩ።',
            'tints' => 'ቲንቶች',
            'shades' => 'ጥላዎች',
            'tones' => 'ቀለሞች',
        ],
    ],

    'image-to-base64' => [
        'name' => 'ምስልን ወደ Base64',
        'title' => 'ምስልን ወደ Base64 መቀየሪያ በመስመር ላይ',
        'description' => 'ምስልን ወደ Base64 ዳታ URL፣ CSS ዳራ፣ HTML img መለያ ወይም Markdown ይቀይሩ። ያለ ኢንተርኔት ይሰራል።',
        'faq' => [
            [
                'question' => 'ምስሌ ይጫናል?',
                'answer' => 'አይጫንም። ፋይሉ በአሳሽዎ ብቻ ይነበባል እና ከመሳሪያዎ ፈጽሞ አይወጣም።',
            ],
            [
                'question' => 'ምስልን በ Base64 መልክ መክተት ያለብኝ መቼ ነው?',
                'answer' => 'ለትናንሽ አዶዎችና ምስሎች ጥቅም ላይ ይውላል፣ ጥያቄን ለመቀነስ ይረዳል። Base64 ከፋይሉ መጠን ሦስት ዩኒት ያህል ይበልጣል፣ ስለዚህ ለትላልቅ ምስሎች መደበኛ ፋይሎችን ይጠቀሙ።',
            ],
        ],
        'labels' => [
            'invalid' => 'ይህ ፋይል እንደ ምስል ሊነበብ አልቻለም',
        ],
    ],

    'background-remover' => [
        'name' => 'የምስል ጀርባ ማስወገጃ',
        'title' => 'የምስል ጀርባን በመስመር ላይ በነጻ ያስወግዱ',
        'description' => 'የፎቶን ጀርባ በሰከንዶች ውስጥ ያስወግዱ። ግልጽ ጀርባ ያለው PNG ያግኙ ወይም ርዕሰ ጉዳዩን በአንድ ወጥ ቀለም ላይ ያስቀምጡ።',
        'faq' => [
            [
                'question' => 'ምስሌ ይሰቀላል?',
                'answer' => 'ለAI ዘዴ ብቻ። እንደ አብዛኞቹ ሎጎዎች እና አዶዎች ያሉ ግልጽ፣ አንድ ቀለም ያለው ጀርባ ያላቸው ምስሎች በአሳሽዎ ውስጥ ይከናወናሉ እና ከመሣሪያዎ አይወጡም። ፎቶዎች ለAI ሞዴሉ በHTTPS ወደ አገልጋያችን ይላካሉ እና በአንድ ሰዓት ውስጥ ይሰረዛሉ። ለሌላ ሰው አይጋሩም ወይም ለሌላ ዓላማ አያገለግሉም።',
            ],
            [
                'question' => 'ራስ-ሰር፣ AI እና አንድ ወጥ ጀርባ ምን ያደርጋሉ?',
                'answer' => 'አንድ ወጥ ጀርባ አንድ እኩል የጀርባ ቀለምን በለስላሳ ጠርዞች ያስወግዳል፣ ይህም ለሎጎዎች፣ አዶዎች እና ግራፊክስ በጣም ጥርት ያለ ውጤት ይሰጣል። AI በፎቶ ውስጥ ያለውን ርዕሰ ጉዳይ ያገኛል። ራስ-ሰር የምስልዎ ጠርዞች አንድ ቀለም ሲሆኑ አንድ ወጥ ጀርባን፣ አለበለዚያ AIን ይጠቀማል። የተወሰነ ጀርባ ከቀረ የቀለም መቻቻልን ይጨምሩ፣ የርዕሰ ጉዳዩ ክፍሎች ከጠፉ ይቀንሱ።',
            ],
            [
                'question' => 'የትኞቹ ምስሎች በተሻለ ይሰራሉ?',
                'answer' => 'አንድ ግልጽ ርዕሰ ጉዳይ ያላቸው ፎቶዎች፣ ለምሳሌ ሰው፣ ምርት ወይም የቤት እንስሳ፣ ከርዕሰ ጉዳዩ በግልጽ ከሚለይ ጀርባ ጋር። ስስ ፀጉር እና ብርሃን የሚያሳልፉ ነገሮች ትንሽ ማስተካከያ ሊያስፈልጋቸው ይችላል።',
            ],
            [
                'question' => 'የትኞቹ ቅርጸቶች እና መጠኖች ይደገፋሉ?',
                'answer' => 'እስከ 20 ሜባ እና 6000 × 6000 ፒክሰል የሆኑ PNG፣ JPG እና WebP ምስሎች። ውጤቱ ሁልጊዜ PNG ሲሆን መጠኑ ከምስልዎ ጋር ተመሳሳይ ነው።',
            ],
        ],
        'labels' => [
            'unsupported' => 'እስከ 20 ሜባ እና 6000 × 6000 ፒክሰል የሆነ PNG፣ JPG ወይም WebP ምስል ይጠቀሙ',
            'rate_limited' => 'በአጭር ጊዜ ውስጥ በጣም ብዙ ምስሎች ተልከዋል። እባክዎ ለአንድ ደቂቃ ይጠብቁና እንደገና ይሞክሩ',
            'timeout' => 'ይህ በጣም እየወሰደ ነው። እባክዎ እንደገና ይሞክሩ ወይም ትንሽ ምስል ይጠቀሙ',
            'failed' => 'የዚህን ምስል ጀርባ ማስወገድ አልተቻለም። እባክዎ ሌላ ምስል ይሞክሩ',
            'network' => 'አገልጋዩን ማግኘት አልተቻለም። ግንኙነትዎን ያረጋግጡና እንደገና ይሞክሩ',
            'method_solid' => 'አንድ ወጥ ጀርባ · በአሳሽዎ ውስጥ',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'የምስል መጭመቂያ',
        'title' => 'ምስሎችን በመስመር ላይ ጭመቅ - የJPG፣ PNG እና WebP ፋይል መጠን ቀንስ',
        'description' => 'የJPG፣ PNG እና WebP ምስሎችን በአሳሽዎ ውስጥ ያሳንሱ። ጥራት ይምረጡ እና ምን ያህል ቦታ እንደሚቆጥቡ ይመልከቱ። ምንም አይጫንም።',
        'faq' => [
            [
                'question' => 'ምስሌ ይጫናል?',
                'answer' => 'አይጫንም። ምስሉ በአሳሽዎ ውስጥ ይጨመቃል እና መሣሪያዎን ፈጽሞ አይለቅም።',
            ],
            [
                'question' => 'ስማርት ምን ያደርጋል?',
                'answer' => 'የJPG ፎቶዎችን እንደ JPG ያቆያል፣ ሌሎችን ሁሉ ማለትም እንደ PNG ስክሪንሾቶች እና ግራፊክስ በWebP ያስቀምጣል። WebP ከPNG በጣም ያነሰ ነው፣ ግልጽነትንም ይጠብቃል።',
            ],
            [
                'question' => 'የትኛውን ጥራት ልጠቀም?',
                'answer' => 'ለድር ፎቶዎች 70–80% ጥሩ ሚዛን ነው፤ ፋይሉ በጣም ያንሳል እና ልዩነቱ ለማየት ይከብዳል። ለትናንሽ ምስሎች ዝቅ ያድርጉ፣ ሰዎች ለሚያጎሉት ምስሎች ከፍ ያድርጉ።',
            ],
            [
                'question' => 'ምስሌ ለምን አልቀነሰም?',
                'answer' => 'ቀድሞውኑ በደንብ ተጨምቋል። እንደገና መጭመቅ ቦታ የማይቆጥብ ከሆነ ዋናው ምስል ይመለስልዎታል።',
            ],
        ],
        'labels' => [
            'unsupported' => 'አሳሽዎ ይህን ምስል መክፈት አይችልም። የPNG፣ JPG፣ GIF ወይም WebP ፋይል ይሞክሩ',
            'size_change' => 'ነበር :from (:percent)',
            'already_small' => 'ቀድሞውኑ በደንብ ተጨምቋል፣ ዋናው ተይዟል',
        ],
    ],

    'image-resizer' => [
        'name' => 'የምስል መጠን መቀየሪያ',
        'title' => 'ምስሎችን በመስመር ላይ መጠን ቀይር - ስፋትና ቁመትን በፒክሰል ለውጥ',
        'description' => 'የJPG፣ PNG ወይም WebP ምስልን ወደ ትክክለኛ ስፋትና ቁመት በፒክሰል ይቀይሩ፣ ከፈለጉ መጠነ-ልኬቱን ጠብቀው። በአሳሽዎ ውስጥ ይሰራል።',
        'faq' => [
            [
                'question' => 'መጠነ-ልኬቱን እንዴት ልጠብቅ?',
                'answer' => 'ስፋቱን ብቻ ወይም ቁመቱን ብቻ ያስገቡ እና ሌላውን 0 ይተዉት። በራሱ ይሰላል። ሁለቱም ሲሞሉ እና መጠነ-ልኬትን ጠብቅ ሲመረጥ ምስሉ በዚያ መጠን ውስጥ ይገባል።',
            ],
            [
                'question' => 'ምስልን ማስፋት እችላለሁ?',
                'answer' => 'አዎ፣ በእያንዳንዱ ጎን እስከ 10,000 ፒክሰል። ማስፋት ዝርዝር ሊጨምር አይችልም፣ ስለዚህ ትንሽ ምስል ይደበዝዛል።',
            ],
            [
                'question' => 'የትኛውን ቅርጸት አገኛለሁ?',
                'answer' => 'ከምስልዎ ጋር ተመሳሳይ፦ JPG JPG ሆኖ፣ PNG PNG ሆኖ፣ WebP WebP ሆኖ ይቀራል። ሌሎች ቅርጸቶች እንደ GIF በPNG ይቀመጣሉ።',
            ],
            [
                'question' => 'ምስሌ ይጫናል?',
                'answer' => 'አይጫንም። በአሳሽዎ ውስጥ መጠኑ ይቀየራል እና መሣሪያዎን ፈጽሞ አይለቅም።',
            ],
        ],
        'labels' => [
            'unsupported' => 'አሳሽዎ ይህን ምስል መክፈት አይችልም። የPNG፣ JPG፣ GIF ወይም WebP ፋይል ይሞክሩ',
            'size_required' => 'ስፋት፣ ቁመት ወይም ሁለቱንም ያስገቡ',
            'too_large' => 'ውጤቱ በእያንዳንዱ ጎን ቢበዛ :max ፒክሰል ሊሆን ይችላል',
            'original_size' => 'ነበር :size',
        ],
    ],

    'image-converter' => [
        'name' => 'የምስል መቀየሪያ',
        'title' => 'የምስል መቀየሪያ - PNG፣ JPG እና WebP በመስመር ላይ ቀይር',
        'description' => 'ምስሎችን በPNG፣ JPG እና WebP መካከል በአሳሽዎ ውስጥ ይቀይሩ፦ WebP ወደ PNG፣ PNG ወደ JPG፣ JPG ወደ WebP እና ሌሎችም። ምንም አይጫንም።',
        'faq' => [
            [
                'question' => 'የትኞቹን ቅርጸቶች መቀየር እችላለሁ?',
                'answer' => 'አሳሽዎ ሊከፍተው የሚችል ማንኛውም ምስል፣ PNG፣ JPG፣ GIF፣ WebP፣ SVG፣ BMP እና AVIF ጨምሮ፣ ወደ PNG፣ JPG ወይም WebP።',
            ],
            [
                'question' => 'ግልጽነት ምን ይሆናል?',
                'answer' => 'PNG እና WebP ይጠብቁታል። JPG ግልጽነትን ማስቀመጥ አይችልም፣ ስለዚህ ግልጽ ቦታዎች በመረጡት የጀርባ ቀለም ይሞላሉ።',
            ],
            [
                'question' => 'ጥራት ምን ይቀይራል?',
                'answer' => 'JPG እና WebP ምን ያህል በኃይል እንደሚጨመቁ። ዝቅተኛ ጥራት ያነሰ ፋይል ይሰጣል። PNG ያለ ጥራት መቀነስ ስለሆነ ጥራት አይመለከተውም።',
            ],
            [
                'question' => 'የተንቀሳቃሽ GIF ይደገፋል?',
                'answer' => 'የመጀመሪያው ፍሬም ብቻ ይቀየራል።',
            ],
        ],
        'labels' => [
            'unsupported' => 'አሳሽዎ ይህን ምስል መክፈት አይችልም። PNG፣ JPG፣ GIF ወይም WebP ፋይል ይሞክሩ',
            'format_unsupported' => 'አሳሽዎ ይህን ቅርጸት ማስቀመጥ አይችልም፣ እንደ PNG ተቀምጧል',
        ],
    ],

    'image-rotator' => [
        'name' => 'ምስል አሽከርክር እና ገልብጥ',
        'title' => 'ምስልን በመስመር ላይ አሽከርክር - ምስሎችን 90° አሽከርክር እና ገልብጥ',
        'description' => 'ምስልን 90°፣ 180° ወይም 270° አሽከርክሩ፤ እንዲሁም እንደ መስታወት በአግድም ወይም በቁም ገልብጡት። በአሳሽዎ ውስጥ ይሰራል፣ ምንም አይሰቀልም።',
        'faq' => [
            [
                'question' => 'ፎቶዬ ለምን ጎን ለጎን ሆነ?',
                'answer' => 'ስልኮች የተያዙበትን አቅጣጫ ከምስሉ ለይተው ያስቀምጣሉ፤ አንዳንድ መተግበሪያዎች ደግሞ ይህን ችላ ይላሉ። ፎቶውን እዚህ አሽከርክረው በማውረድ በቋሚነት ያስተካክሉት።',
            ],
            [
                'question' => 'ምስልን እንደ መስታወት እንዴት እገለብጣለሁ?',
                'answer' => 'በመስታወት ውስጥ እንደሚታየው ግራና ቀኝን ለመለዋወጥ «በአግድም ገልብጥ»ን ያብሩ። «በቁም ገልብጥ» ደግሞ ምስሉን ወደ ላይ ወደታች ይገለብጠዋል።',
            ],
            [
                'question' => 'ማሽከርከር ጥራትን ይቀንሳል?',
                'answer' => 'PNG ምስሎች ሁሉንም ፒክሰሎች እንደነበሩ ይይዛሉ። JPG እና WebP በከፍተኛ ጥራት እንደገና ይቀመጣሉ፤ ስለዚህ ልዩነቱን ማየት በጣም ከባድ ነው።',
            ],
        ],
        'labels' => [
            'unsupported' => 'አሳሽዎ ይህን ምስል መክፈት አይችልም። PNG፣ JPG፣ GIF ወይም WebP ፋይል ይሞክሩ',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 ወደ ምስል',
        'title' => 'Base64 ወደ ምስል ዲኮደር በመስመር ላይ',
        'description' => 'Base64 ወይም ዳታ URL ይለጥፉ፣ ምስሉን ለማየት፣ መጠኑን ለማወቅ እና እንደ ፋይል ለማውረድ።',
        'faq' => [
            [
                'question' => 'data:image/... ቅድመ-ቅጥያ ያስፈልገኛል?',
                'answer' => 'አያስፈልግም። ተራ Base64 ደግሞ ይሰራል። የምስሉ አይነት ከፋይሉ የመጀመሪያ ባይቶች ይታወቃል።',
            ],
            [
                'question' => 'የትኞቹ ቅርጸቶች ይደገፋሉ?',
                'answer' => 'PNG፣ JPEG፣ GIF፣ WebP፣ SVG፣ BMP፣ ICO እና AVIF፣ አሳሽዎ ማሳየት እስከቻለ ድረስ።',
            ],
        ],
        'labels' => [
            'invalid' => 'ይህ ትክክለኛ Base64 አይደለም',
            'not_image' => 'ይህ Base64 አሳሽዎ ሊያሳይ የሚችል ምስል የለውም',
        ],
    ],

    'binary-to-text' => [
        'name' => 'ሁለትዮሽ ወደ ጽሑፍ',
        'title' => 'ሁለትዮሽ ወደ ጽሑፍ እና ASCII መቀየሪያ በመስመር ላይ',
        'description' => 'ሁለትዮሽ፣ ሄክስ፣ ኦክታል ወይም አስርዮሽ ASCII ኮዶችን ወደ ጽሑፍ እና ወደ ኋላ ይቀይሩ። UTF-8 እና ኢሞጂን ይደግፋል።',
        'faq' => [
            [
                'question' => 'የአስርዮሽ ቅርጸት ምን ያደርጋል?',
                'answer' => 'የቁምፊ ኮዶችን ያነባል እና ይጽፋል፣ ለምሳሌ "Hi" የሚለው 72 105 ነው። ለእንግሊዝኛ ጽሑፍ የASCII ኮዶች ናቸው፣ ለሌሎቹ ሁሉ ደግሞ የUnicode ኮድ ነጥቦች ናቸው።',
            ],
            [
                'question' => 'በባይቶች መካከል ክፍተት ያስፈልገኛል?',
                'answer' => 'አያስፈልግም። እንደ 0100100001101001 ያለ ረጅም ቅደም ተከተል በራስ-ሰር በ8-ቢት ባይቶች ይከፈላል።',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" ለዚህ ቅርጸት ትክክል አይደለም',
            'byte_range' => '":token" ከአንድ ባይት (255) ይበልጣል',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'ጽሑፍን ማመስጠር እና መፍታት',
        'title' => 'ጽሑፍን በAES-256 በመስመር ላይ ማመስጠር እና መፍታት',
        'description' => 'ጽሑፍን በይለፍ ቃል በAES-256-GCM ያመስጥሩ፣ ከዚያም በዚያው ይለፍ ቃል ይፍቱ።',
        'faq' => [
            [
                'question' => 'ምስጠራው ምን ያህል ጠንካራ ነው?',
                'answer' => 'AES-256-GCM ይጠቀማል። ቁልፉ ከይለፍ ቃልዎ የሚሠራው በPBKDF2-SHA-256 እና 250,000 ዙሮች እንዲሁም በዘፈቀደ ጨው ነው፣ ስለዚህ ረጅም ይለፍ ቃል ዋነኛው ነገር ነው።',
            ],
            [
                'question' => 'ውጤቱ በእያንዳንዱ ጊዜ ለምን ይለያያል?',
                'answer' => 'በእያንዳንዱ ጊዜ አዲስ የዘፈቀደ ጨው እና IV ጥቅም ላይ ይውላል፣ ስለዚህ ተመሳሳይ ጽሑፍ ፈጽሞ ተመሳሳይ ውጤት አይሰጥም። ማንኛውም ውጤት ይፈታል።',
            ],
            [
                'question' => 'በሌሎች መሳሪያዎች የተሠራ ጽሑፍ መፍታት እችላለሁን?',
                'answer' => 'በዚህ መሳሪያ የተሠራ ጽሑፍ ብቻ። ሌሎች መሳሪያዎች የተለያዩ ቅርጸቶችን ይጠቀማሉ።',
            ],
        ],
        'labels' => [
            'unsupported' => 'አሳሽዎ እዚህ ምስጠራን አይደግፍም። ደህንነቱ የተጠበቀ (https) ገጽ ይጠቀሙ።',
            'password_required' => 'የይለፍ ቃል ያስገቡ',
            'invalid' => 'ይህ በዚህ መሳሪያ የተመሰጠረ ጽሑፍ አይደለም',
            'wrong_password' => 'የይለፍ ቃሉ ትክክል አይደለም፣ ወይም ጽሑፉ ተለውጧል',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'ዘፈቀደ የኢሞጂ ጀነሬተር',
        'title' => 'ዘፈቀደ የኢሞጂ ጀነሬተር - ዘፈቀደ ኢሞጂዎችን ይምረጡ',
        'description' => 'ከሁሉም ምድቦች ወይም ከፈገግታ ፊቶች፣ እንስሳት፣ ምግብ፣ ባንዲራዎች እና ሌሎችም ብቻ ዘፈቀደ ኢሞጂዎችን ያግኙ።',
        'faq' => [
            [
                'question' => 'ምርጫዎቹ በእውነት ዘፈቀደ ናቸው?',
                'answer' => 'አዎ። የአሳሽዎን ደህንነቱ የተጠበቀ የዘፈቀደ ቁጥር ጀነሬተር ይጠቀማሉ።',
            ],
            [
                'question' => 'ለምንድን ነው አንዳንድ ኢሞጂዎች የተለያዩ የሚመስሉት?',
                'answer' => 'እያንዳንዱ ስርዓት ኢሞጂዎችን በራሱ ቅርጸ-ቁምፊ ስለሚስል በApple፣ Android እና Windows ላይ ትንሽ ለየት ብለው ይታያሉ።',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA ኮድ ማመንጫ',
        'title' => '2FA ኮድ ማመንጫ - ከሚስጥር ቁልፍ 2FA ኮዶችን ያግኙ (TOTP)',
        'description' => '2FA ሚስጥር ቁልፍ ወይም otpauth:// ሊንክ ይለጥፉ እና አሁን ያለውን ባለ6 አሃዝ ባለሁለት ደረጃ ኮድ ያግኙ። ኮዶቹ በአሳሽዎ ውስጥ ይፈጠራሉ እና በራስ-ሰር ይታደሳሉ።',
        'faq' => [
            [
                'question' => 'የእኔ 2FA ሚስጥር ወደ የትኛውም ቦታ ይላካል?',
                'answer' => 'አይላክም። ኮዶቹ በአሳሽዎ ውስጥ በWeb Crypto API ይሰላሉ። ሚስጥርዎ ወደ አገልጋዮቻችን አይላክም ወይም አይቀመጥም።',
            ],
            [
                'question' => 'የ2FA ሚስጥር ቁልፌን የት አገኛለሁ?',
                'answer' => 'ባለሁለት ደረጃ ማረጋገጫን ሲያበሩ አብዛኞቹ ድረ-ገጾች QR ኮድ ያሳያሉ፤ "መቃኘት አልቻሉም?" የሚለው ሊንክ ደግሞ ቁልፉን ያሳያል፤ እሱም ከA–Z ፊደላት እና ከ2–7 አሃዞች የተሠራ ሰንሰለት ነው።',
            ],
            [
                'question' => 'ኮዴ ለምን ውድቅ ተደረገ?',
                'answer' => 'ኮዶች በሰዓት ላይ ይመሰረታሉ፤ ስለዚህ የመሣሪያዎ ሰዓት ትክክል መሆኑን ያረጋግጡ። ድረ-ገጹ መደበኛ ያልሆኑ ቅንብሮችን የሚጠቀም ከሆነ አሃዞቹን፣ ክፍለ ጊዜውን እና አልጎሪዝሙንም ይፈትሹ።',
            ],
            [
                'question' => 'ለብዙ መለያዎች መጠቀም እችላለሁ?',
                'answer' => 'አዎ። እያንዳንዱን ሚስጥር ወይም otpauth:// ሊንክ በራሱ መስመር ላይ ያስቀምጡ፤ ሁሉንም ኮዶች በአንድ ጊዜ ያያሉ።',
            ],
            [
                'question' => 'ከአውቴንቲኬተር መተግበሪያ ይልቅ ይህን ልጠቀም?',
                'answer' => 'ሚስጥርን ለመሞከር፣ መለያ ለማዘጋጀት ወይም ስልክዎ በእጅዎ ሳይኖር ኮድ ለማግኘት ይጠቀሙት። ለዕለታዊ መግቢያ ግን ሚስጥሮችዎን በአውቴንቲኬተር መተግበሪያ ወይም በይለፍ ቃል አስተዳዳሪ ውስጥ ያስቀምጡ።',
            ],
        ],
        'labels' => [
            'empty' => 'ኮዱን ለማየት በግራ በኩል 2FA ሚስጥር ቁልፍ ወይም otpauth:// ሊንክ ይለጥፉ።',
            'next' => 'ቀጣይ፡',
            'refreshes' => 'አዲስ ኮድ በ:seconds ሰከንዶች ውስጥ',
            'invalid_secret' => 'ትክክለኛ 2FA ሚስጥር አይደለም፦ :value። ከA–Z ፊደላትና ከ2–7 አሃዞች ይጠቀሙ።',
            'invalid_uri' => 'ይህ otpauth:// ሊንክ ሊነበብ አልቻለም።',
            'hotp_unsupported' => 'በጊዜ ላይ የተመሠረቱ (otpauth://totp) ኮዶች ብቻ ይደገፋሉ።',
            'needs_https' => 'አሳሽዎ ይህን መሣሪያ በደህንነቱ የተጠበቀ (https) ገጽ ላይ ብቻ ይፈቅዳል።',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR ኮድ ጀነሬተር',
        'title' => 'ነፃ QR ኮድ ጀነሬተር - QR ኮዶችን እንደ SVG ወይም PNG ይፍጠሩ',
        'description' => 'አገናኝን፣ ጽሑፍን፣ የዋይ-ፋይ መግቢያን ወይም የእውቂያ ካርድን ወደ QR ኮድ ይቀይሩ። ቀለሞችን፣ መጠንን እና የስህተት ማስተካከያን ይምረጡ፣ ከዚያ እንደ SVG ወይም PNG ያውርዱት። ምዝገባ የለም፣ የውሃ ምልክት የለም።',
        'faq' => [
            [
                'question' => 'እነዚህ QR ኮዶች ጊዜያቸው ያበቃል?',
                'answer' => 'አያበቃም። ጽሑፉ በራሱ በQR ኮዱ ውስጥ ነው የሚቀመጠው እንጂ በአገልጋይ ላይ አይደለም፤ ስለዚህ ይዘቱ ትክክለኛ እስከሆነ ድረስ ይሰራል። ሊጠፋ የሚችል ተከታታይ አቅጣጫ ማዛወሪያ የለም።',
            ],
            [
                'question' => 'SVG ላውርድ ወይስ PNG?',
                'answer' => 'SVG በማንኛውም መጠን ጥራቱን የሚጠብቅ የቬክተር ምስል ስለሆነ ለህትመት እና ለዲዛይን መሳሪያዎች ተመራጭ ነው። PNG በየትኛውም ቦታ የሚሰራ የፒክሰል ምስል ነው፤ ለምሳሌ በሰነዶች፣ በቻቶች እና በድረ-ገጾች።',
            ],
            [
                'question' => 'የትኛውን የስህተት ማስተካከያ ደረጃ ልምረጥ?',
                'answer' => 'መካከለኛ ለአብዛኛው አጠቃቀም ተስማሚ ነው። ኮዱ በትንሹ የሚታተም፣ የሚቆሽሽ ወይም ሎጎ የሚደረብበት ከሆነ ከፍተኛን ይምረጡ። ዝቅተኛ በስክሪን ላይ ለሚታይ ረጅም ጽሑፍ ትንሹን ኮድ ይፈጥራል።',
            ],
            [
                'question' => 'በQR ኮድ ውስጥ ምን ያህል ጽሑፍ ይገባል?',
                'answer' => 'በዝቅተኛ ደረጃ እስከ 2,953 ባይት ጽሑፍ፣ ወይም 7,089 አሃዞች። ብዙ ባስገቡ መጠን ኮዱ ይጠቅራል፤ ለመቃኘትም ይከብዳል፤ ስለዚህ አገናኞችን አጭር ያድርጉ።',
            ],
            [
                'question' => 'ቀለሞችን መቀየር እችላለሁ?',
                'answer' => 'አዎ። ማንኛውንም HEX ቀለም ያስገቡ፤ ነገር ግን ኮዱ ጥቁር ሆኖ ጀርባው ደማቅ እንዲሆንና ጠንካራ ንፅፅር እንዲኖር ያድርጉ። ብዙ ስካነሮች በጥቁር ጀርባ ላይ ያሉ ደማቅ ኮዶችን ማንበብ አይችሉም።',
            ],
            [
                'question' => 'ጽሑፌ ወደ ሌላ ቦታ ይላካል?',
                'answer' => 'አይላክም። QR ኮዱ የሚፈጠረው በአሳሽዎ ውስጥ ነው፤ ስለዚህ የዋይ-ፋይ የይለፍ ቃላትን ጨምሮ ጽሑፉ ወደ አገልጋዮቻችን በጭራሽ አይደርስም።',
            ],
            [
                'question' => 'አርማዬን (ሎጎ) ማከል እችላለሁ?',
                'answer' => 'አዎ። ከ«አርማ» (Logo) አጠገብ ያለውን «ፋይል ክፈት» ጠቅ ያድርጉ እና ምስል ይምረጡ። ምስሉ በኮዱ መካከል ይቀመጣል፣ ኮዱም አሁንም ስካን እንዲደረግ ወደ ከፍተኛ የስህተት ማስተካከያ ደረጃ ይቀየራል። የአርማውን መጠን 30% ወይም ከዚያ በታች ያድርጉ፣ ከዚያም ኮዱን በስልክዎ ይሞክሩት።',
            ],
        ],
        'labels' => [
            'details' => 'ስሪት :version · :modules × :modules ሞዱሎች',
            'too_long' => 'ይህ ጽሑፍ ለQR ኮድ በጣም ረጅም ነው። በዚህ የስህተት ማስተካከያ ደረጃ ገደቡ :limit ባይት ነው። ጽሑፉን ያሳጥሩ ወይም ዝቅተኛ ደረጃ ይምረጡ።',
            'invalid_color' => '":value" ትክክለኛ ቀለም አይደለም። እንደ #000000 ያለ HEX ኮድ ይጠቀሙ።',
            'logo_level' => 'ከፍተኛ የስህተት ማስተካከያ (አርማ)',
            'invalid_logo' => 'አርማው እንደ PNG፣ JPG ወይም SVG ያለ የምስል ፋይል መሆን አለበት።',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'የቬትናም ባንክ QR ጀነሬተር',
        'title' => 'የቬትናም ባንክ QR ጀነሬተር - የባንክ ዝውውር QR ኮድ ይፍጠሩ (ቋሚ ወይም ተለዋዋጭ)',
        'description' => 'every የቬትናም ባንክ መተግበሪያ ሊቃኘው የሚችል የባንክ ዝውውር QR ኮድ ይስሩ። ባንኩን ይምረጡ፣ የሂሳብ ቁጥሩን ያስገቡ፣ ለተለዋዋጭ QR ኮድ ደግሞ መጠኑንና የዝውውር ማስታወሻ ይጨምሩ።',
        'faq' => [
            [
                'question' => 'በቋሚና በተለዋዋጭ QR ኮድ መካከል ያለው ልዩነት ምንድን ነው?',
                'answer' => 'ቋሚ QR ኮድ ባንክዎንና የሂሳብ ቁጥርዎን ብቻ ይይዛል፣ ስለዚህ ከፋዩ መጠኑን ራሱ ይተይባል። አንድ ጊዜ አትመው ለእያንዳንዱ ክፍያ ይጠቀሙበት። ተለዋዋጭ QR ኮድ መጠኑንም ይይዛል፣ ስለዚህ ከፋዩ ዝውውሩን ብቻ ያረጋግጣል። ለእያንዳንዱ ትዕዛዝ ወይም ደረሰኝ አዲስ ይስሩ።',
            ],
            [
                'question' => 'የትኞቹ መተግበሪያዎች ሊቃኙት ይችላሉ?',
                'answer' => 'NAPAS 247 ዝውውሮችን የሚደግፉ በቬትናም ያሉ ሁሉም የባንክ መተግበሪያዎች፣ Vietcombank፣ VietinBank፣ BIDV፣ Agribank፣ MB Bank፣ Techcombank፣ ACB እና VPBank ጨምሮ፣ እንዲሁም እንደ MoMo እና ZaloPay ያሉ ዋሌቶች።',
            ],
            [
                'question' => 'ተለዋዋጭ QR ኮድ ጊዜው ያልፍበታል?',
                'answer' => 'አያልፍበትም። እዚህ ላይ «ተለዋዋጭ» ማለት ኮዱ መጠኑን ይይዛል ማለት ነው እንጂ በኢንተርኔት ላይ ተቀምጧል ማለት አይደለም። ዝርዝሮቹ በኮዱ ውስጥ ስላሉ ሂሳቡ እስከተከፈተ ድረስ ይሠራል።',
            ],
            [
                'question' => 'ለምን ከዝውውር ማስታወሻዬ ላይ የድምፅ ምልክቶች ይወገዳሉ?',
                'answer' => 'ባንኮች በዝውውር ማስታወሻ ውስጥ ያለ ድምፅ ምልክት ፊደላትን፣ ዲጂቶችንና ክፍት ቦታዎችን ብቻ ይቀበላሉ፣ ስለዚህ "Thanh toán" ወደ "Thanh toan" ይለወጣል። ማስታወሻው እስከ 50 ቁምፊዎች ሊሆን ይችላል።',
            ],
            [
                'question' => 'የሂሳብ ባለቤቱን ስም ማስገባት አለብኝ?',
                'answer' => 'አይደለም። የከፋዩ የባንክ መተግበሪያ ስሙን ከባንኩና ከሂሳብ ቁጥሩ ፈልጎ ዝውውሩ ከመረጋገጡ በፊት ያሳያል፣ ስለዚህ ከፋዩ ሊያረጋግጥ ይችላል።',
            ],
            [
                'question' => 'የባንክ መረጃዬ ወደ የትኛውም ቦታ ይላካል?',
                'answer' => 'አይላክም። QR ኮዱ በአሳሽዎ ውስጥ ነው የሚሠራው፣ ስለዚህ የሂሳብ ቁጥርዎ፣ መጠኑና ማስታወሻው ወደ አገልጋዮቻችን አይደርሱም።',
            ],
            [
                'question' => 'የግብይት መታወቂያ ለምን ይጠቅማል?',
                'answer' => 'ለትዕዛዝ፣ ለደረሰኝ ወይም ለቦታ ማስያዣ ቁጥር ይጠቀሙበት፣ ይህም እያንዳንዱን ክፍያ ለማመሳሰል ይረዳል። በQR ኮዱ የማጣቀሻ መስክ ውስጥ ይቀመጣል እንዲሁም ብዙ ባንኮች በስቴትመንት ውስጥ ማስታወሻውን ብቻ ስለሚያሳዩ በዝውውር ማስታወሻው መጀመሪያ ላይ ይጨመራል። ፊደላትና ዲጂቶች ብቻ ይጠቀሙ፣ እስከ 25 ቁምፊዎች።',
            ],
        ],
        'labels' => [
            'hint_account' => 'በባንክ መተግበሪያው ውስጥ ያለው የሂሳብ ቁጥርዎ፣ ያለ ክፍት ቦታ። የካርድ ቁጥር አይደለም።',
            'hint_type_static' => 'ሂሳብዎን ብቻ ይይዛል። ከፋዩ መጠኑን ይተይባል፣ ስለዚህ አንድ ጊዜ አትመው እንደገና መጠቀም ይችላሉ።',
            'hint_type_dynamic' => 'መጠኑን ይይዛል፣ ስለዚህ ከፋዩ ብቻ ያረጋግጣል። ለእያንዳንዱ ክፍያ አዲስ ኮድ ይስሩ።',
            'hint_transaction_id' => 'ክፍያውን ለማመሳሰል የትዕዛዝ ወይም የደረሰኝ ቁጥር። በዝውውር ማስታወሻው መጀመሪያ ላይ ይጨመራል።',
            'hint_note' => 'በዝውውሩ ውስጥ ይታያል። የድምፅ ምልክቶች በራስ-ሰር ይወገዳሉ።',
            'placeholder_account' => 'ለምሳሌ 0123456789',
            'placeholder_amount' => 'ለምሳሌ 250000',
            'placeholder_transaction_id' => 'ለምሳሌ DH1024',
            'placeholder_note' => 'ለምሳሌ የትዕዛዝ ክፍያ',
            'any_amount' => 'መጠኑ በከፋዩ ይገባል',
            'invalid_account' => 'ትክክለኛ የሂሳብ ቁጥር ያስገቡ፦ እስከ 19 ፊደላት ወይም ዲጂቶች።',
            'invalid_bank' => 'ከዝርዝሩ ውስጥ ባንክ ይምረጡ።',
            'invalid_amount' => 'ለተለዋዋጭ QR ኮድ መጠን ያስገቡ፣ ወይም ከፋዩ እንዲያስገባው ቋሚ ይምረጡ።',
            'note_too_long' => 'የግብይት መታወቂያና የዝውውር ማስታወሻ በአንድ ላይ ቢበዛ :max ቁምፊዎች ሊሆኑ ይችላሉ።',
            'invalid_transaction_id' => 'የግብይት መታወቂያ ፊደላትና ዲጂቶችን ብቻ ሊይዝ ይችላል፣ እስከ :max ቁምፊዎች።',
        ],
    ],

    'number-to-words' => [
        'name' => 'ቁጥር ወደ ቃላት',
        'title' => 'ቁጥር ወደ ቃላት መቀየሪያ በመስመር ላይ',
        'description' => 'ቁጥሮችን በእንግሊዝኛ፣ በስፓኒሽ፣ በቬትናምኛ ወይም በጃፓንኛ በቃላት ይጻፉ፣ አስርዮሽዎችን ጨምሮ።',
        'faq' => [
            [
                'question' => 'እስከ ምን ያህል ትልቅ ቁጥር መጻፍ ይችላል?',
                'answer' => 'እስከ 30 አሃዞች ድረስ፣ ማንኛውም ቁጥር የአስርዮሽ ክፍልፋዮች ጋር።',
            ],
            [
                'question' => 'አስርዮሽዎች እንዴት ይነበባሉ?',
                'answer' => 'ከአስርዮሽ ነጥብ በኋላ አሃዝ በአሃዝ፣ ለምሳሌ 3.14 ለ"ሶስት ነጥብ አንድ አራት" ይባላል።',
            ],
        ],
        'labels' => [
            'invalid' => 'ቁጥር አይደለም፡ :value',
            'too_large' => 'ቁጥሮች ከፍተኛው :digits አሃዞች ሊኖራቸው ይችላል',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML አረጋጋጭ',
        'title' => 'TOML አረጋጋጭ በመስመር ላይ - የTOML አገባብ ያረጋግጡ',
        'description' => 'እንደ Cargo.toml ወይም pyproject.toml ያሉ የTOML ፋይሎችን የአገባብ ስህተቶች ትክክለኛ መስመር እና አምድ ጋር ያረጋግጡ።',
        'faq' => [
            [
                'question' => 'የትኛው የTOML ስሪት ይደገፋል?',
                'answer' => 'TOML 1.0፣ በCargo፣ Poetry፣ uv እና በአብዛኛዎቹ ሌሎች መሳሪያዎች ጥቅም ላይ የሚውለው የአሁኑ ስሪት።',
            ],
            [
                'question' => 'ፋይሌ ተጭኗል?',
                'answer' => 'አይደለም። ፋይሉ በአሳሽዎ ውስጥ ይተነተናል።',
            ],
        ],
        'labels' => [
            'invalid' => 'ልክ ያልሆነ TOML',
            'location' => 'መስመር :line፣ አምድ :column',
            'valid' => 'ትክክለኛ TOML።',
            'summary' => ':tables ሰንጠረዦች እና :keys ቁልፎች።',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript አረጋጋጭ',
        'title' => 'JavaScript አረጋጋጭ በመስመር ላይ - የJS አገባብ ያረጋግጡ',
        'description' => 'የJavaScript አገባብ ስህተቶችን ትክክለኛ መስመር እና አምድ ጋር ያግኙ። ኮድዎ የሚተነተነው ብቻ ነው፤ በፍጹም አይሄድም።',
        'faq' => [
            [
                'question' => 'ኮዴ ይሰራል?',
                'answer' => 'አይሰራም። በacorn ተንታኝ ብቻ ይተነተናል፣ ስለዚህ ውስጡ ምንም አይሰራም።',
            ],
            [
                'question' => 'ስህተቶችን ወይም የአጻጻፍ ስልትን ያረጋግጣል?',
                'answer' => 'አያረጋግጥም። አገባብን ብቻ ያረጋግጣል፡ ቅንፎች፣ ኮማዎች፣ ቁልፍ ቃላት እና ሌሎችም። እንደ ESLint ያለ linter ስህተቶችን እና የአጻጻፍ ችግሮችን ያገኛል።',
            ],
        ],
        'labels' => [
            'invalid' => 'ልክ ያልሆነ JavaScript',
            'location' => 'መስመር :line፣ አምድ :column',
            'valid' => 'ምንም የአገባብ ስህተት አልተገኘም።',
            'summary' => ':statements ከፍተኛ-ደረጃ መግለጫዎች ያሉት እንደ :type ተተነተነ።',
            'module' => 'ሞጁል',
            'script' => 'ስክሪፕት',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua ማስዋቢያ',
        'title' => 'Lua ማስዋቢያ እና ቅርጸት ሰጪ በመስመር ላይ',
        'description' => 'የLua ኮድን ወጥ በሆነ ውስጠ-ገባ እና ክፍተት ቅርጸት ያስይዙ። ታዋቂውን የLua ቅርጸት ሰጪ StyLua ይጠቀማል።',
        'faq' => [
            [
                'question' => 'የትኞቹ የLua ስሪቶች ይደገፋሉ?',
                'answer' => 'Lua 5.1 እስከ 5.4 እና Luau (Roblox)።',
            ],
            [
                'question' => 'ኮዴ ይሰቀላል?',
                'answer' => 'አይ። StyLua በአሳሽዎ ውስጥ እንደ WebAssembly ይሰራል፣ ስለዚህ ኮዱ በመሣሪያዎ ላይ ይቀራል።',
            ],
        ],
        'labels' => [
            'invalid' => 'Lua ቅርጸት ማስያዝ አልተቻለም',
            'location' => 'መስመር :line, አምድ :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON ወደ JSONL ለዋጭ',
        'title' => 'JSON ወደ JSONL (JSON Lines) ለዋጭ በመስመር ላይ',
        'description' => 'የJSON ድርድርን ወደ JSON Lines ይቀይሩ፤ እያንዳንዱ ነገር በአንድ መስመር። ወይም JSONL ወደ JSON ድርድር መልሰው ይቀይሩ።',
        'faq' => [
            [
                'question' => 'JSONL ምንድን ነው?',
                'answer' => 'JSON Lines በእያንዳንዱ መስመር አንድ JSON እሴት ያለው የጽሑፍ ቅርጸት ነው። መስመር በመስመር ማንበብ ስለሚቻል ለሎጎች፣ ለዳታ ኤክስፖርቶችና ለማሽን ለርኒንግ ዳታሴቶች ያገለግላል።',
            ],
            [
                'question' => 'JSON ድርድር ካልሆነስ?',
                'answer' => 'ነጠላ ነገር ወደ አንድ መስመር ይቀየራል።',
            ],
        ],
        'labels' => [
            'invalid' => 'ልክ ያልሆነ JSON',
            'location' => 'መስመር :line, አምድ :column',
            'invalid_line' => 'በመስመር :line ላይ ልክ ያልሆነ JSON',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML ወደ JSON ለዋጭ',
        'title' => 'TOML ወደ JSON ለዋጭ በመስመር ላይ',
        'description' => 'TOML የውቅር ፋይሎችን ወደ JSON ይቀይሩ። ሠንጠረዦች፣ የሠንጠረዥ ድርድሮችና ቀኖች ሁሉ ይደገፋሉ።',
        'faq' => [
            [
                'question' => 'የTOML ቀኖች እንዴት ይቀየራሉ?',
                'answer' => 'ቀኖችና ሰዓቶች ISO 8601 ጽሑፎች ይሆናሉ፣ ምክንያቱም JSON የቀን ዓይነት የለውም።',
            ],
            [
                'question' => 'ፋይሌ ይሰቀላል?',
                'answer' => 'አይ። ለውጡ በአሳሽዎ ውስጥ ይሰራል።',
            ],
        ],
        'labels' => [
            'invalid' => 'ልክ ያልሆነ TOML',
            'location' => 'መስመር :line, አምድ :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON ወደ TOML ለዋጭ',
        'title' => 'JSON ወደ TOML ለዋጭ በመስመር ላይ',
        'description' => 'ለውቅር ፋይሎች JSON ወደ TOML ይቀይሩ። የተከማቹ ነገሮች ወደ ሠንጠረዦች ይሆናሉ።',
        'faq' => [
            [
                'question' => 'null እሴቶች ምን ይሆናሉ?',
                'answer' => 'TOML null የለውም፣ ስለዚህ null እሴት ያላቸው ቁልፎች ይተዋሉ።',
            ],
            [
                'question' => 'JSON ለምን ነገር መሆን አለበት?',
                'answer' => 'TOML ሰነድ ሁልጊዜ የቁልፎች ሠንጠረዥ ነው፣ ስለዚህ የJSON ከፍተኛው ደረጃ ድርድር ወይም ነጠላ እሴት ሳይሆን ነገር መሆን አለበት።',
            ],
        ],
        'labels' => [
            'invalid' => 'ልክ ያልሆነ JSON',
            'location' => 'መስመር :line, አምድ :column',
            'needs_object' => 'ከፍተኛው ደረጃ JSON ነገር መሆን አለበት፣ ለምሳሌ {"name": "app"}።',
            'cannot_convert' => 'ወደ TOML መቀየር አልተቻለም',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML ወደ JSX ለዋጭ',
        'title' => 'ለReact የHTML ወደ JSX መቀየሪያ',
        'description' => 'HTML ወደ React JSX ቀይር፦ className፣ htmlFor፣ style ነገሮች፣ camelCase ባህሪያት እና በራሳቸው የሚዘጉ መለያዎች።',
        'faq' => [
            [
                'question' => 'ምን ይቀይራል?',
                'answer' => 'class ወደ className፣ for ወደ htmlFor ይቀየራል፣ የመስመር ውስጥ styles ወደ ነገሮች ይቀየራሉ፣ እንደ tabindex ያሉ ባህሪያት ወደ camelCase ይቀየራሉ፣ ባዶ መለያዎች በራሳቸው ይዘጋሉ እና አስተያየቶች ወደ JSX አስተያየቶች ይቀየራሉ።',
            ],
            [
                'question' => 'HTML ይሰራል?',
                'answer' => 'አይሰራም። በማይሰራ template ውስጥ ይተነተናል፤ ስለዚህ ስክሪፕቶችና ክስተት ተቆጣጣሪዎች ፈጽሞ አይሰሩም።',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown ሰንጠረዥ ጀነሬተር',
        'title' => 'ከExcel ወይም CSV Markdown ሰንጠረዥ ጀነሬተር',
        'description' => 'ከExcel፣ Google Sheets ወይም CSV ሕዋሳትን ለጥፍ እና በሥርዓት የተሰለፈ Markdown ሰንጠረዥ አግኝ።',
        'faq' => [
            [
                'question' => 'ሰንጠረዡ የት ይሰራል?',
                'answer' => 'በGitHub፣ GitLab፣ Notion፣ Obsidian እና GitHub-flavored Markdown ሰንጠረዦችን በሚደግፍ ማንኛውም ቦታ።',
            ],
            [
                'question' => 'በሕዋሳቴ ውስጥ ስላለው | ምልክትስ?',
                'answer' => 'እንዳይበጣጥሰው እንደ \\| ይለወጣል።',
            ],
        ],
        'labels' => [
            'empty' => 'ምንም ረድፍ አልተገኘም',
            'column' => 'አምድ :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX ሰንጠረዥ ጀነሬተር',
        'title' => 'ከExcel ወይም CSV LaTeX ሰንጠረዥ ጀነሬተር',
        'description' => 'ከስፕሬድሺት ወይም CSV ሕዋሳትን ለጥፍ እና ልዩ ምልክቶች ተለውጠው የLaTeX tabular አግኝ።',
        'faq' => [
            [
                'question' => 'ልዩ ምልክቶች ይስተናገዳሉ?',
                'answer' => 'አዎ። ሰንጠረዡ እንዲተረጎም እንደ &፣ %፣ $፣ # እና _ ያሉ ምልክቶች ይለወጣሉ።',
            ],
            [
                'question' => 'ድንበሮችን ማስወገድ እችላለሁ?',
                'answer' => 'አዎ። ለንጹህ ሰንጠረዥ ከራስጌው በታች አንድ መስመር ብቻ እንዲኖር Borders ን አጥፋ።',
            ],
        ],
        'labels' => [
            'empty' => 'ምንም ረድፍ አልተገኘም',
            'caption' => 'የሰንጠረዥ ርዕስ',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'ኢንች ወደ ፒክስል መቀየሪያ',
        'title' => 'ኢንች ወደ ፒክስል (እና ፒክስል ወደ ኢንች) መቀየሪያ',
        'description' => 'ኢንችን ወደ ፒክስል እና መልሰው በማንኛውም DPI ቀይር፤ ለስክሪን፣ ለህትመትና ለምስል መጠኖች።',
        'faq' => [
            [
                'question' => 'ምን DPI መጠቀም አለብኝ?',
                'answer' => 'ለCSS እና ለአብዛኛዎቹ ስክሪኖች 96፣ ለአሮጌ Mac እና ለአንዳንድ የዲዛይን መሳሪያዎች 72፣ ለህትመት ደግሞ 300።',
            ],
            [
                'question' => 'ብዙ ዋጋዎችን መቀየር እችላለሁ?',
                'answer' => 'አዎ። በአንድ መስመር አንድ ዋጋ ያስገቡ።',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI ከ 0 በላይ መሆን አለበት',
            'invalid' => 'ቁጥር አይደለም፦ :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'ሮማን ቁጥር መቀየሪያ',
        'title' => 'ሮማን ቁጥር እና ቀን መቀየሪያ ለንቅሳት',
        'description' => 'ቁጥሮችን ወደ ሮማን ቁጥሮች እና መልሰው ቀይር፤ ቀኖችን ለንቅሳትና ለቅርጻ ቅርጽ ወደ ሮማን ቁጥሮች ቀይር።',
        'faq' => [
            [
                'question' => 'ቀንን በሮማን ቁጥሮች እንዴት እጽፋለሁ?',
                'answer' => 'በነጥብ፣ በስላሽ ወይም በሰረዝ ያስገቡ፣ ለምሳሌ 12.25.2020። እያንዳንዱ ክፍል ይቀየራል እና መለያያዎቹ ይቀራሉ፦ XII.XXV.MMXX።',
            ],
            [
                'question' => 'ትልቁ ቁጥር ስንት ነው?',
                'answer' => '3999 (MMMCMXCIX)፣ በመደበኛ ሮማን ቁጥሮች ትልቁ ቁጥር።',
            ],
        ],
        'labels' => [
            'range' => 'ቁጥሩ :value ከክልል ውጭ ነው። የሮማውያን ቁጥሮች ከ1 እስከ 3999 ናቸው።',
            'invalid' => 'ቁጥር ወይም የሮማውያን ቁጥር አይደለም፦ :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'የመልሶ ማጫወት ፍጥነት ማስያ',
        'title' => 'ለቪዲዮ እና ለፖድካስት የመልሶ ማጫወት ፍጥነት ማስያ',
        'description' => 'ቪዲዮ፣ ኮርስ ወይም ፖድካስት በ1.25×፣ 1.5×፣ 2× ወይም በሌላ ማንኛውም ፍጥነት ምን ያህል ጊዜ እንደሚወስድ ይወቁ።',
        'faq' => [
            [
                'question' => 'የትኞቹን የጊዜ ቅርጸቶች ማስገባት እችላለሁ?',
                'answer' => '1:23:45፣ 23:45፣ የሰከንዶች ብዛት ወይም 1h 20m 30s።',
            ],
            [
                'question' => 'የአጫዋች ዝርዝርን ማጠቃለል እችላለሁ?',
                'answer' => 'በአዲሱ ፍጥነት እያንዳንዱን ለማየት በእያንዳንዱ መስመር አንድ ቆይታ ያስገቡ።',
            ],
        ],
        'labels' => [
            'invalid' => 'የጊዜ ቆይታ አይደለም፦ :value',
            'saves' => 'ያድናል :time',
            'adds' => 'ይጨምራል :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON Multiline String',
        'title' => 'JSON Multiline String መቀየሪያ - ጽሑፍን ለ JSON ማስመለጥ',
        'description' => 'ባለብዙ መስመር ጽሑፍን በ\\n እና በ\\" ያመለጡ ጥቅሶች ወደ JSON ሕብረቁምፊ ይለውጡ፤ ወይም የJSON ሕብረቁምፊን ወደ ጽሑፍ ይመልሱ።',
        'faq' => [
            [
                'question' => 'JSON ሕብረቁምፊዎች ለምን በመስመሮች ላይ መሰራጨት አይችሉም?',
                'answer' => 'JSON በሕብረቁምፊዎች ውስጥ ጥሬ የመስመር መግቻዎችን አይፈቅድም። በ\\n መጻፍ አለባቸው፤ ጥቅሶችም እንደ \\" መጻፍ አለባቸው።',
            ],
            [
                'question' => 'መመለስ እችላለሁ?',
                'answer' => 'አዎ። ዲኮድ (Decode) ን ይምረጡ ወይም Swap ን ይጫኑ፤ የJSON ሕብረቁምፊን ወደ ተራ ጽሑፍ ለመመለስ።',
            ],
        ],
        'labels' => [
            'invalid' => 'ይህ ትክክለኛ የJSON ሕብረቁምፊ አይደለም',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'ከብዙ መስመር ወደ አንድ መስመር',
        'title' => 'ከብዙ መስመር ወደ አንድ መስመር መቀየሪያ - መስመሮችን በመስመር ላይ ያገናኙ',
        'description' => 'ብዙ መስመሮችን በባዶ ቦታ፣ በኮማ ወይም በሌላ በማንኛውም መለያ ወደ አንድ መስመር ያገናኙ።',
        'faq' => [
            [
                'question' => 'በኮማ የተለዩ ዝርዝር መፍጠር እችላለሁ?',
                'answer' => 'አዎ። መለያ ሆኖ ኮማ ወይም ኮማ + ባዶ ቦታ ይምረጡ።',
            ],
            [
                'question' => 'መስመሮችን ማስተካከል (Trim) ምን ያደርጋል?',
                'answer' => 'በእያንዳንዱ መስመር መጀመሪያና መጨረሻ ያሉ ባዶ ቦታዎችን ያስወግዳል እንዲሁም ባዶ መስመሮችን ይሰርዛል።',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'አነስተኛ ጽሑፍ ማመንጫ',
        'title' => 'አነስተኛ ጽሑፍ ማመንጫ - ᴛɪɴʏ Text, Superscript & Subscript',
        'description' => 'በትንሽ ካፒታል፣ በላይኛ እና በታችኛ ፊደላት አነስተኛ ጽሑፍ ይስሩ፤ ሁሉም ቦታ መለጠፍ ይችላሉ።',
        'faq' => [
            [
                'question' => 'አንዳንድ ፊደላት ለምን መደበኛ ሆነው ይቀራሉ?',
                'answer' => 'ዩኒኮድ ለእያንዳንዱ ፊደል አነስተኛ ቅርጽ የለውም፤ በተለይ በታችኛ ፊደላት። እነዚህ ፊደላት እንደነበሩ ይቀራሉ።',
            ],
            [
                'question' => 'የት መጠቀም እችላለሁ?',
                'answer' => 'በማህበራዊ ሚዲያ መግለጫዎች፣ የተጠቃሚ ስሞች፣ ውይይቶችና ሰነዶች ውስጥ። ይህ ተራ የዩኒኮድ ጽሑፍ ነው እንጂ ፎንት አይደለም።',
            ],
        ],
        'labels' => [
            'small_caps' => 'አነስተኛ ካፒታል ፊደላት',
            'superscript' => 'ከፍ ያለ (Superscript)',
            'subscript' => 'ታችኛ (Subscript)',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'ቁም ጽሑፍ ማመንጫ',
        'title' => 'ቁም ጽሑፍ ማመንጫ - ጽሑፍን ከላይ ወደ ታች ጻፍ',
        'description' => 'ጽሑፍን በአቀባዊ ከላይ ወደ ታች ይጻፉ። እያንዳንዱ መስመር አምድ ይሆናል፤ ከግራ ወደ ቀኝ ወይም ከቀኝ ወደ ግራ።',
        'faq' => [
            [
                'question' => 'ብዙ አምዶችን እንዴት እሠራለሁ?',
                'answer' => 'እያንዳንዱን አምድ በራሱ የግቤት መስመር ላይ ይጻፉ።',
            ],
            [
                'question' => 'ከጃፓንኛ እና ከቻይንኛ ጋር ይሠራል?',
                'answer' => 'አዎ። ባህላዊውን ቀጥ ያለ አቀማመጥ ለማግኘት ከቀኝ ወደ ግራ የሚለውን ይምረጡ።',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'የግሊች ጽሑፍ ማመንጫ',
        'title' => 'የግሊች ጽሑፍ ማመንጫ - አስፈሪ ዛልጎ ጽሑፍ',
        'description' => 'ጽሑፍን በተደራረቡ የዩኒኮድ ምልክቶች ወደ አስፈሪ የግሊች (ዛልጎ) ጽሑፍ ይቀይሩ። በየትኛውም ቦታ ገልብጠው ይለጥፉ።',
        'faq' => [
            [
                'question' => 'የግሊች ጽሑፍ እንዴት ይሠራል?',
                'answer' => 'ከእያንዳንዱ ፊደል በላይ፣ በመሃል እና በታች የዩኒኮድ ጥምር ምልክቶች ይጨመራሉ። ይደራረባሉ እና በአጠገባቸው ባሉ መስመሮች ላይ ይፈስሳሉ።',
            ],
            [
                'question' => 'በሁሉም ቦታ ይታያል?',
                'answer' => 'አብዛኛዎቹ መተግበሪያዎች ያሳያሉ፣ ነገር ግን አንዳንድ ድረ-ገጾች ጥምር ምልክቶችን ይገድባሉ ወይም ያስወግዳሉ። ምርጥ ውጤት ለማግኘት ዝቅተኛ ጥንካሬን ይጠቀሙ።',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'የንባብ ቀላልነት ነጥብ',
        'title' => 'የፍሌሽ-ኪንካይድ የክፍል ደረጃ እና የንባብ ቀላልነት ካልኩሌተር',
        'description' => 'የእንግሊዝኛ ጽሑፍ የፍሌሽ የንባብ ቀላልነት ነጥብ እና የፍሌሽ-ኪንካይድ የክፍል ደረጃ ያግኙ።',
        'faq' => [
            [
                'question' => 'ጥሩ ነጥብ ምንድን ነው?',
                'answer' => 'ለአጠቃላይ አንባቢዎች የንባብ ቀላልነት 60 ወይም ከዚያ በላይ፣ ወይም የክፍል ደረጃ 8 ወይም ከዚያ በታች ለማግኘት ይጣሩ።',
            ],
            [
                'question' => 'ከሌሎች ቋንቋዎች ጋር ይሠራል?',
                'answer' => 'ቀመሮቹ ለእንግሊዝኛ የተሠሩ ናቸው። ለሌሎች ቋንቋዎች ውጤቶቹ አስተማማኝ አይደሉም።',
            ],
        ],
        'labels' => [
            'no_words' => 'አንዳንድ የእንግሊዝኛ ጽሑፍ ያስገቡ',
            'reading_ease' => 'የፍሌሽ የንባብ ቀላልነት',
            'grade_level' => 'የፍሌሽ-ኪንካይድ የክፍል ደረጃ',
            'sentences' => 'ዓረፍተ ነገሮች',
            'words' => 'ቃላት',
            'syllables' => 'ዘይቤዎች',
            'words_per_sentence' => 'በአንድ ዓረፍተ ነገር ያሉ ቃላት',
            'syllables_per_word' => 'በአንድ ቃል ያሉ ዘይቤዎች',
            'very_easy' => 'በጣም ቀላል',
            'easy' => 'ቀላል',
            'fairly_easy' => 'በአንጻራዊ ቀላል',
            'standard' => 'ግልጽ እንግሊዝኛ',
            'fairly_difficult' => 'በአንጻራዊ አስቸጋሪ',
            'difficult' => 'አስቸጋሪ',
            'very_difficult' => 'በጣም አስቸጋሪ',
        ],
    ],

    'random-color-generator' => [
        'name' => 'የዘፈቀደ የቀለም ማመንጫ',
        'title' => 'የዘፈቀደ የቀለም ማመንጫ - HEX, RGB እና HSL',
        'description' => 'ከማንኛውም ቀለም ወይም ከፓስቴል፣ ደማቅ ወይም ጨለማ ቀለሞች ብቻ የዘፈቀደ ቀለሞችን እንደ HEX፣ RGB ወይም HSL ያመንጩ።',
        'faq' => [
            [
                'question' => 'ቀለሞቹ እንዴት ይመረጣሉ?',
                'answer' => 'የቀለም ጥላ፣ ሙሌትና ብርሃን ከመረጡት ቃና ክልል ውስጥ በዘፈቀደ ይመረጣሉ።',
            ],
            [
                'question' => 'አንድ ቀለም መገልበጥ እችላለሁን?',
                'answer' => 'አዎ። እሴቱን ለመቅዳት ናሙናውን ጠቅ ያድርጉ።',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'የማስታወስ ቀላል የይለፍ ቃል ጄኔሬተር',
        'title' => 'የማስታወስ ቀላል የይለፍ ቃል ጄኔሬተር - የዘፈቀደ የይለፍ ሐረጎች',
        'description' => 'በዘፈቀደ የተመረጡ ቃላት የተሰሩ ጠንካራ የይለፍ ቃላትን ይፍጠሩ፤ ለማስታወስና ለመተየብ ቀላል።',
        'faq' => [
            [
                'question' => 'እነዚህ የይለፍ ቃላት ደህንነታቸው የተጠበቀ ናቸው?',
                'answer' => 'አዎ፣በቂ ርዝመት ሲኖራቸው። እያንዳንዱ ቃል ወደ 8.8 ቢት የዘፈቀደነት ይጨምራል፤ ከቁጥር ጋር 5 ቃላት ወደ 51 ቢት ያህል ይሰጣሉ። ለአስፈላጊ መለያዎች 6 ወይም ከዚያ በላይ ቃላት ይጠቀሙ።',
            ],
            [
                'question' => 'የይለፍ ቃሎቹ ወደ የትኛውም ቦታ ይላካሉ?',
                'answer' => 'አይላኩም። የሚፈጠሩት በአሳሽዎ ውስጥ ባለው ደህንነቱ የተጠበቀ የዘፈቀደ ቁጥር ጄኔሬተር ነው።',
            ],
        ],
        'labels' => [
            'strength' => 'እያንዳንዱ የይለፍ ቃል ወደ :bits ቢት ያህል የዘፈቀደነት አለው።',
        ],
    ],

    'username-generator' => [
        'name' => 'የተጠቃሚ ስም ጄኔሬተር',
        'title' => 'ለጨዋታዎችና ለTwitch የዘፈቀደ የተጠቃሚ ስም ጄኔሬተር',
        'description' => 'ለጨዋታዎች፣ ለTwitch፣ ለማኅበራዊ ሚዲያ ወይም ለሙከራ መለያዎች ልዩ የተጠቃሚ ስሞችን ያመንጩ።',
        'faq' => [
            [
                'question' => 'ስሞቹ እንዴት ይፈጠራሉ?',
                'answer' => 'የዘፈቀደ ቅጽል እና ስም ይጣመራሉ፤ ልዩ እንዲሆኑ አማራጭ ቁጥር ሊጨመር ይችላል።',
            ],
            [
                'question' => 'እነዚህ ስሞች ይገኛሉ?',
                'answer' => 'የዘፈቀደ ስለሆኑ፣ በሚጠቀሙበት ድረ ገጽ ላይ ያረጋግጡ።',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'አዎ ወይም አይደለም ጄኔሬተር',
        'title' => 'አዎ ወይም አይደለም ጄኔሬተር - የዘፈቀደ ውሳኔ ሰጪ',
        'description' => 'መወሰን አቃተዎት? የዘፈቀደ አዎ ወይም አይደለም መልስ ያግኙ፤ "ምናልባት" እንደ አማራጭ ይገኛል።',
        'faq' => [
            [
                'question' => 'መልሱ በእውነት የዘፈቀደ ነው?',
                'answer' => 'አዎ። እያንዳንዱ መልስ እኩል ዕድል አለው፤ በአሳሽዎ ደህንነቱ የተጠበቀ የዘፈቀደ ቁጥር ጄኔሬተር ይመረጣል።',
            ],
            [
                'question' => 'ምናልባት ማለት ይችላል?',
                'answer' => 'አዎ። "ምናልባት"ን አካትት የሚለውን ያብሩ።',
            ],
        ],
        'labels' => [
            'yes' => 'አዎ',
            'no' => 'አይ',
            'maybe' => 'ምናልባት',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'እውነት ወይም ድፍረት ጄኔሬተር',
        'title' => 'እውነት ወይም ድፍረት ጄኔሬተር - የዘፈቀደ ጥያቄዎችና ተግዳሮቶች',
        'description' => 'ለግብዣዎችና ለጨዋታ ምሽቶች የዘፈቀደ የእውነት ጥያቄዎችና ድፍረት ተግዳሮቶችን ያግኙ። ለቤተሰብ ተስማሚ።',
        'faq' => [
            [
                'question' => 'ጥያቄዎቹ ለቤተሰብ ተስማሚ ናቸው?',
                'answer' => 'አዎ። ሁሉም ጥያቄዎችና ተግዳሮቶች ለጓደኞችና ለቤተሰብ ተስማሚ ናቸው።',
            ],
            [
                'question' => 'ጥያቄዎቹ በየትኛው ቋንቋ ናቸው?',
                'answer' => 'ጥያቄዎቹና ተግዳሮቶቹ በእንግሊዝኛ ናቸው።',
            ],
        ],
        'labels' => [
            'truth' => 'እውነት',
            'dare' => 'ድፍረት',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'የዘፈቀደ ምላስ ጠማማ',
        'title' => 'የዘፈቀደ ምላስ ጠማማ ጄኔሬተር',
        'description' => 'አጠራርን ለመለማመድ ወይም ጓደኞችን ለመፈታተን ከክላሲክ እንግሊዝኛ ምላስ ጠማማዎች መካከል አንዱን በዘፈቀደ ያግኙ።',
        'faq' => [
            [
                'question' => 'እነዚህን እንዴት መጠቀም አለብኝ?',
                'answer' => 'እያንዳንዱን ሦስት ጊዜ ይበሉ፤ በእያንዳንዱ ጊዜ ፈጠን ብለው። ለንግግር ልምምድና ከንግግር በፊት ለማሞቅ ጥሩ ናቸው።',
            ],
            [
                'question' => 'እነዚህ በየትኛው ቋንቋ ናቸው?',
                'answer' => 'ይህ ክላሲክ የእንግሊዝኛ የምላስ ጠማማዎች ናቸው።',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'በዘፈቀደ የአባባል ማመንጫ',
        'title' => 'በዘፈቀደ የአባባል ማመንጫ - የእንግሊዝኛ አባባሎች',
        'description' => 'ለመነሳሳት፣ ለትምህርት ወይም ለጽሑፍ ሃሳቦች የእንግሊዝኛ ባህላዊ አባባል በዘፈቀደ ያግኙ።',
        'faq' => [
            [
                'question' => 'አባባሎቹ ከየት ይመጣሉ?',
                'answer' => 'እነዚህ በሰፊው የሚታወቁ ባህላዊ የእንግሊዝኛ አባባሎች ናቸው።',
            ],
            [
                'question' => 'ሌላ አባባል ማግኘት እችላለሁ?',
                'answer' => 'አዎ። አዲስ አባባል ለማግኘት ፍጠር የሚለውን ይጫኑ።',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'በዘፈቀደ የጥያቄ ማመንጫ',
        'title' => 'በመልሶች የተያያዙ የዘፈቀደ ጥያቄዎች',
        'description' => 'ለጥያቄ ውድድሮች እና ለጨዋታ ምሽቶች መልሶች ያሏቸው የዘፈቀደ አጠቃላይ እውቀት ጥያቄዎችን ያግኙ።',
        'faq' => [
            [
                'question' => 'የትኞቹ ርዕሰ ጉዳዮች ተካተዋል?',
                'answer' => 'ሳይንስ፣ ጂኦግራፊ፣ ተፈጥሮ፣ የሰው አካል፣ ቁጥሮች እና ሌሎችም።',
            ],
            [
                'question' => 'ጥያቄዎቹ በየትኛው ቋንቋ ናቸው?',
                'answer' => 'ጥያቄዎቹ በእንግሊዝኛ ናቸው።',
            ],
        ],
        'labels' => [
            'question' => 'ጥያቄ',
            'answer' => 'መልስ',
        ],
    ],

    'random-word-generator' => [
        'name' => 'በዘፈቀደ የቃላት ማመንጫ',
        'title' => 'በዘፈቀደ የቃላት ማመንጫ - ስሞች፣ ፈረንሳይኛ እና ስፓኒሽ ቃላት',
        'description' => 'ከትርጉማቸው ጋር በዘፈቀደ የእንግሊዝኛ ስሞች፣ ቅፅሎች ወይም ግሶች፣ ወይም የፈረንሳይኛ እና የስፓኒሽ ቃላት ያግኙ።',
        'faq' => [
            [
                'question' => 'የዘፈቀደ ቃላትን ምን ላይ መጠቀም እችላለሁ?',
                'answer' => 'ለሥዕል ሃሳቦች፣ ለጽሑፍ ሃሳቦች፣ ለቃላት ጨዋታዎች፣ ለስሞች እና ለቋንቋ ልምምድ።',
            ],
            [
                'question' => 'የፈረንሳይኛ እና የስፓኒሽ ቃላት ትርጉም አላቸው?',
                'answer' => 'አዎ። እያንዳንዱ የእንግሊዝኛ ትርጉሙን በቅንፍ ውስጥ ያሳያል።',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'በዘፈቀደ የጃፓን ስም ማመንጫ',
        'title' => 'ካንጂ ያላቸው የዘፈቀደ የጃፓን ስሞች',
        'description' => 'የተለመዱ የቤተሰብ እና የግል ስሞችን በመጠቀም፣ በካንጂ የተጻፉ የዘፈቀደ የጃፓን ስሞችን ከሮማጂ አነባበብ ጋር ያግኙ።',
        'faq' => [
            [
                'question' => 'እነዚህ እውነተኛ የጃፓን ስሞች ናቸው?',
                'answer' => 'አዎ። የተለመዱ የጃፓን የቤተሰብ ስሞችን እና ታዋቂ የግል ስሞችን ያጣምራሉ።',
            ],
            [
                'question' => 'ለምንድን ነው የቤተሰብ ስም መጀመሪያ የሚመጣው?',
                'answer' => 'በጃፓንኛ የቤተሰብ ስም መጀመሪያ ይመጣል። በቅንፍ ውስጥ ያለው ሮማጂ በእንግሊዝኛ የተለመደውን የግል ስም-መጀመሪያ ቅደም ተከተል ይጠቀማል።',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'የምናብ ስም ማመንጫ',
        'title' => 'የምናብ ስም ማመንጫ - ድዋርф፣ ጠንቋይ፣ ቫምፓየር እና D&D ስሞች',
        'description' => 'ለምናባዊ ገጸ-ባህሪያት ስሞችን ይፍጠሩ: ኤልፎች፣ ድዋርቭስ፣ ጠንቋዮች፣ ቫምፓየሮች፣ ድራጎንቦርን፣ ቲፍሊንግስ፣ አማልክት እና ሌሎችም።',
        'faq' => [
            [
                'question' => 'ስሞቹ ልዩ ናቸው?',
                'answer' => 'ከቃላት ክፍሎች እና ማዕረጎች የተሠሩ ስለሆኑ ብዙ አዳዲስ ጥምረቶችን ያገኛሉ።',
            ],
            [
                'question' => 'በጨዋታዬ ወይም በመጽሐፌ ውስጥ መጠቀም እችላለሁ?',
                'answer' => 'አዎ። ስሞቹ የመነጩ ስለሆኑ እንደፈለጉ ይጠቀሙባቸው።',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'የቦታ ስም ማመንጫ',
        'title' => 'የምናብ ከተማ፣ መንግሥት እና ትምህርት ቤት ስም ማመንጫ',
        'description' => 'ለከተሞች፣ ለመንግሥታት፣ ለመለያ ምልክቶች፣ ለአስማት ትምህርት ቤቶችና ለትምህርት ቤቶች ስሞች፣ እንዲሁም ለታሪክ መቼት ሐሳቦች ያመነጫል።',
        'faq' => [
            [
                'question' => 'የታሪክ መቼት ምንድን ነው?',
                'answer' => 'ታሪኩ የሚከናወንበት ቦታ አንድ ዓረፍተ ነገር ያህል ሐሳብ ነው፤ ለምሳሌ ለመቶ ዓመት ዝናብ ያልዘነበበት ተንሳፋፊ ከተማ።',
            ],
            [
                'question' => 'በጨዋታዬ ወይም በመጽሐፌ ውስጥ ስሞቹን መጠቀም እችላለሁን?',
                'answer' => 'አዎ። ስሞቹ የመነጩ ናቸው፤ ስለዚህ እንደፈለጉ ይጠቀሙባቸው።',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'የመጽሐፍ ርዕስ አመንጪ',
        'title' => 'የመጽሐፍ ርዕስ አመንጪ - ቅዠት፣ ምስጢር፣ ፍቅር እና ሳይንሳዊ ልብ ወለድ',
        'description' => 'ለቅዠት፣ ለምስጢር፣ ለፍቅር፣ ለሳይንሳዊ ልብ ወለድ እና ለአስደማሚ ታሪኮች የመጽሐፍ ርዕስ ሐሳቦችን ያግኙ።',
        'faq' => [
            [
                'question' => 'እነዚህ ርዕሶች የእውነተኛ መጽሐፍት ናቸው?',
                'answer' => 'አይደሉም። የሚፈጠሩት ከአብነቶች ነው፤ ነገር ግን አጭር ርዕስ በአጋጣሚ ካለ መጽሐፍ ጋር ሊመሳሰል ይችላል።',
            ],
            [
                'question' => 'ዘውግ መምረጥ እችላለሁን?',
                'answer' => 'አዎ፤ ወይም ለድብልቅ ሁሉንም ይምረጡ።',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'የሃሎዊን ልብስ አመንጪ',
        'title' => 'የዘፈቀደ የሃሎዊን ልብስ ሐሳብ አመንጪ',
        'description' => 'ለአንድ ሰው ወይም ለመላ ቡድን የዘፈቀደ የሃሎዊን ልብስ ሐሳቦችን ያግኙ።',
        'faq' => [
            [
                'question' => 'ምን ዓይነት ሐሳቦችን ይሰጣል?',
                'answer' => 'አዲስ ለውጥ ከጥንታዊ ገጸ ባሕርይ ጋር፣ ለምሳሌ ዲስኮ ቫምፓየር ወይም እንቅልፋም ሙሚ።',
            ],
            [
                'question' => 'የቡድን ልብሶች አሉት?',
                'answer' => 'አዎ። ለጓደኞችና ለቤተሰቦች ሐሳብ ለማግኘት የቡድን ልብስን ያብሩ።',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'የዘፈቀደ ስፖርት አመንጪ',
        'title' => 'የዘፈቀደ ስፖርት አመንጪ',
        'description' => 'ለጨዋታዎች፣ ለአካል ብቃት ትምህርቶች፣ ለሥዕል ርዕሰ ጉዳዮች ወይም አዲስ ነገር ለመሞከር የዘፈቀደ ስፖርቶችን ይምረጡ።',
        'faq' => [
            [
                'question' => 'ስንት ስፖርቶች አሉ?',
                'answer' => 'ከ60 በላይ ነው፤ ከቀስት ውርወራ እስከ ዮጋ።',
            ],
            [
                'question' => 'ያለ ድግግሞሽ መምረጥ ይችላል?',
                'answer' => 'አዎ። እያንዳንዱ ዝርዝር ስፖርትን እንደገና አይደግምም።',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'የርዝመት መለወጫ',
        'title' => 'የርዝመት መለወጫ፡ ሜትር፣ ጫማ፣ ኢንች፣ ማይል እና ሌሎችም',
        'description' => 'በሜትሪክና በኢምፔሪያል የርዝመት መለኪያዎች መካከል ይቀይሩ፡ ሚሊሜትር፣ ሴንቲሜትር፣ ሜትር፣ ኪሎሜትር፣ ኢንች፣ ጫማ፣ ያርድ፣ ማይል እና የባሕር ማይል።',
        'faq' => [
            [
                'question' => 'በአንድ ኢንች ውስጥ ስንት ሴንቲሜትር አለ?',
                'answer' => 'በትክክል 2.54። ኢንች ከ1959 ጀምሮ 25.4 ሚሊሜትር ተብሎ ተወስኗል።',
            ],
            [
                'question' => 'በአንድ ዝርዝር ውስጥ መለኪያዎችን መቀላቀል እችላለሁን?',
                'answer' => 'አዎ። ከቁጥር በኋላ መለኪያ ያክሉ፣ ለምሳሌ 6 ft ወይም 12 in፣ እና ያ መስመር ከዚያ መለኪያ ይቀየራል።',
            ],
        ],
        'labels' => [
            'invalid' => 'ቁጥር አይደለም፡ :value',
            'invalid_unit' => 'ያልታወቀ መለኪያ፡ :value',
            'unknown_unit' => 'ለመለወጥ ከየትና ወደየት መለኪያ እንደሚሆን ይምረጡ',
        ],
    ],

    'weight-converter' => [
        'name' => 'የክብደት መለወጫ',
        'title' => 'የክብደት መለወጫ፡ ኪሎግራም፣ ፓውንድ፣ አውንስ፣ ስቶን እና ሌሎችም',
        'description' => 'በግራም፣ ኪሎግራም፣ ቶን፣ አውንስ፣ ፓውንድ፣ ስቶን፣ የአሜሪካና የብሪታኒያ ቶን እና ካራት መካከል ክብደትንና ብዛትን ይቀይሩ።',
        'faq' => [
            [
                'question' => 'በአንድ ኪሎግራም ውስጥ ስንት ፓውንድ አለ?',
                'answer' => 'ወደ 2.2046 ገደማ። አንድ ፓውንድ በትክክል 0.45359237 ኪሎ ግራም ነው።',
            ],
            [
                'question' => 'በአሜሪካ ቶን እና በእንግሊዝ ቶን መካከል ያለው ልዩነት ምንድን ነው?',
                'answer' => 'የአሜሪካ (አጭር) ቶን 2,000 ፓውንድ ነው፣ ወደ 907 ኪሎ ግራም ገደማ። የእንግሊዝ (ረጅም) ቶን 2,240 ፓውንድ ነው፣ ወደ 1,016 ኪሎ ግራም ገደማ። ሜትሪክ ቶን ደግሞ 1,000 ኪሎ ግራም ነው።',
            ],
        ],
        'labels' => [
            'invalid' => 'ቁጥር አይደለም፦ :value',
            'invalid_unit' => 'অজানা አሃድ፦ :value',
            'unknown_unit' => 'የሚቀየርበትንና የሚለወጥበትን አሃድ ይምረጡ',
        ],
    ],

    'volume-converter' => [
        'name' => 'የድምጽ መቀየሪያ',
        'title' => 'የድምጽ መቀየሪያ፦ ሊትር፣ ጋሎን፣ ኩባያ፣ ፍሉይድ አውንስ እና ሌሎችም',
        'description' => 'ፈሳሽና የማብሰያ መጠኖችን በሚሊሊትር፣ ሊትር፣ ኪዩቢክ ሜትር፣ የሻይ ማንኪያ፣ የሾርባ ማንኪያ፣ ኩባያ፣ ፒንት፣ ኳርት እና በአሜሪካ ወይም በእንግሊዝ ጋሎን መካከል ይቀይሩ።',
        'faq' => [
            [
                'question' => 'የአሜሪካና የእንግሊዝ ጋሎኖች ተመሳሳይ ናቸው?',
                'answer' => 'አይደሉም። የአሜሪካ ጋሎን ወደ 3.785 ሊትር ሲሆን የእንግሊዝ (ኢምፔሪያል) ጋሎን ደግሞ ወደ 4.546 ሊትር ገደማ ነው። ፒንቶችና ፍሉይድ አውንሶችም ይለያያሉ፤ ስለዚህ ትክክለኛውን ይምረጡ።',
            ],
            [
                'question' => 'የትኛው ኩባያ ጥቅም ላይ ይውላል?',
                'answer' => 'የአሜሪካ ባህላዊ ኩባያ ነው፣ የአንድ አሜሪካ ጋሎን 1/16 ሲሆን ወደ 236.6 ሚሊሊትር ገደማ ነው።',
            ],
        ],
        'labels' => [
            'invalid' => 'ቁጥር አይደለም፦ :value',
            'invalid_unit' => 'ያልታወቀ አሃድ፦ :value',
            'unknown_unit' => 'የሚቀየርበትንና የሚለወጥበትን አሃድ ይምረጡ',
        ],
    ],

    'area-converter' => [
        'name' => 'የስፋት መቀየሪያ',
        'title' => 'የስፋት መቀየሪያ፦ ካሬ ሜትር፣ ካሬ ጫማ፣ ኤከር፣ ሄክታር እና ሌሎችም',
        'description' => 'ስፋትን በካሬ ሚሊሜትር፣ ሴንቲሜትር፣ ሜትርና ኪሎሜትር፣ ሄክታር፣ ካሬ ኢንች፣ ጫማ፣ ያርድ እና ማይል እንዲሁም በኤከር መካከል ይቀይሩ።',
        'faq' => [
            [
                'question' => 'አንድ ካሬ ሜትር ስንት ካሬ ጫማ ነው?',
                'answer' => 'ወደ 10.764 ገደማ።',
            ],
            [
                'question' => 'አንድ ኤከር ምን ያህል ትልቅ ነው?',
                'answer' => '43,560 ካሬ ጫማ ነው፣ ወደ 4,047 ካሬ ሜትር ወይም 0.405 ሄክታር ገደማ።',
            ],
        ],
        'labels' => [
            'invalid' => 'ቁጥር አይደለም፦ :value',
            'invalid_unit' => 'ያልታወቀ አሃድ፦ :value',
            'unknown_unit' => 'የሚቀየርበትንና የሚለወጥበትን አሃድ ይምረጡ',
        ],
    ],

    'time-converter' => [
        'name' => 'የጊዜ መቀየሪያ',
        'title' => 'የጊዜ አሃድ መቀየሪያ፦ ሰከንድ፣ ደቂቃ፣ ሰዓት፣ ቀን፣ ዓመት እና ሌሎችም',
        'description' => 'ቆይታዎችን በናኖ ሰከንድ፣ ሚሊ ሰከንድ፣ ሰከንድ፣ ደቂቃ፣ ሰዓት፣ ቀን፣ ሳምንት፣ ወር፣ ዓመት፣ አስርት ዓመታት እና ምዕተ ዓመታት መካከል ይቀይሩ።',
        'faq' => [
            [
                'question' => 'እዚህ አንድ ወር ወይም አንድ ዓመት ምን ያህል ነው?',
                'answer' => 'አማካይ የግሪጎሪያን ዓመት 365.2425 ቀናት ሲሆን የአንድ ወር ደግሞ የዓመቱ አንድ የአሥራ ሁለተኛው ክፍል ነው፤ ይህም ወደ 30.44 ቀናት ገደማ ነው። ትክክለኛ የቀን መቁጠሪያ ጊዜዎችን ለማግኘት ቀናትን ይጠቀሙ።',
            ],
            [
                'question' => 'የጊዜ ማህተምን ወደ ቀን መቀየር እችላለሁ?',
                'answer' => 'ለዚያ የዩኒክስ ጊዜ ማህተም መቀየሪያን ይጠቀሙ። ይህ መሳሪያ የሚቀይረው የጊዜ ርዝመትን ነው።',
            ],
        ],
        'labels' => [
            'invalid' => 'ቁጥር አይደለም፦ :value',
            'invalid_unit' => 'ያልታወቀ አሃድ፦ :value',
            'unknown_unit' => 'የሚቀየርበትንና የሚለወጥበትን አሃድ ይምረጡ',
        ],
    ],

    'temperature-converter' => [
        'name' => 'የሙቀት መቀየሪያ',
        'title' => 'የሙቀት መቀየሪያ፦ ሴልሲየስ፣ ፋራናይት፣ ኬልቪን እና ራንኪን',
        'description' => 'ሙቀቶችን በሴልሲየስ፣ ፋራናይት፣ ኬልቪን እና ራንኪን መካከል ይቀይሩ።',
        'faq' => [
            [
                'question' => 'ከሴልሲየስ ወደ ፋራናይት ለመቀየር ቀመሩ ምንድን ነው?',
                'answer' => '°F = °C × 9/5 + 32። ለምሳሌ፣ 20 °C ከ 68 °F ጋር እኩል ነው።',
            ],
            [
                'question' => 'አሉታዊ የሙቀት መጠኖችን መቀየር እችላለሁ?',
                'answer' => 'አዎ። ከምልክቱ ጋር ቁጥሩን ያስገቡ፣ ለምሳሌ -40። በ-40 የሴልሺየስ እና የፋራናይት ሚዛኖች ይገናኛሉ።',
            ],
        ],
        'labels' => [
            'invalid' => 'ቁጥር አይደለም: :value',
            'invalid_unit' => 'ያልታወቀ አሃድ: :value',
            'unknown_unit' => 'ለመቀየር ከ እና ወደ የሚሉትን አሃዶች ይምረጡ',
        ],
    ],

    'speed-converter' => [
        'name' => 'የፍጥነት መለወጫ',
        'title' => 'የፍጥነት መለወጫ: ኪሜ/ሰዓት፣ ማይል በሰዓት፣ ሜ/ሰ፣ ኖት እና ማሕ',
        'description' => 'በሰከንድ ሜትር፣ በሰዓት ኪሎሜትር፣ በሰዓት ማይል፣ ኖት፣ በሰከንድ ጫማ እና ማሕ መካከል ፍጥነትን ይቀይሩ።',
        'faq' => [
            [
                'question' => 'ኪሜ/ሰዓትን ወደ ማይል በሰዓት እንዴት እቀይራለሁ?',
                'answer' => 'በ 1.609344 ያካፍሉ። ለምሳሌ፣ 100 ኪሜ/ሰዓት በግምት 62.14 ማይል በሰዓት ነው።',
            ],
            [
                'question' => 'እዚህ ማሕ 1 ምን ፍጥነት ነው?',
                'answer' => '343 ሜ/ሰ፣ በ20 °C ደረቅ አየር ውስጥ ያለው የድምፅ ፍጥነት ነው። ትክክለኛው ዋጋ እንደ ሙቀትና ከፍታ ይለያያል።',
            ],
        ],
        'labels' => [
            'invalid' => 'ቁጥር አይደለም: :value',
            'invalid_unit' => 'ያልታወቀ አሃድ: :value',
            'unknown_unit' => 'ለመቀየር ከ እና ወደ የሚሉትን አሃዶች ይምረጡ',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'የመረጃ ማከማቻ መለወጫ',
        'title' => 'የመረጃ ማከማቻ መለወጫ: ባይት፣ KB፣ MB፣ GB፣ TB እና GiB',
        'description' => 'የፋይልና የዲስክ መጠኖችን በቢት፣ ባይት፣ ኪሎባይት፣ ሜጋባይት፣ ጊጋባይት እና ቴራባይት፣ እንዲሁም በሁለትዮሽ ቅርጾቻቸው KiB፣ MiB፣ GiB እና TiB መካከል ይቀይሩ።',
        'faq' => [
            [
                'question' => 'የእኔ 1 TB ድራይቭ ለምን ወደ 931 GB አካባቢ ያሳያል?',
                'answer' => 'የዲስክ ሰሪዎች አስርዮሽ አሃዶችን (1 TB = 10¹² ባይት) ይጠቀማሉ፤ ብዙ ሲስተሞችም ሁለትዮሽ አሃዶችን (1 TiB = 2⁴⁰ ባይት) ያሳያሉ። 1 TB በግምት 0.909 TiB ሲሆን፣ "931 GB" ተብሎ ይታያል።',
            ],
            [
                'question' => 'በ b እና B መካከል ያለው ልዩነት ምንድን ነው?',
                'answer' => 'ትንሽ b ቢት ሲሆን ትልቅ B ደግሞ ባይት ነው፤ ባይት 8 ቢት ነው። የአውታረ መረብ ፍጥነቶች ብዙውን ጊዜ በቢት ይገለጻሉ።',
            ],
        ],
        'labels' => [
            'invalid' => 'ቁጥር አይደለም: :value',
            'invalid_unit' => 'ያልታወቀ አሃድ: :value',
            'unknown_unit' => 'ለመቀየር ከ እና ወደ የሚሉትን አሃዶች ይምረጡ',
        ],
    ],

    'currency-converter' => [
        'name' => 'የምንዛሪ መቀየሪያ',
        'title' => 'የምንዛሪ መቀየሪያ፦ USD፣ EUR፣ GBP፣ JPY፣ VND እና 60 ምንዛሪዎች',
        'description' => 'የአሜሪካ ዶላር፣ ዩሮ፣ ፓውንድ፣ የን እና የቬትናም ዶንግን ጨምሮ በዓለም 60 ምንዛሪዎች መካከል ገንዘብ ይቀይሩ፤ በየቀኑ በሚዘምኑ የምንዛሪ ተመኖች።',
        'faq' => [
            [
                'question' => 'የምንዛሪ ተመኖች ምን ያህል ጊዜ ይዘምናሉ?',
                'answer' => 'በቀን አንድ ጊዜ። እነዚህ በመግዣ እና በመሸጫ ዋጋ መካከል ያሉ የገበያ አማካይ ተመኖች ናቸው፤ ስለዚህ ባንክዎ ወይም ካርድዎ ትንሽ የተለየ ተመን ሊጠቀም ይችላል።',
            ],
            [
                'question' => 'ልወጣን ማጋራት እችላለሁ?',
                'answer' => 'አዎ። የገጹ አድራሻ መጠኑን እና ምንዛሪዎቹን ስለሚይዝ ዕልባት ማድረግ ወይም ሊንኩን መላክ ይችላሉ።',
            ],
        ],
        'labels' => [
            'amount' => 'መጠን',
            'rate_updated' => 'የገበያ አማካይ ተመን · የዘመነው :date',
            'common_amounts' => 'የተለመዱ መጠኖች',
            'other_currencies' => 'በሌሎች ምንዛሪዎች',
            'invalid' => 'መጠን አይደለም፦ :value',
            'rates_unavailable' => 'የምንዛሪ ተመኖችን መጫን አልተቻለም። ግንኙነትዎን ያረጋግጡ እና እንደገና ይሞክሩ።',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'የEtsy ክፍያ ማስያ',
        'title' => 'የEtsy ክፍያ ማስያ - የEtsy ክፍያዎች፣ ትርፍ እና የእኩል ወጪ ዋጋ',
        'description' => 'የEtsy የዝርዝር፣ የግብይት፣ የክፍያ ሂደት እና የOffsite Ads ክፍያዎችን ያስሉ፣ እንዲሁም በእያንዳንዱ ሽያጭ ላይ ትርፍዎን እና የትርፍ ድርሻዎን ይመልከቱ።',
        'faq' => [
            [
                'question' => 'Etsy በእያንዳንዱ ሽያጭ ምን ምን ክፍያዎችን ያስከፍላል?',
                'answer' => '$0.20 የዝርዝር ክፍያ፣ በእቃው ዋጋ እና በማጓጓዣ ላይ 6.5% የግብይት ክፍያ፣ እና የክፍያ ሂደት ክፍያ፤ ይህም በአሜሪካ 3% + $0.25 ነው። ሽያጩ በማስታወቂያ ሲመጣ Offsite Ads 12% ወይም 15% ይጨምራል።',
            ],
            [
                'question' => 'እንደ ወጪዬ ምን ማስገባት አለብኝ?',
                'answer' => 'እቃው የሚያስወጣዎትን ሁሉ፦ ጥሬ ዕቃዎች፣ ማሸጊያ እና የሚከፍሉትን የፖስታ ክፍያ። የማይመለከቱ ከሆነ ማጓጓዣ ወይም ወጪዎችን 0 ያድርጉ።',
            ],
            [
                'question' => 'የእኩል ወጪ ዋጋ ምንድን ነው?',
                'answer' => 'ሽያጩ ሁሉንም የEtsy ክፍያዎች እና ወጪዎችዎን የሚሸፍንበት ዝቅተኛው የእቃ ዋጋ ነው፤ ስለዚህ ትርፍዎ ዜሮ ይሆናል።',
            ],
            [
                'question' => 'ክፍያዎቹ ሁልጊዜ ትክክለኛ ናቸው?',
                'answer' => 'Etsy ያወጣቸውን መደበኛ ዋጋዎች ይከተላሉ። አንዳንድ አገሮች የቁጥጥር ኦፕሬቲንግ ክፍያ ወይም የምንዛሪ ልውውጥ ክፍያ ይጨምራሉ፣ የሽያጭ ታክስም አልተካተተም፤ ስለዚህ የመጨረሻውን መጠን በEtsy የክፍያ መለያዎ ያረጋግጡ።',
            ],
        ],
        'fields' => [
            'price' => 'የእቃ ዋጋ',
            'shipping' => 'የተከፈለ የማጓጓዣ ክፍያ',
            'costs' => 'የእርስዎ ወጪዎች',
        ],
        'labels' => [
            'order_total' => 'ጠቅላላ የትዕዛዝ መጠን',
            'total_fees' => 'ጠቅላላ ክፍያዎች',
            'of_order' => 'የትዕዛዙ :percent',
            'costs' => 'የእርስዎ ወጪዎች',
            'profit' => 'ትርፍ',
            'margin' => 'የትርፍ ድርሻ',
            'break_even' => 'የእኩል ወጪ ዋጋ',
            'break_even_hint' => 'ኪሳራ የሌለበት ዝቅተኛ ዋጋ',
            'listing_fee' => 'የዝርዝር ክፍያ',
            'transaction_fee' => 'የግብይት ክፍያ',
            'processing_fee' => 'የክፍያ ሂደት',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'የShopify ክፍያ ማስያ',
        'title' => 'የShopify ክፍያ ማስያ - የግብይት ክፍያዎች እና በትዕዛዝ ትርፍ',
        'description' => 'በBasic፣ Grow እና Advanced ዕቅዶች ላይ የShopify Payments የካርድ ክፍያዎችን እና የሶስተኛ ወገን የግብይት ክፍያዎችን ያስሉ፣ እንዲሁም በእያንዳንዱ ትዕዛዝ ትርፍዎን ይመልከቱ።',
        'faq' => [
            [
                'question' => 'Shopify በእያንዳንዱ ሽያጭ ምን ያህል ይወስዳል?',
                'answer' => 'በአሜሪካ ከShopify Payments ጋር የመስመር ላይ ካርድ ክፍያዎች በBasic 2.9% + $0.30፣ በGrow 2.7% + $0.30 እና በAdvanced 2.5% + $0.30 ያስከፍላሉ።',
            ],
            [
                'question' => 'የሶስተኛ ወገን የግብይት ክፍያ ምንድን ነው?',
                'answer' => 'እንደ PayPal ያለ ሌላ የክፍያ አቅራቢ ከተጠቀሙ፣ Shopify ከአቅራቢው የራሱ ክፍያ በተጨማሪ በBasic 2%፣ በGrow 1% እና በAdvanced 0.6% ያስከፍላል።',
            ],
            [
                'question' => 'ወርሃዊ የዕቅድ ዋጋ ተካቷል?',
                'answer' => 'አልተካተተም። ማስያው በእያንዳንዱ ትዕዛዝ ላይ ያሉትን ክፍያዎች ያሳያል። በትዕዛዝ ምን ያህል እንደሚያስወጣ ለማየት ወርሃዊ የዕቅድ ዋጋዎን በትዕዛዞችዎ ብዛት ያካፍሉ።',
            ],
        ],
        'fields' => [
            'price' => 'የእቃ ዋጋ',
            'shipping' => 'የተከፈለ የማጓጓዣ ክፍያ',
            'costs' => 'የእርስዎ ወጪዎች',
        ],
        'labels' => [
            'order_total' => 'ጠቅላላ የትዕዛዝ መጠን',
            'total_fees' => 'ጠቅላላ ክፍያዎች',
            'of_order' => 'የትዕዛዙ :percent',
            'costs' => 'የእርስዎ ወጪዎች',
            'profit' => 'ትርፍ',
            'margin' => 'የትርፍ ህዳግ',
            'break_even' => 'ኪሳራ የማይኖርበት ዋጋ',
            'break_even_hint' => 'ኪሳራ የማይኖርበት ዝቅተኛው ዋጋ',
            'card_fee' => 'የካርድ ክፍያ',
            'third_party_fee' => 'የሶስተኛ ወገን ክፍያ',
            'paypal_fee' => 'የPayPal ክፍያ',
            'gateway_note' => 'የክፍያ አቅራቢዎ የራሱ ክፍያዎች አልተካተቱም።',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay የክፍያ ማስያ',
        'title' => 'eBay የክፍያ ማስያ - የመጨረሻ ዋጋ ክፍያዎች እና ትርፍ',
        'description' => 'የeBay የመጨረሻ ዋጋ ክፍያዎችን፣ የእያንዳንዱ ትዕዛዝ ክፍያን እና የPromoted Listings ወጪዎችን ያስሉ፤ ትርፍዎንና ኪሳራ የማይኖርበትን ዋጋ ይመልከቱ።',
        'faq' => [
            [
                'question' => 'የeBay የመጨረሻ ዋጋ ክፍያ ስንት ነው?',
                'answer' => 'በአሜሪካ ለአብዛኞቹ ምድቦች ገዢው ከሚከፍለው ጠቅላላ መጠን 13.6% ሲሆን እስከ $7,500 ድረስ ነው፤ ከዚያ በላይ ደግሞ 2.35% ነው። አንዳንድ ምድቦች ሌሎች ተመኖችን ይጠቀማሉ፤ ስለዚህ ተመኑን መቀየር ይችላሉ።',
            ],
            [
                'question' => 'የእያንዳንዱ ትዕዛዝ ክፍያ ምንድን ነው?',
                'answer' => '$10 እና ከዚያ በታች ለሆኑ ትዕዛዞች $0.30፣ ለሚበልጡ ትዕዛዞች ደግሞ $0.40።',
            ],
            [
                'question' => 'Promoted Listings እንዴት ይሰላሉ?',
                'answer' => 'የማስታወቂያ ተመንዎን ያስገቡ። ማስያው በትዕዛዙ ጠቅላላ መጠን ላይ ያስከፍለዋል፤ የተስተዋወቀ ሽያጭ የሚሰላው በዚህ መንገድ ነው።',
            ],
            [
                'question' => 'የሽያጭ ታክስ ተካትቷል?',
                'answer' => 'አልተካተተም። eBay በሚሰበስበው የሽያጭ ታክስ ላይም የመጨረሻ ዋጋ ክፍያ ያስከፍላል፤ ስለዚህ እውነተኛ ክፍያዎ በትንሹ ሊበልጥ ይችላል።',
            ],
        ],
        'fields' => [
            'price' => 'የዕቃው ዋጋ',
            'shipping' => 'የተጠየቀ የመላኪያ ክፍያ',
            'costs' => 'የእርስዎ ወጪዎች',
        ],
        'labels' => [
            'order_total' => 'የትዕዛዙ ጠቅላላ',
            'total_fees' => 'ጠቅላላ ክፍያዎች',
            'of_order' => 'የትዕዛዙ :percent',
            'costs' => 'የእርስዎ ወጪዎች',
            'profit' => 'ትርፍ',
            'margin' => 'የትርፍ ህዳግ',
            'break_even' => 'ኪሳራ የማይኖርበት ዋጋ',
            'break_even_hint' => 'ኪሳራ የማይኖርበት ዝቅተኛው ዋጋ',
            'final_value_fee' => 'የመጨረሻ ዋጋ ክፍያ',
            'per_order_fee' => 'የእያንዳንዱ ትዕዛዝ ክፍያ',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal የክፍያ ማስያ',
        'title' => 'PayPal የክፍያ ማስያ - ክፍያዎች እና ምን ያህል መጠየቅ እንዳለብዎ',
        'description' => 'PayPal ከአንድ ክፍያ ምን ያህል እንደሚወስድ ወይም ከክፍያዎች በኋላ ትክክለኛ መጠን ለመቀበል ምን ያህል መጠየቅ እንዳለብዎ ይመልከቱ።',
        'faq' => [
            [
                'question' => 'PayPal ምን ያህል ያስከፍላል?',
                'answer' => 'በአሜሪካ የPayPal Checkout ክፍያዎች 3.49% + $0.49፣ የካርድ ክፍያዎች 2.99% + $0.49፣ የዕቃዎችና አገልግሎቶች ክፍያዎች ደግሞ 2.99% ያስከፍላሉ። ዓለም አቀፍ ክፍያዎች 1.5% ይጨምራሉ።',
            ],
            [
                'question' => 'ትክክለኛ መጠን እንዴት መቀበል እችላለሁ?',
                'answer' => '"የሚጠየቅ መጠን" የሚለውን ይምረጡ እና መቀበል የሚፈልጉትን መጠን ያስገቡ። ካልኩሌተሩ ክፍያዎች ከተቀነሱ በኋላ ያንን መጠን እንዲያገኙ ምን ያህል መጠየቅ እንዳለብዎ ያሰላል።',
            ],
            [
                'question' => 'የትኛውን የክፍያ አይነት ልምረጥ?',
                'answer' => 'በድር ጣቢያዎ ላይ ባለ የPayPal አዝራር ለሚደረጉ ክፍያዎች PayPal Checkout፣ በPayPal በኩል ለሚከፈሉ ካርዶች የካርድ ክፍያ፣ እና ከPayPal መለያ ወደ እርስዎ ለሚላኩ ክፍያዎች ዕቃዎችና አገልግሎቶች ይምረጡ።',
            ],
        ],
        'fields' => [
            'amount' => 'የክፍያ መጠን',
            'target' => 'መቀበል የሚፈልጉት መጠን',
        ],
        'labels' => [
            'payment' => 'ክፍያ',
            'fee' => 'የPayPal ክፍያ',
            'you_receive' => 'የሚቀበሉት',
            'request' => 'የሚጠየቅ መጠን',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'የትርፍ ህዳግ ካልኩሌተር',
        'title' => 'የትርፍ ህዳግ ካልኩሌተር - ህዳግ፣ ማርካፕ እና የመሸጫ ዋጋ',
        'description' => 'ከወጪና ከዋጋ ትርፍ፣ ህዳግ እና ማርካፕ ያሰሉ፣ ወይም ለታለመ ህዳግ ወይም ማርካፕ የመሸጫ ዋጋ ይፈልጉ።',
        'faq' => [
            [
                'question' => 'በህዳግ እና በማርካፕ መካከል ያለው ልዩነት ምንድን ነው?',
                'answer' => 'ህዳግ ትርፍ ከመሸጫ ዋጋ ያለው ድርሻ ነው። ማርካፕ ደግሞ ትርፍ ከወጪ ያለው ድርሻ ነው። በ$40 ተገዝቶ በ$100 የተሸጠ ዕቃ 60% ህዳግ እና 150% ማርካፕ አለው።',
            ],
            [
                'question' => 'ለታለመ ህዳግ ዋጋ እንዴት አገኛለሁ?',
                'answer' => '"ዋጋ ከህዳግ" የሚለውን ይምረጡ እና ወጪውንና የሚፈልጉትን ህዳግ ያስገቡ። ዋጋው ወጪ ÷ (1 − ህዳግ) ነው።',
            ],
            [
                'question' => 'ህዳጉ ለምን 100% ሊሆን አይችልም?',
                'answer' => '100% ህዳግ ማለት ዕቃው ምንም አያስወጣም ማለት ነው፣ ስለዚህ ከእውነተኛ ወጪ ተነስቶ ወደዚያ የሚደርስ ዋጋ የለም።',
            ],
        ],
        'fields' => [
            'cost' => 'ወጪ',
            'price' => 'መሸጫ ዋጋ',
            'margin' => 'የታለመ ህዳግ',
            'markup' => 'የታለመ ማርካፕ',
        ],
        'labels' => [
            'margin_too_high' => 'ህዳጉ ከ100% በታች መሆን አለበት',
            'cost' => 'ወጪ',
            'price' => 'ዋጋ',
            'profit' => 'ትርፍ',
            'margin' => 'ህዳግ',
            'markup' => 'ማርካፕ',
        ],
    ],

    'loan-calculator' => [
        'name' => 'የብድር ማስያ',
        'title' => 'የብድር ማስያ - ወርሃዊ ክፍያ፣ ወለድ እና የመክፈያ ጊዜ',
        'description' => 'የብድር ወርሃዊ ክፍያን፣ ጠቅላላ ወለድን እና ጠቅላላ ወጪን ያስሉ፣ እንዲሁም ተጨማሪ ክፍያዎች ብድሩን እንዴት እንደሚያሳጥሩት ይመልከቱ።',
        'faq' => [
            [
                'question' => 'ወርሃዊ ክፍያ እንዴት ይሰላል?',
                'answer' => 'መደበኛውን የአሞርታይዜሽን ቀመር ይጠቀማል፦ ክፍያ = P × r ÷ (1 − (1 + r)^−n)፣ እዚህ P የብድሩ መጠን፣ r ወርሃዊ ተመን (ዓመታዊ ተመን ÷ 12) እና n የወራት ብዛት ነው።',
            ],
            [
                'question' => 'ተጨማሪ ወርሃዊ ክፍያ ምን ያደርጋል?',
                'answer' => 'እያንዳንዱ ተጨማሪ መጠን በቀጥታ ወደ ዋናው ገንዘብ ይገባል፣ ስለዚህ በየወሩ የሚጠራቀመው ወለድ ይቀንሳል። ብድሩ ቶሎ ይጠናቀቃል፣ በጠቅላላውም ያነሰ ያስወጣል።',
            ],
            [
                'question' => 'ክፍያዎችን፣ ኢንሹራንስን ወይም ታክስን ያካትታል?',
                'answer' => 'አያካትትም። ዋና ገንዘብንና በቋሚ ተመን የሚሰላ ወለድን ብቻ ይሸፍናል። የብድር ክፍያዎችን፣ ኢንሹራንስን ወይም የንብረት ታክስን ለየብቻ ይጨምሩ።',
            ],
            [
                'question' => 'የወለድ ተመኑ 0% ቢሆንስ?',
                'answer' => 'የብድሩ መጠን በወራት ብዛት ብቻ ይካፈላል፣ ምንም ወለድም አይታሰብም።',
            ],
        ],
        'fields' => [
            'amount' => 'የብድር መጠን',
            'rate' => 'ዓመታዊ የወለድ ተመን',
            'term_years' => 'የብድር ጊዜ (ዓመታት)',
            'term_months' => 'የብድር ጊዜ (ወራት)',
            'extra' => 'ተጨማሪ ወርሃዊ ክፍያ',
        ],
        'labels' => [
            'term_required' => 'ቢያንስ 1 ወር የብድር ጊዜ ያስገቡ',
            'term_too_long' => 'የብድር ጊዜ ቢበዛ 100 ዓመት ሊሆን ይችላል',
            'monthly_payment' => 'ወርሃዊ ክፍያ',
            'includes_extra' => ':amount ተጨማሪ ያካትታል',
            'total_interest' => 'ጠቅላላ ወለድ',
            'of_total' => 'ከጠቅላላ ክፍያው :percent',
            'interest_saved' => 'በ:amount ያነሰ ወለድ',
            'total_paid' => 'ጠቅላላ የተከፈለ',
            'payoff_time' => 'የመክፈያ ጊዜ',
            'payments' => ':count ወርሃዊ ክፍያዎች',
            'time_saved' => 'በ:time ቀደም ብሎ',
            'principal' => 'የብድር መጠን',
            'interest' => 'ወለድ',
            'note' => 'ቋሚ የወለድ ተመን፣ ወርሃዊ ክፍያዎች እና ምንም ክፍያ እንደሌለ ይገምታል።',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'የሞርጌጅ ማስያ',
        'title' => 'የሞርጌጅ ማስያ - ወርሃዊ ክፍያ ከታክስና ኢንሹራንስ ጋር',
        'description' => 'ከቤት ዋጋ፣ ቅድሚያ ክፍያ፣ ተመን እና የጊዜ ርዝመት ወርሃዊ የሞርጌጅ ክፍያዎን ያስሉ፣ የንብረት ታክስ፣ ኢንሹራንስ እና የHOA ክፍያን ጨምሮ።',
        'faq' => [
            [
                'question' => 'ወርሃዊ ክፍያው ምን ምን ያካትታል?',
                'answer' => 'የብድሩ ዋና ገንዘብና ወለድ፣ እንዲሁም የዓመታዊ የንብረት ታክስና የቤት ኢንሹራንስ አንድ አሥራ ሁለተኛ፣ እና ማንኛውም ወርሃዊ የHOA ክፍያ።',
            ],
            [
                'question' => 'ምን ያህል ቅድሚያ ክፍያ ያስፈልገኛል?',
                'answer' => 'እንደ አበዳሪው እና እንደ ብድሩ ዓይነት ይለያያል። 20% የተለመደ ነው ምክንያቱም ብዙውን ጊዜ የግል ሞርጌጅ ኢንሹራንስን (PMI) ያስቀራል፣ ነገር ግን ብዙ ብድሮች ያነሰ ይቀበላሉ።',
            ],
            [
                'question' => 'PMI ተካትቷል?',
                'answer' => 'አልተካተተም። ቅድሚያ ክፍያዎ ከ20% በታች ከሆነ አበዳሪዎ PMI ሊጨምር ይችላል። ለማካተት ዓመታዊ ወጪውን በቤት ኢንሹራንስ መስክ ውስጥ ይጨምሩ።',
            ],
            [
                'question' => 'ተለዋዋጭ ተመን ላላቸው ሞርጌጆች ይሠራል?',
                'answer' => 'ለጠቅላላው የብድር ጊዜ ቋሚ ወለድ መጠን ይወስዳል። ተለዋዋጭ ወለድ ላለው ብድር ደግሞ ለአሁኑ የወለድ መጠን ብቻ የሚከፈለውን ክፍያ ያሳያል።',
            ],
        ],
        'fields' => [
            'price' => 'የቤት ዋጋ',
            'down_payment' => 'የቅድሚያ ክፍያ',
            'rate' => 'ዓመታዊ የወለድ መጠን',
            'term_years' => 'የብድር ጊዜ (ዓመታት)',
            'property_tax' => 'ዓመታዊ የንብረት ግብር',
            'insurance' => 'ዓመታዊ የቤት ኢንሹራንስ',
            'hoa' => 'ወርሃዊ የHOA ክፍያ',
        ],
        'labels' => [
            'down_payment_too_high' => 'የቅድሚያ ክፍያው ቢበዛ 100% ሊሆን ይችላል',
            'term_required' => 'ቢያንስ የ1 ዓመት የብድር ጊዜ ያስገቡ',
            'monthly_payment' => 'ወርሃዊ ክፍያ',
            'principal_interest' => 'ዋና ገንዘብ እና ወለድ',
            'of_payment' => 'ከክፍያው :percent',
            'loan_amount' => 'የብድር መጠን',
            'down_payment_amount' => 'የቅድሚያ ክፍያ :amount',
            'total_interest' => 'ጠቅላላ ወለድ',
            'over_term' => 'በ:count ወርሃዊ ክፍያዎች',
            'property_tax' => 'የንብረት ግብር',
            'insurance' => 'የቤት ኢንሹራንስ',
            'hoa' => 'የHOA ክፍያ',
            'taxes_fees' => 'ግብር፣ ኢንሹራንስ እና HOA',
            'note' => 'ቋሚ የወለድ መጠን ይወስዳል። PMI እና የመዝጊያ ወጪዎች አልተካተቱም።',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'የተዋሃደ ወለድ ማስያ',
        'title' => 'የተዋሃደ ወለድ ማስያ - የቁጠባ እና የኢንቨስትመንት ዕድገት',
        'description' => 'መነሻ ገንዘብ እና ወርሃዊ መዋጮዎች በተዋሃደ ወለድ እንዴት እንደሚያድጉ ይመልከቱ፤ በዓመት፣ በሩብ ዓመት፣ በወር ወይም በቀን ሊዋሃድ ይችላል።',
        'faq' => [
            [
                'question' => 'የተዋሃደ ወለድ ምንድን ነው?',
                'answer' => 'ወደ ቀሪ ሂሳብዎ የሚጨመር እና ከዚያ ራሱ ወለድ የሚያስገኝ ወለድ ነው። በጊዜ ሂደት በወለድ ላይ የሚገኘው ወለድ ከተቀማጩ ገንዘብ በበለጠ ፍጥነት ያድጋል።',
            ],
            [
                'question' => 'የማዋሃድ ድግግሞሽ ምን ይቀይራል?',
                'answer' => 'ወለድ ምን ያህል ጊዜ እንደሚጨመር ይወስናል። ብዙ ጊዜ በተጨመረ ቁጥር በተመሳሳይ የወለድ መጠን ብዙ ያገኛሉ፤ በወር የሚዋሃድ 7% በዓመት ውጤታማ 7.23% ነው።',
            ],
            [
                'question' => 'መዋጮዎች መቼ ይጨመራሉ?',
                'answer' => 'በእያንዳንዱ ወር መጨረሻ። ከዚያ እያንዳንዱ መዋጮ ለቀሩት ወራት ወለድ ያገኛል።',
            ],
            [
                'question' => 'ግብርን ወይም የዋጋ ግሽበትን ያካትታል?',
                'answer' => 'አያካትትም። ውጤቱ ከግብር፣ ከክፍያዎች እና ከዋጋ ግሽበት በፊት ያለው ቀሪ ሂሳብ ነው።',
            ],
        ],
        'fields' => [
            'principal' => 'መነሻ ገንዘብ',
            'contribution' => 'ወርሃዊ መዋጮ',
            'rate' => 'ዓመታዊ የወለድ መጠን',
            'years' => 'ዓመታት',
        ],
        'labels' => [
            'years_too_long' => 'ቢበዛ 100 ዓመት ያስገቡ',
            'final_balance' => 'የመጨረሻ ቀሪ ሂሳብ',
            'interest_earned' => 'የተገኘ ወለድ',
            'of_balance' => 'ከመጨረሻው ቀሪ ሂሳብ :percent',
            'total_contributions' => 'ጠቅላላ መዋጮዎች',
            'effective_rate' => 'ውጤታማ ዓመታዊ ተመን',
            'effective_rate_hint' => 'ድርብ ወለድን ጨምሮ ያለው ተመን',
            'principal' => 'መነሻ መጠን',
            'contributions' => 'ወርሃዊ መዋጮዎች',
            'interest' => 'ወለድ',
            'note' => 'መዋጮዎች በየወሩ መጨረሻ ላይ ይጨመራሉ። ግብር፣ ክፍያዎች እና የዋጋ ግሽበት አይካተቱም።',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'የቁጠባ ግብ ማስያ',
        'title' => 'የቁጠባ ግብ ማስያ - በየወሩ ምን ያህል መቆጠብ እንዳለብዎ',
        'description' => 'በተወሰነ የጊዜ ገደብ ውስጥ የቁጠባ ግብዎ ላይ ለመድረስ በየወሩ ምን ያህል መቆጠብ እንዳለብዎ ይወቁ፤ ያለዎትን ቁጠባ እና የሚያስገኘውን ወለድ ጨምሮ።',
        'faq' => [
            [
                'question' => 'ወርሃዊው ተቀማጭ እንዴት ይሰላል?',
                'answer' => 'አሁን ያለዎት ቁጠባ እስከ ገደቡ ድረስ በወለድ ያድጋል። ማስያው የቀረውን የግቡን ክፍል የሚሸፍነውን እኩል ወርሃዊ ተቀማጭ ያገኛል፤ እነዚህ ተቀማጮች የሚያስገኙትን ወለድም ጨምሮ።',
            ],
            [
                'question' => 'ወለድ ባይኖረኝስ?',
                'answer' => '0% ያስገቡ። ከዚያ ወርሃዊው ተቀማጭ አሁንም የሚያስፈልገው መጠን ለወራት ብዛት ሲካፈል የሚገኘው ነው።',
            ],
            [
                'question' => 'ወርሃዊው ተቀማጭ ለምን 0 ሆነ?',
                'answer' => 'አሁን ያለዎት ቁጠባ በሚያስገኘው ወለድ ብቻ ግቡ ላይ ይደርሳል፤ ስለዚህ ምንም ተቀማጭ አያስፈልግም።',
            ],
        ],
        'fields' => [
            'goal' => 'የቁጠባ ግብ',
            'current' => 'አሁን ያለ ቁጠባ',
            'rate' => 'ዓመታዊ የወለድ ተመን',
            'years' => 'ግቡ ላይ ለመድረስ የሚወስደው ዓመታት',
        ],
        'labels' => [
            'years_required' => 'ቢያንስ 1 ዓመት ያስገቡ',
            'years_too_long' => 'ቢበዛ 100 ዓመት ያስገቡ',
            'monthly_deposit' => 'ወርሃዊ ተቀማጭ',
            'for_months' => 'ለ:count ወራት',
            'total_deposits' => 'ጠቅላላ ተቀማጮች',
            'interest_earned' => 'የተገኘ ወለድ',
            'final_balance' => 'የመጨረሻ ቀሪ ሂሳብ',
            'reached_without_deposits' => 'አሁን ያለዎት ቁጠባ ብቻውን ግቡ ላይ ይደርሳል',
            'current' => 'አሁን ያለ ቁጠባ',
            'deposits' => 'ወርሃዊ ተቀማጮች',
            'interest' => 'ወለድ',
            'note' => 'ወለድ በየወሩ ይደመራል፤ ተቀማጮችም በየወሩ መጨረሻ ላይ ይደረጋሉ።',
        ],
    ],

    'roi-calculator' => [
        'name' => 'የROI ማስያ',
        'title' => 'የROI ማስያ - የኢንቨስትመንት ትርፍ እና ዓመታዊ ROI',
        'description' => 'ከኢንቨስት የተደረገው መጠን፣ ከተመለሰው መጠን እና ከቆየበት ጊዜ የኢንቨስትመንት ተመላሽን፣ ትርፉን ወይም ኪሳራውን እና ዓመታዊ ROI ያስሉ።',
        'faq' => [
            [
                'question' => 'ROI እንዴት ይሰላል?',
                'answer' => 'ROI = (የተመለሰው መጠን − ኢንቨስት የተደረገው መጠን) ÷ ኢንቨስት የተደረገው መጠን። 10,000 ኢንቨስት ተደርጎ 15,000 ቢመለስ ROI 50% ይሆናል።',
            ],
            [
                'question' => 'ዓመታዊ ROI ምንድን ነው?',
                'answer' => 'ተመሳሳይ ውጤት የሚሰጥ ዓመታዊ የዕድገት ተመን ሲሆን CAGR ተብሎም ይጠራል፦ (የተመለሰ ÷ ኢንቨስት የተደረገ)^(1 ÷ ዓመታት) − 1። ለተለያየ ጊዜ የቆዩ ኢንቨስትመንቶችን ለማወዳደር ያስችልዎታል።',
            ],
            [
                'question' => 'ROI አሉታዊ ሊሆን ይችላል?',
                'answer' => 'አዎ። ከገባው ገንዘብ ያነሰ መልሰው ካገኙ ROI አሉታዊ ይሆናል፤ እንዲሁም ያጡትን መጠን በመቶኛ ያሳያል።',
            ],
        ],
        'fields' => [
            'invested' => 'የተዋለ ገንዘብ መጠን',
            'returned' => 'የተመለሰ ገንዘብ መጠን',
            'years' => 'የተያዘባቸው ዓመታት',
        ],
        'labels' => [
            'invested_required' => 'የተዋለውን ገንዘብ መጠን ያስገቡ',
            'roi' => 'ROI',
            'gain' => 'ትርፍ',
            'annualized_roi' => 'ዓመታዊ ROI',
            'annualized_hint' => 'ለማየት የተያዘባቸውን ዓመታት ያስገቡ',
            'multiple' => 'የገንዘብ ብዜት',
            'returned' => 'የተመለሰ ገንዘብ መጠን',
            'invested' => 'የተዋለ ገንዘብ መጠን',
        ],
    ],

    'virtual-piano' => [
        'name' => 'ምናባዊ ፒያኖ',
        'title' => 'ምናባዊ ፒያኖ - ፒያኖን በኮምፒውተር ኪቦርድዎ በመስመር ላይ ይጫወቱ',
        'description' => 'ፒያኖን በአሳሽዎ ውስጥ በማውስ፣ በንክኪ፣ በኮምፒውተር ኪቦርድ ወይም በMIDI ኪቦርድ ይጫወቱ፤ የሚጫወቱትን የእያንዳንዱን ኖት እና ኮርድ ስም ይመልከቱ።',
        'faq' => [
            [
                'question' => 'ፒያኖን የሚጫወቱት የኮምፒውተር ቁልፎች የትኞቹ ናቸው?',
                'answer' => 'A፣ S፣ D፣ F፣ G፣ H፣ J፣ K፣ L እና ; ነጫጭ ቁልፎችን ይጫወታሉ፤ W፣ E፣ T፣ Y፣ U፣ O እና P ደግሞ ጥቁር ቁልፎችን ይጫወታሉ። Z እና X ኦክታቭን ወደ ታች እና ወደ ላይ ያንቀሳቅሳሉ።',
            ],
            [
                'question' => 'አንዳንድ ኮርዶች ከኮምፒውተር ኪቦርዴ የማይሰሙት ለምንድን ነው?',
                'answer' => 'ብዙ የኮምፒውተር ኪቦርዶች የተወሰኑ የሦስት ወይም ከዚያ በላይ ቁልፎችን ጥምረት በአንድ ጊዜ መመዝገብ አይችሉም። ንክኪ ወይም የMIDI ኪቦርድ እንዲህ ያለ ገደብ የለውም።',
            ],
            [
                'question' => 'እውነተኛ ዲጂታል ፒያኖ ማገናኘት እችላለሁ?',
                'answer' => 'አዎ፣ USB ወይም ብሉቱዝ MIDI ካለው እና አሳሽዎ Web MIDIን የሚደግፍ ከሆነ፣ ለምሳሌ Chrome፣ Edge እና Firefox። አሳሹ ካልደገፈው የማገናኛ ቁልፉ ይደበቃል።',
            ],
        ],
        'labels' => [
            'keyboard' => 'የፒያኖ ኪቦርድ',
            'playing' => 'እየተጫወቱ ነው',
            'octave' => 'የኮምፒውተር ቁልፎች የሚጀምሩት ከ',
            'octave_down' => 'አንድ ኦክታቭ ወደ ታች',
            'octave_up' => 'አንድ ኦክታቭ ወደ ላይ',
            'connect_midi' => 'MIDI ኪቦርድ አገናኝ',
            'midi_connected' => 'ተገናኝቷል፦ :name',
            'midi_none' => 'ምንም MIDI ኪቦርድ አልተገኘም። አንድ ያስሩ፤ በራሱ ይገናኛል።',
            'midi_denied' => 'አሳሹ የMIDI መዳረሻን አግዷል። በጣቢያው ቅንብሮች ውስጥ ይፍቀዱና እንደገና ይሞክሩ።',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'የፒያኖ ኮርድ አግኚ',
        'title' => 'የፒያኖ ኮርድ አግኚ - ኮርዶች፣ ኖቶች እና ኢንቨርሽኖች',
        'description' => 'ማንኛውንም ኮርድ የሚሠሩት የፒያኖ ቁልፎች የትኞቹ እንደሆኑ ይመልከቱ። ኖቶቹን፣ የኮርድ ምልክቱን እና ድምፁን ለማግኘት ሩት፣ የኮርድ ዓይነት እና ኢንቨርሽን ይምረጡ።',
        'faq' => [
            [
                'question' => 'ኢንቨርሽን ምንድን ነው?',
                'answer' => 'ከታች የተለየ ኖት ያለው ያው ኮርድ ነው። C ሜጀር በሩት ፖዚሽን C–E–G ነው፤ በመጀመሪያ ኢንቨርሽን E–G–C፣ በሁለተኛ ኢንቨርሽን ደግሞ G–C–E ነው።',
            ],
            [
                'question' => 'በC/E ውስጥ ያለው ሰረዝ ምን ማለት ነው?',
                'answer' => 'ከሰረዙ በኋላ ያለው ፊደል ዝቅተኛው ኖት ነው። C/E ከታች E ያለው C ሜጀር ኮርድ ሲሆን ይህም የመጀመሪያው ኢንቨርሽኑ ነው።',
            ],
            [
                'question' => 'አንድ ጥቁር ቁልፍ በአንድ ኮርድ D♭ በሌላ ደግሞ C♯ የሚባለው ለምንድን ነው?',
                'answer' => 'ያው ቁልፍ ነው። ስሙ በኮርዱ ላይ ይወሰናል፤ ምክንያቱም እያንዳንዱ የኮርድ ኖት የራሱን ፊደል ይጠቀማል። አግኚው ጥቂት ሻርፕ እና ፍላት የሚፈልገውን የሩት ስም ይመርጣል።',
            ],
        ],
        'labels' => [
            'keyboard' => 'ፒያኖ ኪቦርድ',
            'inversion_missing' => 'ይህ ኮርድ እዚህ ሦስተኛ ኢንቨርሽን የለውም፤ ስለዚህ ሁለተኛው ኢንቨርሽን ታይቷል።',
            'play_chord' => 'ኮርዱን ተጫወት',
            'play_notes' => 'አንድ ኖት በአንድ ጊዜ',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'የፒያኖ ስኬል አግኚ',
        'title' => 'የፒያኖ ስኬል አግኚ - ስኬሎች፣ ኖቶች እና የጣት አጠቃቀም',
        'description' => 'የሜጀር፣ ማይነር፣ ፔንታቶኒክ፣ ብሉዝ እና ሞዳል ስኬሎችን ቁልፎች፣ ኖቶች እና የጣት ቁጥሮች በፒያኖ ላይ ይመልከቱ፤ እያንዳንዱ ሲጫወት ይስሙ።',
        'faq' => [
            [
                'question' => 'የጣት ቁጥሮች ምን ማለት ናቸው?',
                'answer' => 'ሁለቱም እጆች ከአውራ ጣት ይቆጥራሉ፦ 1 አውራ ጣት፣ 2 ጠቋሚ ጣት፣ 3 የመሃል ጣት፣ 4 የቀለበት ጣት፣ 5 ትንሿ ጣት ነው።',
            ],
            [
                'question' => 'ይህ ብቻ ነው ትክክለኛው የጣት አጠቃቀም?',
                'answer' => 'አይደለም። ለአንድ ኦክታቭ ወደ ላይ ሲወጣ በሰፊው የሚሰጥ የጣት አጠቃቀም ነው፤ ለመውረድ በተቃራኒው ይጫወቱት። መምህራንና መጻሕፍት በአንዳንድ ስኬሎች ይለያያሉ፤ ረዘም ያሉ ሩጫዎችም በከፍተኛው ኖት ላይ ያለውን ጣት ይቀይራሉ።',
            ],
            [
                'question' => 'በማይነር ስኬሎች መካከል ያለው ልዩነት ምንድን ነው?',
                'answer' => 'ናቹራል ማይነር የቁልፍ ምልክቱን ኖቶች ይጠቀማል። ሃርሞኒክ ማይነር 7ኛውን ኖት ያሳድጋል። ሜሎዲክ ማይነር 6ኛውን እና 7ኛውን ያሳድጋል፤ በተለምዶ ወደ ላይ ሲወጣ እንደዚያ፣ ሲወርድ ደግሞ እንደ ናቹራል ማይነር ይጫወታል። እዚህ በሁለቱም አቅጣጫ እኩል ይጫወታል።',
            ],
        ],
        'labels' => [
            'keyboard' => 'የፒያኖ ኪቦርድ',
            'notes' => 'ኖታዎች',
            'degrees' => 'ደረጃዎች',
            'finger_numbers' => '1 አውራ ጣት ሲሆን 5 ደግሞ small ጣት (ትንሹ ጣት) ነው።',
            'no_fingering' => 'የጣት አጠቃቀም ለሜጀር፣ ለተፈጥሯዊ ማይነር እና ለሃርሞኒክ ማይነር ስኬሎች ይታያል።',
            'play_scale' => 'ስኬሉን አጫውት',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'የፒያኖ ኖታ መለማመጃ',
        'title' => 'የፒያኖ ኖታ መለማመጃ - የሙዚቃ ኖታ ማንበብ ተለማመዱ',
        'description' => 'የፒያኖ ኖታዎችን ማንበብ ይማሩ። በትሬብል ወይም ባስ ስታፍ ላይ ኖታ ይመልከቱ፣ ቁልፉን ይጫኑ እና ትክክለኛነትዎን እና ተከታታይ ድሎችዎን ይከታተሉ።',
        'faq' => [
            [
                'question' => 'ውጤቱ እንዴት ይቆጠራል?',
                'answer' => 'ለእያንዳንዱ ኖታ የመጀመሪያ ሙከራዎ ብቻ ይቆጠራል። ፍንጭ መጠቀም እንደ ስህተት ይቆጠራል፣ ኖታን መዝለል ደግሞ ውጤቱን አይለውጥም።',
            ],
            [
                'question' => 'ኦክታቭ ይጠቅማል?',
                'answer' => 'አዎ። በስታፍ ላይ ያለው እያንዳንዱ ቦታ አንድ ትክክለኛ ቁልፍ ነው፣ ስለዚህ ትክክለኛው ፊደል በሌላ ኦክታቭ ከሆነ ስህተት ይባላል። መንገድዎን እንዲያገኙ በኪቦርዱ ላይ ያለው እያንዳንዱ C ተሰይሟል።',
            ],
            [
                'question' => 'በራሴ ፒያኖ መመለስ እችላለሁ?',
                'answer' => 'አዎ፣ በMIDI የተገናኘ ዲጂታል ፒያኖ እና MIDIን በሚደግፍ እንደ Chrome፣ Edge ወይም Firefox ያለ አሳሽ ካለዎት ይቻላል።',
            ],
        ],
        'labels' => [
            'keyboard' => 'የፒያኖ ኪቦርድ',
            'staff' => 'አንድ የሚነበብ ኖታ ያለው ስታፍ',
            'prompt' => 'ይህ ኖታ የትኛው ቁልፍ ነው?',
            'correct_answer' => 'ትክክል ነው፣ :note ነው',
            'wrong_answer' => 'ይህ :note ነበር። እንደገና ይሞክሩ።',
            'score' => 'የመጀመሪያ ሙከራ',
            'accuracy' => 'ትክክለኛነት',
            'streak' => 'ተከታታይ ድል',
            'best_streak' => 'ከፍተኛ ተከታታይ ድል',
            'hint' => 'ቁልፉን አሳይ',
            'skip' => 'ዝለል',
            'reset' => 'እንደገና ጀምር',
            'connect_midi' => 'MIDI ኪቦርድ አገናኝ',
            'midi_connected' => 'ተገናኝቷል፦ :name',
            'midi_none' => 'ምንም MIDI ኪቦርድ አልተገኘም። አንዱን ሲሰኩ በራሱ ይገናኛል።',
            'midi_denied' => 'አሳሹ የMIDI መዳረሻን ከልክሏል። በጣቢያው ቅንብሮች ውስጥ ፈቅደው እንደገና ይሞክሩ።',
        ],
    ],

    'metronome' => [
        'name' => 'ሜትሮኖም',
        'title' => 'የመስመር ላይ ሜትሮኖም - ነጻ BPM ክሊክ ከታፕ ቴምፖ ጋር',
        'description' => 'ከ30 እስከ 250 BPM ባለው የመስመር ላይ ሜትሮኖም ወጥ ጊዜን ይጠብቁ፤ የመጀመሪያው ምት አጽንዖት ያለው ሲሆን ንዑስ ክፍፍሎች እና ታፕ ቴምፖ አሉት።',
        'faq' => [
            [
                'question' => 'BPM ምን ማለት ነው?',
                'answer' => 'በደቂቃ የሚሆኑ ምቶች (Beats per minute)። በ60 BPM በየሰከንዱ አንድ ምት ሲኖር፣ በ120 BPM ደግሞ ሁለት ምቶች አሉ።',
            ],
            [
                'question' => 'የዘፈንን ቴምፖ እንዴት አገኛለሁ?',
                'answer' => 'በእያንዳንዱ ምት ላይ ታፕ ይጫኑ። ከጥቂት ታፖች በኋላ ሜትሮኖሙ አማካይ ቴምፖውን ያሳያል። እንደገና ለመጀመር ሁለት ሰከንድ ይጠብቁ።',
            ],
            [
                'question' => 'በምን ቴምፖ መለማመድ አለብኝ?',
                'answer' => 'ምንም ስህተት በማይፈጽሙበት ፍጥነት ይጀምሩ፣ ቀርፋፋ ቢመስልም። ክፍሉን ደጋግመው ያለስህተት መጫወት ሲችሉ ከ2 እስከ 5 BPM ይጨምሩ።',
            ],
        ],
        'labels' => [
            'tempo' => 'ጊዜ (ቴምፖ)',
            'slower' => 'በ1 BPM ቀርፋፋ',
            'faster' => 'በ1 BPM ፈጣን',
            'start' => 'ጀምር',
            'stop' => 'አቁም',
            'tap' => 'ቴምፖ በመንካት አስተካክል',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'የመቶኛ ማስያ',
        'title' => 'የመቶኛ ማስያ - የቁጥር መቶኛ፣ ጭማሪ እና ቅናሽ',
        'description' => 'የአንድ ቁጥር መቶኛን፣ አንድ ቁጥር የሌላው ስንት መቶኛ እንደሆነ፣ የመቶኛ ለውጥን ወይም ከቅናሽ ወይም ከጭማሪ በኋላ ያለውን ዋጋ ያስሉ።',
        'faq' => [
            [
                'question' => 'የአንድ ቁጥር መቶኛን እንዴት አሰላለሁ?',
                'answer' => 'ቁጥሩን በመቶኛው ያባዙና በ100 ያካፍሉ። የ150 20% ማለት 150 × 20 ÷ 100 = 30 ነው።',
            ],
            [
                'question' => 'የመቶኛ ጭማሪን እንዴት አሰላለሁ?',
                'answer' => 'አሮጌውን ቁጥር ከአዲሱ ይቀንሱ፣ በአሮጌው ቁጥር ያካፍሉ እና በ100 ያባዙ። ከ80 ወደ 100 (100 − 80) ÷ 80 × 100 = 25% ነው።',
            ],
            [
                'question' => 'የ20% ጭማሪ ተከትሎ የ20% ቅናሽ ወደ መጀመሪያው ቁጥር የማይመልሰው ለምንድን ነው?',
                'answer' => 'እያንዳንዱ መቶኛ የሚወሰደው ከተለያየ ቁጥር ነው። 100 ሲደመር 20% 120 ነው፣ የ120 20% ደግሞ 24 ነው፣ ስለዚህ የሚደርሱት 96 ላይ ነው።',
            ],
        ],
        'fields' => [
            'percent' => 'መቶኛ',
            'number' => 'ቁጥር',
            'part' => 'ክፍል',
            'whole' => 'ሙሉ',
            'from_value' => 'አሮጌ ቁጥር',
            'to_value' => 'አዲስ ቁጥር',
        ],
        'labels' => [
            'result' => 'ውጤት',
            'remaining' => 'ቀሪ',
            'increase' => 'ጭማሪ',
            'decrease' => 'ቅናሽ',
            'difference' => 'ልዩነት',
            'added' => 'የተጨመረ',
            'saved' => 'የተቀነሰ',
            'percent' => 'መቶኛ',
            'number' => 'ቁጥር',
            'part' => 'ክፍል',
            'whole' => 'ሙሉ',
            'from_value' => 'አሮጌ ቁጥር',
            'to_value' => 'አዲስ ቁጥር',
            'formula' => 'ቀመር',
            'whole_required' => 'ሙሉው 0 መሆን አይችልም',
            'from_required' => 'አሮጌው ቁጥር 0 መሆን አይችልም',
        ],
    ],

    'age-calculator' => [
        'name' => 'የዕድሜ ማስያ',
        'title' => 'የዕድሜ ማስያ - ትክክለኛ ዕድሜ በዓመት፣ በወር እና በቀን',
        'description' => 'ከተወለዱበት ቀን ጀምሮ ትክክለኛ ዕድሜዎን በዓመት፣ በወር እና በቀን ያግኙ፣ እንዲሁም የኖሩባቸውን ጠቅላላ ቀናት እና እስከሚቀጥለው ልደትዎ ያለውን ጊዜ ይመልከቱ።',
        'faq' => [
            [
                'question' => 'ዕድሜ እንዴት ይሰላል?',
                'answer' => 'ከተወለዱበት ቀን ጀምሮ ሙሉ ዓመታትን፣ ከዚያ ሙሉ ወራትን፣ ከዚያም የቀሩትን ቀናት ይቆጥራል። የመዝለቂያ ዓመታትና የወራት የተለያየ ርዝመት ግምት ውስጥ ይገባሉ።',
            ],
            [
                'question' => 'በሌላ ቀን ዕድሜዬን ማወቅ እችላለሁ?',
                'answer' => 'አዎ። ሁለተኛውን ቀን ከተወለዱበት ቀን በኋላ ወዳለ ማንኛውም ቀን፣ ያለፈም ሆነ የወደፊት፣ ይቀይሩ።',
            ],
            [
                'question' => 'በ29 የካቲት ቢወለዱስ?',
                'answer' => '29 የካቲት በሌለባቸው ዓመታት ይህ ማስያ ልደትዎን በ28 የካቲት ይቆጥራል።',
            ],
        ],
        'fields' => [
            'birth_date' => 'የትውልድ ቀን',
            'on_date' => 'በዚህ ቀን ያለ ዕድሜ',
        ],
        'labels' => [
            'age' => 'ዕድሜ',
            'next_birthday' => 'እስከ ቀጣዩ የልደት ቀን ያለው ጊዜ',
            'born_on' => 'የተወለዱበት ቀን',
            'total_months' => 'ጠቅላላ ወራት',
            'total_weeks' => 'ጠቅላላ ሳምንታት',
            'total_days' => 'ጠቅላላ ቀናት',
            'total_hours' => 'ጠቅላላ ሰዓታት',
            'next_age' => 'በቀጣዩ የልደት ቀን ላይ ያለ ዕድሜ',
            'date_required' => 'ሁለቱንም ቀናት ያስገቡ',
            'birth_after' => 'የትውልድ ቀን ከሌላው ቀን በፊት መሆን አለበት',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI ማስያ',
        'title' => 'BMI ማስያ - የሰውነት ብዛት መለኪያ (BMI) በኪ.ግ ወይም በፓውንድ',
        'description' => 'ከቁመትና ከክብደት የሰውነት ብዛት መለኪያዎን (BMI) ያስሉ፣ ምድቡን ይመልከቱ እና ለቁመትዎ ተስማሚ የሆነውን የክብደት ክልል ይወቁ።',
        'faq' => [
            [
                'question' => 'BMI እንዴት ይሰላል?',
                'answer' => 'BMI ማለት ክብደትዎ በኪሎግራም ሲካፈል በቁመትዎ በሜትር ካሬ ነው። 65 ኪ.ግ እና 1.70 ሜትር ቢሆን 65 ÷ (1.70 × 1.70) = 22.5 ይሆናል።',
            ],
            [
                'question' => 'የትኞቹን ምድቦች ልምረጥ?',
                'answer' => 'የWHO ምድቦች በዓለም አቀፍ ደረጃ ጥቅም ላይ ይውላሉ። የእስያ-ፓሲፊክ ምድቦች ከመጠን በላይ ክብደትን ከ23 እና ውፍረትን ከ25 ይጀምራሉ፤ ምክንያቱም በብዙ የእስያ ሕዝቦች ውስጥ የጤና አደጋዎች በዝቅተኛ BMI ይታያሉ።',
            ],
            [
                'question' => 'BMI ለሁሉም ሰው ትክክል ነው?',
                'answer' => 'አይደለም። ጡንቻን ከስብ መለየት ስለማይችል ለአትሌቶችና ለአረጋውያን ሊያሳስት ይችላል። ለእርግዝና የታሰበ አይደለም፤ ልጆችም ለዕድሜያቸውና ለፆታቸው የሚስማማ ሰንጠረዥ ያስፈልጋቸዋል። ጤናዎን በትክክል ሊገመግም የሚችለው ሐኪም ነው።',
            ],
        ],
        'fields' => [
            'height_cm' => 'ቁመት (ሴ.ሜ)',
            'weight_kg' => 'ክብደት (ኪ.ግ)',
            'height_ft' => 'ቁመት (ጫማ)',
            'height_in' => 'ቁመት (ኢንች)',
            'weight_lb' => 'ክብደት (ፓውንድ)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'ተስማሚ የክብደት ክልል',
            'for_your_height' => 'ለቁመትዎ',
            'underweight' => 'ዝቅተኛ ክብደት',
            'healthy' => 'ተስማሚ ክብደት',
            'overweight' => 'ከመጠን በላይ ክብደት',
            'obese' => 'ውፍረት',
            'size_required' => 'ቁመትና ክብደትዎን ያስገቡ',
            'height_unlikely' => 'ቁመቱን ያረጋግጡ። ከ50 እስከ 300 ሴ.ሜ መካከል መሆን አለበት',
            'note' => 'ለአዋቂዎች ብቻ። BMI የመመርመሪያ መለኪያ እንጂ የበሽታ ምርመራ አይደለም።',
        ],
    ],

    'image-cropper' => [
        'name' => 'ምስል መቁረጫ',
        'title' => 'ምስሎችን በመስመር ላይ ይቁረጡ - ነፃ የፎቶ መቁረጫ',
        'description' => 'ሳጥን በመጎተት JPG፣ PNG ወይም WebP ምስል ይቁረጡ፤ እንደ ካሬ፣ 16:9 እና 4:5 ያሉ ቋሚ ምጥጥኖችን ወይም ትክክለኛ የፒክሴል መጠን መጠቀም ይችላሉ። በአሳሽዎ ውስጥ ይሰራል።',
        'faq' => [
            [
                'question' => 'በትክክለኛ መጠን እንዴት እቆርጣለሁ?',
                'answer' => 'ስፋቱን እና ቁመቱን በፒክሰል ያስገቡ፣ ከዚያም ሳጥኑን ማቆየት ወደሚፈልጉት ክፍል ይጎትቱት።',
            ],
            [
                'question' => 'መከርከም ጥራትን ይቀንሳል?',
                'answer' => 'የሚያቆዩት ክፍል መጠኑ አይቀየርም። PNG ጥራቱ ሳይቀንስ ይቆያል፣ JPG ወይም WebP ደግሞ በከፍተኛ ጥራት እንደገና ይቀመጣል።',
            ],
            [
                'question' => 'ምስሌ ይጫናል?',
                'answer' => 'አይጫንም። ምስሉ በአሳሽዎ ውስጥ ይከረከማል እና መሣሪያዎን ፈጽሞ አይለቅም።',
            ],
        ],
        'labels' => [
            'crop_area' => 'የመከርከሚያ ቦታ፦ ለማንቀሳቀስ ይጎትቱት ወይም የቀስት ቁልፎችን ይጠቀሙ',
            'unsupported' => 'አሳሽዎ ይህን ምስል መክፈት አይችልም። የPNG፣ JPG፣ GIF ወይም WebP ፋይል ይሞክሩ',
            'original_size' => 'ቀድሞ :size ነበር',
        ],
    ],

    'password-generator' => [
        'name' => 'የይለፍ ቃል ጀነሬተር',
        'title' => 'ጠንካራ የይለፍ ቃል ጀነሬተር - ነጻ አጋጣሚያዊ እና ደህንነቱ የተጠበቀ',
        'description' => 'ጠንካራ አጋጣሚያዊ የይለፍ ቃሎችን ይፍጠሩ። ርዝመቱን እና ትላልቅ ሆሄያትን፣ small ሆሄያትን፣ ቁጥሮችን እና ምልክቶችን መጠቀም አለመጠቀምን ይምረጡ። በአሳሽዎ ውስጥ ይፈጠራል።',
        'faq' => [
            [
                'question' => 'የይለፍ ቃል ምን ያህል ረጅም መሆን አለበት?',
                'answer' => 'ቢያንስ 12 ቁምፊዎችን ይጠቀሙ፣ ለአስፈላጊ መለያዎች ደግሞ 16 ወይም ከዚያ በላይ። ተጨማሪ ርዝመት ከተጨማሪ ምልክቶች የበለጠ ጥንካሬ ይሰጣል።',
            ],
            [
                'question' => 'እነዚህ የይለፍ ቃሎች ለመጠቀም ደህንነታቸው የተጠበቀ ነው?',
                'answer' => 'አዎ። የሚመጡት ከአሳሽዎ ክሪፕቶግራፊክ አጋጣሚያዊ ጀነሬተር ነው፤ አይላኩም ወይም አይቀመጡም። የሚጠቀሙበትን በይለፍ ቃል አስተዳዳሪ ውስጥ ያስቀምጡ።',
            ],
            [
                'question' => 'ተመሳሳይ ቁምፊዎች ምንድን ናቸው?',
                'answer' => 'ለመምታታት ቀላል የሆኑ ቁምፊዎች፦ I፣ l እና 1፣ እንዲሁም O፣ o እና 0። የይለፍ ቃሉን ሰው በእጅ ማንበብ ወይም መተየብ ካለበት ያስወግዷቸው።',
            ],
        ],
        'labels' => [
            'choose_characters' => 'ቢያንስ አንድ ዓይነት ቁምፊ ያብሩ',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem Ipsum ጀነሬተር',
        'title' => 'Lorem Ipsum ጀነሬተር - ናሙና ጽሑፍ',
        'description' => 'lorem ipsum ናሙና ጽሑፍን በአንቀጾች፣ በአረፍተ ነገሮች ወይም በቃላት ይፍጠሩ፤ እንደ ተራ ጽሑፍ ወይም በHTML አንቀጽ ታጎች።',
        'faq' => [
            [
                'question' => 'lorem ipsum ምንድን ነው?',
                'answer' => 'እውነተኛው ጽሑፍ ከመዘጋጀቱ በፊት አቀማመጥን ለመሙላት የሚያገለግል የተደበላለቀ ላቲን ነው። ከ45 ዓ.ዓ. በሲሴሮ ከተጻፈ ሥራ የተወሰደ ነው።',
            ],
            [
                'question' => 'እውነተኛ ጽሑፍ ለምን አይጠቀሙም?',
                'answer' => 'ሊነበብ የሚችል ጽሑፍ ትኩረትን ወደ ትርጉሙ ይስባል። የናሙና ጽሑፍ ሰዎች አቀማመጡን፣ ቅርጸ ቁምፊዎችን እና ክፍተቱን እንዲገመግሙ ያስችላቸዋል።',
            ],
            [
                'question' => 'እንደ HTML ማግኘት እችላለሁ?',
                'answer' => 'አዎ። እያንዳንዱን አንቀጽ በ<p> ታጎች ለመጠቅለል የHTML ታጎች አማራጭን ያብሩ።',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'የጽሑፍ ልዩነት ማነጻጸሪያ',
        'title' => 'የጽሑፍ ልዩነት - ሁለት ጽሑፎችን በመስመር ላይ ያነጻጽሩ',
        'description' => 'ሁለት ጽሑፎችን ያነጻጽሩ እና የተጨመረውን፣ የተወገደውን ወይም የተለወጠውን በመስመር እና በቃል ይመልከቱ። ጽሑፍዎ በአሳሽዎ ውስጥ ይቆያል።',
        'faq' => [
            [
                'question' => 'ቀለሞቹ ምን ማለት ናቸው?',
                'answer' => 'ቀይ መስመሮች በመጀመሪያው ጽሑፍ ውስጥ ብቻ ያሉ ሲሆኑ አረንጓዴ መስመሮች ደግሞ በተለወጠው ጽሑፍ ውስጥ ብቻ ያሉ ናቸው። በመስመር ውስጥ የሚለያዩ ቃላት በይበልጥ ደምቀው ይታያሉ።',
            ],
            [
                'question' => 'ክፍተቶችን ወይም ትላልቅ ሆሄያትን ችላ ማለት እችላለሁ?',
                'answer' => 'አዎ። ክፍተቶችን ችላ በል ወይም ሆሄያት መጠንን ችላ በል የሚለውን ያብሩ፤ በዚያ መንገድ ብቻ የሚለያዩ መስመሮች እንደ አንድ ዓይነት ይቆጠራሉ።',
            ],
            [
                'question' => 'ቅዳ ምን ይሰጠኛል?',
                'answer' => 'በGit እና በpatch መሣሪያዎች የሚጠቀሙበትን unified diff ቅርጸት ይሰጣል፤ የተወገዱ መስመሮች በ− የተጨመሩት ደግሞ በ+ ይታያሉ።',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'የመጀመሪያውን ስሪት እዚህ ይለጥፉ',
            'placeholder_changed' => 'ሁለተኛውን ስሪት እዚህ ይለጥፉ',
            'empty' => 'ልዩነቶቹን ለማየት ሁለት የጽሑፍ ስሪቶችን ይለጥፉ።',
            'identical' => 'ጽሑፎቹ ተመሳሳይ ናቸው',
            'added' => 'የተጨመሩ መስመሮች፦ :count',
            'removed' => 'የተወገዱ መስመሮች፦ :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'የ Regex ሞካሪ',
        'title' => 'የ Regex ሞካሪ - መደበኛ አገላለጾችን (Regular Expressions) በመስመር ላይ ይሞክሩ',
        'description' => 'መደበኛ አገላለጽን በጽሑፍዎ ላይ ይሞክሩ። እያንዳንዱን ተመሳሳይ ውጤት ከቦታውና ከቡድኖቹ ጋር ተደምቆ ይመልከቱ፣ እንዲሁም የምትክ ቅድመ እይታ ያግኙ።',
        'faq' => [
            [
                'question' => 'የትኛውን የ regex አገባብ ይጠቀማል?',
                'answer' => 'JavaScript፣ በአሳሽዎ እንደሚሰራው። አብዛኞቹ ቅጦች በ PHP፣ Python እና Java ተመሳሳይ ይሰራሉ፣ ነገር ግን እንደ lookbehind እና የስም ቡድኖች ያሉ አንዳንድ ባህሪያት ይለያያሉ።',
            ],
            [
                'question' => 'በምትክ ውስጥ ቡድኖችን እንዴት እጠቀማለሁ?',
                'answer' => 'ለመጀመሪያው ቡድን $1፣ ለሁለተኛው $2፣ ለስም ቡድን $<name>፣ ለጠቅላላው ተመሳሳይ ውጤት ደግሞ $& ይጻፉ።',
            ],
            [
                'question' => 'ቅጤ ብዙ ጊዜ ይወስዳል የሚለው ለምንድን ነው?',
                'answer' => 'እንደ (a+)+ ያሉ ውስጥ ለውስጥ ድግግሞሾች ሞተሩ እጅግ ብዙ ጥምረቶችን እንዲሞክር ሊያደርጉት ይችላሉ። ገጹ እንዳይቀዘቅዝ ሙከራው ከ2 ሰከንድ በኋላ ይቆማል።',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'ለምሳሌ (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'የሚፈለገውን ጽሑፍ ይለጥፉ',
            'placeholder_replacement' => 'ለምሳሌ $1',
            'hint_pattern' => 'ያለ ዙሪያ ስላሽ። ባንዲራዎቹን ከላይ ያዘጋጁ።',
            'hint_replacement' => 'አማራጭ። ከተተካ በኋላ ያለውን ጽሑፍ ለማየት ይሙሉት።',
            'empty' => 'ተመሳሳይ ውጤቶችን ለማየት ቅጥ ያስገቡ።',
            'match_count' => 'ተመሳሳይ ውጤቶች፦ :count',
            'replaced' => 'ከተተካ በኋላ',
            'too_slow' => 'ይህ ቅጥ ብዙ ጊዜ ይወስዳል። ለምሳሌ ውስጥ ለውስጥ ድግግሞሾችን በማስወገድ ያቅልሉት።',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML, CSS እና JavaScript ሚኒፋየር',
        'title' => 'HTML, CSS እና JS ሚኒፋየር - ኮድን በመስመር ላይ ያሳንሱ',
        'description' => 'ገጾች በፍጥነት እንዲከፈቱ ከHTML፣ CSS ወይም JavaScript አስተያየቶችን እና ተጨማሪ ክፍተቶችን ያስወግዱ። ኮዱ በአሳሽዎ ውስጥ ይሰራል።',
        'faq' => [
            [
                'question' => 'ማሳነስ ኮዴ የሚሰራበትን መንገድ ይቀይረዋል?',
                'answer' => 'አይቀይርም። ይህ መሣሪያ አሳሾች የሚዘሉትን አስተያየቶች እና ክፍተቶች ብቻ ያስወግዳል። ተለዋዋጮችን እንደገና አይሰይምም፣ ኮድዎን አይጽፍምም።',
            ],
            [
                'question' => 'የተሻሻለውን ኮድ ወደ ሚነበብ ኮድ መመለስ እችላለሁ?',
                'answer' => 'አዎ፣ የመስመር መግቻዎችን እና ማስረጊያዎችን እንደገና ለመጨመር Code Beautifier ይጠቀሙ። አስተያየቶች ግን ለዘላለም ይጠፋሉ፣ ስለዚህ ዋናውን ፋይል ያስቀምጡ።',
            ],
            [
                'question' => 'የJavaScript ውጤቱ ከሌሎች ሚኒፋየሮች ለምን ይበልጣል?',
                'answer' => 'እንደ Terser ያሉ የግንባታ መሣሪያዎች የተለዋዋጭ ስሞችን ያሳጥራሉ እንዲሁም አገላለጾችን እንደገና ይጽፋሉ። ይህ የበለጠ ቦታ ይቆጥባል፣ ግን በስሞች ላይ የተመሠረተ ኮድን ሊያበላሽ ይችላል።',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'ይህ JavaScript የአገባብ ስህተት አለበት',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML ፎርማተር',
        'title' => 'YAML ፎርማተር እና አረጋጋጭ - ማስረጊያን በመስመር ላይ ያስተካክሉ',
        'description' => 'YAML ን በተመሳሳይ ማስረጊያ ይቅረጹ፣ ስህተቶችን ይፈትሹ እና ቁልፎቹን ይደርድሩ። አስተያየቶች፣ ጥቅሶች እና ቁጥሮች እንደጻፉት ይቆያሉ።',
        'faq' => [
            [
                'question' => 'አስተያየቶቼ ይቀመጣሉ?',
                'answer' => 'አዎ። አስተያየቶች ከሚመለከታቸው ቁልፍ ወይም እሴት አጠገብ ይቆያሉ። ባዶ መስመሮች ይወገዳሉ።',
            ],
            [
                'question' => 'ፎርማት ማድረግ እሴቶቼን ይቀይራል?',
                'answer' => 'አይቀይርም። እንደ 1.10፣ yes እና 0o14 ያሉ እሴቶች በጻፉት መሠረት ይመለሳሉ፣ በጥቅስ የተጻፈ ጽሑፍም በጥቅስ ውስጥ ይቆያል።',
            ],
            [
                'question' => 'YAML ታቦችን ለምን አይቀበልም?',
                'answer' => 'የYAML መስፈርት ለማስረጊያ ክፍተቶችን ብቻ ይፈቅዳል። እያንዳንዱን ታብ በክፍተቶች ይተኩ፣ ከዚያ እንደገና ፎርማት ያድርጉ።',
            ],
        ],
        'labels' => [
            'invalid' => 'የማይሰራ YAML',
            'comments_removed' => 'በዚህ ፋይል ውስጥ አስተያየቶችን ማቆየት አልተቻለም',
        ],
    ],

    'cron-explainer' => [
        'name' => 'የክሮን አገላለጽ አስረጂ',
        'title' => 'የክሮን አገላለጽ አስረጂ - ትርጉም እና የሚቀጥሉ የሥራ ጊዜዎች',
        'description' => 'እያንዳንዱ መስክ ምን እንደሚያመለክት እና በሰዓት ሰቅዎ የሚቀጥሉትን የሥራ ጊዜዎች ለማየት የክሮን መርሐግብር ይለጥፉ።',
        'faq' => [
            [
                'question' => 'አምስቱ መስኮች ምን ማለት ናቸው?',
                'answer' => 'ከግራ ወደ ቀኝ፡ ደቂቃ፣ ሰዓት፣ የወሩ ቀን፣ ወር እና የሳምንቱ ቀን። ኮከብ ምልክት (*) ማንኛውንም እሴት ያመለክታል።',
            ],
            [
                'question' => '*/15 ምን ማለት ነው?',
                'answer' => 'ከዝቅተኛው እሴት ጀምሮ በየ15 ክፍሎች። በደቂቃ መስክ ውስጥ ከሰዓቱ በኋላ በ0፣ 15፣ 30 እና 45 ደቂቃዎች ማለት ነው።',
            ],
            [
                'question' => 'ሥራዬ ያልጠበቅኳቸው ቀናት ላይ ለምን ይሰራል?',
                'answer' => 'የወሩን ቀን እና የሳምንቱን ቀን ሁለቱንም ካዘጋጁ፣ ክሮን ሁለቱም ሲዛመዱ ብቻ ሳይሆን አንዳቸው ሲዛመዱ ይሰራል።',
            ],
        ],
        'labels' => [
            'minute' => 'ደቂቃ',
            'hour' => 'ሰዓት',
            'day' => 'የወሩ ቀን',
            'month' => 'ወር',
            'weekday' => 'የሳምንቱ ቀን',
            'every_minute' => 'በየደቂቃው',
            'every_hour' => 'በየሰዓቱ',
            'every_day' => 'በየቀኑ',
            'every_month' => 'በየወሩ',
            'every_weekday' => 'በየሳምንቱ ቀን',
            'either_day' => 'የወሩ ቀን ወይም የሳምንቱ ቀን ከተመሳሰለ ይሠራል።',
            'next_runs' => 'ቀጣይ ሩጫዎች',
            'never' => 'ይህ ቀን ስለሌለ ይህ መርሐ ግብር ፈጽሞ አይሠራም።',
            'five_fields' => 'የcron መርሐ ግብር 5 መስኮች ያስፈልጉታል፦ ":line"',
            'seconds_field' => 'ይህ የሰከንድ መስክ ያለው መርሐ ግብር ይመስላል። የመጀመሪያውን መስክ ያስወግዱና 5 መስኮችን ይጠቀሙ፦ ":line"',
            'invalid_field' => ':field: ":value" ትክክል አይደለም',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML Entity ኢንኮደር እና ዲኮደር',
        'title' => 'HTML Entity ኢንኮደር እና ዲኮደር - HTML በመስመር ላይ Escape ያድርጉ',
        'description' => 'እንደ <, > እና & ያሉ ቁምፊዎችን እንደ ጽሑፍ እንዲታዩ ወደ HTML entities ይለውጡ፣ ወይም entities ን ወደ መደበኛ ቁምፊዎች ይመልሱ።',
        'faq' => [
            [
                'question' => 'HTML ማመስጠር (encode) የሚያስፈልገኝ መቼ ነው?',
                'answer' => 'አንድ ገጽ ኮድ ወይም ልዩ ቁምፊዎችን እንደ ጽሑፍ እንዲያሳይ ሲፈልጉ። ኢንኮድ ካላደረጉ አሳሹ <b> ን ከማሳየት ይልቅ እንደ ታግ ያነበዋል።',
            ],
            [
                'question' => 'የትኞቹ ቁምፊዎች ሁልጊዜ ኢንኮድ ይደረጋሉ?',
                'answer' => 'በHTML ውስጥ ትርጉም ያላቸው አምስቱ፦ &, <, >, " እና \'። ዘዬዎችን፣ ምልክቶችንና ኢሞጂዎችንም ኢንኮድ ለማድረግ አማራጩን ያብሩ።',
            ],
            [
                'question' => 'ኢንኮድ ማድረግ የተጠቃሚ ግብአትን ደኅንነቱ የተጠበቀ ያደርጋል?',
                'answer' => 'በታጎች መካከል ላለ ጽሑፍና በጥቅስ ውስጥ ላሉ attributes ደኅንነቱ የተጠበቀ ነው። በስክሪፕቶች፣ በስታይሎች ወይም በሊንኮች ውስጥ በቂ አይደለም፤ እዚያ የframeworkዎን ራሱ escaping ይጠቀሙ።',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'የተደጋገሙ መስመሮችን አስወግድ',
        'title' => 'የተደጋገሙ መስመሮችን በመስመር ላይ አስወግድ - ዝርዝር አጽዳ',
        'description' => 'ከዝርዝር ውስጥ የተደጋገሙ መስመሮችን ይሰርዙ፤ የእያንዳንዱን የመጀመሪያ ብቻ በቀድሞው ቅደም ተከተል ያቆዩ። ለኢሜይሎች፣ ቁልፍ ቃላትና ሎጎች ይጠቅማል።',
        'faq' => [
            [
                'question' => 'የመስመር የትኛው ቅጂ ይቀራል?',
                'answer' => 'የመጀመሪያው። የቀሩት መስመሮች በተመሳሳይ ቅደም ተከተል ይቆያሉ።',
            ],
            [
                'question' => 'ተመሳሳይ የሚመስሉ ሁለት መስመሮች ለምን ሁለቱም ይቀራሉ?',
                'answer' => 'በትላልቅ ፊደላት ወይም በክፍት ቦታዎች ሊለያዩ ይችላሉ። እንደ አንድ ለመቁጠር Ignore case እና Trim lines ን ያብሩ።',
            ],
            [
                'question' => 'የመጠን ገደብ አለ?',
                'answer' => 'የተወሰነ ገደብ የለም። ሁሉም ነገር በአሳሽዎ ውስጥ ስለሚሠራ በመቶ ሺዎች የሚቆጠሩ መስመሮች ያሏቸው ዝርዝሮች በአብዛኞቹ ኮምፒውተሮች ላይ ይሠራሉ።',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'መስመሮችን ደርድር',
        'title' => 'መስመሮችን በፊደል ቅደም ተከተል በመስመር ላይ ደርድር - A እስከ Z፣ ርዝመት፣ በዘፈቀደ',
        'description' => 'ዝርዝርን በፊደል ቅደም ተከተል ያስቀምጡ፣ ይገልብጡት፣ በመስመር ርዝመት ይደርድሩት ወይም በዘፈቀደ ያቀላቅሉት።',
        'faq' => [
            [
                'question' => 'ቁጥሮች እንዴት ይደረደራሉ?',
                'answer' => 'Sort numbers by value ሲበራ "item 2" ከ"item 10" በፊት ይመጣል። አሃዝ በአሃዝ ለማነጻጸር ያጥፉት።',
            ],
            [
                'question' => 'ዘዬ ያላቸው ፊደላት እንዴት ይደረደራሉ?',
                'answer' => 'ይህን ድር ጣቢያ በሚመለከቱበት ቋንቋ ፊደል መሠረት ነው፤ ስለዚህ እንደ é ወይም ñ ያሉ ፊደላት ተወላጅ አንባቢ በሚጠብቀው ቦታ ይገባሉ።',
            ],
            [
                'question' => 'ዝርዝርን ከአንድ ጊዜ በላይ ማቀላቀል እችላለሁ?',
                'answer' => 'አዎ። ሌላ ቅደም ተከተል ይምረጡና እንደገና Shuffle ያድርጉ፣ ወይም አዲስ የዘፈቀደ ቅደም ተከተል ለማግኘት ጽሑፉን ያርትዑ።',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'ማራኪ ጽሑፍ ጀነሬተር',
        'title' => 'ማራኪ ጽሑፍ ጀነሬተር - ቅዳና ለጥፍ ፎንቶች',
        'description' => 'ተራ ጽሑፍን ወደ ደማቅ፣ ዘንበል ያለ፣ የእጅ ጽሑፍ፣ ጎቲክ እና ሌሎች ቅጦች ይለውጡ፤ ለማኅበራዊ ሚዲያ ባዮዎች፣ ልጥፎችና ውይይቶች ይቅዱ።',
        'faq' => [
            [
                'question' => 'እነዚህ እውነተኛ ፎንቶች ናቸው?',
                'answer' => 'አይደሉም። ቅጥ ያላቸው ፊደላት የሚመስሉ ልዩ Unicode ቁምፊዎች ናቸው፤ ስለዚህ በሚለጥፉበት ሁሉ መልካቸውን ይጠብቃሉ።',
            ],
            [
                'question' => 'ባዶ ሳጥኖች ለምን ይታዩኛል?',
                'answer' => 'መሣሪያው ወይም መተግበሪያው እነዚያን ቁምፊዎች የያዘ ፎንት የለውም። ደማቅና ዘንበል ያሉ በአብዛኛው ቦታ ስለሚሠሩ ሌላ ቅጥ ይሞክሩ።',
            ],
            [
                'question' => 'ጉዳቶች አሉት?',
                'answer' => 'የማያ ገጽ አንባቢዎች እነዚህን ፊደላት ሊዘሏቸው ወይም አንድ በአንድ ሊያነቧቸው ይችላሉ፣ እንዲሁም ፍለጋ ሁልጊዜ አያገኛቸውም። ለማስዋብ ይጠቀሙባቸው እንጂ ለአስፈላጊ መረጃ አይጠቀሙባቸው።',
            ],
        ],
        'labels' => [
            'bold' => 'ደማቅ',
            'italic' => 'ሰያፍ',
            'bold_italic' => 'ደማቅ ሰያፍ',
            'sans_bold' => 'ዘመናዊ ደማቅ',
            'sans_italic' => 'ዘመናዊ ሰያፍ',
            'script' => 'በእጅ ጽሑፍ',
            'bold_script' => 'ደማቅ የእጅ ጽሑፍ',
            'gothic' => 'ጎቲክ',
            'double_struck' => 'ድርብ መስመር',
            'monospace' => 'ታይፕራይተር',
            'circled' => 'ክበቦች',
            'squared' => 'ካሬዎች',
            'wide' => 'ሰፊ',
            'strikethrough' => 'የተሰረዘ',
            'underline' => 'የተሰመረበት',
            'upside_down' => 'ተገልብጦ',
            'copy' => 'ቅዳ',
            'copied' => 'ተቀድቷል!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Favicon ጀነሬተር',
        'title' => 'Favicon ጀነሬተር - ከምስል favicon.ico እና የመተግበሪያ አዶዎችን ይስሩ',
        'description' => 'አርማን ወይም ፎቶን ወደ favicon.ico እና ድር ጣቢያ ወደሚያስፈልገው እያንዳንዱ የአዶ መጠን ይለውጡ፣ ከሚጨመረው HTML ጋር።',
        'faq' => [
            [
                'question' => 'በውርዱ ውስጥ ምን አለ?',
                'answer' => 'favicon.ico (16፣ 32 እና 48 ፒክሰል)፣ ከ16 እስከ 512 ፒክሰል የሆኑ PNG አዶዎች፣ Apple touch icon፣ web manifest እና የHTML ኮድ የያዘ ZIP።',
            ],
            [
                'question' => 'በየትኛው ምስል ልጀምር?',
                'answer' => 'ቢያንስ 512 × 512 ፒክሰል የሆነ ቀላል ቅርጽ ያለው ካሬ ምስል። ትናንሽ ዝርዝሮች እና ረጅም ጽሑፍ በ16 ፒክሰል ይጠፋሉ።',
            ],
            [
                'question' => 'ለምን የድሮው favicon አሁንም ይታያል?',
                'answer' => 'አሳሾች favicon ን ለረጅም ጊዜ ያቆያሉ። አዲሱን ለማየት ገጹን በግል መስኮት ይክፈቱ ወይም መሸጎጫውን ያጽዱ።',
            ],
        ],
        'labels' => [
            'unsupported' => 'ይህ ፋይል እንደ ምስል ሊነበብ አልቻለም',
            'small_image' => 'ይህ ምስል :size ፒክሰል ብቻ ነው። ትላልቆቹ አዶዎች ደብዛዛ ሊመስሉ ይችላሉ፣ ስለዚህ ከተቻለ ቢያንስ 512 × 512 ይጠቀሙ።',
            'html_heading' => 'ይህንን በ <head> ውስጥ ያክሉ',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'የዊል ስፒነር',
        'title' => 'ዊል ስፒነር - መንኮራኩሩን አሽከርክረው በዘፈቀደ ስም ይምረጡ',
        'description' => 'ስሞችን ወይም ምርጫዎችን ያክሉ፣ መንኮራኩሩን ያሽከርክሩ እና አንዱን በዘፈቀደ ይምረጥ። ለስጦታዎች፣ ለክፍል ውስጥ፣ ለጨዋታዎች እና ለውሳኔዎች።',
        'faq' => [
            [
                'question' => 'መንኮራኩሩ ፍትሐዊ ነው?',
                'answer' => 'አዎ። በእያንዳንዱ ማሽከርከር እያንዳንዱ ግቤት እኩል ዕድል አለው። አሸናፊው መንኮራኩሩ መዞር ከመጀመሩ በፊት በአሳሽዎ ደህንነቱ የተጠበቀ የዘፈቀደ ቁጥር አመንጪ ይመረጣል።',
            ],
            [
                'question' => 'ለአንድ ግቤት የተሻለ ዕድል መስጠት እችላለሁ?',
                'answer' => 'አዎ። ከአንድ መስመር በላይ ላይ ያክሉት፣ እና እያንዳንዱ መስመር የራሱን ቁራጭ ያገኛል።',
            ],
            [
                'question' => 'በርካታ የተለያዩ አሸናፊዎችን እንዴት እመርጣለሁ?',
                'answer' => 'ማንም ሁለት ጊዜ እንዳያሸንፍ "ከእያንዳንዱ ማሽከርከር በኋላ አሸናፊውን አስወግድ" የሚለውን ያብሩ።',
            ],
        ],
        'labels' => [
            'entry' => 'አማራጭ :number',
            'entries' => 'ግቤቶች (በመስመር አንድ)',
            'spin' => 'አሽከርክር',
            'winner' => 'አሸናፊው',
            'history' => 'ቀዳሚ ውጤቶች',
            'need_two' => 'ለማሽከርከር ቢያንስ ሁለት ግቤቶችን ያክሉ።',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'የሰዓት ሰቅ መቀየሪያ',
        'title' => 'የሰዓት ሰቅ መቀየሪያ - በዓለም ዙሪያ ያሉ ሰዓቶችን ያወዳድሩ',
        'description' => 'ቀንና ሰዓትን ወደ ሌላ የሰዓት ሰቅ ቀይረው በዋና ዋና ከተሞች ስንት ሰዓት እንደሆነ ይመልከቱ። የበጋ ሰዓት አቆጣጠር (DST) ተካትቷል።',
        'faq' => [
            [
                'question' => 'የበጋ ሰዓት አቆጣጠር (DST) ግምት ውስጥ ይገባል?',
                'answer' => 'አዎ። መቀየሪያው የዛሬውን ሳይሆን በመረጡት ቀን በእያንዳንዱ ከተማ የሚሠራውን ሕግ ይጠቀማል።',
            ],
            [
                'question' => 'UTC ምንድን ነው?',
                'answer' => 'የተቀናጀ ዓለም አቀፍ ሰዓት፣ ሁሉም የሰዓት ሰቆች የሚለኩበት መደበኛ ነው። UTC+7 ከእሱ 7 ሰዓት ቀድሟል ማለት ነው።',
            ],
            [
                'question' => 'ከተማዬ በዝርዝሩ ውስጥ የለም። ምን ልምረጥ?',
                'answer' => 'በተመሳሳይ የሰዓት ሰቅ ውስጥ ያለ ከተማ ይምረጡ። ለአብዛኛዎቹ አገሮች ዋና ከተማው ወይም ትልቁ ከተማ ጥሩ ምርጫ ነው።',
            ],
        ],
        'fields' => [
            'date' => 'ቀን',
            'time' => 'ሰዓት',
        ],
        'labels' => [
            'difference' => 'የሰዓት ልዩነት',
            'ahead' => ':city በ:hours ቀድማለች',
            'behind' => ':city በ:hours ወደኋላ ቀርታለች',
            'same_time' => 'ተመሳሳይ ሰዓት',
            'skipped' => 'በዚህ ጊዜ ሰዓቶች ወደ ፊት ይሄዳሉ፤ ስለዚህ ይህ ሰዓት በመጀመሪያው የሰዓት ሰቅ ውስጥ የለም። ቀጣዩ ትክክለኛ ሰዓት ጥቅም ላይ ውሏል።',
            'date_required' => 'ቀንና ሰዓት ያስገቡ',
        ],
    ],

    'vat-calculator' => [
        'name' => 'የቫት ማስያ',
        'title' => 'የቫት ማስያ - ቫት እና GST ጨምር ወይም አስወግድ',
        'description' => 'ወደ ዋጋ ቫት ይጨምሩ፣ ወይም ቫትን ባካተተ ዋጋ ውስጥ ያለውን የተጣራ ዋጋና ግብር ይፈልጉ። GST እና የሽያጭ ግብርን ጨምሮ ከማንኛውም መጠን ጋር ይሠራል።',
        'faq' => [
            [
                'question' => 'ከዋጋ ቫትን እንዴት አስወግዳለሁ?',
                'answer' => 'ዋጋውን በ1 ሲደመር መጠኑ ያካፍሉ። በ20% ቫት 120 ÷ 1.20 = 100 ነው፣ ስለዚህ ቫቱ 20 ነው።',
            ],
            [
                'question' => 'ለምን 20%ን ከጠቅላላው ብቻ መቀነስ አልችልም?',
                'answer' => 'ምክንያቱም ቫቱ የጠቅላላው ሳይሆን የተጣራው ዋጋ 20% ነው። የ120 20% 24 ነው፣ ነገር ግን በውስጡ ያለው ቫት 20 ብቻ ነው።',
            ],
            [
                'question' => 'የትኛውን መጠን ልጠቀም?',
                'answer' => 'መጠኖች እንደ አገሩና እንደ ምርቱ ይለያያሉ። የአሁኑን መጠን ከግብር ባለሥልጣንዎ ያረጋግጡ።',
            ],
        ],
        'fields' => [
            'price' => 'ዋጋ',
            'vat_rate' => 'የቫት መጠን',
        ],
        'labels' => [
            'net' => 'ያለ ቫት ዋጋ',
            'vat' => 'ቫት',
            'gross' => 'ከቫት ጋር ዋጋ',
            'price_required' => 'ዋጋ ያስገቡ',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'የቬትናም ደመወዝ ማስያ',
        'title' => 'የቬትናም ከጠቅላላ ወደ የተጣራ ደመወዝ ማስያ 2027',
        'description' => 'የቬትናም ደመወዝን ከጠቅላላ ወደ የተጣራ ወይም ከተጣራ ወደ ጠቅላላ ይቀይሩ፤ በ2027 የኢንሹራንስ መጠኖች፣ የቤተሰብ ቅናሾች እና የግል ገቢ ግብር።',
        'faq' => [
            [
                'question' => 'በቬትናም የተጣራ ደመወዝ እንዴት ይሰላል?',
                'answer' => 'የተጣራ ደመወዝ ማለት ጠቅላላ ደመወዝ ሲቀነስ የግዴታ ኢንሹራንስ (10.5%) እና የግል ገቢ ግብር ነው። ግብሩ የሚከፈለው ኢንሹራንስና የቤተሰብ ቅናሾች ከተቀነሱ በኋላ በሚቀረው መጠን ላይ ነው።',
            ],
            [
                'question' => 'የቤተሰብ ቅናሾች ምንድን ናቸው?',
                'answer' => 'ለራስዎ በወር 15.5 ሚሊዮን VND፣ ለእያንዳንዱ ለተመዘገበ ጥገኛ ደግሞ 6.2 ሚሊዮን VND።',
            ],
            [
                'question' => 'የኢንሹራንስ ደመወዝ ምንድን ነው?',
                'answer' => 'ኩባንያዎ ለማኅበራዊ ኢንሹራንስ የሚያሳውቀው ደመወዝ ነው። ከጠቅላላ ደመወዝዎ ያነሰ ከሆነ ያስገቡት። ሙሉውን ደመወዝ ለመጠቀም 0 ይተዉ።',
            ],
        ],
        'fields' => [
            'salary' => 'ወርሃዊ ደመወዝ (VND)',
            'dependents' => 'የጥገኞች ብዛት',
            'insurance_salary' => 'የኢንሹራንስ ደመወዝ (VND፣ 0 = ሙሉ ደመወዝ)',
        ],
        'labels' => [
            'gross' => 'ጠቅላላ ደመወዝ',
            'net' => 'የተጣራ ደመወዝ',
            'insurance' => 'ኢንሹራንስ',
            'social' => 'ማኅበራዊ ኢንሹራንስ',
            'health' => 'የጤና ኢንሹራንስ',
            'unemployment' => 'የሥራ አጥነት ኢንሹራንስ',
            'income' => 'ከግብር በፊት ያለ ገቢ',
            'personal_deduction' => 'የግል ቅናሽ',
            'dependents_deduction' => 'የጥገኛ ቅናሽ',
            'taxable' => 'ግብር የሚከፈልበት ገቢ',
            'tax' => 'የግል ገቢ ግብር',
            'note' => 'የሦስት ወር ወይም ከዚያ በላይ የሥራ ውል ላላቸው የግብር ነዋሪዎች ግምት ነው፤ ከ1 ጃንዋሪ 2027 ጀምሮ የሚተገበሩ ደንቦችን ይጠቀማል። ከግብር ነጻ የሆኑ አበሎች አልተካተቱም።',
            'salary_required' => 'ደመወዝ ያስገቡ',
            'salary_too_high' => 'ይህ ደመወዝ ለማስላት በጣም ከፍተኛ ነው',
            'insurance_too_high' => 'የኢንሹራንስ ደመወዙ ለዚህ ደመወዝ በጣም ከፍተኛ ነው',
        ],
    ],

    'tip-calculator' => [
        'name' => 'የቲፕ ማስያ',
        'title' => 'የቲፕ ማስያ - ሂሳብን ከቲፕ ጋር ይከፋፍሉ',
        'description' => 'በሂሳብ ላይ ያለውን ቲፕ እና ሲከፋፈል እያንዳንዱ ሰው ምን ያህል እንደሚከፍል ያስሉ።',
        'faq' => [
            [
                'question' => 'ምን ያህል ቲፕ መስጠት አለብኝ?',
                'answer' => 'እንደ አገሩ ይለያያል። በዩናይትድ ስቴትስ በምግብ ቤቶች ከ15% እስከ 20% የተለመደ ነው፤ በሌሎች ብዙ አገሮች ግን አገልግሎት ተካትቷል ወይም አነስተኛ መጠን በቂ ነው።',
            ],
            [
                'question' => 'ቲፕ ከግብር በፊት ባለው መጠን ወይስ በኋላ ልስጥ?',
                'answer' => 'ሁለቱም ይሆናል። ከግብር በፊት ያለው መጠን ባህላዊ ምርጫ ሲሆን ትንሽ ዝቅተኛ ቲፕ ይሰጣል።',
            ],
            [
                'question' => 'ማጠጋጋት ምን ያደርጋል?',
                'answer' => 'እያንዳንዱ ድርሻ ወደ ቀጣዩ ሙሉ መጠን ይጠጋጋል፤ የተጨመረውም ወደ ቲፕው ይታከላል።',
            ],
        ],
        'fields' => [
            'bill' => 'ሂሳብ',
            'tip_percent' => 'ቲፕ',
            'people' => 'የሰዎች ብዛት',
        ],
        'labels' => [
            'per_person' => 'እያንዳንዱ ሰው ይከፍላል',
            'tip' => 'ቲፕ',
            'bill' => 'ሂሳብ',
            'total' => 'ከቲፕ ጋር ጠቅላላ',
            'people' => 'ሰዎች',
            'tip_per_person' => 'ቲፕ ለእያንዳንዱ ሰው',
            'bill_required' => 'የሂሳቡን መጠን ያስገቡ',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'GPA ማስያ',
        'title' => 'GPA ማስያ - በክሬዲት የሚሰላ አማካይ ውጤት',
        'description' => 'በ4.0 የውጤት ሚዛን ከፊደል ውጤቶች፣ ወይም በማንኛውም ሚዛን ከቁጥር ውጤቶች የተመዘነ አማካይ ውጤትዎን ያስሉ።',
        'faq' => [
            [
                'question' => 'GPA እንዴት ይሰላል?',
                'answer' => 'የእያንዳንዱን ውጤት ነጥብ በኮርሱ ክሬዲት ያባዙ፣ ውጤቶቹን ይደምሩ እና በጠቅላላ ክሬዲት ያካፍሉ።',
            ],
            [
                'question' => 'እያንዳንዱ ፊደል ስንት ነጥብ ነው?',
                'answer' => 'A 4፣ B 3፣ C 2፣ D 1 እና F 0 ነው። ፕላስ 0.3 ይጨምራል፣ ሲቀነስ ደግሞ 0.3 ይቀንሳል፤ ሆኖም A+ እንደ 4 ይቆጠራል።',
            ],
            [
                'question' => 'ከ10፣ ከ20 ወይም ከ100 ለሆኑ ውጤቶች መጠቀም እችላለሁ?',
                'answer' => 'አዎ። የቁጥር ውጤቶችን ይምረጡ እና ሁሉንም ውጤቶች በተመሳሳይ ሚዛን ያስገቡ። ውጤቱም በዚያው ሚዛን ይሆናል።',
            ],
        ],
        'labels' => [
            'course' => 'ኮርስ',
            'credits' => 'ክሬዲት',
            'grade' => 'ውጤት',
            'add' => 'ኮርስ ጨምር',
            'remove' => 'ኮርሱን አስወግድ',
            'gpa' => 'GPA',
            'average' => 'አማካይ',
            'total_credits' => 'ጠቅላላ ክሬዲት',
            'empty' => 'ቢያንስ ለአንድ ኮርስ ውጤት ይምረጡ።',
        ],
    ],

    'online-timer' => [
        'name' => 'የመስመር ላይ ሰዓት ቆጣሪ',
        'title' => 'የመስመር ላይ ቆጣሪ፣ ስቶፕዋች እና ፖሞዶሮ - ነፃ ከድምፅ ጋር',
        'description' => 'ድምፅ ያለው ወደ ኋላ ቆጣሪ፣ የዙር ጊዜ ያለው ስቶፕዋች እና ለትኩረት ሥራ የሚሆን ፖሞዶሮ ቆጣሪ በአንድ ገጽ።',
        'faq' => [
            [
                'question' => 'ቆጣሪው በሌላ ትር ላይም ይሠራል?',
                'answer' => 'አዎ። ሌሎች ትሮችን ሲጠቀሙም መቁጠሩን ይቀጥላል፣ ደወልም ይደውላል፤ የቀረውም ጊዜ በትሩ ርዕስ ላይ ይታያል። ትሩን አይዝጉ ወይም ኮምፒውተሩ እንዲተኛ አይፍቀዱ።',
            ],
            [
                'question' => 'ድምፅ የማልሰማው ለምንድን ነው?',
                'answer' => 'ድምፅ መብራቱን፣ ትሩ ድምፅ አልባ አለመሆኑን እና ድምፁ ከፍ ማለቱን ያረጋግጡ። በስልክ ላይ ደግሞ ጸጥታ ሁነታን ያጥፉ።',
            ],
            [
                'question' => 'የፖሞዶሮ ዘዴ ምንድን ነው?',
                'answer' => 'ለ25 ደቂቃ ይሠራሉ፣ ከዚያ ለ5 ደቂቃ ያርፋሉ። ከአራት ዙር በኋላ ለ15 ደቂቃ ረዘም ያለ እረፍት ያደርጋሉ።',
            ],
        ],
        'labels' => [
            'hours' => 'ሰዓታት',
            'minutes' => 'ደቂቃዎች',
            'seconds' => 'ሰከንዶች',
            'minutes_short' => 'ደቂቃ',
            'start' => 'ጀምር',
            'pause' => 'ላፍታ አቁም',
            'lap' => 'ዙር',
            'skip' => 'ዝለል',
            'finished' => 'ጊዜው አብቅቷል!',
            'focus' => 'ትኩረት',
            'short_break' => 'አጭር እረፍት',
            'long_break' => 'ረጅም እረፍት',
            'sessions' => 'የተጠናቀቁ ክፍለ ጊዜዎች',
            'lap_time' => 'የዙር ጊዜ',
            'total_time' => 'ጠቅላላ ጊዜ',
        ],
    ],
];
