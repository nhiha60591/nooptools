<?php

return [
    'json-formatter' => [
        'name' => 'JSON 格式化工具',
        'title' => 'JSON 格式化與驗證工具線上版',
        'description' => '格式化、驗證、壓縮及排序 JSON。錯誤會顯示確切的行號與欄號。',
        'faq' => [
            [
                'question' => '我的 JSON 會被傳送到伺服器嗎？',
                'answer' => '不會。格式化與驗證完全在您的瀏覽器中執行。',
            ],
            [
                'question' => '我也可以壓縮 JSON 嗎？',
                'answer' => '可以。將模式設為「壓縮」即可移除所有空白字元。',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON 格式無效',
            'location' => '行 :line，欄 :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON 檢視器',
        'title' => 'JSON 檢視器線上版 - 以樹狀結構瀏覽 JSON',
        'description' => '以可摺疊的樹狀結構檢視 JSON。可搜尋鍵與值，並複製任一節點的路徑。',
        'faq' => [
            [
                'question' => '我的 JSON 會被傳送到伺服器嗎？',
                'answer' => '不會。JSON 會完全在您的瀏覽器中解析並繪製成樹狀結構。',
            ],
            [
                'question' => '如何取得某個值的路徑？',
                'answer' => '點擊樹狀結構中的任一列。其路徑（例如 $.users[0].name）會顯示在樹狀結構下方，並附有複製按鈕。',
            ],
            [
                'question' => '可以開啟大型檔案嗎？',
                'answer' => '可以。一開始只會繪製前幾層，更深的層級會在您展開時才繪製，因此大型文件仍能保持流暢。',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON 格式無效',
            'location' => '行 :line，欄 :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML 格式化工具',
        'title' => 'XML 格式化與美化工具線上版',
        'description' => '以您選擇的縮排方式排版並驗證 XML。',
        'faq' => [
            [
                'question' => '它會驗證我的 XML 嗎？',
                'answer' => '會。您的瀏覽器 XML 解析器會檢查文件，並回報第一個錯誤。',
            ],
            [
                'question' => '註解和 CDATA 會被保留嗎？',
                'answer' => '會。註解、CDATA 區段與處理指令都會原樣保留。',
            ],
        ],
        'labels' => [
            'invalid' => 'XML 格式無效',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL 格式化工具',
        'title' => 'SQL 格式化與美化工具線上版',
        'description' => '為 MySQL、PostgreSQL、SQLite、SQL Server 和 Oracle 格式化 SQL 查詢。',
        'faq' => [
            [
                'question' => '支援哪些 SQL 方言？',
                'answer' => '標準 SQL、MySQL、PostgreSQL、SQLite、SQL Server（T-SQL）以及 Oracle PL/SQL。',
            ],
            [
                'question' => '它會執行我的查詢嗎？',
                'answer' => '不會。查詢只會在您的瀏覽器中重新排版，絕不會被執行。',
            ],
        ],
        'labels' => [
            'invalid' => '無法格式化 SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML、CSS 與 JS 美化工具',
        'title' => 'HTML、CSS 與 JavaScript 線上美化工具',
        'description' => '美化壓縮過或排版混亂的 HTML、CSS 和 JavaScript 程式碼。',
        'faq' => [
            [
                'question' => '它能還原被壓縮的程式碼嗎？',
                'answer' => '是的。貼上壓縮後的程式碼，系統會將它重新排版成易讀的多行格式。',
            ],
            [
                'question' => '這會改變我的程式碼運作方式嗎？',
                'answer' => '不會。只會改變空白字元和換行。',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON、YAML、XML 與 CSV 轉換器',
        'title' => '線上將 JSON 轉換為 YAML、XML、CSV 或 TOML',
        'description' => '在 JSON、YAML、XML、CSV 和 TOML 之間任意互相轉換資料。',
        'faq' => [
            [
                'question' => '巢狀物件如何寫入 CSV？',
                'answer' => '每一列都必須是一個物件。巢狀的值會以 JSON 文字形式寫入其儲存格。',
            ],
            [
                'question' => 'XML 如何對應到 JSON？',
                'answer' => '屬性會變成以 @ 開頭的鍵，重複的元素會變成陣列，混合的文字則放入 #text。',
            ],
        ],
        'labels' => [
            'invalid_input' => '輸入無效',
            'xml_unsupported' => 'XML 輸入需要支援 DOMParser 的瀏覽器。',
            'csv_needs_rows' => 'CSV 輸出需要物件清單，例如 [{"id": 1}]。',
            'row' => '第 :row 列',
            'toml_needs_table' => 'TOML 輸出需要頂層為 JSON 物件，例如 {"name": "app"}。',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown 轉 HTML',
        'title' => 'Markdown 轉 HTML 轉換器，附即時預覽',
        'description' => '將 GitHub 風格 Markdown 轉換為 HTML，並預覽結果。',
        'faq' => [
            [
                'question' => '使用的是哪種 Markdown 格式？',
                'answer' => 'GitHub 風格 Markdown，包括表格、待辦清單和圍欄程式碼區塊。',
            ],
            [
                'question' => '預覽安全嗎？',
                'answer' => '安全。預覽會在沙箱中顯示，無法執行腳本。',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML 轉 Markdown',
        'title' => '線上 HTML 轉 Markdown 轉換器',
        'description' => '在瀏覽器中將 HTML 轉換為乾淨的 CommonMark 或 GitHub 風格 Markdown。',
        'faq' => [
            [
                'question' => 'CommonMark 和 GFM 有什麼差別？',
                'answer' => 'CommonMark 是嚴格的 Markdown 標準。GitHub 風格 Markdown（GFM）在其基礎上加入表格、刪除線和待辦清單。在 CommonMark 模式下，表格和刪除線會以 HTML 保留，這是 CommonMark 允許的做法。',
            ],
            [
                'question' => '腳本和樣式會被轉換嗎？',
                'answer' => '不會。腳本、樣式和表單元素會被移除，因為 Markdown 沒有對應的語法。',
            ],
            [
                'question' => '可以將 Markdown 轉回 HTML 嗎？',
                'answer' => '可以。請使用 Markdown 轉 HTML 轉換器，它還會顯示即時預覽。',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix 時間戳記轉換器',
        'title' => 'Unix 時間戳記轉日期轉換器',
        'description' => '在 UTC 與你的時區之間，將 Unix 時間戳記轉換為日期，或將日期轉換為時間戳記。',
        'faq' => [
            [
                'question' => '是秒還是毫秒？',
                'answer' => '兩者皆可。位數為 12 位或以上的數字會被視為毫秒。',
            ],
            [
                'question' => '可以輸入哪些日期格式？',
                'answer' => 'ISO 8601 格式（例如 2026-01-31T09:00:00Z）以及大多數常見的日期格式。',
            ],
        ],
        'labels' => [
            'invalid' => '請輸入 Unix 時間戳記或日期。',
            'unix_seconds' => 'Unix 秒',
            'unix_milliseconds' => 'Unix 毫秒',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => '本地時間（:zone）',
            'relative' => '相對時間',
        ],
    ],

    'color-converter' => [
        'name' => '顏色轉換器',
        'title' => '顏色轉換器：HEX、RGB、HSL 與 OKLCH',
        'description' => '在 HEX、RGB、HSL 和 OKLCH 之間轉換顏色，並支援透明度。',
        'faq' => [
            [
                'question' => '可以輸入哪些格式？',
                'answer' => 'HEX（#rgb、#rrggbb，可含透明度）、rgb()、hsl() 和 oklch()，支援新式與逗號分隔的語法。',
            ],
            [
                'question' => '什麼是 OKLCH？',
                'answer' => '一種色彩空間，其中等量的數值變化在人眼看來也有等量的差異。所有現代瀏覽器都支援。',
            ],
        ],
        'labels' => [
            'invalid' => '無法辨識的顏色。請使用 HEX、rgb()、hsl() 或 oklch()。',
        ],
    ],

    'case-converter' => [
        'name' => '大小寫轉換器',
        'title' => '大小寫轉換器：camelCase、snake_case、kebab-case',
        'description' => '將文字轉換為 camelCase、PascalCase、snake_case、kebab-case、Title Case 等格式。',
        'faq' => [
            [
                'question' => '可以一次轉換多行嗎？',
                'answer' => '可以。每一行會分別轉換。',
            ],
            [
                'question' => '會處理縮寫嗎？',
                'answer' => '會。「getUserByID」和「HTTPResponse」會被正確拆分成各個單字。',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 編碼與解碼',
        'title' => 'Base64 編碼與解碼線上工具',
        'description' => '將文字編碼為 Base64，或將 Base64 解碼為文字，完整支援 UTF-8。',
        'faq' => [
            [
                'question' => '什麼是 URL 安全的 Base64？',
                'answer' => '它使用 - 和 _ 取代 + 和 /，並省略 = 補位符號，因此可以放進網址中。',
            ],
            [
                'question' => '支援表情符號和重音符號嗎？',
                'answer' => '支援。文字會先編碼為 UTF-8。',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 格式無效，或結果不是 UTF-8 文字。',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL 編碼與解碼',
        'title' => 'URL 編碼與解碼線上工具',
        'description' => '對網址與查詢字串的值進行百分比編碼或解碼。',
        'faq' => [
            [
                'question' => '是網址元件還是完整網址？',
                'answer' => '網址元件會連同 / ? & = 等字元一起編碼。完整網址則保留這些字元，確保網址仍可正常使用。',
            ],
            [
                'question' => '解碼時 + 會變成空格嗎？',
                'answer' => '會。解碼網址元件時（例如 HTML 表單資料）會將 + 轉為空格。',
            ],
        ],
        'labels' => [
            'invalid' => '第 :line 行的百分比編碼無效。',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT 解碼器',
        'title' => 'JWT 解碼器：讀取 JSON Web Token 聲明',
        'description' => '解碼 JSON Web Token，查看其標頭、內容與到期時間。',
        'faq' => [
            [
                'question' => '貼上權杖到這裡安全嗎？',
                'answer' => '權杖僅在您的瀏覽器中解碼。不過,仍請避免分享正式環境中有效的權杖。',
            ],
            [
                'question' => '是否會驗證簽章?',
                'answer' => '不會。驗證需要密鑰或公開金鑰,而這些內容絕不應離開您的伺服器。',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT 由以點號分隔的三個部分組成。',
            'invalid_part' => '無法解碼 :part。',
            'header' => '標頭',
            'payload' => '酬載',
            'claims' => '時間聲明',
            'issued_at' => '簽發時間',
            'not_before' => '生效時間',
            'expires_at' => '到期時間',
            'expired' => '已過期',
            'not_expired' => '仍有效',
            'signature_note' => '未驗證簽章:驗證需要密鑰或公開金鑰。',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID 與 ULID 產生器',
        'title' => 'UUID v4、UUID v7 與 ULID 產生器',
        'description' => '批次產生隨機的 UUID v4、依時間排序的 UUID v7 及 ULID 值。',
        'faq' => [
            [
                'question' => '應該使用哪個版本?',
                'answer' => 'UUID v7 與 ULID 會依建立時間排序,適合用作資料庫鍵值。UUID v4 則完全隨機。',
            ],
            [
                'question' => '隨機性夠強嗎?',
                'answer' => '夠強。它們使用您瀏覽器內具密碼學安全性的隨機產生器。',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => '雜湊產生器',
        'title' => 'MD5、SHA-1、SHA-256 與 SHA-512 雜湊產生器',
        'description' => '產生任何文字的 MD5、SHA-1、SHA-256、SHA-384 及 SHA-512 雜湊值。',
        'faq' => [
            [
                'question' => '可以用這個工具對密碼進行雜湊嗎?',
                'answer' => '請勿將密碼儲存為單純的雜湊值。請改在您的伺服器上使用 bcrypt 或 Argon2。',
            ],
            [
                'question' => 'MD5 仍然安全嗎?',
                'answer' => '僅適用於校驗和。MD5 與 SHA-1 在安全用途上已被破解。',
            ],
        ],
        'labels' => [
            'needs_https' => 'SHA 雜湊需要安全(HTTPS)連線。請透過 HTTPS 開啟此頁面。',
        ],
    ],

    'word-counter' => [
        'name' => '字數與字元計數器',
        'title' => '線上字數與字元計數器',
        'description' => '計算任何語言的字數、字元數、句數、段落數及預估閱讀時間。',
        'faq' => [
            [
                'question' => '可以計算日文或中文的字數嗎?',
                'answer' => '可以。字詞是由您瀏覽器的語言感知文字分段器找出的。',
            ],
            [
                'question' => '閱讀時間如何計算?',
                'answer' => '以每分鐘 200 字計算,並無條件進位。',
            ],
        ],
        'labels' => [
            'words' => '字數',
            'characters' => '字元數',
            'characters_no_spaces' => '不含空白的字元數',
            'sentences' => '句數',
            'paragraphs' => '段落',
            'lines' => '行數',
            'reading_time' => '閱讀時間',
            'minutes' => ':count 分鐘',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML 檢視器',
        'title' => 'XML 線上檢視器 - 以樹狀結構瀏覽 XML',
        'description' => '以可摺疊的樹狀結構檢視 XML，並顯示屬性、支援搜尋與節點路徑，也能格式化與驗證。',
        'faq' => [
            [
                'question' => '我的 XML 會被傳送到伺服器嗎？',
                'answer' => '不會。XML 會在您的瀏覽器中解析，並以樹狀結構呈現。',
            ],
            [
                'question' => '屬性是如何顯示的？',
                'answer' => '屬性會以開頭為 @ 的鍵顯示，例如 @id。與子元素混排的文字則會顯示為 #text。',
            ],
        ],
        'labels' => [
            'invalid' => 'XML 無效',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML 檢視器',
        'title' => 'HTML 線上檢視器 - 預覽並美化 HTML',
        'description' => '貼上 HTML 即可查看渲染結果，並自動整理成清楚的縮排格式。腳本已被封鎖，預覽內容相當安全。',
        'faq' => [
            [
                'question' => '我的 HTML 中的 JavaScript 會執行嗎？',
                'answer' => '不會。預覽使用已停用腳本的沙箱框架，因此貼上的程式碼無法執行，也無法存取本頁面。',
            ],
            [
                'question' => '我的 HTML 會被上傳嗎？',
                'answer' => '不會。格式化與預覽都在您的瀏覽器中完成。',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS 驗證器',
        'title' => 'CSS 線上驗證器 - 檢查 CSS 錯誤',
        'description' => '找出未知屬性、無效的值、錯誤的選取器以及未閉合的大括號，並標示行號。',
        'faq' => [
            [
                'question' => '驗證器如何判斷內容是否有效？',
                'answer' => '它會交由您瀏覽器的 CSS 引擎檢查。若您的瀏覽器不支援某個屬性或值，就會被回報，因此結果是以現代瀏覽器為準。',
            ],
            [
                'question' => '為什麼帶有廠商前綴的屬性會被標記？',
                'answer' => '-moz- 等前綴只在特定瀏覽器中有效。如果您目前的瀏覽器不認得該前綴，它就會被列出，方便您確認是否仍然需要。',
            ],
        ],
        'labels' => [
            'unsupported' => '您的瀏覽器無法檢查 CSS。',
            'missing_colon' => '預期為「屬性: 值」，但找到的是「:text」',
            'empty_value' => '「:property」沒有值',
            'unknown_property' => '未知的屬性「:property」',
            'unknown_vendor_property' => '此瀏覽器不支援廠商前綴屬性「:property」',
            'invalid_value' => '「:property」的值無效：:value',
            'unknown_at_rule' => '未知的 at-rule :name',
            'missing_selector' => '規則缺少選取器',
            'invalid_selector' => '無效的選取器「:selector」',
            'unexpected_brace' => '出現未預期的「}」，前面沒有對應的開啟區塊',
            'unexpected_text' => '出現未預期的文字「:text」',
            'unclosed_block' => '此處開啟的區塊從未閉合',
            'valid' => '未發現錯誤。',
            'summary' => ':rules 條規則與 :declarations 個宣告已檢查。',
            'found' => '發現 :count 個問題',
            'line' => '第 :line 行',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel 轉 HTML 表格',
        'title' => '線上 Excel 轉 HTML 表格轉換器',
        'description' => '從 Excel 或 Google 試算表貼上儲存格，或貼上 CSV，即可取得乾淨的 HTML 表格並即時預覽。',
        'faq' => [
            [
                'question' => '可以上傳 .xlsx 檔案嗎？',
                'answer' => '不能直接上傳。請在 Excel 中選取儲存格、複製後貼到這裡。你也可以開啟 CSV 檔案。',
            ],
            [
                'question' => 'HTML 有經過跳脫處理嗎？',
                'answer' => '有。儲存格中的 < 和 & 等字元都會被跳脫，因此表格會完整呈現你貼上的內容。',
            ],
        ],
        'labels' => [
            'empty' => '找不到任何列',
        ],
    ],

    'number-base-converter' => [
        'name' => '進位制轉換器',
        'title' => '十六進位轉十進位、十進位轉十六進位與二進位轉換器',
        'description' => '在十進位、十六進位、二進位和八進位之間轉換數字。可處理非常大及負數的數字。',
        'faq' => [
            [
                'question' => '它怎麼知道我輸入的是哪種進位制？',
                'answer' => '使用前綴：十六進位用 0x、二進位用 0b、八進位用 0o。沒有前綴時，純數字視為十進位，字母 A-F 視為十六進位。你也可以在「來源」中選擇進位制。',
            ],
            [
                'question' => '有大小限制嗎？',
                'answer' => '實際上沒有限制。數字會以大整數處理，因此每一位數都會保留。',
            ],
        ],
        'labels' => [
            'invalid' => '不是有效的數字：:value',
            'decimal' => '十進位',
            'hex' => '十六進位',
            'binary' => '二進位',
            'octal' => '八進位',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM 轉 PX 轉換器',
        'title' => 'REM 轉 PX 與 PX 轉 REM 轉換器',
        'description' => '使用任意基準字型大小，在 rem 與 px 之間轉換。可處理單一數值，也可處理整段 CSS。',
        'faq' => [
            [
                'question' => '應該使用什麼基準字型大小？',
                'answer' => '瀏覽器預設為 16px，因此 1rem = 16px。如果你的網站在 html 元素上設定了不同的字型大小，請修改此值。',
            ],
            [
                'question' => '可以貼上 CSS 嗎？',
                'answer' => '可以。文字中的每個 rem 值（若反向轉換則為 px 值）都會被轉換，其餘內容保持不變。',
            ],
        ],
        'labels' => [
            'invalid_base' => '基準字型大小必須大於 0',
        ],
    ],

    'color-shades' => [
        'name' => '色彩色階產生器',
        'title' => 'HEX 色彩的淺色、深色與灰階色調產生器',
        'description' => '以 10% 為間隔，製作任何 HEX、RGB 或 HSL 色彩的淺色、深色與灰階色調。點擊色塊即可複製。',
        'faq' => [
            [
                'question' => '淺色、深色與灰階色調有什麼差別？',
                'answer' => '淺色是加入白色，深色是加入黑色，灰階色調是加入灰色。每一列都會以 10% 為間隔，從你的顏色漸變到純粹的混合色。',
            ],
            [
                'question' => '可以輸入哪些色彩格式？',
                'answer' => 'HEX（#3b82f6）、rgb()、hsl() 和 oklch()。',
            ],
        ],
        'labels' => [
            'invalid' => '不是有效的色彩。請試試 #3b82f6、rgb(59 130 246) 或 hsl(217 91% 60%)。',
            'tints' => '淺色',
            'shades' => '深色',
            'tones' => '色調',
        ],
    ],

    'image-to-base64' => [
        'name' => '圖片轉 Base64',
        'title' => '線上圖片轉 Base64 轉換器',
        'description' => '將圖片轉換為 Base64 資料 URL、CSS 背景、HTML img 標籤或 Markdown。可離線使用。',
        'faq' => [
            [
                'question' => '我的圖片會被上傳嗎？',
                'answer' => '不會。檔案由您的瀏覽器讀取，永遠不會離開您的裝置。',
            ],
            [
                'question' => '什麼時候應該把圖片內嵌為 Base64？',
                'answer' => '適合用於小型圖示與圖片，以減少一次請求。Base64 約比原檔大三分之一，因此大型圖片仍建議使用一般檔案。',
            ],
        ],
        'labels' => [
            'invalid' => '無法將此檔案讀取為圖片',
        ],
    ],

    'background-remover' => [
        'name' => '圖片去背工具',
        'title' => '線上圖片去背,免費使用',
        'description' => '幾秒鐘就能移除照片背景,輸出透明背景 PNG,或將主體放在純色背景上。',
        'faq' => [
            [
                'question' => '我的圖片會被上傳嗎?',
                'answer' => '只有使用 AI 方式時才會上傳。純色單一背景的圖片（例如大多數 Logo 和圖示）會直接在你的瀏覽器中處理，絕不會離開你的裝置。照片會透過 HTTPS 傳送到我們的伺服器，由 AI 模型處理，並在一小時內刪除。圖片絕不會被分享，也不會用於其他用途。',
            ],
            [
                'question' => '自動、AI 和純色背景有什麼差別？',
                'answer' => '純色背景會以平滑的邊緣移除一種均勻的背景色，處理 Logo、圖示和圖形時效果最清晰。AI 會辨識照片中的主體。當圖片邊緣為同一種顏色時，自動模式會使用純色背景，否則使用 AI。若殘留部分背景，請調高顏色容差；若主體的部分區域消失，請調低。',
            ],
            [
                'question' => '哪種圖片的效果最好?',
                'answer' => '主體明確的照片,例如人物、商品或寵物,且背景與主體有明顯區隔。細緻的髮絲和透明的物體可能需要稍微修飾。',
            ],
            [
                'question' => '支援哪些格式和大小?',
                'answer' => '支援最大 20 MB、6000 × 6000 像素以內的 PNG、JPG 和 WebP 圖片。輸出結果一律為 PNG,尺寸與原圖相同。',
            ],
        ],
        'labels' => [
            'unsupported' => '請使用最大 20 MB、6000 × 6000 像素以內的 PNG、JPG 或 WebP 圖片',
            'rate_limited' => '短時間內處理的圖片過多,請等待一分鐘後再試一次',
            'timeout' => '處理時間過長,請再試一次,或改用較小的圖片',
            'failed' => '無法移除這張圖片的背景,請換一張圖片試試',
            'network' => '無法連線到伺服器,請檢查網路連線後再試一次',
            'method_solid' => '純色背景 · 在瀏覽器中處理',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => '圖片壓縮工具',
        'title' => '線上壓縮圖片 - 縮小 JPG、PNG 與 WebP 檔案大小',
        'description' => '在瀏覽器中縮小 JPG、PNG 和 WebP 圖片的檔案大小。選擇品質，立即看到節省多少空間。不會上傳任何內容。',
        'faq' => [
            [
                'question' => '我的圖片會被上傳嗎？',
                'answer' => '不會。圖片在您的瀏覽器中壓縮，不會離開您的裝置。',
            ],
            [
                'question' => '「智慧」模式有什麼作用？',
                'answer' => '它會讓 JPG 照片維持 JPG 格式，其他圖片（例如 PNG 螢幕截圖和圖形）則儲存為 WebP。WebP 比 PNG 小得多，而且支援透明背景。',
            ],
            [
                'question' => '應該選擇多少品質？',
                'answer' => '對網頁上的照片來說，70–80% 是很好的平衡：檔案小很多，畫質差異也很難察覺。縮圖可以再調低，需要放大檢視的圖片則可調高。',
            ],
            [
                'question' => '為什麼我的圖片沒有變小？',
                'answer' => '這張圖片已經壓縮得很好了。如果再次壓縮也無法節省空間，就會直接還給您原始檔案。',
            ],
        ],
        'labels' => [
            'unsupported' => '您的瀏覽器無法開啟這張圖片。請改用 PNG、JPG、GIF 或 WebP 檔案',
            'size_change' => '原本為 :from（:percent）',
            'already_small' => '已壓縮得很好，保留原始檔案',
        ],
    ],

    'image-resizer' => [
        'name' => '圖片尺寸調整工具',
        'title' => '線上調整圖片大小 - 以像素變更寬度與高度',
        'description' => '將 JPG、PNG 或 WebP 圖片調整為精確的像素寬度和高度，也可以保持原有比例。在瀏覽器中執行。',
        'faq' => [
            [
                'question' => '如何保持圖片比例？',
                'answer' => '只輸入寬度或只輸入高度，另一個維持為 0，系統會自動為您計算。若同時設定兩者並選擇「保持比例」，圖片會縮放至符合該尺寸範圍內。',
            ],
            [
                'question' => '可以把圖片放大嗎？',
                'answer' => '可以，每邊最多 10,000 像素。放大無法增加細節，所以小圖片放大後看起來會比較模糊。',
            ],
            [
                'question' => '輸出的是哪種格式？',
                'answer' => '與您的圖片相同：JPG 維持 JPG，PNG 維持 PNG，WebP 維持 WebP。其他格式（例如 GIF）則會儲存為 PNG。',
            ],
            [
                'question' => '我的圖片會被上傳嗎？',
                'answer' => '不會。圖片在您的瀏覽器中調整大小，不會離開您的裝置。',
            ],
        ],
        'labels' => [
            'unsupported' => '您的瀏覽器無法開啟這張圖片。請改用 PNG、JPG、GIF 或 WebP 檔案',
            'size_required' => '請輸入寬度、高度，或兩者都輸入',
            'too_large' => '結果每邊最多只能是 :max 像素',
            'original_size' => '原本為 :size',
        ],
    ],

    'image-converter' => [
        'name' => '圖片格式轉換工具',
        'title' => '圖片格式轉換 - 線上轉換 PNG、JPG 與 WebP',
        'description' => '在瀏覽器中轉換 PNG、JPG 和 WebP 圖片格式：WebP 轉 PNG、PNG 轉 JPG、JPG 轉 WebP 等。不會上傳任何內容。',
        'faq' => [
            [
                'question' => '可以轉換哪些格式？',
                'answer' => '瀏覽器能開啟的任何圖片都可以，包括 PNG、JPG、GIF、WebP、SVG、BMP 和 AVIF，並可轉換為 PNG、JPG 或 WebP。',
            ],
            [
                'question' => '透明背景會怎麼處理？',
                'answer' => 'PNG 和 WebP 會保留透明背景。JPG 無法儲存透明度，因此透明區域會以您選擇的背景色填滿。',
            ],
            [
                'question' => '「品質」會改變什麼？',
                'answer' => '它決定 JPG 和 WebP 的壓縮強度。品質越低，檔案越小。PNG 是無損格式，因此不適用品質設定。',
            ],
            [
                'question' => '支援動態 GIF 嗎？',
                'answer' => '只會轉換第一個影格。',
            ],
        ],
        'labels' => [
            'unsupported' => '您的瀏覽器無法開啟這張圖片，請改用 PNG、JPG、GIF 或 WebP 檔案',
            'format_unsupported' => '您的瀏覽器無法儲存這種格式，已儲存為 PNG',
        ],
    ],

    'image-rotator' => [
        'name' => '旋轉與翻轉圖片',
        'title' => '線上旋轉圖片 - 旋轉 90° 與翻轉圖片',
        'description' => '將圖片旋轉 90°、180° 或 270°，並可水平或垂直翻轉成鏡像。在瀏覽器中執行，不會上傳任何檔案。',
        'faq' => [
            [
                'question' => '為什麼我的照片是橫的？',
                'answer' => '手機會將拍攝時的持握方向與圖片分開儲存，而有些應用程式會忽略這項資訊。在這裡旋轉照片並下載，就能徹底修正。',
            ],
            [
                'question' => '如何製作圖片的鏡像？',
                'answer' => '開啟「水平翻轉」可左右對調，就像照鏡子一樣。「垂直翻轉」則會讓圖片上下顛倒。',
            ],
            [
                'question' => '旋轉會降低畫質嗎？',
                'answer' => 'PNG 圖片會保留每一個像素。JPG 和 WebP 會以高品質重新儲存，因此幾乎看不出差異。',
            ],
        ],
        'labels' => [
            'unsupported' => '您的瀏覽器無法開啟這張圖片，請改用 PNG、JPG、GIF 或 WebP 檔案',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 轉圖片',
        'title' => '線上 Base64 轉圖片解碼器',
        'description' => '貼上 Base64 或資料 URL，即可預覽圖片、查看其大小，並下載為檔案。',
        'faq' => [
            [
                'question' => '我需要加上 data:image/... 前綴嗎？',
                'answer' => '不需要。純 Base64 也可以使用。系統會根據檔案開頭的位元組判斷圖片類型。',
            ],
            [
                'question' => '支援哪些格式？',
                'answer' => 'PNG、JPEG、GIF、WebP、SVG、BMP、ICO 和 AVIF，只要您的瀏覽器能顯示即可。',
            ],
        ],
        'labels' => [
            'invalid' => '這不是有效的 Base64',
            'not_image' => '此 Base64 不包含瀏覽器能顯示的圖片',
        ],
    ],

    'binary-to-text' => [
        'name' => '二進位轉文字',
        'title' => '線上二進位轉文字與 ASCII 轉換器',
        'description' => '將二進位、十六進位、八進位或十進位的 ASCII 編碼轉換為文字，也能反向轉換。支援 UTF-8 與表情符號。',
        'faq' => [
            [
                'question' => '十進位格式的功能是什麼？',
                'answer' => '它會讀取和寫入字元編碼，例如 72 105 代表「Hi」。英文文字使用 ASCII 編碼，其他字元則使用 Unicode 碼位。',
            ],
            [
                'question' => '位元組之間需要加空格嗎？',
                'answer' => '不需要。像 0100100001101001 這樣的長串數字會自動分割為 8 位元的位元組。',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" 不適用於此格式',
            'byte_range' => '":token" 大於一個位元組（255）',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => '加密與解密文字',
        'title' => '線上使用 AES-256 加密與解密文字',
        'description' => '使用 AES-256-GCM 以密碼加密文字，再用相同密碼解密。',
        'faq' => [
            [
                'question' => '加密強度如何？',
                'answer' => '使用 AES-256-GCM。金鑰由您的密碼透過 PBKDF2-SHA-256 產生，並進行 250,000 次迭代與隨機鹽值，因此密碼越長越重要。',
            ],
            [
                'question' => '為什麼每次的輸出結果都不同？',
                'answer' => '每次都會使用新的隨機鹽值與 IV，因此相同的文字加密結果也不會相同。任一結果都可以解密。',
            ],
            [
                'question' => '可以解密其他工具產生的文字嗎？',
                'answer' => '只能解密本工具產生的文字。其他工具使用不同的格式。',
            ],
        ],
        'labels' => [
            'unsupported' => '您的瀏覽器在此不支援加密功能。請使用安全的 (https) 頁面。',
            'password_required' => '請輸入密碼',
            'invalid' => '這不是由本工具加密的文字',
            'wrong_password' => '密碼錯誤，或文字已被修改',
        ],
    ],

    'random-emoji-generator' => [
        'name' => '隨機表情符號產生器',
        'title' => '隨機表情符號產生器 - 隨機挑選表情符號',
        'description' => '從所有分類中取得隨機表情符號，或只選擇笑臉、動物、食物、旗幟等分類。',
        'faq' => [
            [
                'question' => '挑選結果真的是隨機的嗎？',
                'answer' => '是的。它們使用您瀏覽器內建的安全亂數產生器。',
            ],
            [
                'question' => '為什麼有些表情符號看起來不一樣？',
                'answer' => '每個系統都用自己的字型繪製表情符號，因此在 Apple、Android 和 Windows 上看起來會略有不同。',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA 驗證碼產生器',
        'title' => '2FA 驗證碼產生器 - 從密鑰取得 2FA 驗證碼 (TOTP)',
        'description' => '貼上 2FA 密鑰或 otpauth:// 連結，即可取得目前的 6 位數雙重驗證碼。驗證碼在瀏覽器中產生，並會自動更新。',
        'faq' => [
            [
                'question' => '我的 2FA 密鑰會被傳送到任何地方嗎？',
                'answer' => '不會。驗證碼是在您的瀏覽器中透過 Web Crypto API 計算出來的。您的密鑰不會傳送到我們的伺服器，也不會被儲存。',
            ],
            [
                'question' => '我要去哪裡找 2FA 密鑰？',
                'answer' => '啟用雙重驗證時，大多數網站會顯示 QR code，並附有「無法掃描？」連結，點開後就能看到密鑰，也就是由 A–Z 字母和 2–7 數字組成的字串。',
            ],
            [
                'question' => '為什麼我的驗證碼被拒絕？',
                'answer' => '驗證碼與時間有關，請確認您裝置的時鐘正確。如果網站使用非標準設定，也請檢查位數、週期和演算法。',
            ],
            [
                'question' => '可以用在多個帳號嗎？',
                'answer' => '可以。將每組密鑰或 otpauth:// 連結各放一行，就能同時看到所有驗證碼。',
            ],
            [
                'question' => '我應該用這個來取代驗證器 App 嗎？',
                'answer' => '可用來測試密鑰、設定帳號，或在手邊沒有手機時取得驗證碼。日常登入時，建議將密鑰保存在驗證器 App 或密碼管理工具中。',
            ],
        ],
        'labels' => [
            'empty' => '在左側貼上 2FA 密鑰或 otpauth:// 連結，即可查看驗證碼。',
            'next' => '下一組：',
            'refreshes' => ':seconds 秒後更新驗證碼',
            'invalid_secret' => '不是有效的 2FA 密鑰：:value。請使用 A–Z 字母和 2–7 數字。',
            'invalid_uri' => '無法讀取此 otpauth:// 連結。',
            'hotp_unsupported' => '僅支援以時間為基礎（otpauth://totp）的驗證碼。',
            'needs_https' => '您的瀏覽器僅允許在安全（https）的頁面上使用此工具。',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR Code 產生器',
        'title' => '免費 QR Code 產生器 - 建立 SVG 或 PNG 格式的 QR Code',
        'description' => '將連結、文字、Wi-Fi 登入資訊或聯絡人名片轉換成 QR Code。可自選顏色、尺寸與容錯率,並下載為 SVG 或 PNG。無需註冊,沒有浮水印。',
        'faq' => [
            [
                'question' => '這些 QR Code 會過期嗎?',
                'answer' => '不會。文字直接儲存在 QR Code 本身,而不是伺服器上,所以只要內容有效,就能一直使用。也不會有可被關閉的追蹤轉址。',
            ],
            [
                'question' => '我該下載 SVG 還是 PNG?',
                'answer' => 'SVG 是向量圖片,無論放大到多大都清晰,最適合用於列印和設計工具。PNG 是像素圖片,通用性高,適合用在文件、聊天和網站中。',
            ],
            [
                'question' => '我該選擇哪種容錯率?',
                'answer' => '大多數情況下選「中」即可。如果 QR Code 會印得很小、可能弄髒,或要在上面放置標誌,請選「高」。「低」可讓長文字在螢幕上顯示時產生最小的 QR Code。',
            ],
            [
                'question' => 'QR Code 可以放多少文字?',
                'answer' => '在「低」容錯率下,最多可放 2,953 位元組的文字,或 7,089 個數字。內容越多,QR Code 越密集,也越難掃描,所以連結請盡量簡短。',
            ],
            [
                'question' => '可以更改顏色嗎?',
                'answer' => '可以。您可輸入任何 HEX 色碼,但請保持淺色背景搭配深色圖案,並維持強烈對比。許多掃描器無法讀取深色背景上的淺色 QR Code。',
            ],
            [
                'question' => '我輸入的文字會被傳送到其他地方嗎?',
                'answer' => '不會。QR Code 是在您的瀏覽器中產生的,因此文字(包括 Wi-Fi 密碼)絕不會傳送到我們的伺服器。',
            ],
            [
                'question' => '我可以加入自己的標誌嗎?',
                'answer' => '可以。點選「標誌」旁的「開啟檔案」,然後選擇一張圖片。圖片會放在 QR code 的中央,同時 QR code 會自動切換為「高」容錯率,確保仍可正常掃描。請將標誌大小控制在 30% 以內,並用手機測試掃描結果。',
            ],
        ],
        'labels' => [
            'details' => '版本 :version · :modules × :modules 個模組',
            'too_long' => '此文字過長,無法放入 QR Code。在目前的容錯率下,上限為 :limit 位元組。請縮短文字,或選擇較低的容錯率。',
            'invalid_color' => '「:value」不是有效的顏色。請使用 HEX 色碼,例如 #000000。',
            'logo_level' => '高容錯率(標誌)',
            'invalid_logo' => '標誌必須是圖片檔案,例如 PNG、JPG 或 SVG。',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => '越南銀行 QR Code 產生器',
        'title' => '越南銀行 QR Code 產生器 - 建立銀行轉帳 QR Code（靜態或動態）',
        'description' => '製作所有越南銀行 App 都能掃描的銀行轉帳 QR Code。選擇銀行、輸入帳號，再加上金額與轉帳備註，即可產生動態 QR Code。',
        'faq' => [
            [
                'question' => '靜態與動態 QR Code 有什麼差別？',
                'answer' => '靜態 QR Code 只包含銀行與帳號，金額由付款人自行輸入，列印一次就能重複用於每筆付款。動態 QR Code 還包含金額，付款人只需確認轉帳即可，請為每筆訂單或發票各產生一組新的。',
            ],
            [
                'question' => '哪些 App 可以掃描？',
                'answer' => '所有支援 NAPAS 247 轉帳的越南銀行 App 都可以，包括 Vietcombank、VietinBank、BIDV、Agribank、MB Bank、Techcombank、ACB 和 VPBank，以及 MoMo、ZaloPay 等電子錢包。',
            ],
            [
                'question' => '動態 QR Code 會過期嗎？',
                'answer' => '不會。這裡的「動態」是指 QR Code 內含金額，並非儲存在線上。所有資訊都在 QR Code 本身，只要帳戶仍在使用就能掃描。',
            ],
            [
                'question' => '為什麼我的轉帳備註會被移除重音符號？',
                'answer' => '銀行只接受不含重音符號的字母、數字和空格作為轉帳備註，因此「Thanh toán」會變成「Thanh toan」。備註最多可輸入 50 個字元。',
            ],
            [
                'question' => '需要輸入帳戶持有人姓名嗎？',
                'answer' => '不需要。付款人的銀行 App 會根據銀行和帳號查詢姓名，並在確認轉帳前顯示，讓付款人核對。',
            ],
            [
                'question' => '我的銀行資訊會被傳送到任何地方嗎？',
                'answer' => '不會。QR Code 是在您的瀏覽器中產生，您的帳號、金額和備註都不會傳送到我們的伺服器。',
            ],
            [
                'question' => '交易編號有什麼用途？',
                'answer' => '可用來填入訂單、發票或訂位編號，方便對帳每筆款項。它會存放在 QR Code 的參考欄位，同時加在轉帳備註的開頭，因為大多數銀行的交易明細只會顯示備註。僅限使用字母和數字，最多 25 個字元。',
            ],
        ],
        'labels' => [
            'hint_account' => '您在銀行 App 中的帳號，不含空格，不是卡號。',
            'hint_type_static' => '僅包含您的帳號。金額由付款人輸入，因此可以列印一次並重複使用。',
            'hint_type_dynamic' => '包含金額，付款人只需確認即可。請為每筆付款產生新的 QR Code。',
            'hint_transaction_id' => '訂單或發票編號，用於對應款項。它會加在轉帳備註的開頭。',
            'hint_note' => '會顯示在轉帳資訊中，重音符號會自動移除。',
            'placeholder_account' => '例如 0123456789',
            'placeholder_amount' => '例如 250000',
            'placeholder_transaction_id' => '例如 DH1024',
            'placeholder_note' => '例如 訂單付款',
            'any_amount' => '由付款人輸入金額',
            'invalid_account' => '請輸入有效的帳號：最多 19 個字母或數字。',
            'invalid_bank' => '請從清單中選擇銀行。',
            'invalid_amount' => '動態 QR Code 請輸入金額，或選擇「靜態」讓付款人自行輸入。',
            'note_too_long' => '交易編號與轉帳備註合計最多 :max 個字元。',
            'invalid_transaction_id' => '交易編號只能包含字母和數字，最多 :max 個字元。',
        ],
    ],

    'number-to-words' => [
        'name' => '數字轉文字',
        'title' => '線上數字轉文字換算器',
        'description' => '將數字以英文、西班牙文、越南文或日文拼寫出來，包括小數。',
        'faq' => [
            [
                'question' => '最多可以拼出多大的數字？',
                'answer' => '最多 30 位數，小數位數不限。',
            ],
            [
                'question' => '小數要怎麼唸？',
                'answer' => '小數點後逐位唸出，例如 3.14 會唸成「三點一四」。',
            ],
        ],
        'labels' => [
            'invalid' => '不是數字：:value',
            'too_large' => '數字最多只能有 :digits 位數',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML 驗證器',
        'title' => '線上 TOML 驗證器 - 檢查 TOML 語法',
        'description' => '檢查 Cargo.toml 或 pyproject.toml 等 TOML 檔案的語法錯誤，並標示確切的行與欄。',
        'faq' => [
            [
                'question' => '支援哪個 TOML 版本？',
                'answer' => 'TOML 1.0，也就是 Cargo、Poetry、uv 及多數其他工具目前使用的版本。',
            ],
            [
                'question' => '我的檔案會被上傳嗎？',
                'answer' => '不會。檔案是在您的瀏覽器中解析的。',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML 格式無效',
            'location' => '第 :line 行，第 :column 欄',
            'valid' => 'TOML 格式有效。',
            'summary' => '共 :tables 個表格與 :keys 個鍵。',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript 驗證器',
        'title' => '線上 JavaScript 驗證器 - 檢查 JS 語法',
        'description' => '找出 JavaScript 語法錯誤，並標示確切的行與欄。您的程式碼只會被解析，絕不會執行。',
        'faq' => [
            [
                'question' => '我的程式碼會執行嗎？',
                'answer' => '不會。它只會使用 acorn 解析器進行解析，其中的內容不會被執行。',
            ],
            [
                'question' => '它會檢查錯誤或風格問題嗎？',
                'answer' => '不會。它只檢查語法，例如括號、逗號、關鍵字等。ESLint 等 linter 才能找出錯誤與風格問題。',
            ],
        ],
        'labels' => [
            'invalid' => 'JavaScript 格式無效',
            'location' => '第 :line 行，第 :column 欄',
            'valid' => '未發現語法錯誤。',
            'summary' => '以 :type 解析，頂層共有 :statements 個陳述式。',
            'module' => '模組',
            'script' => '腳本',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua 美化工具',
        'title' => 'Lua 美化與格式化工具線上版',
        'description' => '使用一致的縮排與間距來格式化 Lua 程式碼。採用熱門的 Lua 格式化工具 StyLua。',
        'faq' => [
            [
                'question' => '支援哪些 Lua 版本？',
                'answer' => '支援 Lua 5.1 至 5.4，以及 Luau（Roblox）。',
            ],
            [
                'question' => '我的程式碼會被上傳嗎？',
                'answer' => '不會。StyLua 以 WebAssembly 形式在您的瀏覽器中執行，因此程式碼會留在您的裝置上。',
            ],
        ],
        'labels' => [
            'invalid' => '無法格式化 Lua',
            'location' => '第 :line 行，第 :column 欄',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON 轉 JSONL 轉換器',
        'title' => 'JSON 轉 JSONL（JSON Lines）線上轉換器',
        'description' => '將 JSON 陣列轉換為 JSON Lines，每行一個物件；或將 JSONL 轉回 JSON 陣列。',
        'faq' => [
            [
                'question' => '什麼是 JSONL？',
                'answer' => 'JSON Lines 是一種文字格式，每行包含一個 JSON 值。由於可以逐行讀取，常用於日誌、資料匯出與機器學習資料集。',
            ],
            [
                'question' => '如果我的 JSON 不是陣列怎麼辦？',
                'answer' => '單一物件會轉換為單一行。',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON 無效',
            'location' => '第 :line 行，第 :column 欄',
            'invalid_line' => '第 :line 行的 JSON 無效',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML 轉 JSON 轉換器',
        'title' => 'TOML 轉 JSON 線上轉換器',
        'description' => '將 TOML 設定檔轉換為 JSON。支援資料表、資料表陣列與日期。',
        'faq' => [
            [
                'question' => 'TOML 的日期會如何轉換？',
                'answer' => '日期與時間會轉換為 ISO 8601 字串，因為 JSON 沒有日期型別。',
            ],
            [
                'question' => '我的檔案會被上傳嗎？',
                'answer' => '不會。轉換過程在您的瀏覽器中執行。',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML 無效',
            'location' => '第 :line 行，第 :column 欄',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON 轉 TOML 轉換器',
        'title' => 'JSON 轉 TOML 線上轉換器',
        'description' => '將 JSON 轉換為 TOML 設定檔。巢狀物件會轉換為資料表。',
        'faq' => [
            [
                'question' => 'null 值會怎麼處理？',
                'answer' => 'TOML 沒有 null，因此值為 null 的鍵會被略過。',
            ],
            [
                'question' => '為什麼 JSON 必須是物件？',
                'answer' => 'TOML 文件一律是鍵的資料表，因此 JSON 的最外層必須是物件，不能是陣列或單一值。',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON 無效',
            'location' => '第 :line 行，第 :column 欄',
            'needs_object' => '最外層必須是 JSON 物件，例如 {"name": "app"}。',
            'cannot_convert' => '無法轉換為 TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML 轉 JSX 轉換器',
        'title' => 'HTML 轉 React JSX 轉換器',
        'description' => '將 HTML 轉換為 React 用的 JSX：支援 className、htmlFor、style 物件、camelCase 屬性及自閉合標籤。',
        'faq' => [
            [
                'question' => '會改變什麼？',
                'answer' => 'class 會變成 className，for 會變成 htmlFor，行內樣式會變成物件，tabindex 之類的屬性會改為 camelCase，無內容的標籤會自動閉合，註解則會轉為 JSX 註解。',
            ],
            [
                'question' => 'HTML 會被執行嗎？',
                'answer' => '不會。內容會在惰性的 template 中解析，因此腳本和事件處理函式都不會執行。',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown 表格產生器',
        'title' => '從 Excel 或 CSV 產生 Markdown 表格',
        'description' => '貼上 Excel、Google 試算表或 CSV 的儲存格，即可取得排列整齊的 Markdown 表格。',
        'faq' => [
            [
                'question' => '這個表格可以在哪裡使用？',
                'answer' => '可用於 GitHub、GitLab、Notion、Obsidian，以及任何支援 GitHub 風格 Markdown 表格的地方。',
            ],
            [
                'question' => '我的儲存格中有 | 字元怎麼辦？',
                'answer' => '它會被跳脫為 \\|，因此不會破壞表格。',
            ],
        ],
        'labels' => [
            'empty' => '找不到任何列',
            'column' => '第 :number 欄',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX 表格產生器',
        'title' => '從 Excel 或 CSV 產生 LaTeX 表格',
        'description' => '貼上試算表或 CSV 的儲存格，即可取得 LaTeX tabular，特殊字元會自動跳脫。',
        'faq' => [
            [
                'question' => '特殊字元會被處理嗎？',
                'answer' => '會。&、%、$、# 和 _ 等字元都會被跳脫，讓表格可以順利編譯。',
            ],
            [
                'question' => '可以移除框線嗎？',
                'answer' => '可以。關閉「框線」選項後，表格會變得簡潔，只在標題下方保留一條線。',
            ],
        ],
        'labels' => [
            'empty' => '找不到任何列',
            'caption' => '表格標題',
        ],
    ],

    'inches-to-pixels' => [
        'name' => '英寸轉像素換算器',
        'title' => '英寸轉像素（及像素轉英寸）換算器',
        'description' => '依任意 DPI 在英寸與像素之間換算，適用於螢幕、列印與圖片尺寸。',
        'faq' => [
            [
                'question' => '我應該使用多少 DPI？',
                'answer' => 'CSS 及多數螢幕使用 96，較舊的 Mac 與部分設計工具使用 72，列印則使用 300。',
            ],
            [
                'question' => '可以一次換算很多數值嗎？',
                'answer' => '可以。每行輸入一個數值即可。',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI 必須大於 0',
            'invalid' => '不是數字：:value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => '羅馬數字轉換器',
        'title' => '羅馬數字與日期轉換器，適用於刺青',
        'description' => '將數字轉換為羅馬數字，也可以反向轉換，並能將日期轉為羅馬數字，適用於刺青和刻字。',
        'faq' => [
            [
                'question' => '如何用羅馬數字寫日期？',
                'answer' => '請使用點、斜線或連字號輸入，例如 12.25.2020。每個部分都會被轉換，分隔符號會保留：XII.XXV.MMXX。',
            ],
            [
                'question' => '最大可以表示多大的數字？',
                'answer' => '3999（MMMCMXCIX），這是標準羅馬數字能表示的最大數字。',
            ],
        ],
        'labels' => [
            'range' => ':value 超出範圍。羅馬數字的範圍是 1 到 3999。',
            'invalid' => '不是數字或羅馬數字：:value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => '播放速度計算器',
        'title' => '影片與 Podcast 播放速度計算器',
        'description' => '找出影片、課程或 Podcast 以 1.25×、1.5×、2× 或其他速度播放時需要多久。',
        'faq' => [
            [
                'question' => '可以輸入哪些時間格式？',
                'answer' => '1:23:45、23:45、秒數，或 1h 20m 30s。',
            ],
            [
                'question' => '可以加總播放清單嗎？',
                'answer' => '每行輸入一個時長，即可看到每一項在新速度下的長度。',
            ],
        ],
        'labels' => [
            'invalid' => '不是有效的時長：:value',
            'saves' => '節省 :time',
            'adds' => '增加 :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON 多行字串',
        'title' => 'JSON 多行字串轉換器 - 為 JSON 跳脫文字',
        'description' => '將多行文字轉換為含有 \\n 與跳脫引號的 JSON 字串，或將 JSON 字串還原為文字。',
        'faq' => [
            [
                'question' => '為什麼 JSON 字串不能跨行？',
                'answer' => 'JSON 不允許字串中直接出現換行。換行必須寫成 \\n，引號則寫成 \\"。',
            ],
            [
                'question' => '可以再轉換回來嗎？',
                'answer' => '可以。選擇「解碼」，或按下「交換」，即可將 JSON 字串還原為一般文字。',
            ],
        ],
        'labels' => [
            'invalid' => '這不是有效的 JSON 字串',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => '多行轉單行',
        'title' => '多行轉單行轉換器 - 線上合併多行文字',
        'description' => '將多行合併為一行，並以空格、逗號或任何分隔符號隔開。',
        'faq' => [
            [
                'question' => '可以製作以逗號分隔的清單嗎？',
                'answer' => '可以。分隔符號請選擇「逗號」或「逗號 + 空格」。',
            ],
            [
                'question' => '「修剪行」是什麼功能？',
                'answer' => '它會移除每行開頭與結尾的空格，並刪除空白行。',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => '小型文字產生器',
        'title' => '小型文字產生器 - ᴛɪɴʏ 文字、上標與下標',
        'description' => '使用小型大寫、上標與下標字母製作小型文字，可貼到任何地方。',
        'faq' => [
            [
                'question' => '為什麼有些字母保持正常？',
                'answer' => 'Unicode 並非每個字母都有小型版本，下標尤其如此。這些字母會維持原樣。',
            ],
            [
                'question' => '可以在哪裡使用？',
                'answer' => '可用於社群媒體簡介、使用者名稱、聊天與文件中。它是一般的 Unicode 文字，而不是字型。',
            ],
        ],
        'labels' => [
            'small_caps' => '小型大寫',
            'superscript' => '上標',
            'subscript' => '下標',
        ],
    ],

    'vertical-text-generator' => [
        'name' => '直排文字產生器',
        'title' => '直排文字產生器 - 由上到下書寫文字',
        'description' => '直書文字，由上到下排列。每一行會成為一欄，可由左至右或由右至左排列。',
        'faq' => [
            [
                'question' => '如何製作多欄？',
                'answer' => '請將每一欄寫在獨立的一行輸入中。',
            ],
            [
                'question' => '支援日文和中文嗎？',
                'answer' => '支援。若要使用傳統的直排版面，請選擇「從右到左」。',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => '故障文字產生器',
        'title' => '故障文字產生器 - 詭異 Zalgo 文字',
        'description' => '將文字轉換為詭異的故障（Zalgo）文字，使用堆疊的 Unicode 組合符號。可隨意複製貼上到任何地方。',
        'faq' => [
            [
                'question' => '故障文字如何運作？',
                'answer' => 'Unicode 組合符號會被加在每個字母的上方、中間和下方。這些符號會相互堆疊，並溢出到附近的行。',
            ],
            [
                'question' => '在各處都能顯示嗎？',
                'answer' => '大多數應用程式都能顯示，但部分網站會限制或移除組合符號。若要獲得最佳效果，請使用「低強度」。',
            ],
        ],
    ],

    'readability-score' => [
        'name' => '可讀性分數',
        'title' => 'Flesch-Kincaid 年級程度與可讀性計算器',
        'description' => '取得英文文字的 Flesch 易讀性分數與 Flesch-Kincaid 年級程度。',
        'faq' => [
            [
                'question' => '什麼樣的分數算好？',
                'answer' => '對一般讀者而言，易讀性分數建議達到 60 以上，或年級程度在 8 以下。',
            ],
            [
                'question' => '可以用於其他語言嗎？',
                'answer' => '這些公式是為英文設計的，其他語言的結果並不可靠。',
            ],
        ],
        'labels' => [
            'no_words' => '請輸入一些英文文字',
            'reading_ease' => 'Flesch 易讀性',
            'grade_level' => 'Flesch-Kincaid 年級程度',
            'sentences' => '句子',
            'words' => '單字',
            'syllables' => '音節',
            'words_per_sentence' => '每句單字數',
            'syllables_per_word' => '每字音節數',
            'very_easy' => '非常容易',
            'easy' => '容易',
            'fairly_easy' => '相當容易',
            'standard' => '一般英文',
            'fairly_difficult' => '相當困難',
            'difficult' => '困難',
            'very_difficult' => '非常困難',
        ],
    ],

    'random-color-generator' => [
        'name' => '隨機顏色產生器',
        'title' => '隨機顏色產生器 - HEX、RGB 與 HSL',
        'description' => '以 HEX、RGB 或 HSL 格式產生隨機顏色，可以從任何顏色出發，也可以只產生粉彩、鮮豔或深色調。',
        'faq' => [
            [
                'question' => '顏色是如何選出的？',
                'answer' => '色相、飽和度和亮度會在你所選色調的範圍內隨機選取。',
            ],
            [
                'question' => '可以複製單一顏色嗎？',
                'answer' => '可以。點擊色票即可複製其數值。',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => '記憶型密碼產生器',
        'title' => '記憶型密碼產生器 - 隨機密語',
        'description' => '建立由隨機單字組成、容易記住也容易輸入的高強度密碼。',
        'faq' => [
            [
                'question' => '這些密碼安全嗎？',
                'answer' => '安全，只要長度足夠。每個單字約增加 8.8 位元的隨機性；5 個單字加上一個數字約有 51 位元。重要帳號請使用 6 個或以上的單字。',
            ],
            [
                'question' => '密碼會被傳送到任何地方嗎？',
                'answer' => '不會。密碼是在您的瀏覽器中，利用其安全的隨機數產生器產生的。',
            ],
        ],
        'labels' => [
            'strength' => '每組密碼約有 :bits 位元的隨機性。',
        ],
    ],

    'username-generator' => [
        'name' => '使用者名稱產生器',
        'title' => '遊戲與 Twitch 隨機使用者名稱產生器',
        'description' => '產生獨一無二的使用者名稱，適用於遊戲、Twitch、社群媒體或測試帳號。',
        'faq' => [
            [
                'question' => '名稱是如何產生的？',
                'answer' => '系統會隨機組合一個形容詞和一個名詞，並可選擇加上數字，讓名稱更加獨特。',
            ],
            [
                'question' => '這些名稱可以使用嗎？',
                'answer' => '名稱是隨機產生的，因此請在您想使用的網站上確認是否可用。',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => '是或否產生器',
        'title' => '是或否產生器 - 隨機決策工具',
        'description' => '猶豫不決嗎？隨機取得「是」或「否」的答案，也可以選擇「也許」作為選項。',
        'faq' => [
            [
                'question' => '答案真的是隨機的嗎？',
                'answer' => '是的。每個答案的機率相同，並由您瀏覽器的安全隨機數產生器選出。',
            ],
            [
                'question' => '它會說「也許」嗎？',
                'answer' => '會的。請開啟「包含『也許』」選項。',
            ],
        ],
        'labels' => [
            'yes' => '是',
            'no' => '否',
            'maybe' => '也許',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => '真心話大冒險產生器',
        'title' => '真心話大冒險產生器 - 隨機問題與挑戰',
        'description' => '隨機取得真心話問題和大冒險挑戰，適合派對與遊戲之夜。適合全家人一起玩。',
        'faq' => [
            [
                'question' => '這些問題適合全家人嗎？',
                'answer' => '適合。所有問題和挑戰都適合朋友與家人一起進行。',
            ],
            [
                'question' => '題目是使用哪種語言？',
                'answer' => '題目和挑戰皆為英文。',
            ],
        ],
        'labels' => [
            'truth' => '真心話',
            'dare' => '大冒險',
        ],
    ],

    'random-tongue-twister' => [
        'name' => '隨機繞口令',
        'title' => '隨機繞口令產生器',
        'description' => '取得一句經典的英文繞口令，用來練習發音或挑戰朋友。',
        'faq' => [
            [
                'question' => '該如何使用它們？',
                'answer' => '每句各唸三次，每次都要比上一次更快。非常適合練習說話，也適合在演講前熱身。',
            ],
            [
                'question' => '這些繞口令是哪種語言？',
                'answer' => '這些是經典的英文繞口令。',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => '隨機諺語產生器',
        'title' => '隨機諺語產生器－英文諺語',
        'description' => '取得一句隨機的英文傳統諺語，用於獲取靈感、課堂教學或寫作題目。',
        'faq' => [
            [
                'question' => '這些諺語從哪裡來的？',
                'answer' => '它們是廣為人知的英文傳統諺語。',
            ],
            [
                'question' => '我可以再換一句嗎？',
                'answer' => '可以。點選「產生」即可取得新的諺語。',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => '隨機問答產生器',
        'title' => '隨機常識問題與答案',
        'description' => '取得隨機的一般常識問答題與答案，適合測驗和遊戲之夜使用。',
        'faq' => [
            [
                'question' => '涵蓋哪些主題？',
                'answer' => '科學、地理、自然、人體、數字等等。',
            ],
            [
                'question' => '題目是用哪種語言？',
                'answer' => '題目是英文的。',
            ],
        ],
        'labels' => [
            'question' => '問題',
            'answer' => '答案',
        ],
    ],

    'random-word-generator' => [
        'name' => '隨機單字產生器',
        'title' => '隨機單字產生器－名詞、法文與西班牙文單字',
        'description' => '取得隨機的英文名詞、形容詞或動詞，或附有中文意思的法文與西班牙文單字。',
        'faq' => [
            [
                'question' => '隨機單字可以用來做什麼？',
                'answer' => '繪畫題目、寫作靈感、文字遊戲、取名和語言練習。',
            ],
            [
                'question' => '法文和西班牙文單字有翻譯嗎？',
                'answer' => '有。每個單字都會在括號中標示英文意思。',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => '隨機日本人名產生器',
        'title' => '隨機日本人名（含漢字）產生器',
        'description' => '取得隨機的日本人名漢字，並附上羅馬拼音讀音，使用常見的姓氏與名字。',
        'faq' => [
            [
                'question' => '這些是真實的日本人名嗎？',
                'answer' => '是的。它們結合了常見的日本姓氏與熱門的名字。',
            ],
            [
                'question' => '為什麼姓氏放在前面？',
                'answer' => '日文中姓氏在前。括號內的羅馬拼音採用英文常用的名在前順序。',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => '奇幻名字產生器',
        'title' => '奇幻名字產生器－矮人、巫師、吸血鬼與 D&D 名字',
        'description' => '為奇幻角色產生名字：精靈、矮人、巫師、吸血鬼、龍裔、提夫林、神祇等等。',
        'faq' => [
            [
                'question' => '這些名字是獨一無二的嗎？',
                'answer' => '它們由音節與頭銜組合而成，因此能產生許多新的組合。',
            ],
            [
                'question' => '我可以在遊戲或書籍中使用這些名字嗎？',
                'answer' => '可以。這些名字是系統產生的，您可以隨意使用。',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => '地名產生器',
        'title' => '奇幻城鎮、王國與學校名字產生器',
        'description' => '生成城鎮、王國、地標、魔法學院與學校的名稱，並提供故事場景的構想。',
        'faq' => [
            [
                'question' => '什麼是故事場景？',
                'answer' => '一句話的構想，描述故事發生的地點，例如一座已經一百年沒下過雨的浮空城市。',
            ],
            [
                'question' => '我可以在遊戲或書籍中使用這些名稱嗎？',
                'answer' => '可以。這些名稱是系統生成的，你可以自由使用。',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => '書名產生器',
        'title' => '書名產生器｜奇幻、推理、愛情與科幻小說',
        'description' => '取得奇幻、推理、愛情、科幻與驚悚故事的書名靈感。',
        'faq' => [
            [
                'question' => '這些是真實書籍的書名嗎？',
                'answer' => '不是。它們是依照範本生成的，不過較短的書名有可能剛好與現有書籍相同。',
            ],
            [
                'question' => '我可以選擇類型嗎？',
                'answer' => '可以，也可以選擇「任意」來混合各種類型。',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => '萬聖節服裝產生器',
        'title' => '隨機萬聖節服裝構想產生器',
        'description' => '為一個人或整組人取得隨機的萬聖節服裝構想。',
        'faq' => [
            [
                'question' => '它會提供什麼樣的構想？',
                'answer' => '一個創意變化加上經典角色，例如迪斯可吸血鬼或睡眼惺忪的木乃伊。',
            ],
            [
                'question' => '有團體服裝的構想嗎？',
                'answer' => '有。開啟「團體服裝」，即可取得適合朋友或家人的構想。',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => '隨機運動產生器',
        'title' => '隨機運動選擇器',
        'description' => '隨機挑選運動項目，適用於遊戲、體育課、繪畫題目或嘗試新事物。',
        'faq' => [
            [
                'question' => '總共有多少種運動？',
                'answer' => '超過 60 種，從射箭到瑜伽都有。',
            ],
            [
                'question' => '可以不重複地挑選嗎？',
                'answer' => '可以。每份清單都不會重複出現同一項運動。',
            ],
        ],
    ],

    'length-converter' => [
        'name' => '長度換算器',
        'title' => '長度換算器：公尺、英尺、英吋、英里等',
        'description' => '在公制與英制長度之間換算：毫米、公分、公尺、公里、英吋、英尺、碼、英里與海里。',
        'faq' => [
            [
                'question' => '一英吋等於幾公分？',
                'answer' => '正好是 2.54 公分。自 1959 年起，一英吋即定義為 25.4 毫米。',
            ],
            [
                'question' => '我可以在同一份清單中混用不同單位嗎？',
                'answer' => '可以。在數字後面加上單位，例如 6 ft 或 12 in，該行就會從該單位進行換算。',
            ],
        ],
        'labels' => [
            'invalid' => '不是數字：:value',
            'invalid_unit' => '未知的單位：:value',
            'unknown_unit' => '請選擇要換算的來源單位與目標單位',
        ],
    ],

    'weight-converter' => [
        'name' => '重量換算器',
        'title' => '重量換算器：公斤、磅、盎司、英石等',
        'description' => '在公克、公斤、公噸、盎司、磅、英石、美制與英制噸及克拉之間換算重量與質量。',
        'faq' => [
            [
                'question' => '一公斤等於多少磅？',
                'answer' => '約 2.2046。1 磅正好等於 0.45359237 公斤。',
            ],
            [
                'question' => '美制噸和英制噸有什麼差別？',
                'answer' => '美制（短）噸為 2,000 磅，約 907 公斤。英制（長）噸為 2,240 磅，約 1,016 公斤。1 公噸（metric tonne）為 1,000 公斤。',
            ],
        ],
        'labels' => [
            'invalid' => '不是數字：:value',
            'invalid_unit' => '未知單位：:value',
            'unknown_unit' => '請選擇要換算的來源單位與目標單位',
        ],
    ],

    'volume-converter' => [
        'name' => '容量換算器',
        'title' => '容量換算器：公升、加侖、杯、液體盎司等單位',
        'description' => '在毫升、公升、立方公尺、茶匙、湯匙、杯、品脫、夸脫以及美制或英制加侖之間換算液體與烹飪容量。',
        'faq' => [
            [
                'question' => '美制加侖和英制加侖一樣嗎？',
                'answer' => '不一樣。1 美制加侖約為 3.785 公升，1 英制（帝國）加侖約為 4.546 公升。品脫和液體盎司也有差異，請選擇正確的單位。',
            ],
            [
                'question' => '使用的是哪一種杯？',
                'answer' => '美制標準杯，為 1 美制加侖的 1/16，約 236.6 毫升。',
            ],
        ],
        'labels' => [
            'invalid' => '不是數字：:value',
            'invalid_unit' => '未知單位：:value',
            'unknown_unit' => '請選擇要換算的來源單位與目標單位',
        ],
    ],

    'area-converter' => [
        'name' => '面積換算器',
        'title' => '面積換算器：平方公尺、平方英尺、英畝、公頃等單位',
        'description' => '在平方毫米、平方公分、平方公尺、平方公里、公頃、平方英寸、平方英尺、平方碼、平方英里與英畝之間換算面積。',
        'faq' => [
            [
                'question' => '1 平方公尺等於多少平方英尺？',
                'answer' => '約 10.764。',
            ],
            [
                'question' => '1 英畝有多大？',
                'answer' => '43,560 平方英尺，約 4,047 平方公尺或 0.405 公頃。',
            ],
        ],
        'labels' => [
            'invalid' => '不是數字：:value',
            'invalid_unit' => '未知單位：:value',
            'unknown_unit' => '請選擇要換算的來源單位與目標單位',
        ],
    ],

    'time-converter' => [
        'name' => '時間換算器',
        'title' => '時間單位換算器：秒、分、時、天、年等單位',
        'description' => '在奈秒、毫秒、秒、分鐘、小時、天、週、月、年、十年與世紀之間換算時間長度。',
        'faq' => [
            [
                'question' => '這裡的一個月或一年是多長？',
                'answer' => '採用平均格里曆年 365.2425 天，一個月為其十二分之一，約 30.44 天。若需要精確的曆法期間，請使用「天」為單位。',
            ],
            [
                'question' => '可以把時間戳記轉換成日期嗎？',
                'answer' => '請使用 Unix 時間戳記轉換器。本工具只換算時間長度。',
            ],
        ],
        'labels' => [
            'invalid' => '不是數字：:value',
            'invalid_unit' => '未知單位：:value',
            'unknown_unit' => '請選擇要換算的來源單位與目標單位',
        ],
    ],

    'temperature-converter' => [
        'name' => '溫度換算器',
        'title' => '溫度換算器：攝氏、華氏、克爾文與蘭金',
        'description' => '在攝氏、華氏、克爾文與蘭金之間換算溫度。',
        'faq' => [
            [
                'question' => '攝氏轉華氏的公式是什麼？',
                'answer' => '°F = °C × 9/5 + 32。例如，20 °C 等於 68 °F。',
            ],
            [
                'question' => '可以換算負溫度嗎？',
                'answer' => '可以。輸入負號即可，例如 -40。在 -40 時，攝氏和華氏刻度會相等。',
            ],
        ],
        'labels' => [
            'invalid' => '不是數字：:value',
            'invalid_unit' => '未知單位：:value',
            'unknown_unit' => '請選擇要換算的來源單位和目標單位',
        ],
    ],

    'speed-converter' => [
        'name' => '速度換算器',
        'title' => '速度換算器：公里/小時、英里/小時、公尺/秒、節與馬赫',
        'description' => '在公尺/秒、公里/小時、英里/小時、節、英尺/秒與馬赫之間換算速度。',
        'faq' => [
            [
                'question' => '如何將公里/小時換算成英里/小時？',
                'answer' => '除以 1.609344。例如，100 公里/小時約等於 62.14 英里/小時。',
            ],
            [
                'question' => '這裡的馬赫 1 是多少速度？',
                'answer' => '343 公尺/秒，即 20 °C 乾燥空氣中的音速。實際數值會隨溫度和海拔變化。',
            ],
        ],
        'labels' => [
            'invalid' => '不是數字：:value',
            'invalid_unit' => '未知單位：:value',
            'unknown_unit' => '請選擇要換算的來源單位和目標單位',
        ],
    ],

    'data-storage-converter' => [
        'name' => '資料儲存容量換算器',
        'title' => '資料儲存容量換算器：Bytes、KB、MB、GB、TB 與 GiB',
        'description' => '在位元、位元組、千位元組、百萬位元組、十億位元組、兆位元組，以及二進位的 KiB、MiB、GiB 與 TiB 之間，換算檔案和磁碟容量。',
        'faq' => [
            [
                'question' => '為什麼我的 1 TB 硬碟顯示約 931 GB？',
                'answer' => '硬碟廠商使用十進位單位（1 TB = 10¹² 位元組），許多系統則顯示二進位單位（1 TiB = 2⁴⁰ 位元組）。1 TB 約為 0.909 TiB，因此顯示為「931 GB」。',
            ],
            [
                'question' => '小寫 b 和大寫 B 有什麼差別？',
                'answer' => '小寫 b 代表位元（bit），大寫 B 代表位元組（byte），1 位元組等於 8 位元。網路速度通常以位元計算。',
            ],
        ],
        'labels' => [
            'invalid' => '不是數字：:value',
            'invalid_unit' => '未知單位：:value',
            'unknown_unit' => '請選擇要換算的來源單位和目標單位',
        ],
    ],

    'currency-converter' => [
        'name' => '貨幣換算器',
        'title' => '貨幣換算器：USD、EUR、GBP、JPY、VND 等 60 種貨幣',
        'description' => '在 60 種世界貨幣之間換算金額，包括美元、歐元、英鎊、日圓和越南盾，匯率每日更新。',
        'faq' => [
            [
                'question' => '匯率多久更新一次？',
                'answer' => '每天一次。這是買入價和賣出價之間的中間價，銀行或信用卡實際使用的匯率可能略有不同。',
            ],
            [
                'question' => '可以分享換算結果嗎？',
                'answer' => '可以。頁面網址會保存金額和貨幣，你可以加入書籤或把連結傳給別人。',
            ],
        ],
        'labels' => [
            'amount' => '金額',
            'rate_updated' => '市場中間價 · 更新於 :date',
            'common_amounts' => '常用金額',
            'other_currencies' => '換算成其他貨幣',
            'invalid' => '不是金額：:value',
            'rates_unavailable' => '無法載入匯率。請檢查網路連線後再試一次。',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy 手續費計算機',
        'title' => 'Etsy 手續費計算機 - Etsy 費用、利潤與損益兩平價格',
        'description' => '計算 Etsy 刊登費、交易手續費、付款處理費與站外廣告費，並查看每筆銷售的利潤與利潤率。',
        'faq' => [
            [
                'question' => 'Etsy 每筆銷售會收取哪些費用？',
                'answer' => '刊登費 $0.20、依商品價格加運費計算的 6.5% 交易手續費，以及付款處理費（美國為 3% + $0.25）。若訂單來自站外廣告，還會加收 12% 或 15% 的站外廣告費。',
            ],
            [
                'question' => '我的成本該填什麼？',
                'answer' => '填入該商品讓你花費的所有成本：材料、包裝，以及你支付的郵資。若不適用，運費或成本請維持為 0。',
            ],
            [
                'question' => '什麼是損益兩平價格？',
                'answer' => '指銷售收入剛好足以支付所有 Etsy 費用與你的成本、利潤為零的最低商品價格。',
            ],
            [
                'question' => '這些費用一定準確嗎？',
                'answer' => '計算依據為 Etsy 公布的標準費率。部分國家還會加收法規營運費或貨幣轉換費，且不含銷售稅，因此最終金額請以你的 Etsy 付款帳戶為準。',
            ],
        ],
        'fields' => [
            'price' => '商品價格',
            'shipping' => '收取的運費',
            'costs' => '你的成本',
        ],
        'labels' => [
            'order_total' => '訂單總額',
            'total_fees' => '費用總計',
            'of_order' => '佔訂單的 :percent',
            'costs' => '你的成本',
            'profit' => '利潤',
            'margin' => '利潤率',
            'break_even' => '損益兩平價格',
            'break_even_hint' => '不虧損的最低價格',
            'listing_fee' => '刊登費',
            'transaction_fee' => '交易手續費',
            'processing_fee' => '付款處理費',
            'offsite_ads_fee' => '站外廣告',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify 手續費計算機',
        'title' => 'Shopify 手續費計算機 - 交易手續費與每筆訂單利潤',
        'description' => '計算 Basic、Grow 與 Advanced 方案的 Shopify Payments 刷卡手續費與第三方交易手續費，並查看每筆訂單的利潤。',
        'faq' => [
            [
                'question' => 'Shopify 每筆銷售會抽取多少費用？',
                'answer' => '在美國使用 Shopify Payments 時，線上刷卡費用為 Basic 方案 2.9% + $0.30、Grow 方案 2.7% + $0.30、Advanced 方案 2.5% + $0.30。',
            ],
            [
                'question' => '什麼是第三方交易手續費？',
                'answer' => '若使用 PayPal 等其他付款服務商，除了該服務商自身的費用外，Shopify 還會收取 Basic 方案 2%、Grow 方案 1%、Advanced 方案 0.6% 的手續費。',
            ],
            [
                'question' => '是否包含每月方案費用？',
                'answer' => '不包含。本計算機顯示的是每筆訂單的費用。將每月方案費用除以訂單數量，即可得知每筆訂單分攤的成本。',
            ],
        ],
        'fields' => [
            'price' => '商品價格',
            'shipping' => '收取的運費',
            'costs' => '你的成本',
        ],
        'labels' => [
            'order_total' => '訂單總額',
            'total_fees' => '費用總計',
            'of_order' => '佔訂單的 :percent',
            'costs' => '您的成本',
            'profit' => '利潤',
            'margin' => '利潤率',
            'break_even' => '損益平衡價格',
            'break_even_hint' => '不虧損的最低價格',
            'card_fee' => '信用卡手續費',
            'third_party_fee' => '第三方手續費',
            'paypal_fee' => 'PayPal 手續費',
            'gateway_note' => '不包含您的付款服務供應商自行收取的費用。',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay 手續費計算機',
        'title' => 'eBay 手續費計算機 - 成交手續費與利潤',
        'description' => '計算 eBay 成交手續費、每筆訂單費用與 Promoted Listings 推廣費用,並查看您的利潤與損益平衡價格。',
        'faq' => [
            [
                'question' => 'eBay 成交手續費是多少?',
                'answer' => '在美國,大多數類別的費率為買家支付總額的 13.6%(最高 $7,500),超過的部分為 2.35%。部分類別適用其他費率,因此您可以自行調整費率。',
            ],
            [
                'question' => '什麼是每筆訂單費用?',
                'answer' => '訂單金額 $10 以下為 $0.30,超過則為 $0.40。',
            ],
            [
                'question' => 'Promoted Listings 如何計算?',
                'answer' => '請輸入您的廣告費率。計算機會依訂單總額收取,這正是推廣銷售的計費方式。',
            ],
            [
                'question' => '是否包含銷售稅?',
                'answer' => '不包含。eBay 也會對其代收的銷售稅收取成交手續費,因此您實際的費用可能會略高一些。',
            ],
        ],
        'fields' => [
            'price' => '商品價格',
            'shipping' => '收取的運費',
            'costs' => '您的成本',
        ],
        'labels' => [
            'order_total' => '訂單總額',
            'total_fees' => '總手續費',
            'of_order' => '佔訂單的 :percent',
            'costs' => '您的成本',
            'profit' => '利潤',
            'margin' => '利潤率',
            'break_even' => '損益平衡價格',
            'break_even_hint' => '不虧損的最低價格',
            'final_value_fee' => '成交手續費',
            'per_order_fee' => '每筆訂單費用',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal 手續費計算機',
        'title' => 'PayPal 手續費計算機 - 手續費與應收金額',
        'description' => '查看 PayPal 從一筆付款中收取多少費用,或計算要請款多少,才能在扣除手續費後收到確切金額。',
        'faq' => [
            [
                'question' => 'PayPal 收費多少?',
                'answer' => '在美國,PayPal Checkout 付款為 3.49% + $0.49,信用卡付款為 2.99% + $0.49,商品與服務付款為 2.99%。國際付款另加 1.5%。',
            ],
            [
                'question' => '如何收到確切的金額?',
                'answer' => '選擇「要求的金額」,並輸入您想收到的金額。計算機會算出應該請款的金額,讓您在扣除手續費後剛好收到該金額。',
            ],
            [
                'question' => '我該選擇哪種付款類型?',
                'answer' => 'PayPal Checkout 適用於透過您網站上的 PayPal 按鈕付款;信用卡付款適用於透過 PayPal 刷卡付款;商品與服務則適用於從 PayPal 帳戶付款給您的情況。',
            ],
        ],
        'fields' => [
            'amount' => '付款金額',
            'target' => '您想收到的金額',
        ],
        'labels' => [
            'payment' => '付款',
            'fee' => 'PayPal 手續費',
            'you_receive' => '您實收',
            'request' => '要求的金額',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => '利潤率計算機',
        'title' => '利潤率計算機 - 毛利率、加成率與售價',
        'description' => '根據成本與售價計算利潤、毛利率和加成率,或根據目標毛利率或加成率算出售價。',
        'faq' => [
            [
                'question' => '毛利率與加成率有什麼差別?',
                'answer' => '毛利率是利潤佔售價的比例,加成率是利潤佔成本的比例。成本 $40 的商品以 $100 售出,毛利率為 60%,加成率為 150%。',
            ],
            [
                'question' => '如何找出目標毛利率對應的售價?',
                'answer' => '選擇「依毛利率計算售價」,並輸入成本和您想要的毛利率。售價 = 成本 ÷ (1 − 毛利率)。',
            ],
            [
                'question' => '為什麼毛利率不能是 100%?',
                'answer' => '毛利率 100% 代表商品沒有任何成本,因此以實際成本計算,任何售價都無法達到。',
            ],
        ],
        'fields' => [
            'cost' => '成本',
            'price' => '售價',
            'margin' => '目標毛利率',
            'markup' => '目標加成率',
        ],
        'labels' => [
            'margin_too_high' => '毛利率必須低於 100%',
            'cost' => '成本',
            'price' => '售價',
            'profit' => '利潤',
            'margin' => '毛利率',
            'markup' => '加成率',
        ],
    ],

    'loan-calculator' => [
        'name' => '貸款計算機',
        'title' => '貸款計算機 - 每月還款額、利息與還清時間',
        'description' => '計算貸款的每月還款額、總利息與總成本，並了解額外還款如何縮短還款期。',
        'faq' => [
            [
                'question' => '每月還款額是怎麼計算的？',
                'answer' => '採用標準的本息攤還公式：還款額 = P × r ÷ (1 − (1 + r)^−n)，其中 P 為貸款金額，r 為月利率（年利率 ÷ 12），n 為還款月數。',
            ],
            [
                'question' => '每月額外還款有什麼作用？',
                'answer' => '額外還的每一筆錢都會直接用來償還本金，因此每個月累積的利息會減少，貸款能更早還清，總成本也更低。',
            ],
            [
                'question' => '是否包含手續費、保險或稅金？',
                'answer' => '不包含。本計算機僅計算固定利率下的本金與利息。貸款手續費、保險或房屋稅請另行加上。',
            ],
            [
                'question' => '如果利率是 0% 呢？',
                'answer' => '貸款金額會直接除以月數，且不收取任何利息。',
            ],
        ],
        'fields' => [
            'amount' => '貸款金額',
            'rate' => '年利率',
            'term_years' => '貸款期間（年）',
            'term_months' => '貸款期間（月）',
            'extra' => '每月額外還款',
        ],
        'labels' => [
            'term_required' => '請輸入至少 1 個月的貸款期間',
            'term_too_long' => '貸款期間最長為 100 年',
            'monthly_payment' => '每月還款額',
            'includes_extra' => '含額外還款 :amount',
            'total_interest' => '總利息',
            'of_total' => '佔總還款額的 :percent',
            'interest_saved' => '少付 :amount 利息',
            'total_paid' => '總還款額',
            'payoff_time' => '還清時間',
            'payments' => '共 :count 期月付款',
            'time_saved' => '提早 :time',
            'principal' => '貸款金額',
            'interest' => '利息',
            'note' => '假設利率固定、按月還款且無任何費用。',
        ],
    ],

    'mortgage-calculator' => [
        'name' => '房貸計算機',
        'title' => '房貸計算機 - 含稅金與保險的每月還款額',
        'description' => '根據房價、頭期款、利率與貸款期間計算每月房貸還款額，並納入房屋稅、保險與社區管理費。',
        'faq' => [
            [
                'question' => '每月還款額包含哪些項目？',
                'answer' => '包含貸款的本金與利息，加上每年房屋稅與房屋保險的十二分之一，以及每月的社區管理費（如有）。',
            ],
            [
                'question' => '我需要準備多少頭期款？',
                'answer' => '視貸款機構與貸款類型而定。20% 是常見的比例，因為通常可免付私人房貸保險（PMI），但許多貸款接受較低的頭期款。',
            ],
            [
                'question' => '有包含 PMI 嗎？',
                'answer' => '沒有。若頭期款低於 20%，貸款機構可能會加收 PMI。請將其年費加到房屋保險欄位中即可計入。',
            ],
            [
                'question' => '可以用於機動利率房貸嗎？',
                'answer' => '假設整個貸款期間利率固定。若是浮動利率房貸，則只會顯示目前利率下的月付金。',
            ],
        ],
        'fields' => [
            'price' => '房屋價格',
            'down_payment' => '頭期款',
            'rate' => '年利率',
            'term_years' => '貸款年限（年）',
            'property_tax' => '每年房屋稅',
            'insurance' => '每年住宅保險費',
            'hoa' => '每月管理費',
        ],
        'labels' => [
            'down_payment_too_high' => '頭期款最多為 100%',
            'term_required' => '請輸入至少 1 年的貸款年限',
            'monthly_payment' => '每月還款金額',
            'principal_interest' => '本金與利息',
            'of_payment' => '占還款金額的 :percent',
            'loan_amount' => '貸款金額',
            'down_payment_amount' => '頭期款 :amount',
            'total_interest' => '利息總額',
            'over_term' => '共 :count 期月付金',
            'property_tax' => '房屋稅',
            'insurance' => '住宅保險',
            'hoa' => '管理費',
            'taxes_fees' => '稅金、保險與管理費',
            'note' => '假設利率固定，不含房貸保險 (PMI) 與交易費用。',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => '複利計算機',
        'title' => '複利計算機 - 儲蓄與投資成長試算',
        'description' => '看看起始本金與每月投入的金額如何透過複利成長，可選擇每年、每季、每月或每日複利。',
        'faq' => [
            [
                'question' => '什麼是複利？',
                'answer' => '利息會加入本金餘額，之後這筆利息本身也會再產生利息。時間一長，利滾利的成長速度會超過存入的金額。',
            ],
            [
                'question' => '複利頻率會造成什麼差異？',
                'answer' => '指利息加入本金的頻率。頻率越高，在相同利率下賺得越多：年利率 7% 按月複利，實際年報酬率為 7.23%。',
            ],
            [
                'question' => '投入金額是在何時加入？',
                'answer' => '在每個月底加入。之後每筆投入的金額會在剩餘的月份中持續產生利息。',
            ],
            [
                'question' => '是否包含稅金或通貨膨脹？',
                'answer' => '不包含。結果為扣除稅金、手續費與通貨膨脹之前的餘額。',
            ],
        ],
        'fields' => [
            'principal' => '起始金額',
            'contribution' => '每月投入金額',
            'rate' => '年利率',
            'years' => '年數',
        ],
        'labels' => [
            'years_too_long' => '最多請輸入 100 年',
            'final_balance' => '最終餘額',
            'interest_earned' => '累積利息',
            'of_balance' => '占最終餘額的 :percent',
            'total_contributions' => '總存入金額',
            'effective_rate' => '有效年利率',
            'effective_rate_hint' => '已計入複利的利率',
            'principal' => '起始金額',
            'contributions' => '每月存入金額',
            'interest' => '利息',
            'note' => '存款於每月月底存入,不含稅金、手續費及通貨膨脹。',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => '儲蓄目標計算機',
        'title' => '儲蓄目標計算機 - 每月要存多少錢',
        'description' => '計算在期限內達成儲蓄目標,每月需要存多少錢,並納入目前已有的存款及其所產生的利息。',
        'faq' => [
            [
                'question' => '每月存款金額是怎麼計算的?',
                'answer' => '您目前的存款會隨利息成長至期限為止。計算機會找出能補足其餘目標的每月固定存款金額,並包含這些存款所產生的利息。',
            ],
            [
                'question' => '如果沒有利息怎麼辦?',
                'answer' => '請輸入 0%。此時每月存款金額就是尚需金額除以月數。',
            ],
            [
                'question' => '為什麼每月存款金額是 0?',
                'answer' => '您目前的存款加上所產生的利息,本身就能達成目標,因此不需要再存款。',
            ],
        ],
        'fields' => [
            'goal' => '儲蓄目標',
            'current' => '目前存款',
            'rate' => '年利率',
            'years' => '達成目標的年數',
        ],
        'labels' => [
            'years_required' => '請至少輸入 1 年',
            'years_too_long' => '請最多輸入 100 年',
            'monthly_deposit' => '每月存款',
            'for_months' => '共 :count 個月',
            'total_deposits' => '總存款',
            'interest_earned' => '賺得利息',
            'final_balance' => '最終餘額',
            'reached_without_deposits' => '您目前的存款本身就能達成目標',
            'current' => '目前存款',
            'deposits' => '每月存款',
            'interest' => '利息',
            'note' => '利息按月複利計算,存款於每月月底存入。',
        ],
    ],

    'roi-calculator' => [
        'name' => '投資報酬率計算機',
        'title' => '投資報酬率計算機 - ROI 與年化報酬率',
        'description' => '根據投入金額、回收金額與持有時間,計算投資報酬率、損益及年化投資報酬率。',
        'faq' => [
            [
                'question' => '投資報酬率是怎麼計算的?',
                'answer' => '投資報酬率 = (回收金額 − 投入金額) ÷ 投入金額。投入 10,000 並回收 15,000,投資報酬率為 50%。',
            ],
            [
                'question' => '什麼是年化投資報酬率?',
                'answer' => '能得到相同結果的每年成長率,也稱為 CAGR:(回收金額 ÷ 投入金額)^(1 ÷ 年數) − 1。可用來比較持有時間長短不同的投資。',
            ],
            [
                'question' => '投資報酬率(ROI)可以是負數嗎?',
                'answer' => '可以。如果收回的金額少於投入的金額,ROI 就會是負數,顯示的是虧損的比例。',
            ],
        ],
        'fields' => [
            'invested' => '投入金額',
            'returned' => '回收金額',
            'years' => '持有年數',
        ],
        'labels' => [
            'invested_required' => '請輸入投入金額',
            'roi' => 'ROI',
            'gain' => '獲利',
            'annualized_roi' => '年化 ROI',
            'annualized_hint' => '輸入持有年數即可查看',
            'multiple' => '資金倍數',
            'returned' => '回收金額',
            'invested' => '投入金額',
        ],
    ],

    'virtual-piano' => [
        'name' => '虛擬鋼琴',
        'title' => '虛擬鋼琴 - 用電腦鍵盤線上彈鋼琴',
        'description' => '在瀏覽器中以滑鼠、觸控、電腦鍵盤或 MIDI 鍵盤彈奏鋼琴，並即時顯示你所彈每個音符與和弦的名稱。',
        'faq' => [
            [
                'question' => '哪些電腦按鍵可以彈鋼琴？',
                'answer' => 'A、S、D、F、G、H、J、K、L 和 ; 對應白鍵，W、E、T、Y、U、O 和 P 對應黑鍵。Z 和 X 可降低或升高一個八度。',
            ],
            [
                'question' => '為什麼電腦鍵盤上有些和弦彈不出聲音？',
                'answer' => '許多電腦鍵盤無法同時偵測某些三個或以上按鍵的組合。觸控或 MIDI 鍵盤則沒有這個限制。',
            ],
            [
                'question' => '可以連接真正的電鋼琴嗎？',
                'answer' => '可以，只要電鋼琴具備 USB 或藍牙 MIDI，且你的瀏覽器支援 Web MIDI（例如 Chrome、Edge 和 Firefox）。若瀏覽器不支援，連接按鈕會隱藏。',
            ],
        ],
        'labels' => [
            'keyboard' => '鋼琴鍵盤',
            'playing' => '你正在彈奏',
            'octave' => '電腦按鍵起始音域',
            'octave_down' => '降低一個八度',
            'octave_up' => '升高一個八度',
            'connect_midi' => '連接 MIDI 鍵盤',
            'midi_connected' => '已連接：:name',
            'midi_none' => '找不到 MIDI 鍵盤。請插上鍵盤，系統會自動連接。',
            'midi_denied' => '瀏覽器已封鎖 MIDI 存取。請在網站設定中允許後再試一次。',
        ],
    ],

    'piano-chord-finder' => [
        'name' => '鋼琴和弦查詢',
        'title' => '鋼琴和弦查詢 - 和弦、組成音與轉位',
        'description' => '查看任何和弦由哪些鋼琴琴鍵組成。選擇根音、和弦類型與轉位，即可取得組成音、和弦記號與聲音。',
        'faq' => [
            [
                'question' => '什麼是轉位？',
                'answer' => '同一個和弦，但最低音不同。C 大三和弦在原位是 C–E–G，第一轉位是 E–G–C，第二轉位是 G–C–E。',
            ],
            [
                'question' => 'C/E 中的斜線是什麼意思？',
                'answer' => '斜線後面的字母是最低音。C/E 是以 E 為低音的 C 大三和弦，也就是它的第一轉位。',
            ],
            [
                'question' => '為什麼同一個黑鍵在某個和弦叫 D♭，在另一個和弦卻叫 C♯？',
                'answer' => '這是同一個琴鍵。名稱取決於和弦，因為和弦中每個音都使用各自的字母。查詢工具會選擇升降記號最少的根音名稱。',
            ],
        ],
        'labels' => [
            'keyboard' => '鋼琴鍵盤',
            'inversion_missing' => '此和弦在這裡沒有第三轉位，因此顯示第二轉位。',
            'play_chord' => '彈奏和弦',
            'play_notes' => '逐音彈奏',
        ],
    ],

    'piano-scale-finder' => [
        'name' => '鋼琴音階查詢',
        'title' => '鋼琴音階查詢 - 音階、組成音與指法',
        'description' => '在鋼琴上查看大調、小調、五聲、藍調與調式音階的琴鍵、音名和指法數字，並聆聽每個音階的演奏。',
        'faq' => [
            [
                'question' => '指法數字是什麼意思？',
                'answer' => '雙手都從拇指開始算：1 是拇指，2 是食指，3 是中指，4 是無名指，5 是小指。',
            ],
            [
                'question' => '這是唯一正確的指法嗎？',
                'answer' => '不是。這是廣為教授的單一八度上行指法，下行時反向彈奏即可。部分音階的指法會因老師和教材而異，而且更長的音階在最高音的手指也會改變。',
            ],
            [
                'question' => '各種小調音階有什麼差別？',
                'answer' => '自然小調使用其調號中的音。和聲小調將第 7 音升高。旋律小調將第 6 和第 7 音升高；傳統上上行時如此彈奏，下行時則使用自然小調。這裡上行與下行的彈法相同。',
            ],
        ],
        'labels' => [
            'keyboard' => '鋼琴鍵盤',
            'notes' => '音符',
            'degrees' => '音級',
            'finger_numbers' => '1 是大拇指，5 是小指。',
            'no_fingering' => '指法僅顯示於大調、自然小調與和聲小調音階。',
            'play_scale' => '播放音階',
        ],
    ],

    'piano-note-trainer' => [
        'name' => '鋼琴音符練習器',
        'title' => '鋼琴音符練習器 - 練習讀五線譜',
        'description' => '學習讀鋼琴音符。在高音譜表或低音譜表上看到音符後按下對應的琴鍵，並追蹤你的正確率與連續答對次數。',
        'faq' => [
            [
                'question' => '分數如何計算？',
                'answer' => '只有每個音符的第一次作答會計分。使用提示視為答錯，跳過音符則不會影響分數。',
            ],
            [
                'question' => '八度有影響嗎？',
                'answer' => '有。譜表上的每個位置都對應唯一的琴鍵，因此音名正確但八度不同也會被判定為錯誤。鍵盤上的每個 C 都有標示，方便你找位置。',
            ],
            [
                'question' => '可以用自己的鋼琴作答嗎？',
                'answer' => '可以，只要用 MIDI 連接電子鋼琴，並使用支援 MIDI 的瀏覽器，例如 Chrome、Edge 或 Firefox。',
            ],
        ],
        'labels' => [
            'keyboard' => '鋼琴鍵盤',
            'staff' => '顯示一個待讀音符的譜表',
            'prompt' => '這個音符是哪個琴鍵？',
            'correct_answer' => '答對了，是 :note',
            'wrong_answer' => '那是 :note，再試一次。',
            'score' => '第一次答對',
            'accuracy' => '正確率',
            'streak' => '連續答對',
            'best_streak' => '最佳連續紀錄',
            'hint' => '顯示琴鍵',
            'skip' => '跳過',
            'reset' => '重新開始',
            'connect_midi' => '連接 MIDI 鍵盤',
            'midi_connected' => '已連接：:name',
            'midi_none' => '找不到 MIDI 鍵盤。插上後會自動連接。',
            'midi_denied' => '瀏覽器封鎖了 MIDI 存取權限。請在網站設定中允許後再試一次。',
        ],
    ],

    'metronome' => [
        'name' => '節拍器',
        'title' => '線上節拍器 - 免費 BPM 節拍器，支援手動打拍速度',
        'description' => '線上節拍器，速度範圍 30 至 250 BPM，支援強拍重音、細分節拍與手動打拍測速，幫助你穩定掌握節奏。',
        'faq' => [
            [
                'question' => 'BPM 是什麼意思？',
                'answer' => '每分鐘拍數。60 BPM 代表每秒一拍，120 BPM 則是每秒兩拍。',
            ],
            [
                'question' => '如何找出一首歌的速度？',
                'answer' => '每拍按一下「Tap」。點幾下後，節拍器就會顯示平均速度。等待兩秒即可重新開始。',
            ],
            [
                'question' => '應該用什麼速度練習？',
                'answer' => '從不會出錯的速度開始，即使感覺很慢也沒關係。當你能連續幾次乾淨地彈完該段落後，再提高 2 到 5 BPM。',
            ],
        ],
        'labels' => [
            'tempo' => '速度',
            'slower' => '慢 1 BPM',
            'faster' => '快 1 BPM',
            'start' => '開始',
            'stop' => '停止',
            'tap' => '輕點節拍',
        ],
    ],

    'percentage-calculator' => [
        'name' => '百分比計算機',
        'title' => '百分比計算機 - 百分比、增加與折扣計算',
        'description' => '計算某數的百分之幾、一個數是另一個數的百分之幾、百分比變化,或折扣與漲價後的價格。',
        'faq' => [
            [
                'question' => '如何計算某個數字的百分比?',
                'answer' => '將數字乘以百分比,再除以 100。150 的 20% 就是 150 × 20 ÷ 100 = 30。',
            ],
            [
                'question' => '如何計算百分比增加幅度?',
                'answer' => '用新數字減去舊數字,除以舊數字,再乘以 100。從 80 增加到 100 就是 (100 − 80) ÷ 80 × 100 = 25%。',
            ],
            [
                'question' => '為什麼先增加 20% 再減少 20%,結果不會回到原本的數字?',
                'answer' => '因為每次百分比的基準數字不同。100 加 20% 是 120,而 120 的 20% 是 24,所以最後是 96。',
            ],
        ],
        'fields' => [
            'percent' => '百分比',
            'number' => '數字',
            'part' => '部分',
            'whole' => '整體',
            'from_value' => '舊數字',
            'to_value' => '新數字',
        ],
        'labels' => [
            'result' => '結果',
            'remaining' => '剩餘',
            'increase' => '增加',
            'decrease' => '減少',
            'difference' => '差額',
            'added' => '增加金額',
            'saved' => '折抵金額',
            'percent' => '百分比',
            'number' => '數字',
            'part' => '部分',
            'whole' => '整體',
            'from_value' => '舊數字',
            'to_value' => '新數字',
            'formula' => '公式',
            'whole_required' => '整體不可為 0',
            'from_required' => '舊數字不可為 0',
        ],
    ],

    'age-calculator' => [
        'name' => '年齡計算機',
        'title' => '年齡計算機 - 精確計算幾歲幾個月幾天',
        'description' => '輸入出生日期,即可算出精確的年、月、日年齡,以及已活天數和距離下次生日的時間。',
        'faq' => [
            [
                'question' => '年齡是如何計算的?',
                'answer' => '先計算從出生日期起經過的整年數,再計算整月數,最後是剩餘的天數,並已考量閏年與各月份天數不同的情況。',
            ],
            [
                'question' => '可以查詢另一個日期時的年齡嗎?',
                'answer' => '可以。將第二個日期改成出生日期之後的任何一天即可,過去或未來都可以。',
            ],
            [
                'question' => '如果我出生在 2 月 29 日怎麼辦?',
                'answer' => '在沒有 2 月 29 日的年份,本計算機會將你的生日算在 2 月 28 日。',
            ],
        ],
        'fields' => [
            'birth_date' => '出生日期',
            'on_date' => '計算此日期當天的年齡',
        ],
        'labels' => [
            'age' => '年齡',
            'next_birthday' => '距離下次生日還有',
            'born_on' => '出生於',
            'total_months' => '總月數',
            'total_weeks' => '總週數',
            'total_days' => '總天數',
            'total_hours' => '總小時數',
            'next_age' => '下次生日時的年齡',
            'date_required' => '請輸入兩個日期',
            'birth_after' => '出生日期必須早於另一個日期',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI 計算機',
        'title' => 'BMI 計算機 - 以公斤或磅計算身體質量指數',
        'description' => '依據身高與體重計算身體質量指數（BMI），查看所屬分類，並找出您身高對應的健康體重範圍。',
        'faq' => [
            [
                'question' => 'BMI 是如何計算的？',
                'answer' => 'BMI 是以體重（公斤）除以身高（公尺）的平方。體重 65 公斤、身高 1.70 公尺時，BMI 為 65 ÷ (1.70 × 1.70) = 22.5。',
            ],
            [
                'question' => '我該選擇哪一種分類？',
                'answer' => 'WHO 分類為國際通用標準。亞太地區的標準則將過重的起點訂為 23、肥胖訂為 25，因為許多亞洲族群在較低的 BMI 就會出現健康風險。',
            ],
            [
                'question' => 'BMI 適用於每個人嗎？',
                'answer' => '不適用。BMI 無法區分肌肉與脂肪，因此對運動員和年長者可能產生誤導。孕婦也不適用，兒童則需依年齡與性別使用專用的生長曲線圖。若要正確評估健康狀況，請諮詢醫師。',
            ],
        ],
        'fields' => [
            'height_cm' => '身高（公分）',
            'weight_kg' => '體重（公斤）',
            'height_ft' => '身高（英尺）',
            'height_in' => '身高（英寸）',
            'weight_lb' => '體重（磅）',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => '健康體重範圍',
            'for_your_height' => '（依您的身高）',
            'underweight' => '體重過輕',
            'healthy' => '健康體重',
            'overweight' => '過重',
            'obese' => '肥胖',
            'size_required' => '請輸入您的身高與體重',
            'height_unlikely' => '請檢查身高，數值應介於 50 到 300 公分之間',
            'note' => '僅適用於成年人。BMI 只是初步篩檢指標，並非診斷。',
        ],
    ],

    'image-cropper' => [
        'name' => '圖片裁切工具',
        'title' => '線上裁切圖片 - 免費相片裁切工具',
        'description' => '拖曳裁切框即可裁切 JPG、PNG 或 WebP 圖片，可選擇正方形、16:9、4:5 等固定比例，或輸入精確的像素尺寸。完全在瀏覽器中執行。',
        'faq' => [
            [
                'question' => '如何裁切成精確的尺寸？',
                'answer' => '輸入寬度與高度（以像素為單位），然後拖曳方框到你想保留的部分。',
            ],
            [
                'question' => '裁切會降低畫質嗎？',
                'answer' => '保留下來的部分不會被縮放。PNG 維持無損，JPG 或 WebP 則會以高品質重新儲存。',
            ],
            [
                'question' => '我的圖片會被上傳嗎？',
                'answer' => '不會。圖片是在你的瀏覽器中裁切，不會離開你的裝置。',
            ],
        ],
        'labels' => [
            'crop_area' => '裁切範圍：拖曳或使用方向鍵移動',
            'unsupported' => '你的瀏覽器無法開啟這張圖片。請試試 PNG、JPG、GIF 或 WebP 檔案',
            'original_size' => '原為 :size',
        ],
    ],

    'password-generator' => [
        'name' => '密碼產生器',
        'title' => '強密碼產生器 - 隨機又安全',
        'description' => '產生高強度的隨機密碼。可選擇長度，以及是否使用大寫、小寫、數字和符號。在你的瀏覽器中產生。',
        'faq' => [
            [
                'question' => '密碼應該多長？',
                'answer' => '至少使用 12 個字元，重要帳號則建議 16 個以上。增加長度比增加符號更能提升強度。',
            ],
            [
                'question' => '這些密碼可以安全使用嗎？',
                'answer' => '可以。密碼由瀏覽器的加密隨機數產生器產生，不會傳送或儲存。請將你要使用的密碼存入密碼管理工具。',
            ],
            [
                'question' => '什麼是易混淆字元？',
                'answer' => '容易搞混的字元，例如 I、l 和 1，以及 O、o 和 0。如果需要用眼睛看或手動輸入密碼，建議排除這些字元。',
            ],
        ],
        'labels' => [
            'choose_characters' => '至少開啟一種字元類型',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem Ipsum 產生器',
        'title' => 'Lorem Ipsum 產生器 - 預留位置文字',
        'description' => '依段落、句子或單字產生 Lorem Ipsum 預留位置文字，可輸出純文字或附上 HTML 段落標籤。',
        'faq' => [
            [
                'question' => '什麼是 Lorem Ipsum？',
                'answer' => '一種打亂的拉丁文，用來在正式文字完成前填充版面。內容源自西元前 45 年西塞羅的著作。',
            ],
            [
                'question' => '為什麼不直接用真正的文字？',
                'answer' => '可閱讀的文字會讓人把注意力放在內容上。預留位置文字能讓大家專注評估版面、字型和間距。',
            ],
            [
                'question' => '可以輸出成 HTML 嗎？',
                'answer' => '可以。開啟 HTML 標籤選項，就會用 <p> 標籤包住每個段落。',
            ],
        ],
    ],

    'text-diff' => [
        'name' => '文字比對工具',
        'title' => '文字比對 - 線上比較兩段文字',
        'description' => '比較兩段文字，逐行、逐字找出新增、刪除或修改的內容。你的文字只會留在瀏覽器中。',
        'faq' => [
            [
                'question' => '這些顏色代表什麼？',
                'answer' => '紅色行只出現在原始文字，綠色行只出現在修改後的文字。行內有差異的字詞會以更明顯的顏色標示。',
            ],
            [
                'question' => '可以忽略空格或大小寫嗎？',
                'answer' => '可以。開啟「忽略空格」或「忽略大小寫」後，僅有這類差異的行會視為相同。',
            ],
            [
                'question' => '「複製」會得到什麼？',
                'answer' => '統一差異格式（unified diff），也就是 Git 和修補工具使用的格式，以 − 表示刪除的行，+ 表示新增的行。',
            ],
        ],
        'labels' => [
            'placeholder_original' => '在此貼上第一個版本',
            'placeholder_changed' => '在此貼上第二個版本',
            'empty' => '貼上兩個版本的文字，即可查看差異。',
            'identical' => '兩段文字相同',
            'added' => '新增行數：:count',
            'removed' => '移除行數：:count',
        ],
    ],

    'regex-tester' => [
        'name' => '正規表示式測試工具',
        'title' => '正規表示式測試工具 - 線上測試正規表示式',
        'description' => '針對您的文字測試正規表示式。每個符合結果都會標示出來，並顯示位置與群組，還能預覽取代後的結果。',
        'faq' => [
            [
                'question' => '它使用哪一種正規表示式語法？',
                'answer' => '使用瀏覽器執行的 JavaScript 語法。大多數模式在 PHP、Python 和 Java 中的運作方式相同，但部分功能不同，例如 lookbehind 和具名群組。',
            ],
            [
                'question' => '如何在取代內容中使用群組？',
                'answer' => '第一個群組寫 $1，第二個寫 $2，具名群組寫 $<name>，整個符合的內容則寫 $&。',
            ],
            [
                'question' => '為什麼會顯示我的模式耗時過長？',
                'answer' => '巢狀重複（例如 (a+)+）可能讓引擎嘗試大量的組合。為避免頁面當機，測試會在 2 秒後停止。',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => '例如：(\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => '貼上要搜尋的文字',
            'placeholder_replacement' => '例如：$1',
            'hint_pattern' => '前後不需加斜線。旗標請在上方設定。',
            'hint_replacement' => '選填。填寫後即可查看取代後的文字。',
            'empty' => '輸入模式即可查看符合結果。',
            'match_count' => '符合數量：:count',
            'replaced' => '取代後',
            'too_slow' => '此模式耗時過長。請簡化模式，例如移除巢狀重複。',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML、CSS 與 JavaScript 壓縮工具',
        'title' => 'HTML、CSS 與 JS 壓縮工具 - 線上縮小程式碼',
        'description' => '移除 HTML、CSS 或 JavaScript 中的註解與多餘空白,讓網頁載入更快。程式碼只在你的瀏覽器中處理。',
        'faq' => [
            [
                'question' => '壓縮會改變我的程式碼運作方式嗎?',
                'answer' => '不會。這個工具只會移除瀏覽器會忽略的註解和空白,不會重新命名變數,也不會改寫你的程式碼。',
            ],
            [
                'question' => '可以把壓縮後的程式碼還原成易讀的格式嗎?',
                'answer' => '可以,使用程式碼美化工具就能重新加入換行與縮排。不過註解一旦移除就無法復原,請保留原始檔案。',
            ],
            [
                'question' => '為什麼 JavaScript 的壓縮結果比其他壓縮工具大?',
                'answer' => 'Terser 等建置工具還會縮短變數名稱並改寫運算式,能節省更多空間,但可能會讓依賴名稱的程式碼出錯。',
            ],
        ],
        'labels' => [
            'invalid_javascript' => '這段 JavaScript 有語法錯誤',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML 格式化工具',
        'title' => 'YAML 格式化與驗證工具 - 線上修正縮排',
        'description' => '以一致的縮排格式化 YAML、檢查錯誤並排序鍵名。註解、引號與數字都會維持你原本的寫法。',
        'faq' => [
            [
                'question' => '會保留我的註解嗎?',
                'answer' => '會。註解會留在所屬的鍵或值旁邊,但空白行會被移除。',
            ],
            [
                'question' => '格式化會改變我的值嗎?',
                'answer' => '不會。像 1.10、yes 和 0o14 這類的值會依照你輸入的內容原樣寫回,有加引號的文字也仍會保留引號。',
            ],
            [
                'question' => '為什麼 YAML 不接受 Tab 字元?',
                'answer' => 'YAML 標準只允許使用空格來縮排。請將每個 Tab 換成空格,然後再格式化一次。',
            ],
        ],
        'labels' => [
            'invalid' => '無效的 YAML',
            'comments_removed' => '這個檔案無法保留註解',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Cron 表達式解析器',
        'title' => 'Cron 表達式解析器 - 含義與下次執行時間',
        'description' => '貼上 cron 排程,即可查看每個欄位的含義,以及在你所在時區的下次執行時間。',
        'faq' => [
            [
                'question' => '這五個欄位分別代表什麼?',
                'answer' => '由左至右依序為:分鐘、小時、每月的日期、月份和每週的星期。星號代表每個值。',
            ],
            [
                'question' => '*/15 是什麼意思?',
                'answer' => '從最小值開始,每隔 15 個單位。在分鐘欄位中,代表每小時的第 0、15、30 和 45 分。',
            ],
            [
                'question' => '為什麼我的工作會在意料之外的日子執行?',
                'answer' => '如果同時設定了每月的日期和每週的星期,只要其中一個符合,cron 就會執行,而不是兩者都符合才執行。',
            ],
        ],
        'labels' => [
            'minute' => '分鐘',
            'hour' => '小時',
            'day' => '每月的日期',
            'month' => '月份',
            'weekday' => '每週的星期',
            'every_minute' => '每分鐘',
            'every_hour' => '每小時',
            'every_day' => '每天',
            'every_month' => '每個月',
            'every_weekday' => '每週的每一天',
            'either_day' => '當月的日期或星期其中一個符合時就會執行。',
            'next_runs' => '接下來的執行時間',
            'never' => '此排程永遠不會執行，因為該日期不存在。',
            'five_fields' => 'cron 排程需要 5 個欄位：「:line」',
            'seconds_field' => '這看起來是包含秒欄位的排程。請移除第一個欄位，並使用 5 個欄位：「:line」',
            'invalid_field' => ':field：「:value」無效',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML 實體編碼與解碼工具',
        'title' => 'HTML 實體編碼與解碼工具 - 線上 HTML 跳脫',
        'description' => '將 <、> 和 & 等字元轉換成 HTML 實體，讓它們以文字顯示，或將實體還原成一般字元。',
        'faq' => [
            [
                'question' => '什麼時候需要編碼 HTML？',
                'answer' => '當你想讓網頁把程式碼或特殊字元當成文字顯示時。若不編碼，瀏覽器會把 <b> 當成標籤，而不是顯示出來。',
            ],
            [
                'question' => '哪些字元一定會被編碼？',
                'answer' => '在 HTML 中具有特殊意義的五個字元：&、<、>、" 和 \'。開啟選項後，也可以編碼重音字母、符號和表情符號。',
            ],
            [
                'question' => '編碼後使用者輸入就安全了嗎？',
                'answer' => '對於標籤之間的文字和有引號的屬性是安全的。但在指令碼、樣式或連結中並不足夠，請改用你所用框架內建的跳脫功能。',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => '移除重複行',
        'title' => '線上移除重複行 - 清理清單',
        'description' => '刪除清單中重複的行，每行只保留第一個，並維持原本的順序。適用於電子郵件、關鍵字和記錄檔。',
        'faq' => [
            [
                'question' => '會保留哪一個重複的行？',
                'answer' => '第一個。其餘的行會維持原本的順序。',
            ],
            [
                'question' => '為什麼兩行看起來一樣卻都被保留？',
                'answer' => '它們可能在大小寫或空格上有差異。開啟「忽略大小寫」和「修剪行首尾空白」，就會視為相同。',
            ],
            [
                'question' => '有大小限制嗎？',
                'answer' => '沒有固定的限制。由於所有處理都在瀏覽器中進行，大多數電腦都能處理數十萬行的清單。',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => '行排序',
        'title' => '線上行排序 - A 到 Z、長度、隨機',
        'description' => '將清單依字母順序排列、反向排列、依行的長度排序，或隨機打亂。',
        'faq' => [
            [
                'question' => '數字如何排序？',
                'answer' => '開啟「依數值排序數字」後，「item 2」會排在「item 10」之前。關閉後則會逐位數比較。',
            ],
            [
                'question' => '帶重音的字母如何排序？',
                'answer' => '依你瀏覽本網站所用語言的字母順序排序，因此 é 或 ñ 等字母會排在母語讀者預期的位置。',
            ],
            [
                'question' => '可以多次打亂清單嗎？',
                'answer' => '可以。選擇其他排序方式後再按一次「打亂」，或編輯文字，即可得到新的隨機順序。',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => '花式文字產生器',
        'title' => '花式文字產生器 - 可複製貼上的字型',
        'description' => '將一般文字轉換成粗體、斜體、手寫體、哥德體等樣式，方便複製到社群媒體的個人簡介、貼文和聊天中。',
        'faq' => [
            [
                'question' => '這些是真正的字型嗎？',
                'answer' => '不是。它們是外觀像特殊樣式字母的 Unicode 字元，因此無論貼到哪裡都能保持外觀。',
            ],
            [
                'question' => '為什麼我會看到空白方框？',
                'answer' => '你的裝置或應用程式沒有包含這些字元的字型。請試試其他樣式，因為粗體和斜體在最多地方都能正常顯示。',
            ],
            [
                'question' => '有什麼缺點嗎？',
                'answer' => '螢幕閱讀器可能會略過這些字母，或是逐字朗讀，搜尋時也不一定找得到。請把它們用在裝飾上，不要用來呈現重要資訊。',
            ],
        ],
        'labels' => [
            'bold' => '粗體',
            'italic' => '斜體',
            'bold_italic' => '粗斜體',
            'sans_bold' => '現代粗體',
            'sans_italic' => '現代斜體',
            'script' => '手寫體',
            'bold_script' => '粗手寫體',
            'gothic' => '哥德體',
            'double_struck' => '雙線體',
            'monospace' => '打字機體',
            'circled' => '圓圈',
            'squared' => '方框',
            'wide' => '寬體',
            'strikethrough' => '刪除線',
            'underline' => '底線',
            'upside_down' => '上下顛倒',
            'copy' => '複製',
            'copied' => '已複製！',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Favicon 產生器',
        'title' => 'Favicon 產生器 - 用圖片製作 favicon.ico 與應用程式圖示',
        'description' => '將標誌或照片轉換成 favicon.ico 以及網站所需的各種圖示尺寸，並提供可加入的 HTML 程式碼。',
        'faq' => [
            [
                'question' => '下載內容有哪些？',
                'answer' => '一個 ZIP 檔，內含 favicon.ico（16、32 和 48 像素）、16 至 512 像素的 PNG 圖示、Apple touch icon、網頁應用程式資訊清單（web manifest）以及 HTML 程式碼。',
            ],
            [
                'question' => '我該用什麼圖片來製作？',
                'answer' => '建議使用至少 512 × 512 像素、形狀簡單的正方形圖片。細節太小或文字太長，在 16 像素下會看不清楚。',
            ],
            [
                'question' => '為什麼我的舊 favicon 還是顯示出來？',
                'answer' => '瀏覽器會將 favicon 快取很長一段時間。請用無痕視窗開啟網頁，或清除快取，就能看到新的圖示。',
            ],
        ],
        'labels' => [
            'unsupported' => '無法將此檔案讀取為圖片',
            'small_image' => '這張圖片只有 :size 像素，較大的圖示可能會模糊，建議盡量使用至少 512 × 512 的圖片。',
            'html_heading' => '請將以下內容加入 <head> 中',
        ],
    ],

    'wheel-spinner' => [
        'name' => '轉盤抽選器',
        'title' => '轉盤抽選器 - 轉動轉盤隨機抽出名字',
        'description' => '輸入名字或選項，轉動轉盤，讓它隨機抽出一個。適用於抽獎、課堂、遊戲和做決定。',
        'faq' => [
            [
                'question' => '轉盤公平嗎？',
                'answer' => '公平。每次轉動時，每個選項的機率都相同。在轉盤開始轉動之前，瀏覽器的安全隨機數產生器就已經決定了得獎者。',
            ],
            [
                'question' => '可以讓某個選項的中獎機率更高嗎？',
                'answer' => '可以。將它輸入在多行中，每一行都會有自己的扇形區塊。',
            ],
            [
                'question' => '如何抽出多位不同的得獎者？',
                'answer' => '開啟「每次轉動後移除得獎者」，就不會有人重複中獎。',
            ],
        ],
        'labels' => [
            'entry' => '選項 :number',
            'entries' => '項目（每行一個）',
            'spin' => '轉動',
            'winner' => '得獎者是',
            'history' => '先前的結果',
            'need_two' => '請至少新增兩個項目才能轉動。',
        ],
    ],

    'time-zone-converter' => [
        'name' => '時區轉換器',
        'title' => '時區轉換器 - 比較世界各地的時間',
        'description' => '將日期和時間轉換成其他時區，並查看各大城市目前的時間。已納入日光節約時間。',
        'faq' => [
            [
                'question' => '是否會考慮日光節約時間?',
                'answer' => '會。轉換器會依照您所選日期當天各城市適用的規則計算，而不是以今天的規則為準。',
            ],
            [
                'question' => '什麼是 UTC?',
                'answer' => 'UTC 即協調世界時，是所有時區計算的基準。UTC+7 表示比 UTC 快 7 小時。',
            ],
            [
                'question' => '清單中沒有我的城市，該選哪個?',
                'answer' => '請選擇位於同一時區的城市。多數國家選擇首都或最大城市即可。',
            ],
        ],
        'fields' => [
            'date' => '日期',
            'time' => '時間',
        ],
        'labels' => [
            'difference' => '時差',
            'ahead' => '「:city」快 :hours',
            'behind' => '「:city」慢 :hours',
            'same_time' => '時間相同',
            'skipped' => '此時刻時鐘會往前撥，因此第一個時區並不存在這個時間，已改用下一個有效時間。',
            'date_required' => '請輸入日期和時間',
        ],
    ],

    'vat-calculator' => [
        'name' => 'VAT 計算機',
        'title' => 'VAT 計算機 - 加上或扣除 VAT 與 GST',
        'description' => '將 VAT 加到價格上，或從已含稅的價格中算出未稅價格與稅額。適用任何稅率，包括 GST 和銷售稅。',
        'faq' => [
            [
                'question' => '如何從價格中扣除 VAT?',
                'answer' => '將價格除以 1 加稅率。以 20% VAT 為例，120 ÷ 1.20 = 100，所以 VAT 為 20。',
            ],
            [
                'question' => '為什麼不能直接從總價扣掉 20%?',
                'answer' => '因為 VAT 是未稅價格的 20%，而不是總價的 20%。120 的 20% 是 24，但其中實際的 VAT 只有 20。',
            ],
            [
                'question' => '我該使用哪個稅率?',
                'answer' => '稅率會因國家和商品而異。請向當地稅務機關確認最新稅率。',
            ],
        ],
        'fields' => [
            'price' => '價格',
            'vat_rate' => 'VAT 稅率',
        ],
        'labels' => [
            'net' => '未稅價格',
            'vat' => 'VAT',
            'gross' => '含稅價格',
            'price_required' => '請輸入價格',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => '越南薪資計算機',
        'title' => '越南 2027 年稅前轉稅後薪資計算機',
        'description' => '將越南薪資在稅前與稅後之間互相換算,採用 2027 年保險費率、家庭扣除額與個人所得稅。',
        'faq' => [
            [
                'question' => '越南的實領薪資(稅後薪資)是如何計算的?',
                'answer' => '實領薪資為稅前薪資扣除強制保險(10.5%)與個人所得稅後的金額。稅額是以扣除保險與家庭扣除額之後的餘額計算。',
            ],
            [
                'question' => '家庭扣除額是多少?',
                'answer' => '本人每月 1,550 萬越南盾,每位已登記的受扶養人 620 萬越南盾。',
            ],
            [
                'question' => '什麼是保險薪資?',
                'answer' => '公司為您申報社會保險所採用的薪資。如果低於您的稅前薪資,請填入該金額;留空請輸入 0,即以全額薪資計算。',
            ],
        ],
        'fields' => [
            'salary' => '月薪(VND)',
            'dependents' => '受扶養人數',
            'insurance_salary' => '保險薪資(VND,0 = 全額薪資)',
        ],
        'labels' => [
            'gross' => '稅前薪資',
            'net' => '稅後薪資',
            'insurance' => '保險',
            'social' => '社會保險',
            'health' => '健康保險',
            'unemployment' => '失業保險',
            'income' => '稅前所得',
            'personal_deduction' => '本人扣除額',
            'dependents_deduction' => '受扶養人扣除額',
            'taxable' => '應稅所得',
            'tax' => '個人所得稅',
            'note' => '此為估算結果,適用於簽訂 3 個月以上勞動合約的稅務居民,採用自 2027 年 1 月 1 日起適用的規定,不含免稅津貼。',
            'salary_required' => '請輸入薪資',
            'salary_too_high' => '此薪資過高,無法計算',
            'insurance_too_high' => '保險薪資高於此薪資,請重新輸入',
        ],
    ],

    'tip-calculator' => [
        'name' => '小費計算機',
        'title' => '小費計算機 - 含小費分帳',
        'description' => '計算帳單的小費金額,以及分帳時每個人要付多少。',
        'faq' => [
            [
                'question' => '小費該給多少?',
                'answer' => '依國家而異。在美國,餐廳通常給 15% 到 20%;在許多其他國家,服務費已包含在內,或只需給少許即可。',
            ],
            [
                'question' => '小費要以稅前還是稅後金額計算?',
                'answer' => '兩種都可以。傳統上以稅前金額計算,小費會稍微少一點。',
            ],
            [
                'question' => '進位是什麼意思?',
                'answer' => '每個人的分攤金額會進位到下一個整數金額,多出來的部分會加進小費。',
            ],
        ],
        'fields' => [
            'bill' => '帳單',
            'tip_percent' => '小費',
            'people' => '人數',
        ],
        'labels' => [
            'per_person' => '每人應付',
            'tip' => '小費',
            'bill' => '帳單金額',
            'total' => '含小費總額',
            'people' => '人數',
            'tip_per_person' => '每人小費',
            'bill_required' => '請輸入帳單金額',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'GPA 計算機',
        'title' => 'GPA 計算機 - 依學分計算平均成績點數',
        'description' => '依 4.0 制的等第成績計算 GPA，或以任意計分制的數字成績計算加權平均。',
        'faq' => [
            [
                'question' => 'GPA 是如何計算的？',
                'answer' => '將每個成績的點數乘以該課程的學分數，再把結果加總，最後除以總學分數。',
            ],
            [
                'question' => '每個等第各是多少點？',
                'answer' => 'A 為 4 點、B 為 3 點、C 為 2 點、D 為 1 點、F 為 0 點。加號會加 0.3，減號會減 0.3，但 A+ 同樣以 4 點計算。',
            ],
            [
                'question' => '可以用於滿分為 10、20 或 100 的成績嗎？',
                'answer' => '可以。請選擇數字成績，並以相同的計分制輸入所有成績，結果也會以該計分制呈現。',
            ],
        ],
        'labels' => [
            'course' => '課程',
            'credits' => '學分',
            'grade' => '成績',
            'add' => '新增課程',
            'remove' => '移除課程',
            'gpa' => 'GPA',
            'average' => '平均',
            'total_credits' => '總學分',
            'empty' => '請至少為一門課程選擇成績。',
        ],
    ],

    'online-timer' => [
        'name' => '線上計時器',
        'title' => '線上計時器、碼錶與番茄鐘 - 免費附音效',
        'description' => '在同一頁提供附音效的倒數計時器、可記錄分段時間的碼錶，以及幫助專注工作的番茄鐘。',
        'faq' => [
            [
                'question' => '切換到其他分頁後，計時器還會繼續運作嗎？',
                'answer' => '會。當你使用其他分頁時，計時器仍會繼續計時並響鈴，剩餘時間也會顯示在分頁標題上。請勿關閉分頁，也不要讓電腦進入睡眠。',
            ],
            [
                'question' => '為什麼聽不到聲音？',
                'answer' => '請確認音效已開啟、分頁沒有被靜音，且音量已調高。在手機上，也請關閉靜音模式。',
            ],
            [
                'question' => '什麼是番茄鐘工作法？',
                'answer' => '先專注工作 25 分鐘，再休息 5 分鐘。每完成四個循環，就休息較長的 15 分鐘。',
            ],
        ],
        'labels' => [
            'hours' => '小時',
            'minutes' => '分鐘',
            'seconds' => '秒',
            'minutes_short' => '分',
            'start' => '開始',
            'pause' => '暫停',
            'lap' => '分段',
            'skip' => '跳過',
            'finished' => '時間到了!',
            'focus' => '專注',
            'short_break' => '短休息',
            'long_break' => '長休息',
            'sessions' => '已完成的專注次數',
            'lap_time' => '單圈時間',
            'total_time' => '總時間',
        ],
    ],
];
