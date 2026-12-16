<?php

return [

    'json-formatter' => [
        'name' => 'JSON整形',
        'title' => 'JSON整形・検証ツール（オンライン）',
        'description' => 'JSONを整形・検証・圧縮・キー並べ替えします。エラーは行と列で表示されます。',
        'faq' => [
            ['question' => 'JSONはサーバーに送信されますか？', 'answer' => 'いいえ。整形と検証はすべてブラウザー内で行われます。'],
            ['question' => 'JSONを圧縮することもできますか？', 'answer' => 'はい。モードで「圧縮」を選ぶと空白をすべて削除します。'],
        ],
        'labels' => [
            'invalid' => '無効なJSON',
            'location' => ':line行目、:column列目',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSONビューアー',
        'title' => 'JSONビューアー（オンライン）- JSONをツリーで表示',
        'description' => 'JSONを折りたたみ可能なツリーで表示します。キーと値を検索し、任意のノードのパスをコピーできます。',
        'faq' => [
            ['question' => 'JSONはサーバーに送信されますか？', 'answer' => 'いいえ。JSONの解析とツリー表示はすべてブラウザー内で行われます。'],
            ['question' => '値へのパスを取得するには？', 'answer' => 'ツリーの行をクリックします。$.users[0].name のようなパスがツリーの下に表示され、ボタンでコピーできます。'],
            ['question' => '大きなファイルも開けますか？', 'answer' => 'はい。最初は上位の階層だけを表示し、深い階層は開いたときに表示するため、大きなドキュメントでも高速です。'],
        ],
        'labels' => [
            'invalid' => '無効なJSON',
            'location' => ':line行目、:column列目',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML整形',
        'title' => 'XML整形ツール（オンライン）',
        'description' => '好みのインデントでXMLを整形・検証します。',
        'faq' => [
            ['question' => 'XMLを検証しますか？', 'answer' => 'はい。ブラウザーのXMLパーサーが文書を確認し、最初のエラーを表示します。'],
            ['question' => 'コメントやCDATAは残りますか？', 'answer' => 'はい。コメント、CDATAセクション、処理命令はそのまま残ります。'],
        ],
        'labels' => [
            'invalid' => '無効なXML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL整形',
        'title' => 'SQL整形ツール（オンライン）',
        'description' => 'MySQL、PostgreSQL、SQLite、SQL Server、Oracle向けにSQLを整形します。',
        'faq' => [
            ['question' => '対応しているSQL方言は？', 'answer' => '標準SQL、MySQL、PostgreSQL、SQLite、SQL Server（T-SQL）、Oracle PL/SQLです。'],
            ['question' => 'クエリは実行されますか？', 'answer' => 'いいえ。ブラウザー内で整形するだけで、実行はされません。'],
        ],
        'labels' => [
            'invalid' => 'SQLを整形できませんでした',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML・CSS・JS整形',
        'title' => 'HTML・CSS・JavaScript整形ツール',
        'description' => '圧縮された、または読みにくいHTML、CSS、JavaScriptを読みやすく整形します。',
        'faq' => [
            ['question' => '圧縮されたコードを元に戻せますか？', 'answer' => 'はい。圧縮コードを貼り付けると、読みやすい行にインデントし直します。'],
            ['question' => 'コードの動作は変わりますか？', 'answer' => 'いいえ。変わるのは空白と改行だけです。'],
        ],
        'labels' => [],
    ],

    'data-converter' => [
        'name' => 'JSON・YAML・XML・CSV変換',
        'title' => 'JSONをYAML・XML・CSVに変換（オンライン）',
        'description' => 'JSON、YAML、XML、CSVの間でデータを相互に変換します。',
        'faq' => [
            ['question' => 'ネストしたオブジェクトはCSVでどうなりますか？', 'answer' => '各行はオブジェクトである必要があります。ネストした値はJSON文字列としてセルに書き出されます。'],
            ['question' => 'XMLはJSONにどう対応しますか？', 'answer' => '属性は@で始まるキー、繰り返す要素は配列、混在テキストは#textになります。'],
        ],
        'labels' => [
            'invalid_input' => '入力が無効です',
            'xml_unsupported' => 'XML入力にはDOMParser対応のブラウザーが必要です。',
            'csv_needs_rows' => 'CSV出力にはオブジェクトの配列が必要です。例: [{"id": 1}]',
            'row' => ':row行目',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'MarkdownをHTMLに変換',
        'title' => 'Markdown→HTML変換（プレビュー付き）',
        'description' => 'GitHub形式のMarkdownをHTMLに変換し、結果をプレビューします。',
        'faq' => [
            ['question' => 'どのMarkdown形式に対応していますか？', 'answer' => 'GitHub形式のMarkdownです。表、タスクリスト、コードブロックに対応しています。'],
            ['question' => 'プレビューは安全ですか？', 'answer' => 'はい。プレビューはスクリプトが実行できないサンドボックス内に表示されます。'],
        ],
        'labels' => [],
    ],

    'html-to-markdown' => [
        'name' => 'HTMLをMarkdownに変換',
        'title' => 'HTML→Markdown変換ツール（オンライン）',
        'description' => 'HTMLを、きれいなCommonMarkまたはGitHub形式のMarkdownにブラウザ上で変換します。',
        'faq' => [
            ['question' => 'CommonMarkとGFMの違いは何ですか？', 'answer' => 'CommonMarkはMarkdownの厳密な標準です。GitHub形式のMarkdownはこれに表、取り消し線、タスクリストを加えたものです。CommonMarkモードでは、表と取り消し線はHTMLのまま残します（CommonMarkではHTMLの記述が認められています）。'],
            ['question' => 'スクリプトやスタイルも変換されますか？', 'answer' => 'いいえ。Markdownには対応する書き方がないため、スクリプト、スタイル、フォームの要素は削除されます。'],
            ['question' => 'MarkdownをHTMLに戻せますか？', 'answer' => 'はい。ライブプレビュー付きの「MarkdownをHTMLに変換」ツールをご利用ください。'],
        ],
        'labels' => [],
    ],

    'timestamp-converter' => [
        'name' => 'Unixタイムスタンプ変換',
        'title' => 'Unixタイムスタンプ⇔日時 変換ツール',
        'description' => 'Unixタイムスタンプと日時を相互に変換します。UTCとローカル時刻で表示します。',
        'faq' => [
            ['question' => '秒とミリ秒のどちらですか？', 'answer' => '両方に対応しています。12桁以上の数値はミリ秒として扱います。'],
            ['question' => 'どの日付形式を入力できますか？', 'answer' => '2026-01-31T09:00:00ZのようなISO 8601形式や、一般的な日付形式です。'],
        ],
        'labels' => [
            'invalid' => 'Unixタイムスタンプまたは日付を入力してください。',
            'unix_seconds' => 'Unix（秒）',
            'unix_milliseconds' => 'Unix（ミリ秒）',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'ローカル（:zone）',
            'relative' => '相対時間',
        ],
    ],

    'color-converter' => [
        'name' => 'カラーコード変換',
        'title' => 'カラーコード変換：HEX・RGB・HSL・OKLCH',
        'description' => '透明度を含め、色をHEX、RGB、HSL、OKLCHの間で変換します。',
        'faq' => [
            ['question' => 'どの入力形式に対応していますか？', 'answer' => 'HEX（#rgb、#rrggbb、アルファ付き）、rgb()、hsl()、oklch()です。新旧どちらの記法も使えます。'],
            ['question' => 'OKLCHとは？', 'answer' => '同じ量の変化が目に同じだけ違って見える色空間です。最新のブラウザーはすべて対応しています。'],
        ],
        'labels' => [
            'invalid' => '色を認識できません。HEX、rgb()、hsl()、oklch()を使ってください。',
        ],
    ],

    'case-converter' => [
        'name' => '大文字・小文字変換',
        'title' => 'ケース変換：camelCase・snake_case・kebab-case',
        'description' => 'テキストをcamelCase、PascalCase、snake_case、kebab-case、Title Caseなどに変換します。',
        'faq' => [
            ['question' => '複数行をまとめて変換できますか？', 'answer' => 'はい。各行を個別に変換します。'],
            ['question' => '略語は正しく扱われますか？', 'answer' => 'はい。「getUserByID」や「HTTPResponse」も正しく単語に分割します。'],
        ],
        'labels' => [],
    ],

    'base64' => [
        'name' => 'Base64エンコード・デコード',
        'title' => 'Base64エンコーダー・デコーダー（オンライン）',
        'description' => 'テキストをBase64にエンコード、またはBase64をテキストにデコードします。UTF-8に完全対応。',
        'faq' => [
            ['question' => 'URLセーフなBase64とは？', 'answer' => '+と/の代わりに-と_を使い、末尾の=を省くため、URLにそのまま使えます。'],
            ['question' => '日本語や絵文字に対応していますか？', 'answer' => 'はい。テキストはまずUTF-8としてエンコードされます。'],
        ],
        'labels' => [
            'invalid' => '無効なBase64、または結果がUTF-8テキストではありません。',
        ],
    ],

    'url-encoder' => [
        'name' => 'URLエンコード・デコード',
        'title' => 'URLエンコーダー・デコーダー（オンライン）',
        'description' => 'URLやクエリ文字列の値をパーセントエンコード・デコードします。',
        'faq' => [
            ['question' => 'URLコンポーネントとURL全体の違いは？', 'answer' => 'URLコンポーネントは / ? & = もエンコードします。URL全体はそれらを残し、URLとして使えるようにします。'],
            ['question' => '+はスペースとしてデコードされますか？', 'answer' => 'はい。URLコンポーネントのデコード時は、HTMLフォームと同様に扱います。'],
        ],
        'labels' => [
            'invalid' => ':line行目のパーセントエンコードが無効です。',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWTデコーダー',
        'title' => 'JWTデコーダー：JSON Web Tokenの中身を確認',
        'description' => 'JSON Web Tokenをデコードし、ヘッダー、ペイロード、有効期限を確認します。',
        'faq' => [
            ['question' => 'トークンを貼り付けても安全ですか？', 'answer' => 'デコードはブラウザー内だけで行われます。それでも本番環境の有効なトークンの共有は避けてください。'],
            ['question' => '署名は検証されますか？', 'answer' => 'いいえ。検証には秘密鍵または公開鍵が必要で、それらはサーバーの外に出すべきではありません。'],
        ],
        'labels' => [
            'invalid' => 'JWTはドットで区切られた3つの部分からなります。',
            'invalid_part' => ':partをデコードできませんでした。',
            'header' => 'ヘッダー',
            'payload' => 'ペイロード',
            'claims' => '日時クレーム',
            'issued_at' => '発行日時',
            'not_before' => '有効開始',
            'expires_at' => '有効期限',
            'expired' => '期限切れ',
            'not_expired' => '有効',
            'signature_note' => '署名は未検証です。検証には秘密鍵または公開鍵が必要です。',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID・ULID生成',
        'title' => 'UUID v4・UUID v7・ULID生成ツール',
        'description' => 'ランダムなUUID v4、時刻順のUUID v7、ULIDをまとめて生成します。',
        'faq' => [
            ['question' => 'どのバージョンを使うべきですか？', 'answer' => 'UUID v7とULIDは作成順に並ぶため、データベースのキーに適しています。UUID v4は完全にランダムです。'],
            ['question' => '十分にランダムですか？', 'answer' => 'はい。ブラウザーの暗号論的に安全な乱数生成器を使用しています。'],
        ],
        'labels' => [],
    ],

    'hash-generator' => [
        'name' => 'ハッシュ生成',
        'title' => 'MD5・SHA-1・SHA-256・SHA-512ハッシュ生成',
        'description' => '任意のテキストからMD5、SHA-1、SHA-256、SHA-384、SHA-512のハッシュを生成します。',
        'faq' => [
            ['question' => 'パスワードのハッシュ化に使えますか？', 'answer' => 'パスワードを単純なハッシュで保存しないでください。サーバー側でbcryptやArgon2を使ってください。'],
            ['question' => 'MD5はまだ安全ですか？', 'answer' => 'チェックサム用途に限られます。MD5とSHA-1はセキュリティ用途では安全ではありません。'],
        ],
        'labels' => [
            'needs_https' => 'SHAハッシュには安全な接続（HTTPS）が必要です。HTTPSでこのページを開いてください。',
        ],
    ],

    'word-counter' => [
        'name' => '文字数カウント',
        'title' => '文字数・単語数カウントツール（オンライン）',
        'description' => 'あらゆる言語で単語数、文字数、文、段落、読了時間を数えます。',
        'faq' => [
            ['question' => '日本語や中国語の単語も数えられますか？', 'answer' => 'はい。ブラウザーの言語対応テキスト分割機能で単語を判定します。'],
            ['question' => '読了時間はどう計算しますか？', 'answer' => '1分あたり200語として計算し、切り上げます。'],
        ],
        'labels' => [
            'words' => '単語数',
            'characters' => '文字数',
            'characters_no_spaces' => '文字数（空白を除く）',
            'sentences' => '文の数',
            'paragraphs' => '段落数',
            'lines' => '行数',
            'reading_time' => '読了時間',
            'minutes' => ':count分',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XMLビューアー',
        'title' => 'XMLビューアー（オンライン）- XMLをツリーで表示',
        'description' => 'XMLを属性付きの折りたたみツリーで表示し、検索やパスのコピーができます。整形と検証も行います。',
        'faq' => [
            ['question' => 'XMLはサーバーに送信されますか？', 'answer' => 'いいえ。XMLの解析とツリー表示はブラウザー内で行われます。'],
            ['question' => '属性はどう表示されますか？', 'answer' => '属性は @id のように @ で始まるキーとして表示されます。子要素と混在するテキストは #text として表示されます。'],
        ],
        'labels' => [
            'invalid' => '無効なXML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTMLビューアー',
        'title' => 'HTMLビューアー（オンライン）- HTMLのプレビューと整形',
        'description' => 'HTMLを貼り付けると表示結果を確認でき、きれいにインデントされます。スクリプトはブロックされるので安全です。',
        'faq' => [
            ['question' => 'HTML内のJavaScriptは実行されますか？', 'answer' => 'いいえ。プレビューはスクリプトを無効にした隔離フレームなので、貼り付けたコードが実行されたりこのページにアクセスしたりすることはありません。'],
            ['question' => 'HTMLはアップロードされますか？', 'answer' => 'いいえ。整形もプレビューもブラウザー内で行われます。'],
        ],
    ],

    'css-validator' => [
        'name' => 'CSSバリデーター',
        'title' => 'CSSバリデーター（オンライン）- CSSのエラーチェック',
        'description' => '不明なプロパティ、無効な値、誤ったセレクター、閉じていない括弧を行番号付きで見つけます。',
        'faq' => [
            ['question' => '何を基準に有効と判断しますか？', 'answer' => 'ブラウザーのCSSエンジンに問い合わせます。お使いのブラウザーが対応していないプロパティや値が報告されるため、結果は最新ブラウザーに準拠します。'],
            ['question' => 'ベンダープレフィックス付きのプロパティが指摘されるのはなぜ？', 'answer' => '-moz- などのプレフィックスは特定のブラウザーでしか動きません。現在のブラウザーが認識しない場合は、まだ必要か確認できるよう一覧に表示します。'],
        ],
        'labels' => [
            'unsupported' => 'お使いのブラウザーではCSSをチェックできません。',
            'missing_colon' => '「プロパティ: 値」の形式ではありません：":text"',
            'empty_value' => '":property" に値がありません',
            'unknown_property' => '不明なプロパティ ":property"',
            'unknown_vendor_property' => 'このブラウザーはプレフィックス付きプロパティ ":property" に対応していません',
            'invalid_value' => '":property" の値が無効です：:value',
            'unknown_at_rule' => '不明な@ルール :name',
            'missing_selector' => 'ルールにセレクターがありません',
            'invalid_selector' => '無効なセレクター ":selector"',
            'unexpected_brace' => '対応する開き括弧のない "}" があります',
            'unexpected_text' => '予期しないテキスト ":text"',
            'unclosed_block' => 'ここで開いたブロックが閉じられていません',
            'valid' => 'エラーは見つかりませんでした。',
            'summary' => ':rules 個のルールと :declarations 個の宣言をチェックしました。',
            'found' => ':count 件の問題が見つかりました',
            'line' => ':line 行目',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel→HTML表',
        'title' => 'ExcelからHTMLテーブルへの変換（オンライン）',
        'description' => 'ExcelやGoogleスプレッドシートのセル、またはCSVを貼り付けると、プレビュー付きでHTMLテーブルを作成します。',
        'faq' => [
            ['question' => '.xlsxファイルをアップロードできますか？', 'answer' => '直接はできません。Excelでセルを選択してコピーし、ここに貼り付けてください。CSVファイルを開くこともできます。'],
            ['question' => 'HTMLはエスケープされますか？', 'answer' => 'はい。セル内の < や & などはエスケープされるので、貼り付けた内容がそのまま表示されます。'],
        ],
        'labels' => [
            'empty' => '行が見つかりません',
        ],
    ],

    'number-base-converter' => [
        'name' => '進数変換',
        'title' => '16進数・10進数・2進数・8進数の変換ツール',
        'description' => '10進数、16進数、2進数、8進数を相互に変換します。非常に大きな数や負の数にも対応します。',
        'faq' => [
            ['question' => '入力した進数をどう判断しますか？', 'answer' => '接頭辞を使います：16進数は0x、2進数は0b、8進数は0o。接頭辞がない場合、数字だけなら10進数、A〜Fを含めば16進数とみなします。「変換元」で指定することもできます。'],
            ['question' => 'サイズの上限はありますか？', 'answer' => '実質ありません。数値は多倍長整数として扱われ、すべての桁が保持されます。'],
        ],
        'labels' => [
            'invalid' => '有効な数値ではありません：:value',
            'decimal' => '10進数',
            'hex' => '16進数',
            'binary' => '2進数',
            'octal' => '8進数',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM→PX変換',
        'title' => 'REMとPXの相互変換ツール',
        'description' => '任意の基準フォントサイズで rem と px を相互に変換します。単一の値にもCSSブロック全体にも使えます。',
        'faq' => [
            ['question' => '基準フォントサイズはいくつにすべき？', 'answer' => 'ブラウザーの初期値は16pxなので、1rem = 16pxです。html要素で別のサイズを指定している場合は変更してください。'],
            ['question' => 'CSSを貼り付けられますか？', 'answer' => 'はい。テキスト内のrem値（逆方向ならpx値）をすべて変換し、それ以外はそのまま残します。'],
        ],
        'labels' => [
            'invalid_base' => '基準フォントサイズは0より大きくしてください',
        ],
    ],

    'color-shades' => [
        'name' => 'カラーシェード生成',
        'title' => 'HEXから色のティント・シェード・トーンを生成',
        'description' => 'HEX・RGB・HSLの色から、ティント・シェード・トーンを10%刻みで作成します。色見本をクリックするとコピーできます。',
        'faq' => [
            ['question' => 'ティント・シェード・トーンの違いは？', 'answer' => 'ティントは白、シェードは黒、トーンはグレーを混ぜた色です。各行は元の色から10%刻みで混色していきます。'],
            ['question' => 'どの色形式を入力できますか？', 'answer' => 'HEX（#3b82f6）、rgb()、hsl()、oklch() です。'],
        ],
        'labels' => [
            'invalid' => '有効な色ではありません。#3b82f6、rgb(59 130 246)、hsl(217 91% 60%) などを試してください。',
            'tints' => 'ティント',
            'shades' => 'シェード',
            'tones' => 'トーン',
        ],
    ],

    'image-to-base64' => [
        'name' => '画像→Base64',
        'title' => '画像をBase64に変換（オンライン）',
        'description' => '画像をBase64のデータURL、CSS背景、HTMLのimgタグ、Markdownに変換します。オフラインでも動作します。',
        'faq' => [
            ['question' => '画像はアップロードされますか？', 'answer' => 'いいえ。ファイルはブラウザーで読み込まれ、端末の外に出ることはありません。'],
            ['question' => '画像をBase64で埋め込むべきなのはどんなとき？', 'answer' => '小さなアイコンや画像でリクエストを減らしたいときです。Base64は元のファイルより約3分の1大きくなるため、大きな画像は通常のファイルを使いましょう。'],
        ],
        'labels' => [
            'invalid' => 'このファイルを画像として読み込めませんでした',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64→画像',
        'title' => 'Base64を画像にデコード（オンライン）',
        'description' => 'Base64またはデータURLを貼り付けると、画像のプレビューとサイズを表示し、ファイルとしてダウンロードできます。',
        'faq' => [
            ['question' => 'data:image/... の接頭辞は必要ですか？', 'answer' => 'いいえ。Base64だけでも動作します。画像の種類はファイル先頭のバイトから判定します。'],
            ['question' => '対応形式は？', 'answer' => 'PNG、JPEG、GIF、WebP、SVG、BMP、ICO、AVIF（ブラウザーが表示できるもの）です。'],
        ],
        'labels' => [
            'invalid' => '有効なBase64ではありません',
            'not_image' => 'このBase64にはブラウザーで表示できる画像が含まれていません',
        ],
    ],

    'binary-to-text' => [
        'name' => '2進数→テキスト',
        'title' => '2進数・ASCIIコードとテキストの変換（オンライン）',
        'description' => '2進数、16進数、8進数、10進数のASCIIコードをテキストに変換し、逆変換もできます。UTF-8と絵文字に対応。',
        'faq' => [
            ['question' => '10進数の形式とは？', 'answer' => '文字コードを読み書きします。たとえば "Hi" は 72 105 です。英語のテキストではASCIIコード、それ以外ではUnicodeのコードポイントになります。'],
            ['question' => 'バイトの間にスペースは必要ですか？', 'answer' => 'いいえ。0100100001101001 のような連続した値も自動で8ビットずつに区切ります。'],
        ],
        'labels' => [
            'invalid_token' => '":token" はこの形式では無効です',
            'byte_range' => '":token" は1バイト（255）を超えています',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'テキストの暗号化・復号',
        'title' => 'AES-256でテキストを暗号化・復号（オンライン）',
        'description' => 'パスワードを使ってAES-256-GCMでテキストを暗号化し、同じパスワードで復号します。',
        'faq' => [
            ['question' => '暗号化の強度は？', 'answer' => 'AES-256-GCMを使用します。鍵はパスワードからPBKDF2-SHA-256（25万回、ランダムなソルト）で生成されるため、長いパスワードが最も重要です。'],
            ['question' => '毎回結果が変わるのはなぜ？', 'answer' => '毎回新しいランダムなソルトとIVを使うため、同じテキストでも同じ結果にはなりません。どの結果も復号できます。'],
            ['question' => '他のツールで暗号化したテキストを復号できますか？', 'answer' => 'このツールで暗号化したテキストのみです。ほかのツールは形式が異なります。'],
        ],
        'labels' => [
            'unsupported' => 'このページではブラウザーの暗号化機能を使えません。安全な（https）ページを使ってください。',
            'password_required' => 'パスワードを入力してください',
            'invalid' => 'このツールで暗号化されたテキストではありません',
            'wrong_password' => 'パスワードが違うか、テキストが変更されています',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'ランダム絵文字ジェネレーター',
        'title' => 'ランダム絵文字ジェネレーター',
        'description' => 'すべてのカテゴリ、または顔・動物・食べ物・国旗などからランダムに絵文字を選びます。',
        'faq' => [
            ['question' => '本当にランダムですか？', 'answer' => 'はい。ブラウザーの安全な乱数生成器を使っています。'],
            ['question' => '絵文字の見た目が違うのはなぜ？', 'answer' => 'システムごとに絵文字フォントが異なるため、Apple・Android・Windowsで少しずつ見た目が変わります。'],
        ],
    ],

    'number-to-words' => [
        'name' => '数字→言葉',
        'title' => '数字を言葉（漢数字・英語）に変換',
        'description' => '数字を英語、スペイン語、ベトナム語、日本語（漢数字）の言葉に変換します。小数にも対応。',
        'faq' => [
            ['question' => 'どのくらい大きな数まで変換できますか？', 'answer' => '整数部は30桁まで、小数部は何桁でも変換できます。'],
            ['question' => '小数はどう読みますか？', 'answer' => '小数点以下は1桁ずつ読みます。たとえば 3.14 は「三点一四」です。'],
        ],
        'labels' => [
            'invalid' => '数値ではありません：:value',
            'too_large' => '数値は最大 :digits 桁までです',
        ],
    ],

];
