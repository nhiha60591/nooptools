<?php

return [
    'json-formatter' => [
        'name' => 'JSON 格式化工具',
        'title' => 'JSON 在线格式化与校验工具',
        'description' => '格式化、校验、压缩 JSON 并对其排序。出错时会显示具体的行号和列号。',
        'faq' => [
            [
                'question' => '我的 JSON 会被发送到服务器吗？',
                'answer' => '不会。格式化和校验完全在你的浏览器中进行。',
            ],
            [
                'question' => '也可以压缩 JSON 吗？',
                'answer' => '可以。将“模式”设为“压缩”即可去除所有空白字符。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的 JSON',
            'location' => '第 :line 行，第 :column 列',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON 查看器',
        'title' => 'JSON 在线查看器 - 以树形结构浏览 JSON',
        'description' => '以可折叠的树形结构查看 JSON。可搜索键和值，并复制任意节点的路径。',
        'faq' => [
            [
                'question' => '我的 JSON 会被发送到服务器吗？',
                'answer' => '不会。JSON 的解析和树形结构的绘制完全在你的浏览器中进行。',
            ],
            [
                'question' => '如何获取某个值的路径？',
                'answer' => '点击树中的任意一行，其路径（如 $.users[0].name）会显示在树的下方，并附有复制按钮。',
            ],
            [
                'question' => '能打开大文件吗？',
                'answer' => '可以。初始只绘制前几层，更深的层级在你展开时才绘制，因此大文档也能保持流畅。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的 JSON',
            'location' => '第 :line 行，第 :column 列',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML 格式化工具',
        'title' => 'XML 在线格式化与美化工具',
        'description' => '美化并校验 XML，缩进方式可自选。',
        'faq' => [
            [
                'question' => '会校验我的 XML 吗？',
                'answer' => '会。浏览器自带的 XML 解析器会检查文档，并报告第一个错误。',
            ],
            [
                'question' => '注释和 CDATA 会保留吗？',
                'answer' => '会。注释、CDATA 区段和处理指令都会原样保留。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的 XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL 格式化工具',
        'title' => 'SQL 在线格式化与美化工具',
        'description' => '格式化 MySQL、PostgreSQL、SQLite、SQL Server 和 Oracle 的 SQL 查询语句。',
        'faq' => [
            [
                'question' => '支持哪些 SQL 方言？',
                'answer' => '标准 SQL、MySQL、PostgreSQL、SQLite、SQL Server (T-SQL) 和 Oracle PL/SQL。',
            ],
            [
                'question' => '会执行我的查询吗？',
                'answer' => '不会。查询语句仅在你的浏览器中重新格式化，绝不会被执行。',
            ],
        ],
        'labels' => [
            'invalid' => '无法格式化 SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML、CSS 和 JS 美化工具',
        'title' => 'HTML、CSS 和 JavaScript 在线美化工具',
        'description' => '美化经过压缩或杂乱的 HTML、CSS 和 JavaScript 代码。',
        'faq' => [
            [
                'question' => '能还原压缩过的代码吗？',
                'answer' => '可以。粘贴压缩后的代码，即可重新缩进为易读的多行格式。',
            ],
            [
                'question' => '会改变代码的运行方式吗？',
                'answer' => '不会。只会改变空白和换行。',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON、YAML、XML 和 CSV 转换器',
        'title' => '在线将 JSON 转换为 YAML、XML、CSV 或 TOML',
        'description' => '在 JSON、YAML、XML、CSV 和 TOML 之间任意互相转换数据。',
        'faq' => [
            [
                'question' => '嵌套对象如何写入 CSV？',
                'answer' => '每一行必须是一个对象。嵌套的值会以 JSON 文本形式写入对应单元格。',
            ],
            [
                'question' => 'XML 如何映射为 JSON？',
                'answer' => '属性会变成以 @ 开头的键，重复的元素会变成数组，混合文本会放入 #text。',
            ],
        ],
        'labels' => [
            'invalid_input' => '输入无效',
            'xml_unsupported' => 'XML 输入需要支持 DOMParser 的浏览器。',
            'csv_needs_rows' => 'CSV 输出需要一个对象列表，例如 [{"id": 1}]。',
            'row' => '第 :row 行',
            'toml_needs_table' => 'TOML 输出需要顶层为 JSON 对象，例如 {"name": "app"}。',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown 转 HTML',
        'title' => 'Markdown 转 HTML 转换器（实时预览）',
        'description' => '将 GitHub 风格的 Markdown 转换为 HTML 并预览效果。',
        'faq' => [
            [
                'question' => '使用哪种 Markdown 风格？',
                'answer' => 'GitHub 风格的 Markdown，支持表格、任务列表和围栏代码块。',
            ],
            [
                'question' => '预览安全吗？',
                'answer' => '安全。预览显示在沙箱中，脚本无法运行。',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML 转 Markdown',
        'title' => '在线 HTML 转 Markdown 转换器',
        'description' => '在浏览器中将 HTML 转换为简洁的 CommonMark 或 GitHub 风格 Markdown。',
        'faq' => [
            [
                'question' => 'CommonMark 和 GFM 有什么区别？',
                'answer' => 'CommonMark 是严格的 Markdown 标准。GitHub 风格 Markdown 在其基础上增加了表格、删除线和任务列表。在 CommonMark 模式下，表格和删除线会保留为 HTML，这是 CommonMark 允许的。',
            ],
            [
                'question' => '脚本和样式会被转换吗？',
                'answer' => '不会。脚本、样式和表单元素会被移除，因为 Markdown 中没有对应的语法。',
            ],
            [
                'question' => '可以把 Markdown 转回 HTML 吗？',
                'answer' => '可以。请使用 Markdown 转 HTML 转换器，它还提供实时预览。',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix 时间戳转换器',
        'title' => 'Unix 时间戳转日期转换器',
        'description' => '将 Unix 时间戳转换为日期，或将日期转换为时间戳，支持 UTC 和你所在的时区。',
        'faq' => [
            [
                'question' => '秒还是毫秒？',
                'answer' => '都支持。12 位及以上的数字会按毫秒处理。',
            ],
            [
                'question' => '可以输入哪些日期格式？',
                'answer' => 'ISO 8601（如 2026-01-31T09:00:00Z）以及大多数常见日期格式。',
            ],
        ],
        'labels' => [
            'invalid' => '请输入 Unix 时间戳或日期。',
            'unix_seconds' => 'Unix 秒',
            'unix_milliseconds' => 'Unix 毫秒',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => '本地时间（:zone）',
            'relative' => '相对时间',
        ],
    ],

    'color-converter' => [
        'name' => '颜色转换器',
        'title' => '颜色转换器：HEX、RGB、HSL 和 OKLCH',
        'description' => '在 HEX、RGB、HSL 和 OKLCH 之间转换颜色，支持透明度。',
        'faq' => [
            [
                'question' => '支持哪些输入格式？',
                'answer' => 'HEX（#rgb、#rrggbb，可带透明度）、rgb()、hsl() 和 oklch()，支持现代语法或逗号分隔语法。',
            ],
            [
                'question' => '什么是 OKLCH？',
                'answer' => '一种色彩空间，数值变化相同时，人眼感知到的差异也相同。所有现代浏览器都支持它。',
            ],
        ],
        'labels' => [
            'invalid' => '无法识别的颜色。请使用 HEX、rgb()、hsl() 或 oklch()。',
        ],
    ],

    'case-converter' => [
        'name' => '大小写转换器',
        'title' => '大小写转换器：camelCase、snake_case、kebab-case',
        'description' => '将文本转换为 camelCase、PascalCase、snake_case、kebab-case、Title Case 等格式。',
        'faq' => [
            [
                'question' => '可以一次转换多行吗？',
                'answer' => '可以。每一行都会单独转换。',
            ],
            [
                'question' => '能正确处理缩写词吗？',
                'answer' => '能。“getUserByID”和“HTTPResponse”都会被拆分成正确的单词。',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 编码和解码',
        'title' => 'Base64 在线编码解码工具',
        'description' => '将文本编码为 Base64，或将 Base64 解码为文本，完整支持 UTF-8。',
        'faq' => [
            [
                'question' => '什么是 URL 安全的 Base64？',
                'answer' => '它用 - 和 _ 代替 + 和 /，并去掉 = 填充，因此可以直接用在 URL 中。',
            ],
            [
                'question' => '支持 emoji 和带重音的字符吗？',
                'answer' => '支持。文本会先编码为 UTF-8。',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 无效，或结果不是 UTF-8 文本。',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL 编码和解码',
        'title' => 'URL 在线编码解码工具',
        'description' => '对 URL 和查询字符串参数值进行百分号编码或解码。',
        'faq' => [
            [
                'question' => 'URL 组件还是完整 URL？',
                'answer' => 'URL 组件模式还会编码 / ? & = 等字符。完整 URL 模式会保留这些字符，确保 URL 仍然可用。',
            ],
            [
                'question' => '+ 会被解码为空格吗？',
                'answer' => '会，在解码 URL 组件时会这样处理，与 HTML 表单数据一致。',
            ],
        ],
        'labels' => [
            'invalid' => '第 :line 行的百分号编码无效。',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT 解码器',
        'title' => 'JWT 解码器：读取 JSON Web Token 声明',
        'description' => '解码 JSON Web Token，查看其头部、载荷和过期时间。',
        'faq' => [
            [
                'question' => '在这里粘贴令牌安全吗？',
                'answer' => '令牌仅在你的浏览器中解码。不过，仍应避免分享线上生产环境的令牌。',
            ],
            [
                'question' => '会验证签名吗？',
                'answer' => '不会。验证签名需要密钥或公钥，而这些绝不应离开你的服务器。',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT 由三部分组成，以点号分隔。',
            'invalid_part' => '无法解码 :part。',
            'header' => '头部（Header）',
            'payload' => '载荷（Payload）',
            'claims' => '时间声明',
            'issued_at' => '签发时间',
            'not_before' => '生效时间',
            'expires_at' => '过期时间',
            'expired' => '已过期',
            'not_expired' => '仍有效',
            'signature_note' => '未验证签名：验证需要密钥或公钥。',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID 和 ULID 生成器',
        'title' => 'UUID v4、UUID v7 和 ULID 在线生成器',
        'description' => '批量生成随机 UUID v4、按时间排序的 UUID v7 和 ULID。',
        'faq' => [
            [
                'question' => '应该使用哪个版本？',
                'answer' => 'UUID v7 和 ULID 按创建时间排序，适合用作数据库主键。UUID v4 则完全随机。',
            ],
            [
                'question' => '随机性够吗？',
                'answer' => '够。它们使用浏览器自带的密码学安全随机数生成器。',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => '哈希生成器',
        'title' => 'MD5、SHA-1、SHA-256 和 SHA-512 哈希生成器',
        'description' => '为任意文本生成 MD5、SHA-1、SHA-256、SHA-384 和 SHA-512 哈希值。',
        'faq' => [
            [
                'question' => '可以用它来哈希密码吗？',
                'answer' => '不要以普通哈希的形式存储密码，请在服务器上使用 bcrypt 或 Argon2。',
            ],
            [
                'question' => 'MD5 还安全吗？',
                'answer' => '仅适用于校验和。MD5 和 SHA-1 用于安全场景已被攻破。',
            ],
        ],
        'labels' => [
            'needs_https' => 'SHA 哈希需要安全（HTTPS）连接，请通过 HTTPS 打开本页面。',
        ],
    ],

    'word-counter' => [
        'name' => '字数和字符统计',
        'title' => '在线字数统计和字符统计工具',
        'description' => '统计任意语言文本的字数、字符数、句子数、段落数和阅读时间。',
        'faq' => [
            [
                'question' => '能统计日文或中文的词数吗？',
                'answer' => '能。词语由浏览器内置的语言感知文本分词器识别。',
            ],
            [
                'question' => '阅读时间是怎么计算的？',
                'answer' => '按每分钟 200 词计算，向上取整。',
            ],
        ],
        'labels' => [
            'words' => '字数',
            'characters' => '字符数',
            'characters_no_spaces' => '字符数（不含空格）',
            'sentences' => '句子数',
            'paragraphs' => '段落数',
            'lines' => '行数',
            'reading_time' => '阅读时间',
            'minutes' => ':count 分钟',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML 查看器',
        'title' => 'XML 在线查看器 - 以树形结构浏览 XML',
        'description' => '以可折叠的树形结构查看 XML，支持属性显示、搜索和节点路径，还能格式化和校验。',
        'faq' => [
            [
                'question' => '我的 XML 会发送到服务器吗？',
                'answer' => '不会。XML 在你的浏览器中解析并绘制成树形结构。',
            ],
            [
                'question' => '属性是如何显示的？',
                'answer' => '属性显示为以 @ 开头的键，例如 @id。与子元素混排的文本显示为 #text。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的 XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML 查看器',
        'title' => 'HTML 在线查看器 - 预览和美化 HTML',
        'description' => '粘贴 HTML 即可查看渲染效果，并获得整齐缩进的代码。脚本会被拦截，预览十分安全。',
        'faq' => [
            [
                'question' => 'HTML 中的 JavaScript 会运行吗？',
                'answer' => '不会。预览在禁用脚本的沙盒框架中进行，粘贴的代码无法运行，也无法访问本页面。',
            ],
            [
                'question' => '我的 HTML 会被上传吗？',
                'answer' => '不会。格式化和预览都在你的浏览器中完成。',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS 校验器',
        'title' => 'CSS 在线校验 - 检查 CSS 错误',
        'description' => '查找未知属性、无效值、错误的选择器和未闭合的大括号，并标出行号。',
        'faq' => [
            [
                'question' => '校验器如何判断是否有效？',
                'answer' => '它会调用你浏览器的 CSS 引擎。浏览器不支持的属性或值都会被报告，因此结果与现代浏览器保持一致。',
            ],
            [
                'question' => '为什么带厂商前缀的属性会被标记？',
                'answer' => '-moz- 之类的前缀只在某一种浏览器中有效。如果当前浏览器不认识它，就会被列出，方便你确认是否仍然需要。',
            ],
        ],
        'labels' => [
            'unsupported' => '你的浏览器无法检查 CSS。',
            'missing_colon' => '应为“属性: 值”，但发现“:text”',
            'empty_value' => '“:property”没有值',
            'unknown_property' => '未知属性“:property”',
            'unknown_vendor_property' => '此浏览器不支持带厂商前缀的属性“:property”',
            'invalid_value' => '“:property”的值无效：:value',
            'unknown_at_rule' => '未知的 @ 规则 :name',
            'missing_selector' => '规则缺少选择器',
            'invalid_selector' => '无效的选择器“:selector”',
            'unexpected_brace' => '意外的“}”，没有未闭合的代码块',
            'unexpected_text' => '意外的文本“:text”',
            'unclosed_block' => '此处开始的代码块未闭合',
            'valid' => '未发现错误。',
            'summary' => '已检查 :rules 条规则和 :declarations 条声明。',
            'found' => '发现 :count 个问题',
            'line' => '第 :line 行',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel 转 HTML 表格',
        'title' => '在线 Excel 转 HTML 表格工具',
        'description' => '粘贴 Excel 或 Google Sheets 中的单元格，或 CSV 数据，即可生成简洁的 HTML 表格，并实时预览。',
        'faq' => [
            [
                'question' => '可以上传 .xlsx 文件吗？',
                'answer' => '不能直接上传。请在 Excel 中选中单元格，复制后粘贴到这里。你也可以打开 CSV 文件。',
            ],
            [
                'question' => 'HTML 会被转义吗？',
                'answer' => '会。单元格中的 < 和 & 等字符都会被转义，因此表格显示的内容与你粘贴的完全一致。',
            ],
        ],
        'labels' => [
            'empty' => '未找到任何行',
        ],
    ],

    'number-base-converter' => [
        'name' => '进制转换器',
        'title' => '十六进制转十进制、十进制转十六进制及二进制转换器',
        'description' => '在十进制、十六进制、二进制和八进制之间转换数字。支持超大数和负数。',
        'faq' => [
            [
                'question' => '它怎么知道我输入的是哪种进制？',
                'answer' => '使用前缀：0x 表示十六进制，0b 表示二进制，0o 表示八进制。没有前缀时，纯数字视为十进制，含字母 A-F 则视为十六进制。你也可以在“源进制”中选择进制。',
            ],
            [
                'question' => '有大小限制吗？',
                'answer' => '基本没有限制。数字按大整数处理，每一位都会保留。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的数字：:value',
            'decimal' => '十进制',
            'hex' => '十六进制',
            'binary' => '二进制',
            'octal' => '八进制',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM 转 PX 转换器',
        'title' => 'REM 转 PX 及 PX 转 REM 转换器',
        'description' => '使用任意基准字号在 rem 和 px 之间互相转换。支持单个数值和整段 CSS 代码。',
        'faq' => [
            [
                'question' => '应该使用多大的基准字号？',
                'answer' => '浏览器默认字号为 16px，因此 1rem = 16px。如果你的网站在 html 元素上设置了其他字号，请相应修改。',
            ],
            [
                'question' => '可以粘贴 CSS 吗？',
                'answer' => '可以。文本中的所有 rem 值（反向转换时则为 px 值）都会被转换，其余内容保持不变。',
            ],
        ],
        'labels' => [
            'invalid_base' => '基准字号必须大于 0',
        ],
    ],

    'color-shades' => [
        'name' => '颜色深浅生成器',
        'title' => '根据 HEX 生成颜色的浅色、深色和灰调',
        'description' => '以 10% 为步长，生成任意 HEX、RGB 或 HSL 颜色的浅色、深色和灰调。点击色块即可复制。',
        'faq' => [
            [
                'question' => '浅色、深色和灰调有什么区别？',
                'answer' => '浅色是加入白色，深色是加入黑色，灰调是加入灰色。每一行都从你的颜色开始，以 10% 为步长过渡到纯混合色。',
            ],
            [
                'question' => '可以输入哪些颜色格式？',
                'answer' => 'HEX（#3b82f6）、rgb()、hsl() 和 oklch()。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的颜色。请尝试 #3b82f6、rgb(59 130 246) 或 hsl(217 91% 60%)。',
            'tints' => '浅色',
            'shades' => '深色',
            'tones' => '色调',
        ],
    ],

    'image-to-base64' => [
        'name' => '图片转 Base64',
        'title' => '图片转 Base64 在线转换工具',
        'description' => '将图片转换为 Base64 data URL、CSS 背景、HTML img 标签或 Markdown。可离线使用。',
        'faq' => [
            [
                'question' => '我的图片会被上传吗？',
                'answer' => '不会。文件由浏览器读取，始终不会离开你的设备。',
            ],
            [
                'question' => '什么时候适合把图片内联为 Base64？',
                'answer' => '适合小图标和小图片，可以减少一次请求。Base64 比原文件大约大三分之一，所以大图片还是建议使用普通文件。',
            ],
        ],
        'labels' => [
            'invalid' => '无法将此文件读取为图片',
        ],
    ],

    'background-remover' => [
        'name' => '背景移除工具',
        'title' => '在线移除图片背景，免费使用',
        'description' => '几秒钟即可移除照片背景。可获得透明背景的 PNG，也可将主体放在纯色背景上。',
        'faq' => [
            [
                'question' => '我的图片会被上传吗？',
                'answer' => '仅在使用 AI 方式时会上传。纯色单一背景的图片（如大多数 Logo 和图标）会直接在你的浏览器中处理，绝不会离开你的设备。照片会通过 HTTPS 发送到我们的服务器，由 AI 模型处理，并在一小时内删除。图片绝不会被共享，也不会用于其他任何用途。',
            ],
            [
                'question' => '自动、AI 和纯色背景有什么区别？',
                'answer' => '纯色背景会以平滑的边缘移除一种均匀的背景色，处理 Logo、图标和图形时效果最清晰。AI 会识别照片中的主体。当图片边缘为同一种颜色时，自动模式使用纯色背景，否则使用 AI。如果残留部分背景，请调高颜色容差；如果主体的部分区域消失，请调低。',
            ],
            [
                'question' => '哪些图片效果最好？',
                'answer' => '主体清晰单一、且背景与主体区分明显的照片，例如人物、商品或宠物。细小的发丝和透明物体可能需要简单修饰。',
            ],
            [
                'question' => '支持哪些格式和尺寸？',
                'answer' => '支持不超过 20 MB 且不超过 6000 × 6000 像素的 PNG、JPG 和 WebP 图片。输出结果始终为 PNG，尺寸与原图一致。',
            ],
        ],
        'labels' => [
            'unsupported' => '请使用不超过 20 MB 且不超过 6000 × 6000 像素的 PNG、JPG 或 WebP 图片',
            'rate_limited' => '短时间内处理的图片过多，请等待一分钟后再试',
            'timeout' => '处理时间过长，请重试，或换一张较小的图片',
            'failed' => '无法移除这张图片的背景，请换一张试试',
            'network' => '无法连接到服务器，请检查网络连接后重试',
            'method_solid' => '纯色背景 · 在浏览器中处理',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => '图片压缩',
        'title' => '在线压缩图片 - 减小 JPG、PNG 和 WebP 文件大小',
        'description' => '在浏览器中缩小 JPG、PNG 和 WebP 图片的体积。选择画质，即可查看节省了多少空间。不会上传任何内容。',
        'faq' => [
            [
                'question' => '我的图片会被上传吗？',
                'answer' => '不会。图片在浏览器中压缩，不会离开你的设备。',
            ],
            [
                'question' => '“智能”模式有什么作用？',
                'answer' => '它会让 JPG 照片保持 JPG 格式，其他图片（如 PNG 截图和图形）则保存为 WebP。WebP 比 PNG 小得多，并且支持透明。',
            ],
            [
                'question' => '应该选择多高的画质？',
                'answer' => '对于网页上的照片，70%–80% 是比较均衡的选择：文件小很多，而且肉眼很难看出差别。缩略图可以更低，需要放大查看的图片则可以更高。',
            ],
            [
                'question' => '为什么我的图片没有变小？',
                'answer' => '它已经被充分压缩过了。如果再次压缩无法节省空间，你会得到原始图片。',
            ],
        ],
        'labels' => [
            'unsupported' => '你的浏览器无法打开此图片。请尝试 PNG、JPG、GIF 或 WebP 文件',
            'size_change' => '原大小 :from（:percent）',
            'already_small' => '已充分压缩，保留原图',
        ],
    ],

    'image-resizer' => [
        'name' => '图片尺寸调整',
        'title' => '在线调整图片大小 - 修改宽度和高度（像素）',
        'description' => '将 JPG、PNG 或 WebP 图片调整为精确的像素宽度和高度，也可以保持原有比例。在浏览器中运行。',
        'faq' => [
            [
                'question' => '如何保持比例？',
                'answer' => '只填写宽度或只填写高度，另一项保持为 0，系统会自动计算。如果同时填写两项并选择“保持比例”，图片会适应该尺寸范围。',
            ],
            [
                'question' => '可以把图片放大吗？',
                'answer' => '可以，每边最大 10,000 像素。放大无法增加细节，因此小图会显得更模糊。',
            ],
            [
                'question' => '我会得到什么格式？',
                'answer' => '与原图相同：JPG 仍为 JPG，PNG 仍为 PNG，WebP 仍为 WebP。其他格式（如 GIF）会保存为 PNG。',
            ],
            [
                'question' => '我的图片会被上传吗？',
                'answer' => '不会。图片在浏览器中调整大小，不会离开你的设备。',
            ],
        ],
        'labels' => [
            'unsupported' => '你的浏览器无法打开此图片。请尝试 PNG、JPG、GIF 或 WebP 文件',
            'size_required' => '请输入宽度、高度或两者',
            'too_large' => '结果的每一边最多为 :max 像素',
            'original_size' => '原大小 :size',
        ],
    ],

    'image-converter' => [
        'name' => '图片格式转换',
        'title' => '图片格式转换 - 在线转换 PNG、JPG 和 WebP',
        'description' => '在浏览器中在 PNG、JPG 和 WebP 之间转换图片：WebP 转 PNG、PNG 转 JPG、JPG 转 WebP 等。不会上传任何内容。',
        'faq' => [
            [
                'question' => '可以转换哪些格式？',
                'answer' => '浏览器能打开的任何图片都可以，包括 PNG、JPG、GIF、WebP、SVG、BMP 和 AVIF，可转换为 PNG、JPG 或 WebP。',
            ],
            [
                'question' => '透明度会怎么处理？',
                'answer' => 'PNG 和 WebP 会保留透明度。JPG 无法存储透明度，因此透明区域会填充为你选择的背景色。',
            ],
            [
                'question' => '“质量”会改变什么？',
                'answer' => '决定 JPG 和 WebP 的压缩强度。质量越低，文件越小。PNG 是无损格式，因此不受质量设置影响。',
            ],
            [
                'question' => '支持动态 GIF 吗？',
                'answer' => '只会转换第一帧。',
            ],
        ],
        'labels' => [
            'unsupported' => '您的浏览器无法打开此图片。请尝试 PNG、JPG、GIF 或 WebP 文件',
            'format_unsupported' => '您的浏览器无法保存此格式,已保存为 PNG',
        ],
    ],

    'image-rotator' => [
        'name' => '图片旋转与翻转',
        'title' => '在线旋转图片 - 90° 旋转与图片翻转',
        'description' => '将图片旋转 90°、180° 或 270°,并可水平或垂直翻转以生成镜像。在浏览器中运行,不会上传任何内容。',
        'faq' => [
            [
                'question' => '为什么我的照片是横着的?',
                'answer' => '手机会把拍摄时的持握方向与图片分开存储,而有些应用会忽略这一信息。在此处旋转照片并下载,即可彻底修正。',
            ],
            [
                'question' => '如何制作图片的镜像?',
                'answer' => '开启“水平翻转”可左右互换,就像照镜子一样。“垂直翻转”则会把图片上下颠倒。',
            ],
            [
                'question' => '旋转会降低画质吗?',
                'answer' => 'PNG 图片会保留每一个像素。JPG 和 WebP 会以高质量重新保存,因此几乎看不出差别。',
            ],
        ],
        'labels' => [
            'unsupported' => '您的浏览器无法打开此图片。请尝试 PNG、JPG、GIF 或 WebP 文件',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 转图片',
        'title' => 'Base64 转图片在线解码工具',
        'description' => '粘贴 Base64 或 data URL，即可预览图片、查看尺寸并下载为文件。',
        'faq' => [
            [
                'question' => '需要 data:image/... 前缀吗？',
                'answer' => '不需要。纯 Base64 也可以，图片类型会根据文件开头的字节自动识别。',
            ],
            [
                'question' => '支持哪些格式？',
                'answer' => 'PNG、JPEG、GIF、WebP、SVG、BMP、ICO 和 AVIF，只要你的浏览器能显示即可。',
            ],
        ],
        'labels' => [
            'invalid' => '这不是有效的 Base64',
            'not_image' => '此 Base64 不包含浏览器可显示的图片',
        ],
    ],

    'binary-to-text' => [
        'name' => '二进制转文本',
        'title' => '二进制转文本及 ASCII 在线转换工具',
        'description' => '将二进制、十六进制、八进制或十进制 ASCII 码与文本互相转换。支持 UTF-8 和表情符号。',
        'faq' => [
            [
                'question' => '十进制格式有什么作用？',
                'answer' => '它读写字符编码，例如“Hi”对应 72 105。英文文本使用 ASCII 码，其他字符使用 Unicode 码位。',
            ],
            [
                'question' => '字节之间需要空格吗？',
                'answer' => '不需要。像 0100100001101001 这样的长串会自动拆分为 8 位字节。',
            ],
        ],
        'labels' => [
            'invalid_token' => '“:token”在此格式下无效',
            'byte_range' => '“:token”超出了一个字节的范围（255）',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => '文本加密解密',
        'title' => 'AES-256 在线文本加密解密',
        'description' => '使用 AES-256-GCM 通过密码加密文本，再用同一密码解密。',
        'faq' => [
            [
                'question' => '加密强度如何？',
                'answer' => '采用 AES-256-GCM。密钥由你的密码经 PBKDF2-SHA-256 进行 250,000 轮运算并加随机盐生成，因此使用长密码最为重要。',
            ],
            [
                'question' => '为什么每次输出都不一样？',
                'answer' => '每次都会使用新的随机盐和 IV，所以相同文本永远不会加密出相同结果。任何一个结果都能解密。',
            ],
            [
                'question' => '可以解密其他工具生成的文本吗？',
                'answer' => '只能解密本工具生成的文本。其他工具使用的格式不同。',
            ],
        ],
        'labels' => [
            'unsupported' => '你的浏览器在此处不支持加密，请使用安全（https）页面。',
            'password_required' => '请输入密码',
            'invalid' => '这不是本工具加密的文本',
            'wrong_password' => '密码错误，或文本已被修改',
        ],
    ],

    'random-emoji-generator' => [
        'name' => '随机表情生成器',
        'title' => '随机表情生成器 - 随机挑选 Emoji 表情',
        'description' => '从全部分类中随机获取 Emoji 表情，也可以只选笑脸、动物、食物、旗帜等分类。',
        'faq' => [
            [
                'question' => '结果真的是随机的吗？',
                'answer' => '是的。它使用浏览器内置的安全随机数生成器。',
            ],
            [
                'question' => '为什么有些表情看起来不一样？',
                'answer' => '每个系统都用自己的字体绘制表情，所以在 Apple、Android 和 Windows 上看起来会略有不同。',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA 验证码生成器',
        'title' => '2FA 验证码生成器 - 通过密钥获取 2FA 验证码（TOTP）',
        'description' => '粘贴 2FA 密钥或 otpauth:// 链接，即可获取当前的 6 位双重验证码。验证码在浏览器中生成，并会自动刷新。',
        'faq' => [
            [
                'question' => '我的 2FA 密钥会被发送到别处吗？',
                'answer' => '不会。验证码通过 Web Crypto API 在您的浏览器中计算。您的密钥不会发送到我们的服务器，也不会被存储。',
            ],
            [
                'question' => '在哪里可以找到 2FA 密钥？',
                'answer' => '开启双重验证时，大多数网站会显示一个二维码，旁边有“无法扫描？”之类的链接，点击后即可看到密钥，它由字母 A–Z 和数字 2–7 组成。',
            ],
            [
                'question' => '为什么我的验证码被拒绝？',
                'answer' => '验证码与时间有关，请检查设备时钟是否准确。如果网站使用了非标准设置，还请检查位数、周期和算法。',
            ],
            [
                'question' => '可以用于多个账号吗？',
                'answer' => '可以。将每个密钥或 otpauth:// 链接单独放在一行，即可同时查看所有验证码。',
            ],
            [
                'question' => '我应该用它来代替验证器应用吗？',
                'answer' => '可以用它来测试密钥、设置账号，或在手边没有手机时获取验证码。日常登录时，建议将密钥保存在验证器应用或密码管理器中。',
            ],
        ],
        'labels' => [
            'empty' => '在左侧粘贴 2FA 密钥或 otpauth:// 链接，即可查看验证码。',
            'next' => '下一个：',
            'refreshes' => ':seconds 秒后更新验证码',
            'invalid_secret' => '不是有效的 2FA 密钥：:value。请使用字母 A–Z 和数字 2–7。',
            'invalid_uri' => '无法读取此 otpauth:// 链接。',
            'hotp_unsupported' => '仅支持基于时间的（otpauth://totp）验证码。',
            'needs_https' => '您的浏览器仅允许在安全（https）页面上使用此工具。',
        ],
    ],

    'qr-code-generator' => [
        'name' => '二维码生成器',
        'title' => '免费二维码生成器 - 生成 SVG 或 PNG 格式的二维码',
        'description' => '将链接、文本、Wi-Fi 登录信息或名片转换为二维码。可自选颜色、尺寸和纠错级别,并下载为 SVG 或 PNG。无需注册,无水印。',
        'faq' => [
            [
                'question' => '这些二维码会过期吗?',
                'answer' => '不会。文本直接存储在二维码本身,而不是服务器上,因此只要内容有效,二维码就一直可用。不存在可被关闭的跟踪跳转。',
            ],
            [
                'question' => '应该下载 SVG 还是 PNG?',
                'answer' => 'SVG 是矢量图,任意尺寸都清晰锐利,最适合印刷和设计工具。PNG 是像素图,通用性强,适用于文档、聊天和网站等场景。',
            ],
            [
                'question' => '应该选择哪种纠错级别?',
                'answer' => '大多数情况下选择中级即可。如果二维码会印得很小、可能被弄脏或要在上面叠加 Logo,请选择高级。低级可为在屏幕上显示的长文本生成最小的二维码。',
            ],
            [
                'question' => '二维码能容纳多少文本?',
                'answer' => '低级别下最多可容纳 2,953 字节的文本,或 7,089 个数字。内容越多,二维码越密集,越难扫描,因此请尽量使用短链接。',
            ],
            [
                'question' => '可以更改颜色吗?',
                'answer' => '可以。可输入任意 HEX 颜色,但请保持深色码点搭配浅色背景,以确保对比度足够。许多扫描器无法识别深色背景上的浅色二维码。',
            ],
            [
                'question' => '我的文本会被发送到其他地方吗?',
                'answer' => '不会。二维码在您的浏览器中生成,因此文本(包括 Wi-Fi 密码)不会传到我们的服务器。',
            ],
            [
                'question' => '可以添加我的 Logo 吗?',
                'answer' => '可以。点击“Logo”旁边的“打开文件”,选择一张图片。图片会放置在二维码中央,同时二维码会自动切换为“高”纠错级别,以确保仍可正常扫描。请将 Logo 尺寸控制在 30% 或以下,并用手机测试扫描效果。',
            ],
        ],
        'labels' => [
            'details' => '版本 :version · :modules × :modules 模块',
            'too_long' => '文本过长,无法生成二维码。在当前纠错级别下,上限为 :limit 字节。请缩短文本或选择更低的级别。',
            'invalid_color' => '“:value”不是有效的颜色。请使用 HEX 代码,例如 #000000。',
            'logo_level' => '高纠错级别(Logo)',
            'invalid_logo' => 'Logo 必须是图片文件,例如 PNG、JPG 或 SVG。',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => '越南银行二维码生成器',
        'title' => '越南银行二维码生成器 - 创建银行转账二维码(静态或动态)',
        'description' => '生成所有越南银行 App 都能扫描的银行转账二维码。选择银行,输入账号,再填写金额和转账备注,即可得到动态二维码。',
        'faq' => [
            [
                'question' => '静态二维码和动态二维码有什么区别?',
                'answer' => '静态二维码只包含您的银行和账号,付款人需要自己输入金额。只需打印一次,即可用于所有收款。动态二维码还包含金额,付款人只需确认转账即可。请为每个订单或发票单独生成一个。',
            ],
            [
                'question' => '哪些 App 可以扫描?',
                'answer' => '越南所有支持 NAPAS 247 转账的银行 App 都可以,包括 Vietcombank、VietinBank、BIDV、Agribank、MB Bank、Techcombank、ACB 和 VPBank,以及 MoMo、ZaloPay 等电子钱包。',
            ],
            [
                'question' => '动态二维码会过期吗?',
                'answer' => '不会。这里的“动态”是指二维码包含金额,并不是指它存储在网上。所有信息都在二维码本身中,只要账户未注销,二维码就一直有效。',
            ],
            [
                'question' => '为什么我的转账备注里的重音符号被去掉了?',
                'answer' => '银行只接受不带重音的字母、数字和空格作为转账备注,因此“Thanh toán”会变成“Thanh toan”。备注最多可输入 50 个字符。',
            ],
            [
                'question' => '需要输入收款人姓名吗?',
                'answer' => '不需要。付款人的银行 App 会根据银行和账号查询姓名,并在确认转账前显示出来,方便付款人核对。',
            ],
            [
                'question' => '我的银行信息会被发送到任何地方吗?',
                'answer' => '不会。二维码是在您的浏览器中生成的,您的账号、金额和备注不会发送到我们的服务器。',
            ],
            [
                'question' => '交易编号有什么用?',
                'answer' => '可用来填写订单号、发票号或预订号,方便您对应每一笔付款。它会保存在二维码的参考字段中,同时也会添加到转账备注的开头,因为大多数银行在对账单中只显示备注。只能使用字母和数字,最多 25 个字符。',
            ],
        ],
        'labels' => [
            'hint_account' => '您在银行 App 中看到的账号,不含空格。不是银行卡号。',
            'hint_type_static' => '只包含您的账号。付款人自行输入金额,因此您可以只打印一次并重复使用。',
            'hint_type_dynamic' => '包含金额,付款人只需确认。请为每笔付款生成新的二维码。',
            'hint_transaction_id' => '订单号或发票号,用于对应付款。它会添加到转账备注的开头。',
            'hint_note' => '会显示在转账信息中。重音符号将自动去除。',
            'placeholder_account' => '例如 0123456789',
            'placeholder_amount' => '例如 250000',
            'placeholder_transaction_id' => '例如 DH1024',
            'placeholder_note' => '例如 订单付款',
            'any_amount' => '由付款人输入金额',
            'invalid_account' => '请输入有效的账号:最多 19 位字母或数字。',
            'invalid_bank' => '请从列表中选择一家银行。',
            'invalid_amount' => '动态二维码需要输入金额,或选择“静态”让付款人自己输入。',
            'note_too_long' => '交易编号和转账备注加起来最多 :max 个字符。',
            'invalid_transaction_id' => '交易编号只能包含字母和数字,最多 :max 个字符。',
        ],
    ],

    'number-to-words' => [
        'name' => '数字转文字',
        'title' => '数字转文字在线转换器',
        'description' => '将数字拼写为英语、西班牙语、越南语或日语文字，支持小数。',
        'faq' => [
            [
                'question' => '最多能转换多大的数字？',
                'answer' => '最多 30 位数字，小数位数不限。',
            ],
            [
                'question' => '小数怎么读？',
                'answer' => '小数点后逐位读出，例如 3.14 读作“three point one four”。',
            ],
        ],
        'labels' => [
            'invalid' => '不是数字：:value',
            'too_large' => '数字最多只能有 :digits 位',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML 校验器',
        'title' => 'TOML 在线校验 - 检查 TOML 语法',
        'description' => '检查 Cargo.toml、pyproject.toml 等 TOML 文件的语法错误，并精确定位到行和列。',
        'faq' => [
            [
                'question' => '支持哪个 TOML 版本？',
                'answer' => 'TOML 1.0，即 Cargo、Poetry、uv 及大多数其他工具使用的当前版本。',
            ],
            [
                'question' => '我的文件会被上传吗？',
                'answer' => '不会。文件在你的浏览器中解析。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的 TOML',
            'location' => '第 :line 行，第 :column 列',
            'valid' => '有效的 TOML。',
            'summary' => ':tables 个表，:keys 个键。',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript 校验器',
        'title' => 'JavaScript 在线校验 - 检查 JS 语法',
        'description' => '查找 JavaScript 语法错误，精确定位到行和列。代码只会被解析，绝不会被执行。',
        'faq' => [
            [
                'question' => '我的代码会被运行吗？',
                'answer' => '不会。代码仅由 acorn 解析器解析，其中的任何内容都不会被执行。',
            ],
            [
                'question' => '它会检查 bug 或代码风格吗？',
                'answer' => '不会。它只检查语法：括号、逗号、关键字等。要查找 bug 和风格问题，请使用 ESLint 等 linter 工具。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的 JavaScript',
            'location' => '第 :line 行，第 :column 列',
            'valid' => '未发现语法错误。',
            'summary' => '已按:type解析，包含 :statements 条顶层语句。',
            'module' => '模块',
            'script' => '脚本',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua 代码美化工具',
        'title' => 'Lua 代码美化与格式化在线工具',
        'description' => '使用统一的缩进和空格格式化 Lua 代码。基于流行的 Lua 格式化工具 StyLua。',
        'faq' => [
            [
                'question' => '支持哪些 Lua 版本？',
                'answer' => '支持 Lua 5.1 至 5.4 以及 Luau（Roblox）。',
            ],
            [
                'question' => '我的代码会被上传吗？',
                'answer' => '不会。StyLua 以 WebAssembly 形式在浏览器中运行，代码始终保留在你的设备上。',
            ],
        ],
        'labels' => [
            'invalid' => '无法格式化 Lua',
            'location' => '第 :line 行，第 :column 列',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON 转 JSONL 工具',
        'title' => 'JSON 转 JSONL（JSON Lines）在线转换工具',
        'description' => '将 JSON 数组转换为 JSON Lines（每行一个对象），也可以将 JSONL 转回 JSON 数组。',
        'faq' => [
            [
                'question' => '什么是 JSONL？',
                'answer' => 'JSON Lines 是一种每行一个 JSON 值的文本格式。由于可以逐行读取，它常用于日志、数据导出和机器学习数据集。',
            ],
            [
                'question' => '如果我的 JSON 不是数组怎么办？',
                'answer' => '单个对象会转换为单独一行。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的 JSON',
            'location' => '第 :line 行，第 :column 列',
            'invalid_line' => '第 :line 行的 JSON 无效',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML 转 JSON 工具',
        'title' => 'TOML 转 JSON 在线转换工具',
        'description' => '将 TOML 配置文件转换为 JSON。支持表、表数组和日期。',
        'faq' => [
            [
                'question' => 'TOML 日期如何转换？',
                'answer' => '由于 JSON 没有日期类型，日期和时间会转换为 ISO 8601 字符串。',
            ],
            [
                'question' => '我的文件会被上传吗？',
                'answer' => '不会。转换在你的浏览器中完成。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的 TOML',
            'location' => '第 :line 行，第 :column 列',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON 转 TOML 工具',
        'title' => 'JSON 转 TOML 在线转换工具',
        'description' => '将 JSON 转换为 TOML，用于配置文件。嵌套对象会转换为表。',
        'faq' => [
            [
                'question' => 'null 值会怎样处理？',
                'answer' => 'TOML 没有 null，因此值为 null 的键会被省略。',
            ],
            [
                'question' => '为什么 JSON 必须是对象？',
                'answer' => 'TOML 文档始终是一个由键组成的表，因此 JSON 的顶层必须是对象，而不能是数组或单个值。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的 JSON',
            'location' => '第 :line 行，第 :column 列',
            'needs_object' => '顶层必须是 JSON 对象，例如 {"name": "app"}。',
            'cannot_convert' => '无法转换为 TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML 转 JSX 工具',
        'title' => 'React 专用 HTML 转 JSX 工具',
        'description' => '将 HTML 转换为 React 可用的 JSX：className、htmlFor、style 对象、camelCase 属性和自闭合标签。',
        'faq' => [
            [
                'question' => '会做哪些转换？',
                'answer' => 'class 变为 className，for 变为 htmlFor，内联样式变为对象，tabindex 等属性变为 camelCase，空元素标签自动闭合，注释变为 JSX 注释。',
            ],
            [
                'question' => 'HTML 会被执行吗？',
                'answer' => '不会。HTML 在惰性模板中解析，脚本和事件处理程序都不会运行。',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown 表格生成器',
        'title' => 'Markdown 表格生成器（支持 Excel 或 CSV）',
        'description' => '粘贴 Excel、Google Sheets 或 CSV 中的单元格，即可生成整齐对齐的 Markdown 表格。',
        'faq' => [
            [
                'question' => '生成的表格可以在哪里使用？',
                'answer' => 'GitHub、GitLab、Notion、Obsidian 以及所有支持 GitHub 风格 Markdown 表格的地方。',
            ],
            [
                'question' => '单元格里的 | 字符怎么办？',
                'answer' => '会被转义为 \\|，不会破坏表格结构。',
            ],
        ],
        'labels' => [
            'empty' => '未找到任何行',
            'column' => '第 :number 列',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX 表格生成器',
        'title' => 'LaTeX 表格生成器（支持 Excel 或 CSV）',
        'description' => '粘贴电子表格或 CSV 中的单元格，即可生成 LaTeX tabular 表格，并自动转义特殊字符。',
        'faq' => [
            [
                'question' => '会处理特殊字符吗？',
                'answer' => '会。&、%、$、# 和 _ 等字符都会被转义，确保表格能正常编译。',
            ],
            [
                'question' => '可以去掉边框吗？',
                'answer' => '可以。关闭“边框”即可得到简洁的表格，仅在表头下方保留一条线。',
            ],
        ],
        'labels' => [
            'empty' => '未找到任何行',
            'caption' => '表格标题',
        ],
    ],

    'inches-to-pixels' => [
        'name' => '英寸转像素工具',
        'title' => '英寸转像素（及像素转英寸）工具',
        'description' => '按任意 DPI 在英寸和像素之间互相换算，适用于屏幕、打印和图片尺寸。',
        'faq' => [
            [
                'question' => '应该使用多少 DPI？',
                'answer' => 'CSS 和大多数屏幕用 96，旧款 Mac 和部分设计工具用 72，打印用 300。',
            ],
            [
                'question' => '可以一次换算多个数值吗？',
                'answer' => '可以。每行输入一个数值即可。',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI 必须大于 0',
            'invalid' => '不是有效数字：:value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => '罗马数字转换器',
        'title' => '罗马数字转换器及纹身日期转换',
        'description' => '将数字与罗马数字互相转换，还能把日期转换为罗马数字，用于纹身和刻字。',
        'faq' => [
            [
                'question' => '如何用罗马数字写日期？',
                'answer' => '用点、斜杠或短横线分隔输入，例如 12.25.2020。每一部分都会被转换，分隔符保持不变：XII.XXV.MMXX。',
            ],
            [
                'question' => '最大能转换多大的数字？',
                'answer' => '3999（MMMCMXCIX），这是标准罗马数字能表示的最大数。',
            ],
        ],
        'labels' => [
            'range' => ':value 超出范围。罗马数字的范围是 1 到 3999。',
            'invalid' => '不是有效的数字或罗马数字：:value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => '播放速度计算器',
        'title' => '视频和播客播放速度计算器',
        'description' => '计算视频、课程或播客以 1.25×、1.5×、2× 或任意倍速播放所需的时长。',
        'faq' => [
            [
                'question' => '可以输入哪些时间格式？',
                'answer' => '1:23:45、23:45、秒数，或 1h 20m 30s。',
            ],
            [
                'question' => '可以计算整个播放列表吗？',
                'answer' => '每行输入一个时长，即可查看每项在新倍速下的时长。',
            ],
        ],
        'labels' => [
            'invalid' => '不是有效的时长：:value',
            'saves' => '节省 :time',
            'adds' => '增加 :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON 多行字符串',
        'title' => 'JSON 多行字符串转换器 - 为 JSON 转义文本',
        'description' => '将多行文本转换为带 \\n 和转义引号的 JSON 字符串，或将 JSON 字符串还原为文本。',
        'faq' => [
            [
                'question' => '为什么 JSON 字符串不能跨行？',
                'answer' => 'JSON 不允许字符串中出现原始换行符，必须写成 \\n，引号则需写成 \\"。',
            ],
            [
                'question' => '可以反向转换吗？',
                'answer' => '可以。选择“解码”或点击“交换”，即可将 JSON 字符串还原为普通文本。',
            ],
        ],
        'labels' => [
            'invalid' => '这不是有效的 JSON 字符串',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => '多行转单行',
        'title' => '多行转单行工具 - 在线合并多行文本',
        'description' => '用空格、逗号或任意分隔符将多行文本合并为一行。',
        'faq' => [
            [
                'question' => '可以生成逗号分隔的列表吗？',
                'answer' => '可以。选择“逗号”或“逗号 + 空格”作为分隔符即可。',
            ],
            [
                'question' => '“去除首尾空格”有什么作用？',
                'answer' => '它会删除每行开头和结尾的空格，并去掉空行。',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => '小字生成器',
        'title' => '小字生成器 - ᴛɪɴʏ 小字、上标和下标',
        'description' => '生成小型大写字母、上标和下标小字，可粘贴到任何地方。',
        'faq' => [
            [
                'question' => '为什么有些字母保持原样？',
                'answer' => 'Unicode 并没有为每个字母提供小字版本，下标尤其如此。这些字母会保持不变。',
            ],
            [
                'question' => '可以在哪里使用？',
                'answer' => '社交媒体简介、用户名、聊天和文档中都可以使用。它是纯 Unicode 文本，而不是字体。',
            ],
        ],
        'labels' => [
            'small_caps' => '小型大写字母',
            'superscript' => '上标',
            'subscript' => '下标',
        ],
    ],

    'vertical-text-generator' => [
        'name' => '竖排文字生成器',
        'title' => '竖排文字生成器 - 从上到下书写文字',
        'description' => '将文字竖排，从上到下书写。每行变为一列，可从左到右或从右到左排列。',
        'faq' => [
            [
                'question' => '如何生成多列？',
                'answer' => '每一列单独写在一行输入中即可。',
            ],
            [
                'question' => '支持日文和中文吗？',
                'answer' => '支持。选择“从右到左”即可得到传统的竖排版式。',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => '故障文字生成器',
        'title' => '故障文字生成器 - 诡异 Zalgo 文字',
        'description' => '用叠加的 Unicode 符号把文字变成诡异的故障（Zalgo）文字，可复制粘贴到任何地方。',
        'faq' => [
            [
                'question' => '故障文字的原理是什么？',
                'answer' => '在每个字母的上方、中间和下方添加 Unicode 组合符号，它们会层层叠加并溢出到相邻的行。',
            ],
            [
                'question' => '在哪里都能正常显示吗？',
                'answer' => '大多数应用都能显示，但有些网站会限制或删除组合符号。使用“低”强度效果最好。',
            ],
        ],
    ],

    'readability-score' => [
        'name' => '可读性评分',
        'title' => 'Flesch-Kincaid 年级水平与可读性计算器',
        'description' => '计算英文文本的 Flesch 阅读难易度分数和 Flesch-Kincaid 年级水平。',
        'faq' => [
            [
                'question' => '多少分算好？',
                'answer' => '面向普通读者时，建议阅读难易度达到 60 分以上，或年级水平在 8 级以下。',
            ],
            [
                'question' => '支持其他语言吗？',
                'answer' => '这些公式是为英文设计的，其他语言的结果并不可靠。',
            ],
        ],
        'labels' => [
            'no_words' => '请输入一些英文文本',
            'reading_ease' => 'Flesch 阅读难易度',
            'grade_level' => 'Flesch-Kincaid 年级水平',
            'sentences' => '句子数',
            'words' => '单词数',
            'syllables' => '音节数',
            'words_per_sentence' => '每句单词数',
            'syllables_per_word' => '每词音节数',
            'very_easy' => '非常容易',
            'easy' => '容易',
            'fairly_easy' => '较容易',
            'standard' => '通俗英语',
            'fairly_difficult' => '较难',
            'difficult' => '难',
            'very_difficult' => '非常难',
        ],
    ],

    'random-color-generator' => [
        'name' => '随机颜色生成器',
        'title' => '随机颜色生成器 - HEX、RGB 和 HSL',
        'description' => '随机生成 HEX、RGB 或 HSL 格式的颜色，可选任意颜色，或仅限柔和、鲜艳、深色色调。',
        'faq' => [
            [
                'question' => '颜色是如何选取的？',
                'answer' => '在你所选色调的范围内，随机选取色相、饱和度和亮度。',
            ],
            [
                'question' => '可以复制单个颜色吗？',
                'answer' => '可以。点击色块即可复制其颜色值。',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => '易记密码生成器',
        'title' => '易记密码生成器 - 随机密码短语',
        'description' => '用随机单词组成高强度密码，好记又好输入。',
        'faq' => [
            [
                'question' => '这些密码安全吗？',
                'answer' => '足够长时就安全。每个单词约增加 8.8 位随机性；5 个单词加一个数字约有 51 位。重要账号建议使用 6 个或更多单词。',
            ],
            [
                'question' => '密码会被发送到别处吗？',
                'answer' => '不会。密码在你的浏览器中使用其安全随机数生成器生成。',
            ],
        ],
        'labels' => [
            'strength' => '每个密码约有 :bits 位随机性。',
        ],
    ],

    'username-generator' => [
        'name' => '用户名生成器',
        'title' => '随机用户名生成器 - 游戏和 Twitch 昵称',
        'description' => '为游戏、Twitch、社交媒体或测试账号生成独特的用户名。',
        'faq' => [
            [
                'question' => '用户名是怎么生成的？',
                'answer' => '随机组合一个形容词和一个名词，还可选择加上数字，让名字更独特。',
            ],
            [
                'question' => '这些用户名可以注册吗？',
                'answer' => '用户名是随机生成的，请到你要使用的网站上确认是否可用。',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Yes or No 生成器',
        'title' => 'Yes or No 生成器 - 随机帮你做决定',
        'description' => '拿不定主意？随机得到“是”或“否”的答案，还可加入“也许”选项。',
        'faq' => [
            [
                'question' => '答案真的是随机的吗？',
                'answer' => '是的。每个答案出现的概率相同，由浏览器的安全随机数生成器选出。',
            ],
            [
                'question' => '能回答“也许”吗？',
                'answer' => '可以。开启“包含‘也许’”即可。',
            ],
        ],
        'labels' => [
            'yes' => '是',
            'no' => '否',
            'maybe' => '也许',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => '真心话大冒险生成器',
        'title' => '真心话大冒险生成器 - 随机问题和挑战',
        'description' => '随机生成真心话问题和大冒险挑战，适合聚会和游戏之夜，老少皆宜。',
        'faq' => [
            [
                'question' => '问题适合全家一起玩吗？',
                'answer' => '适合。所有问题和挑战都适合朋友和家人一起玩。',
            ],
            [
                'question' => '题目是什么语言的？',
                'answer' => '真心话问题和大冒险挑战均为英文。',
            ],
        ],
        'labels' => [
            'truth' => '真心话',
            'dare' => '大冒险',
        ],
    ],

    'random-tongue-twister' => [
        'name' => '随机绕口令',
        'title' => '随机绕口令生成器',
        'description' => '随机获取一条经典英文绕口令，练习发音或考考朋友。',
        'faq' => [
            [
                'question' => '怎么使用这些绕口令？',
                'answer' => '每条念三遍，一遍比一遍快。非常适合练习口语，或在演讲前热身。',
            ],
            [
                'question' => '绕口令是什么语言的？',
                'answer' => '它们都是经典的英语绕口令。',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => '随机谚语生成器',
        'title' => '随机谚语生成器 - 英语谚语',
        'description' => '随机获取一条传统英语谚语，可用于激发灵感、学习道理或作为写作素材。',
        'faq' => [
            [
                'question' => '这些谚语出自哪里？',
                'answer' => '它们都是广为人知的传统英语俗语。',
            ],
            [
                'question' => '可以再换一条吗？',
                'answer' => '可以。点击“生成”即可获得一条新谚语。',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => '随机冷知识问答生成器',
        'title' => '随机冷知识问答题（附答案）',
        'description' => '随机获取常识类冷知识问答题及答案，适合知识竞赛和游戏之夜。',
        'faq' => [
            [
                'question' => '涵盖哪些主题？',
                'answer' => '科学、地理、自然、人体、数字等。',
            ],
            [
                'question' => '题目是什么语言的？',
                'answer' => '题目为英文。',
            ],
        ],
        'labels' => [
            'question' => '问题',
            'answer' => '答案',
        ],
    ],

    'random-word-generator' => [
        'name' => '随机单词生成器',
        'title' => '随机单词生成器 - 名词、法语和西班牙语单词',
        'description' => '随机获取英语名词、形容词或动词，或者带释义的法语和西班牙语单词。',
        'faq' => [
            [
                'question' => '随机单词可以用来做什么？',
                'answer' => '绘画题材、写作灵感、文字游戏、起名以及语言练习。',
            ],
            [
                'question' => '法语和西班牙语单词有翻译吗？',
                'answer' => '有。每个单词都会在括号中显示其英文释义。',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => '随机日本名字生成器',
        'title' => '随机日本名字生成器（含汉字）',
        'description' => '随机生成日本名字，以汉字显示并附罗马字读音，采用常见的姓氏和名字。',
        'faq' => [
            [
                'question' => '这些是真实的日本名字吗？',
                'answer' => '是的。它们由常见的日本姓氏和热门名字组合而成。',
            ],
            [
                'question' => '为什么姓氏在前？',
                'answer' => '日语中姓氏在前。括号中的罗马字采用英语中常见的名在前、姓在后的顺序。',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => '奇幻名字生成器',
        'title' => '奇幻名字生成器 - 矮人、巫师、吸血鬼和 D&D 名字',
        'description' => '为奇幻角色起名：精灵、矮人、巫师、吸血鬼、龙裔、提夫林、神祇等。',
        'faq' => [
            [
                'question' => '这些名字是独一无二的吗？',
                'answer' => '名字由音节和称号组合而成，因此能得到大量新组合。',
            ],
            [
                'question' => '可以在我的游戏或书中使用吗？',
                'answer' => '可以。这些名字是生成的，你可以随意使用。',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => '地名生成器',
        'title' => '奇幻城镇、王国和学校名字生成器',
        'description' => '为城镇、王国、地标、魔法学院和学校生成名称，还能提供故事背景创意。',
        'faq' => [
            [
                'question' => '什么是故事背景？',
                'answer' => '用一句话描述故事发生的地点，例如一座百年未曾下雨的浮空之城。',
            ],
            [
                'question' => '我可以在自己的游戏或书中使用这些名字吗？',
                'answer' => '可以。这些名字都是随机生成的，随你使用。',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => '书名生成器',
        'title' => '书名生成器 - 奇幻、悬疑、爱情和科幻',
        'description' => '为奇幻、悬疑、爱情、科幻和惊悚故事获取书名灵感。',
        'faq' => [
            [
                'question' => '这些是真实存在的书名吗？',
                'answer' => '不是。它们由模板生成，不过较短的书名可能会碰巧与现有图书重名。',
            ],
            [
                'question' => '可以选择题材吗？',
                'answer' => '可以，也可以选择“任意”来混合生成。',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => '万圣节服装生成器',
        'title' => '随机万圣节装扮创意生成器',
        'description' => '为个人或整个团体随机获取万圣节装扮创意。',
        'faq' => [
            [
                'question' => '它会给出什么样的创意？',
                'answer' => '一个特别设定加上一个经典角色，例如迪斯科吸血鬼或犯困的木乃伊。',
            ],
            [
                'question' => '有团体装扮吗？',
                'answer' => '有。开启“团体装扮”即可获得适合朋友和家人的创意。',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => '随机运动生成器',
        'title' => '随机运动生成器',
        'description' => '随机挑选运动项目，可用于游戏、体育课、绘画题材或尝试新事物。',
        'faq' => [
            [
                'question' => '一共有多少种运动？',
                'answer' => '60 多种，从射箭到瑜伽应有尽有。',
            ],
            [
                'question' => '可以不重复地挑选吗？',
                'answer' => '可以。每个列表中的运动项目都不会重复。',
            ],
        ],
    ],

    'length-converter' => [
        'name' => '长度换算器',
        'title' => '长度换算器：米、英尺、英寸、英里等',
        'description' => '在公制和英制长度单位之间换算：毫米、厘米、米、千米、英寸、英尺、码、英里和海里。',
        'faq' => [
            [
                'question' => '1 英寸等于多少厘米？',
                'answer' => '正好 2.54 厘米。自 1959 年起，1 英寸被定义为 25.4 mm。',
            ],
            [
                'question' => '可以在一个列表中混用单位吗？',
                'answer' => '可以。在数字后加上单位，例如 6 ft 或 12 in，该行就会按这个单位进行换算。',
            ],
        ],
        'labels' => [
            'invalid' => '不是数字：:value',
            'invalid_unit' => '未知单位：:value',
            'unknown_unit' => '请选择要换算的源单位和目标单位',
        ],
    ],

    'weight-converter' => [
        'name' => '重量换算器',
        'title' => '重量换算器：千克、磅、盎司、英石等',
        'description' => '在克、千克、吨、盎司、磅、英石、美吨、英吨和克拉之间换算重量和质量。',
        'faq' => [
            [
                'question' => '1 千克等于多少磅？',
                'answer' => '约 2.2046。1 磅正好等于 0.45359237 千克。',
            ],
            [
                'question' => '美吨和英吨有什么区别？',
                'answer' => '1 美吨（短吨）为 2,000 磅，约 907 千克。1 英吨（长吨）为 2,240 磅，约 1,016 千克。1 公吨为 1,000 千克。',
            ],
        ],
        'labels' => [
            'invalid' => '不是有效数字：:value',
            'invalid_unit' => '未知单位：:value',
            'unknown_unit' => '请选择要转换的源单位和目标单位',
        ],
    ],

    'volume-converter' => [
        'name' => '体积换算器',
        'title' => '体积换算器：升、加仑、杯、液量盎司等',
        'description' => '在毫升、升、立方米、茶匙、汤匙、杯、品脱、夸脱以及美制或英制加仑之间换算液体和烹饪用量。',
        'faq' => [
            [
                'question' => '美制加仑和英制加仑一样吗？',
                'answer' => '不一样。1 美制加仑约为 3.785 升，1 英制加仑约为 4.546 升。品脱和液量盎司也有区别，请选择正确的单位。',
            ],
            [
                'question' => '使用的是哪种杯？',
                'answer' => '美制常用杯，即 1/16 美制加仑，约 236.6 毫升。',
            ],
        ],
        'labels' => [
            'invalid' => '不是有效数字：:value',
            'invalid_unit' => '未知单位：:value',
            'unknown_unit' => '请选择要转换的源单位和目标单位',
        ],
    ],

    'area-converter' => [
        'name' => '面积换算器',
        'title' => '面积换算器：平方米、平方英尺、英亩、公顷等',
        'description' => '在平方毫米、平方厘米、平方米、平方千米、公顷、平方英寸、平方英尺、平方码、平方英里和英亩之间换算面积。',
        'faq' => [
            [
                'question' => '1 平方米等于多少平方英尺？',
                'answer' => '约 10.764。',
            ],
            [
                'question' => '1 英亩有多大？',
                'answer' => '43,560 平方英尺，约 4,047 m² 或 0.405 公顷。',
            ],
        ],
        'labels' => [
            'invalid' => '不是有效数字：:value',
            'invalid_unit' => '未知单位：:value',
            'unknown_unit' => '请选择要转换的源单位和目标单位',
        ],
    ],

    'time-converter' => [
        'name' => '时间换算器',
        'title' => '时间单位换算器：秒、分钟、小时、天、年等',
        'description' => '在纳秒、毫秒、秒、分钟、小时、天、周、月、年、十年和世纪之间换算时长。',
        'faq' => [
            [
                'question' => '这里的一个月或一年是多长？',
                'answer' => '一年按公历平均年 365.2425 天计算，一个月为其十二分之一，约 30.44 天。如需精确的日历跨度，请使用天数。',
            ],
            [
                'question' => '可以把时间戳转换成日期吗？',
                'answer' => '请使用 Unix 时间戳转换器。本工具用于换算时间长度。',
            ],
        ],
        'labels' => [
            'invalid' => '不是有效数字：:value',
            'invalid_unit' => '未知单位：:value',
            'unknown_unit' => '请选择要转换的源单位和目标单位',
        ],
    ],

    'temperature-converter' => [
        'name' => '温度换算器',
        'title' => '温度换算器：摄氏度、华氏度、开尔文和兰氏度',
        'description' => '在摄氏度、华氏度、开尔文和兰氏度之间换算温度。',
        'faq' => [
            [
                'question' => '摄氏度转华氏度的公式是什么？',
                'answer' => '°F = °C × 9/5 + 32。例如，20 °C 等于 68 °F。',
            ],
            [
                'question' => '可以换算负温度吗？',
                'answer' => '可以。输入负号即可，例如 -40。在 -40 度时，摄氏度和华氏度的数值相同。',
            ],
        ],
        'labels' => [
            'invalid' => '不是有效数字：:value',
            'invalid_unit' => '未知单位：:value',
            'unknown_unit' => '请选择要换算的原单位和目标单位',
        ],
    ],

    'speed-converter' => [
        'name' => '速度换算器',
        'title' => '速度换算器：km/h、mph、m/s、节和马赫',
        'description' => '在米每秒、千米每小时、英里每小时、节、英尺每秒和马赫之间换算速度。',
        'faq' => [
            [
                'question' => '如何将 km/h 换算为 mph？',
                'answer' => '除以 1.609344 即可。例如，100 km/h 约等于 62.14 mph。',
            ],
            [
                'question' => '这里的 1 马赫是多少速度？',
                'answer' => '343 m/s，即 20 °C 干燥空气中的声速。实际数值会随温度和海拔而变化。',
            ],
        ],
        'labels' => [
            'invalid' => '不是有效数字：:value',
            'invalid_unit' => '未知单位：:value',
            'unknown_unit' => '请选择要换算的原单位和目标单位',
        ],
    ],

    'data-storage-converter' => [
        'name' => '数据存储单位换算器',
        'title' => '数据存储单位换算器：字节、KB、MB、GB、TB 和 GiB',
        'description' => '在比特、字节、千字节、兆字节、吉字节和太字节，以及对应的二进制单位 KiB、MiB、GiB 和 TiB 之间换算文件和磁盘大小。',
        'faq' => [
            [
                'question' => '为什么我的 1 TB 硬盘只显示约 931 GB？',
                'answer' => '硬盘厂商使用十进制单位（1 TB = 10¹² 字节），而许多系统显示的是二进制单位（1 TiB = 2⁴⁰ 字节）。1 TB 约等于 0.909 TiB，因此显示为“931 GB”。',
            ],
            [
                'question' => 'b 和 B 有什么区别？',
                'answer' => '小写 b 表示比特（bit），大写 B 表示字节（byte），1 字节等于 8 比特。网速通常以比特为单位。',
            ],
        ],
        'labels' => [
            'invalid' => '不是有效数字：:value',
            'invalid_unit' => '未知单位：:value',
            'unknown_unit' => '请选择要换算的原单位和目标单位',
        ],
    ],

    'currency-converter' => [
        'name' => '货币换算器',
        'title' => '货币换算器：USD、EUR、GBP、JPY、VND 等 60 种货币',
        'description' => '在 60 种世界货币之间换算金额，包括美元、欧元、英镑、日元和越南盾，汇率每日更新。',
        'faq' => [
            [
                'question' => '汇率多久更新一次？',
                'answer' => '每天一次。这是买入价和卖出价之间的中间价，银行或银行卡实际使用的汇率可能略有不同。',
            ],
            [
                'question' => '可以分享换算结果吗？',
                'answer' => '可以。页面地址会保存金额和货币，你可以收藏或把链接发给别人。',
            ],
        ],
        'labels' => [
            'amount' => '金额',
            'rate_updated' => '市场中间价 · 更新于 :date',
            'common_amounts' => '常用金额',
            'other_currencies' => '换算成其他货币',
            'invalid' => '不是金额：:value',
            'rates_unavailable' => '无法加载汇率。请检查网络连接后重试。',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy 手续费计算器',
        'title' => 'Etsy 手续费计算器 - Etsy 费用、利润与保本价格',
        'description' => '计算 Etsy 刊登费、交易费、支付处理费和站外广告费，并查看每笔销售的利润和利润率。',
        'faq' => [
            [
                'question' => 'Etsy 每笔销售收取哪些费用？',
                'answer' => '每件商品 0.20 美元的刊登费，按商品价格加运费收取 6.5% 的交易费，以及支付处理费（美国为 3% + 0.25 美元）。当销售由站外广告带来时，还会加收 12% 或 15% 的站外广告费。',
            ],
            [
                'question' => '我应该输入哪些成本？',
                'answer' => '输入商品给你带来的全部成本：材料、包装以及你支付的邮费。如果不适用，运费或成本请保持为 0。',
            ],
            [
                'question' => '什么是保本价格？',
                'answer' => '指销售收入刚好能覆盖所有 Etsy 费用和你的成本的最低商品价格，此时利润为零。',
            ],
            [
                'question' => '这些费用一定准确吗？',
                'answer' => '计算依据 Etsy 公布的标准费率。部分国家还会加收监管运营费或货币兑换费，且不包含销售税，因此最终金额请以你的 Etsy 支付账户为准。',
            ],
        ],
        'fields' => [
            'price' => '商品价格',
            'shipping' => '收取的运费',
            'costs' => '你的成本',
        ],
        'labels' => [
            'order_total' => '订单总额',
            'total_fees' => '费用合计',
            'of_order' => '占订单的 :percent',
            'costs' => '你的成本',
            'profit' => '利润',
            'margin' => '利润率',
            'break_even' => '保本价格',
            'break_even_hint' => '不亏损的最低价格',
            'listing_fee' => '刊登费',
            'transaction_fee' => '交易费',
            'processing_fee' => '支付处理费',
            'offsite_ads_fee' => '站外广告',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify 手续费计算器',
        'title' => 'Shopify 手续费计算器 - 每笔订单的交易费与利润',
        'description' => '计算 Basic、Grow 和 Advanced 套餐下的 Shopify Payments 刷卡手续费和第三方交易费，并查看每笔订单的利润。',
        'faq' => [
            [
                'question' => 'Shopify 每笔销售收取多少费用？',
                'answer' => '在美国使用 Shopify Payments 时，线上刷卡付款的费用为：Basic 套餐 2.9% + 0.30 美元，Grow 套餐 2.7% + 0.30 美元，Advanced 套餐 2.5% + 0.30 美元。',
            ],
            [
                'question' => '什么是第三方交易费？',
                'answer' => '如果你使用 PayPal 等其他支付服务商，Shopify 会在服务商自身费用之外，另收 Basic 套餐 2%、Grow 套餐 1%、Advanced 套餐 0.6% 的费用。',
            ],
            [
                'question' => '是否包含月度套餐费用？',
                'answer' => '不包含。计算器显示的是每笔订单的费用。将月度套餐价格除以订单数量，即可得出每笔订单分摊的套餐成本。',
            ],
        ],
        'fields' => [
            'price' => '商品价格',
            'shipping' => '收取的运费',
            'costs' => '你的成本',
        ],
        'labels' => [
            'order_total' => '订单总额',
            'total_fees' => '费用合计',
            'of_order' => '占订单的 :percent',
            'costs' => '您的成本',
            'profit' => '利润',
            'margin' => '利润率',
            'break_even' => '保本价格',
            'break_even_hint' => '不亏本的最低价格',
            'card_fee' => '银行卡手续费',
            'third_party_fee' => '第三方手续费',
            'paypal_fee' => 'PayPal 手续费',
            'gateway_note' => '不包含您的支付服务商自身收取的费用。',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay 手续费计算器',
        'title' => 'eBay 手续费计算器 - 成交费与利润',
        'description' => '计算 eBay 成交费、每单费用和 Promoted Listings 推广费用,并查看您的利润和保本价格。',
        'faq' => [
            [
                'question' => 'eBay 成交费是多少?',
                'answer' => '在美国,大多数类目的成交费为买家支付总额的 13.6%(不超过 $7,500 的部分),超出部分为 2.35%。部分类目费率不同,因此您可以修改费率。',
            ],
            [
                'question' => '什么是每单费用?',
                'answer' => '订单金额 $10 及以下为 $0.30,高于 $10 的订单为 $0.40。',
            ],
            [
                'question' => 'Promoted Listings 推广费如何计算?',
                'answer' => '输入您的广告费率。计算器会按订单总额收取该费用,这也是推广订单的计费方式。',
            ],
            [
                'question' => '是否包含销售税?',
                'answer' => '不包含。eBay 也会对其代收的销售税收取成交费,因此您实际的费用可能略高。',
            ],
        ],
        'fields' => [
            'price' => '商品价格',
            'shipping' => '收取的运费',
            'costs' => '您的成本',
        ],
        'labels' => [
            'order_total' => '订单总额',
            'total_fees' => '费用合计',
            'of_order' => '占订单的 :percent',
            'costs' => '您的成本',
            'profit' => '利润',
            'margin' => '利润率',
            'break_even' => '保本价格',
            'break_even_hint' => '不亏本的最低价格',
            'final_value_fee' => '成交费',
            'per_order_fee' => '每单费用',
            'promoted_fee' => 'Promoted Listings 推广费',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal 手续费计算器',
        'title' => 'PayPal 手续费计算器 - 手续费与应收金额',
        'description' => '查看 PayPal 从一笔付款中收取多少费用,或需要请求多少金额才能在扣费后准确收到所需金额。',
        'faq' => [
            [
                'question' => 'PayPal 收费是多少?',
                'answer' => '在美国,PayPal Checkout 付款费率为 3.49% + $0.49,银行卡付款为 2.99% + $0.49,商品和服务付款为 2.99%。国际付款另加 1.5%。',
            ],
            [
                'question' => '如何准确收到指定金额?',
                'answer' => '选择“需请求的金额”,然后输入您希望收到的金额。计算器会算出应收取的金额,这样扣除手续费后您恰好收到该金额。',
            ],
            [
                'question' => '应该选择哪种付款类型?',
                'answer' => 'PayPal Checkout 适用于通过您网站上的 PayPal 按钮付款;银行卡付款适用于通过 PayPal 支付的银行卡交易;商品和服务适用于从 PayPal 账户向您发送的付款。',
            ],
        ],
        'fields' => [
            'amount' => '付款金额',
            'target' => '希望收到的金额',
        ],
        'labels' => [
            'payment' => '付款',
            'fee' => 'PayPal 手续费',
            'you_receive' => '您收到',
            'request' => '需请求的金额',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => '利润率计算器',
        'title' => '利润率计算器 - 毛利率、加价率与售价',
        'description' => '根据成本和售价计算利润、毛利率和加价率,或根据目标毛利率或加价率计算售价。',
        'faq' => [
            [
                'question' => '毛利率和加价率有什么区别?',
                'answer' => '毛利率是利润占售价的比例,加价率是利润占成本的比例。成本 $40、售价 $100 的商品,毛利率为 60%,加价率为 150%。',
            ],
            [
                'question' => '如何根据目标毛利率计算售价?',
                'answer' => '选择“按毛利率定价”,输入成本和期望的毛利率。售价 = 成本 ÷ (1 − 毛利率)。',
            ],
            [
                'question' => '为什么毛利率不能是 100%?',
                'answer' => '毛利率 100% 意味着商品没有成本,因此在实际成本下,任何售价都无法达到这一毛利率。',
            ],
        ],
        'fields' => [
            'cost' => '成本',
            'price' => '售价',
            'margin' => '目标毛利率',
            'markup' => '目标加价率',
        ],
        'labels' => [
            'margin_too_high' => '毛利率必须低于 100%',
            'cost' => '成本',
            'price' => '售价',
            'profit' => '利润',
            'margin' => '毛利率',
            'markup' => '加价率',
        ],
    ],

    'loan-calculator' => [
        'name' => '贷款计算器',
        'title' => '贷款计算器 - 月供、利息与还清时间',
        'description' => '计算贷款的月供、总利息和总费用,并查看额外还款如何缩短还款期限。',
        'faq' => [
            [
                'question' => '月供是如何计算的?',
                'answer' => '采用标准的等额本息公式:月供 = P × r ÷ (1 − (1 + r)^−n),其中 P 为贷款金额,r 为月利率(年利率 ÷ 12),n 为还款月数。',
            ],
            [
                'question' => '每月额外还款有什么作用?',
                'answer' => '每笔额外还款都会直接用于偿还本金,因此每月产生的利息会减少。贷款会更早还清,总支出也更低。',
            ],
            [
                'question' => '是否包含手续费、保险或税费?',
                'answer' => '不包含。这里只计算固定利率下的本金和利息。贷款手续费、保险或房产税等请另行计算。',
            ],
            [
                'question' => '如果利率为 0% 怎么办?',
                'answer' => '直接将贷款金额除以还款月数,不产生任何利息。',
            ],
        ],
        'fields' => [
            'amount' => '贷款金额',
            'rate' => '年利率',
            'term_years' => '贷款期限(年)',
            'term_months' => '贷款期限(月)',
            'extra' => '每月额外还款',
        ],
        'labels' => [
            'term_required' => '请输入至少 1 个月的贷款期限',
            'term_too_long' => '贷款期限最长为 100 年',
            'monthly_payment' => '月供',
            'includes_extra' => '包含额外还款 :amount',
            'total_interest' => '总利息',
            'of_total' => '占总还款额的 :percent',
            'interest_saved' => '少付利息 :amount',
            'total_paid' => '总还款额',
            'payoff_time' => '还清时间',
            'payments' => '共 :count 期月供',
            'time_saved' => '提前 :time',
            'principal' => '贷款金额',
            'interest' => '利息',
            'note' => '假设利率固定、按月还款且无任何费用。',
        ],
    ],

    'mortgage-calculator' => [
        'name' => '房贷计算器',
        'title' => '房贷计算器 - 含房产税和保险的每月还款额计算',
        'description' => '根据房价、首付、利率和贷款期限计算每月房贷还款额,可包含房产税、房屋保险和物业费(HOA)。',
        'faq' => [
            [
                'question' => '每月还款额包含哪些内容?',
                'answer' => '包含贷款的本金和利息,加上全年房产税和房屋保险的十二分之一,以及每月的 HOA 物业费(如有)。',
            ],
            [
                'question' => '需要多少首付?',
                'answer' => '这取决于贷款机构和贷款类型。20% 是常见的首付比例,因为通常可以免交私人抵押贷款保险(PMI),但许多贷款接受更低的首付。',
            ],
            [
                'question' => '是否包含 PMI?',
                'answer' => '不包含。如果首付低于 20%,贷款机构可能会加收 PMI。若要计入,请把 PMI 的年费用加到房屋保险一栏中。',
            ],
            [
                'question' => '适用于浮动利率房贷吗?',
                'answer' => '本工具假设整个贷款期内利率固定。对于浮动利率房贷,只会显示按当前利率计算的还款额。',
            ],
        ],
        'fields' => [
            'price' => '房价',
            'down_payment' => '首付',
            'rate' => '年利率',
            'term_years' => '贷款期限(年)',
            'property_tax' => '每年房产税',
            'insurance' => '每年房屋保险',
            'hoa' => '每月 HOA 物业费',
        ],
        'labels' => [
            'down_payment_too_high' => '首付最高不能超过 100%',
            'term_required' => '请输入至少 1 年的贷款期限',
            'monthly_payment' => '每月还款额',
            'principal_interest' => '本金和利息',
            'of_payment' => '占还款额的 :percent',
            'loan_amount' => '贷款金额',
            'down_payment_amount' => '首付 :amount',
            'total_interest' => '利息总额',
            'over_term' => '共 :count 期月供',
            'property_tax' => '房产税',
            'insurance' => '房屋保险',
            'hoa' => 'HOA 物业费',
            'taxes_fees' => '税费、保险和 HOA',
            'note' => '假设利率固定,不含 PMI 和过户成本(closing costs)。',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => '复利计算器',
        'title' => '复利计算器 - 储蓄与投资增长',
        'description' => '查看初始本金和每月追加投入如何通过复利增长,支持按年、按季、按月或按日计息。',
        'faq' => [
            [
                'question' => '什么是复利?',
                'answer' => '指利息会计入本金,然后继续产生利息。随着时间推移,利滚利的增长速度会超过存入的本金。',
            ],
            [
                'question' => '复利计息频率有什么影响?',
                'answer' => '指利息计入本金的频率。在相同利率下,计息越频繁,收益越多:7% 的利率按月计息,实际年利率为 7.23%。',
            ],
            [
                'question' => '追加投入在何时计入?',
                'answer' => '每月月末。之后每笔存入的资金会在剩余的月份里继续产生利息。',
            ],
            [
                'question' => '是否包含税费或通货膨胀?',
                'answer' => '不包含。结果为扣除税费、手续费和通货膨胀之前的余额。',
            ],
        ],
        'fields' => [
            'principal' => '初始金额',
            'contribution' => '每月存入',
            'rate' => '年利率',
            'years' => '年数',
        ],
        'labels' => [
            'years_too_long' => '最多输入 100 年',
            'final_balance' => '最终余额',
            'interest_earned' => '所得利息',
            'of_balance' => '占最终余额的 :percent',
            'total_contributions' => '存入总额',
            'effective_rate' => '实际年利率',
            'effective_rate_hint' => '包含复利后的利率',
            'principal' => '初始金额',
            'contributions' => '每月存入',
            'interest' => '利息',
            'note' => '每月存款在月末计入。不包含税费、手续费和通货膨胀。',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => '储蓄目标计算器',
        'title' => '储蓄目标计算器 - 每月需要存多少钱',
        'description' => '计算在截止日期前达成储蓄目标每月需要存多少钱,并将已有存款及其利息一并计算在内。',
        'faq' => [
            [
                'question' => '每月存款额是如何计算的?',
                'answer' => '您现有的存款会按利息增长到截止日期。计算器会求出每月等额存款,用来补足目标中剩余的部分,其中包含这些存款所产生的利息。',
            ],
            [
                'question' => '如果没有利息怎么办?',
                'answer' => '输入 0%。此时每月存款额就是尚需金额除以月数。',
            ],
            [
                'question' => '为什么每月存款额是 0?',
                'answer' => '您现有的存款加上所得利息即可自行达到目标,因此无需再存入。',
            ],
        ],
        'fields' => [
            'goal' => '储蓄目标',
            'current' => '当前存款',
            'rate' => '年利率',
            'years' => '达成目标的年数',
        ],
        'labels' => [
            'years_required' => '至少输入 1 年',
            'years_too_long' => '最多输入 100 年',
            'monthly_deposit' => '每月存款',
            'for_months' => '共 :count 个月',
            'total_deposits' => '存款总额',
            'interest_earned' => '所得利息',
            'final_balance' => '最终余额',
            'reached_without_deposits' => '您现有的存款即可自行达到目标',
            'current' => '当前存款',
            'deposits' => '每月存款',
            'interest' => '利息',
            'note' => '利息按月复利计算,存款在每月月底存入。',
        ],
    ],

    'roi-calculator' => [
        'name' => '投资回报率计算器',
        'title' => '投资回报率计算器 - 投资回报率与年化回报率',
        'description' => '根据投入金额、回收金额和持有时间,计算投资回报率、收益或亏损以及年化回报率。',
        'faq' => [
            [
                'question' => '投资回报率(ROI)是如何计算的?',
                'answer' => 'ROI = (回收金额 − 投入金额) ÷ 投入金额。投入 10,000 元、回收 15,000 元的投资,其 ROI 为 50%。',
            ],
            [
                'question' => '什么是年化回报率?',
                'answer' => '即能得到相同结果的每年增长率,也称为 CAGR:(回收金额 ÷ 投入金额)^(1 ÷ 年数) − 1。借助它,可以比较持有时间长短不同的投资。',
            ],
            [
                'question' => 'ROI 可以为负数吗?',
                'answer' => '可以。如果收回的金额少于投入的金额,ROI 即为负数,表示你亏损的比例。',
            ],
        ],
        'fields' => [
            'invested' => '投入金额',
            'returned' => '回收金额',
            'years' => '持有年数',
        ],
        'labels' => [
            'invested_required' => '请输入投入金额',
            'roi' => '投资回报率',
            'gain' => '收益',
            'annualized_roi' => '年化回报率',
            'annualized_hint' => '输入持有年数后即可查看',
            'multiple' => '资金倍数',
            'returned' => '回收金额',
            'invested' => '投入金额',
        ],
    ],

    'virtual-piano' => [
        'name' => '虚拟钢琴',
        'title' => '虚拟钢琴 - 用键盘在线弹钢琴',
        'description' => '在浏览器中用鼠标、触屏、电脑键盘或 MIDI 键盘弹钢琴，并显示你所弹每个音符和和弦的名称。',
        'faq' => [
            [
                'question' => '电脑上哪些按键可以弹钢琴？',
                'answer' => 'A、S、D、F、G、H、J、K、L 和 ; 对应白键，W、E、T、Y、U、O 和 P 对应黑键。Z 和 X 分别将音域降低或升高一个八度。',
            ],
            [
                'question' => '为什么电脑键盘上有些和弦弹不出声？',
                'answer' => '许多电脑键盘无法同时识别某些三个或更多按键的组合。触屏或 MIDI 键盘则没有这种限制。',
            ],
            [
                'question' => '可以连接真正的数码钢琴吗？',
                'answer' => '可以，前提是它支持 USB 或蓝牙 MIDI，并且你的浏览器支持 Web MIDI，例如 Chrome、Edge 和 Firefox。如果浏览器不支持，连接按钮会被隐藏。',
            ],
        ],
        'labels' => [
            'keyboard' => '钢琴键盘',
            'playing' => '你正在弹奏',
            'octave' => '电脑按键起始音域',
            'octave_down' => '降低一个八度',
            'octave_up' => '升高一个八度',
            'connect_midi' => '连接 MIDI 键盘',
            'midi_connected' => '已连接：:name',
            'midi_none' => '未找到 MIDI 键盘。插入后会自动连接。',
            'midi_denied' => '浏览器已阻止 MIDI 访问。请在网站设置中允许后重试。',
        ],
    ],

    'piano-chord-finder' => [
        'name' => '钢琴和弦查询',
        'title' => '钢琴和弦查询 - 和弦、音符与转位',
        'description' => '查看任意和弦由哪些钢琴琴键组成。选择根音、和弦类型和转位，即可获得音符、和弦标记和声音。',
        'faq' => [
            [
                'question' => '什么是转位？',
                'answer' => '就是同一个和弦，但最低音不同。C 大三和弦在原位时是 C–E–G，第一转位是 E–G–C，第二转位是 G–C–E。',
            ],
            [
                'question' => 'C/E 中的斜杠是什么意思？',
                'answer' => '斜杠后面的字母表示最低音。C/E 是以 E 为最低音的 C 大三和弦，也就是它的第一转位。',
            ],
            [
                'question' => '为什么同一个黑键在一个和弦里叫 D♭，在另一个里叫 C♯？',
                'answer' => '它们是同一个琴键。叫什么名称取决于和弦，因为和弦中的每个音都要使用各自的字母。本工具会选择升降号最少的根音名称。',
            ],
        ],
        'labels' => [
            'keyboard' => '钢琴键盘',
            'inversion_missing' => '此和弦在这里没有第三转位，因此显示第二转位。',
            'play_chord' => '播放和弦',
            'play_notes' => '逐个播放音符',
        ],
    ],

    'piano-scale-finder' => [
        'name' => '钢琴音阶查询',
        'title' => '钢琴音阶查询 - 音阶、音符与指法',
        'description' => '查看大调、小调、五声、布鲁斯和调式音阶在钢琴上的琴键、音符和指法数字，并试听每个音阶。',
        'faq' => [
            [
                'question' => '指法数字代表什么？',
                'answer' => '双手都从拇指开始数：1 是拇指，2 是食指，3 是中指，4 是无名指，5 是小指。',
            ],
            [
                'question' => '这是唯一正确的指法吗？',
                'answer' => '不是。这是一种广泛教授的单八度上行指法；下行时反过来弹即可。不同的老师和教材对某些音阶的指法有分歧，更长的音阶跑动也会改变最高音上使用的手指。',
            ],
            [
                'question' => '各种小调音阶有什么区别？',
                'answer' => '自然小调使用其调号内的音。和声小调升高第 7 音。旋律小调升高第 6 和第 7 音；传统上上行按此弹奏，下行则按自然小调弹奏。这里上行和下行的弹法相同。',
            ],
        ],
        'labels' => [
            'keyboard' => '钢琴键盘',
            'notes' => '音符',
            'degrees' => '音级',
            'finger_numbers' => '1 代表拇指，5 代表小指。',
            'no_fingering' => '仅显示大调、自然小调和和声小调音阶的指法。',
            'play_scale' => '播放音阶',
        ],
    ],

    'piano-note-trainer' => [
        'name' => '钢琴音符练习器',
        'title' => '钢琴音符练习器 - 练习识读乐谱',
        'description' => '学习识读钢琴音符。在高音谱表或低音谱表上看到音符后按下对应琴键，并记录你的正确率和连续答对次数。',
        'faq' => [
            [
                'question' => '分数是如何计算的？',
                'answer' => '只有每个音符的第一次作答才计入成绩。使用提示算作答错，跳过音符不影响成绩。',
            ],
            [
                'question' => '音组（八度）有影响吗？',
                'answer' => '有。谱表上的每个位置对应唯一的一个琴键，因此字母正确但音组不同也会被判错。键盘上的每个 C 都有标注，方便你定位。',
            ],
            [
                'question' => '可以用我自己的钢琴作答吗？',
                'answer' => '可以。将数码钢琴通过 MIDI 连接，并使用支持该功能的浏览器，例如 Chrome、Edge 或 Firefox。',
            ],
        ],
        'labels' => [
            'keyboard' => '钢琴键盘',
            'staff' => '带有一个待识读音符的谱表',
            'prompt' => '这个音符对应哪个琴键？',
            'correct_answer' => '回答正确，是 :note',
            'wrong_answer' => '这是 :note，再试一次。',
            'score' => '首次答对',
            'accuracy' => '正确率',
            'streak' => '连续答对',
            'best_streak' => '最高连续答对',
            'hint' => '显示琴键',
            'skip' => '跳过',
            'reset' => '重新开始',
            'connect_midi' => '连接 MIDI 键盘',
            'midi_connected' => '已连接：:name',
            'midi_none' => '未找到 MIDI 键盘。插入后会自动连接。',
            'midi_denied' => '浏览器已阻止 MIDI 访问。请在网站设置中允许后重试。',
        ],
    ],

    'metronome' => [
        'name' => '节拍器',
        'title' => '在线节拍器 - 免费 BPM 节拍声，支持手动打拍测速',
        'description' => '使用 30 至 250 BPM 的在线节拍器保持稳定节奏，支持强拍重音、细分节拍和手动打拍测速。',
        'faq' => [
            [
                'question' => 'BPM 是什么意思？',
                'answer' => '每分钟节拍数。60 BPM 表示每秒一拍，120 BPM 表示每秒两拍。',
            ],
            [
                'question' => '如何测出一首歌的速度？',
                'answer' => '跟着歌曲的每一拍点击“打拍”。点几次之后，节拍器会显示平均速度。停顿两秒后会重新开始计算。',
            ],
            [
                'question' => '应该用什么速度练习？',
                'answer' => '从不出错的速度开始，即使感觉很慢也没关系。当你能连续多次流畅地演奏该段落后，再将速度提高 2 到 5 BPM。',
            ],
        ],
        'labels' => [
            'tempo' => '速度',
            'slower' => '慢 1 BPM',
            'faster' => '快 1 BPM',
            'start' => '开始',
            'stop' => '停止',
            'tap' => '点击测速',
        ],
    ],

    'percentage-calculator' => [
        'name' => '百分比计算器',
        'title' => '百分比计算器 - 百分之几、增长与折扣计算',
        'description' => '计算一个数的百分之几、一个数占另一个数的百分比、百分比变化，或折扣、涨价后的价格。',
        'faq' => [
            [
                'question' => '如何计算一个数的百分之几？',
                'answer' => '将该数乘以百分比，再除以 100。150 的 20% 为 150 × 20 ÷ 100 = 30。',
            ],
            [
                'question' => '如何计算百分比增长？',
                'answer' => '用新数减去旧数，除以旧数，再乘以 100。从 80 到 100 为 (100 − 80) ÷ 80 × 100 = 25%。',
            ],
            [
                'question' => '为什么先增加 20% 再减少 20% 却回不到起点？',
                'answer' => '因为每次百分比的基数不同。100 加 20% 得 120，120 的 20% 是 24，最终得到 96。',
            ],
        ],
        'fields' => [
            'percent' => '百分比',
            'number' => '数值',
            'part' => '部分',
            'whole' => '整体',
            'from_value' => '原数',
            'to_value' => '新数',
        ],
        'labels' => [
            'result' => '结果',
            'remaining' => '剩余',
            'increase' => '增加',
            'decrease' => '减少',
            'difference' => '差值',
            'added' => '增加额',
            'saved' => '减去的部分',
            'percent' => '百分比',
            'number' => '数值',
            'part' => '部分',
            'whole' => '整体',
            'from_value' => '原数',
            'to_value' => '新数',
            'formula' => '公式',
            'whole_required' => '整体不能为 0',
            'from_required' => '原数不能为 0',
        ],
    ],

    'age-calculator' => [
        'name' => '年龄计算器',
        'title' => '年龄计算器 - 精确到年、月、日的年龄',
        'description' => '根据出生日期计算精确到年、月、日的年龄，并显示已活天数和距下次生日的时间。',
        'faq' => [
            [
                'question' => '年龄是如何计算的？',
                'answer' => '先计算出生以来的整年数，再计算整月数，最后计算剩余的天数。计算时会考虑闰年和各月天数不同的情况。',
            ],
            [
                'question' => '可以计算另一个日期时的年龄吗？',
                'answer' => '可以。将第二个日期改为出生日期之后的任意一天即可，过去或未来均可。',
            ],
            [
                'question' => '如果我出生在 2 月 29 日怎么办？',
                'answer' => '在没有 2 月 29 日的年份，本计算器会将你的生日算作 2 月 28 日。',
            ],
        ],
        'fields' => [
            'birth_date' => '出生日期',
            'on_date' => '计算此日期的年龄',
        ],
        'labels' => [
            'age' => '年龄',
            'next_birthday' => '距下次生日还有',
            'born_on' => '出生于',
            'total_months' => '总月数',
            'total_weeks' => '总周数',
            'total_days' => '总天数',
            'total_hours' => '总小时数',
            'next_age' => '下次生日时的年龄',
            'date_required' => '请输入两个日期',
            'birth_after' => '出生日期必须早于另一个日期',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI 计算器',
        'title' => 'BMI 计算器 - 按公斤或磅计算身体质量指数',
        'description' => '根据身高和体重计算身体质量指数(BMI),查看所属分类,并了解适合您身高的健康体重范围。',
        'faq' => [
            [
                'question' => 'BMI 是如何计算的?',
                'answer' => 'BMI 等于体重(千克)除以身高(米)的平方。体重 65 公斤、身高 1.70 米时,BMI 为 65 ÷ (1.70 × 1.70) = 22.5。',
            ],
            [
                'question' => '应该选择哪种分类标准?',
                'answer' => '世界卫生组织(WHO)的分类标准在国际上通用。亚太地区的标准将超重界限定为 23,肥胖界限定为 25,因为在许多亚洲人群中,BMI 较低时健康风险就已出现。',
            ],
            [
                'question' => 'BMI 对每个人都准确吗?',
                'answer' => '不是。BMI 无法区分肌肉和脂肪,因此对运动员和老年人可能有误导。它不适用于孕期,儿童则需要参照对应年龄和性别的生长曲线。如需准确评估健康状况,请咨询医生。',
            ],
        ],
        'fields' => [
            'height_cm' => '身高(厘米)',
            'weight_kg' => '体重(公斤)',
            'height_ft' => '身高(英尺)',
            'height_in' => '身高(英寸)',
            'weight_lb' => '体重(磅)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => '健康体重范围',
            'for_your_height' => '按您的身高',
            'underweight' => '体重过轻',
            'healthy' => '体重健康',
            'overweight' => '超重',
            'obese' => '肥胖',
            'size_required' => '请输入您的身高和体重',
            'height_unlikely' => '请检查身高,应在 50 到 300 厘米之间',
            'note' => '仅适用于成年人。BMI 只是一种筛查指标,不能作为诊断依据。',
        ],
    ],

    'image-cropper' => [
        'name' => '图片裁剪工具',
        'title' => '在线裁剪图片 - 免费照片裁剪工具',
        'description' => '通过拖动裁剪框来裁剪 JPG、PNG 或 WebP 图片,支持正方形、16:9、4:5 等固定比例,也可按精确像素尺寸裁剪。在浏览器中运行。',
        'faq' => [
            [
                'question' => '如何按精确尺寸裁剪?',
                'answer' => '输入宽度和高度（单位为像素），然后将裁剪框拖动到要保留的部分。',
            ],
            [
                'question' => '裁剪会降低画质吗？',
                'answer' => '保留的部分不会被缩放。PNG 保持无损，JPG 或 WebP 则会以高质量重新保存。',
            ],
            [
                'question' => '我的图片会被上传吗？',
                'answer' => '不会。图片在您的浏览器中完成裁剪，不会离开您的设备。',
            ],
        ],
        'labels' => [
            'crop_area' => '裁剪区域：拖动它或使用方向键移动',
            'unsupported' => '您的浏览器无法打开此图片。请尝试 PNG、JPG、GIF 或 WebP 文件',
            'original_size' => '原为 :size',
        ],
    ],

    'password-generator' => [
        'name' => '密码生成器',
        'title' => '强密码生成器 - 随机安全密码',
        'description' => '生成强随机密码。可选择长度，以及是否包含大写字母、小写字母、数字和符号。在浏览器中本地生成。',
        'faq' => [
            [
                'question' => '密码应该多长？',
                'answer' => '至少使用 12 个字符，重要账号建议 16 个或更多。增加长度比增加符号更能提升强度。',
            ],
            [
                'question' => '这些密码可以放心使用吗？',
                'answer' => '可以。密码由浏览器的加密级随机数生成器产生，不会被发送或保存。请将您使用的密码保存到密码管理器中。',
            ],
            [
                'question' => '什么是易混淆字符？',
                'answer' => '容易混淆的字符：I、l 和 1，以及 O、o 和 0。如果需要手动阅读或输入密码，建议排除它们。',
            ],
        ],
        'labels' => [
            'choose_characters' => '请至少启用一种字符类型',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem Ipsum 生成器',
        'title' => 'Lorem Ipsum 生成器 - 占位文本',
        'description' => '按段落、句子或单词生成 Lorem Ipsum 占位文本，可输出纯文本或带 HTML 段落标签的文本。',
        'faq' => [
            [
                'question' => '什么是 Lorem Ipsum？',
                'answer' => '一种打乱的拉丁文，用于在正式文字准备好之前填充版面。它源自西塞罗公元前 45 年的一部作品。',
            ],
            [
                'question' => '为什么不直接用真实文字？',
                'answer' => '可读的文字会让人把注意力放在内容上。占位文本则能让人专注于评估版式、字体和间距。',
            ],
            [
                'question' => '可以生成 HTML 吗？',
                'answer' => '可以。开启 HTML 标签选项，即可用 <p> 标签包裹每个段落。',
            ],
        ],
    ],

    'text-diff' => [
        'name' => '文本对比工具',
        'title' => '文本对比 - 在线比较两段文本',
        'description' => '比较两段文本，逐行、逐词查看新增、删除或修改的内容。文本只在您的浏览器中处理。',
        'faq' => [
            [
                'question' => '这些颜色代表什么？',
                'answer' => '红色行仅出现在原文中，绿色行仅出现在修改后的文本中。行内有差异的词会以更深的颜色突出显示。',
            ],
            [
                'question' => '可以忽略空格或大小写吗？',
                'answer' => '可以。开启“忽略空格”或“忽略大小写”后，仅在这方面不同的行将视为相同。',
            ],
            [
                'question' => '复制会得到什么？',
                'answer' => '统一差异格式（unified diff），即 Git 和补丁工具使用的格式，用 − 表示删除的行，用 + 表示新增的行。',
            ],
        ],
        'labels' => [
            'placeholder_original' => '在此粘贴第一个版本',
            'placeholder_changed' => '在此粘贴第二个版本',
            'empty' => '粘贴文本的两个版本，即可查看差异。',
            'identical' => '两段文本相同',
            'added' => '新增 :count 行',
            'removed' => '删除 :count 行',
        ],
    ],

    'regex-tester' => [
        'name' => '正则表达式测试器',
        'title' => '正则表达式测试器 - 在线测试正则表达式',
        'description' => '用你的文本测试正则表达式。高亮显示每个匹配项及其位置和分组,并可预览替换结果。',
        'faq' => [
            [
                'question' => '它使用哪种正则语法?',
                'answer' => '使用浏览器运行的 JavaScript 正则语法。大多数表达式在 PHP、Python 和 Java 中的效果相同,但部分功能存在差异,例如后行断言和命名分组。',
            ],
            [
                'question' => '如何在替换内容中使用分组?',
                'answer' => '用 $1 表示第一个分组,$2 表示第二个分组,$<name> 表示命名分组,$& 表示整个匹配内容。',
            ],
            [
                'question' => '为什么提示我的表达式耗时过长?',
                'answer' => '嵌套重复(如 (a+)+)会让引擎尝试大量的组合。测试会在 2 秒后停止,以免页面卡死。',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => '例如 (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => '粘贴要搜索的文本',
            'placeholder_replacement' => '例如 $1',
            'hint_pattern' => '不需要在两侧加斜杠。请在上方设置修饰符。',
            'hint_replacement' => '可选。填写后可查看替换后的文本。',
            'empty' => '输入正则表达式即可查看匹配结果。',
            'match_count' => '共 :count 处匹配',
            'replaced' => '替换后',
            'too_slow' => '此表达式耗时过长。请简化它,例如去掉嵌套重复。',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML、CSS 和 JavaScript 压缩工具',
        'title' => 'HTML、CSS、JS 压缩工具 - 在线压缩代码',
        'description' => '删除 HTML、CSS 或 JavaScript 中的注释和多余空格,让页面加载更快。代码在浏览器中处理。',
        'faq' => [
            [
                'question' => '压缩会改变代码的运行方式吗?',
                'answer' => '不会。此工具只会删除浏览器会忽略的注释和空白字符,不会重命名变量,也不会改写你的代码。',
            ],
            [
                'question' => '可以把压缩后的代码还原成易读的代码吗?',
                'answer' => '可以,使用代码美化工具即可重新添加换行和缩进。注释一旦删除就无法恢复,所以请保留原始文件。',
            ],
            [
                'question' => '为什么 JavaScript 的压缩结果比其他压缩工具更大?',
                'answer' => 'Terser 等构建工具还会缩短变量名并改写表达式。这样能节省更多体积,但可能会破坏依赖名称的代码。',
            ],
        ],
        'labels' => [
            'invalid_javascript' => '此 JavaScript 存在语法错误',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML 格式化工具',
        'title' => 'YAML 格式化与校验工具 - 在线修复缩进',
        'description' => '用统一的缩进格式化 YAML,检查错误并对键排序。注释、引号和数字都会保持你原来的写法。',
        'faq' => [
            [
                'question' => '注释会保留吗?',
                'answer' => '会。注释会保留在其所属的键或值旁边。空行会被删除。',
            ],
            [
                'question' => '格式化会改变我的值吗?',
                'answer' => '不会。1.10、yes、0o14 等值会按输入的原样写回,带引号的文本也仍然保留引号。',
            ],
            [
                'question' => '为什么 YAML 不支持制表符?',
                'answer' => 'YAML 标准只允许使用空格缩进。请把每个制表符替换为空格,然后重新格式化。',
            ],
        ],
        'labels' => [
            'invalid' => '无效的 YAML',
            'comments_removed' => '此文件中的注释无法保留',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Cron 表达式解释器',
        'title' => 'Cron 表达式解释器 - 含义与下次运行时间',
        'description' => '粘贴 cron 计划,即可查看每个字段的含义,以及按你所在时区计算的下次运行时间。',
        'faq' => [
            [
                'question' => '这五个字段分别是什么意思?',
                'answer' => '从左到右依次是:分钟、小时、日期、月份和星期。星号表示每个值。',
            ],
            [
                'question' => '*/15 是什么意思?',
                'answer' => '表示从最小值开始,每隔 15 个单位。在分钟字段中,表示每小时的第 0、15、30 和 45 分钟。',
            ],
            [
                'question' => '为什么我的任务会在意料之外的日子运行?',
                'answer' => '如果同时设置了日期和星期,只要其中一个匹配,cron 就会运行,而不是两者都匹配才运行。',
            ],
        ],
        'labels' => [
            'minute' => '分钟',
            'hour' => '小时',
            'day' => '日期',
            'month' => '月份',
            'weekday' => '星期',
            'every_minute' => '每分钟',
            'every_hour' => '每小时',
            'every_day' => '每天',
            'every_month' => '每月',
            'every_weekday' => '每个星期',
            'either_day' => '当月的日期或星期任意一项匹配时就会运行。',
            'next_runs' => '接下来的运行时间',
            'never' => '此计划永远不会运行,因为该日期不存在。',
            'five_fields' => 'cron 计划需要 5 个字段:“:line”',
            'seconds_field' => '这看起来是带有秒字段的计划。请删除第一个字段,改用 5 个字段:“:line”',
            'invalid_field' => ':field:“:value”无效',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML 实体编码与解码工具',
        'title' => 'HTML 实体编码与解码工具 - 在线 HTML 转义',
        'description' => '将 <、> 和 & 等字符转换为 HTML 实体,使其以文本形式显示,也可以将实体还原为普通字符。',
        'faq' => [
            [
                'question' => '什么时候需要对 HTML 进行编码?',
                'answer' => '当你希望页面把代码或特殊字符作为文本显示时。如果不编码,浏览器会把 <b> 当作标签来解析,而不会显示出来。',
            ],
            [
                'question' => '哪些字符始终会被编码?',
                'answer' => '在 HTML 中有特殊含义的五个字符:&、<、>、" 和 \'。开启相应选项后,还可以对重音字母、符号和 emoji 进行编码。',
            ],
            [
                'question' => '编码后用户输入就安全了吗?',
                'answer' => '对于标签之间的文本和带引号的属性值,这样是安全的。但在脚本、样式或链接中还不够,请在这些位置使用框架自带的转义功能。',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => '删除重复行',
        'title' => '在线删除重复行 - 清理列表',
        'description' => '删除列表中的重复行,每行只保留第一次出现的内容,并保持原有顺序。适用于邮箱、关键词和日志。',
        'faq' => [
            [
                'question' => '保留的是哪一行?',
                'answer' => '第一行。其余行的顺序保持不变。',
            ],
            [
                'question' => '为什么两行看起来一样却都被保留了?',
                'answer' => '它们可能在大小写或空格上有差异。开启“忽略大小写”和“去除首尾空格”后,它们会被视为相同。',
            ],
            [
                'question' => '有大小限制吗?',
                'answer' => '没有固定限制。由于所有操作都在浏览器中完成,大多数电脑都能处理几十万行的列表。',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => '行排序',
        'title' => '在线行排序 - 按字母 A 到 Z、长度、随机排序',
        'description' => '按字母顺序排列列表,也可以倒序、按行长度排序或随机打乱。',
        'faq' => [
            [
                'question' => '数字是如何排序的?',
                'answer' => '开启“按数值排序数字”后,“item 2”会排在“item 10”之前。关闭后则逐个数字进行比较。',
            ],
            [
                'question' => '带重音的字母如何排序?',
                'answer' => '按你浏览本站所用语言的字母顺序排序,因此 é 或 ñ 等字母会排在母语读者期望的位置。',
            ],
            [
                'question' => '可以多次打乱列表吗?',
                'answer' => '可以。先选择其他排序方式再重新点击“随机打乱”,或者编辑文本,即可得到新的随机顺序。',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => '花式文字生成器',
        'title' => '花式文字生成器 - 可复制粘贴的字体',
        'description' => '将普通文字转换为粗体、斜体、手写体、哥特体等样式,可复制到社交媒体简介、帖子和聊天中。',
        'faq' => [
            [
                'question' => '这些是真正的字体吗?',
                'answer' => '不是。它们是外观类似样式字母的特殊 Unicode 字符,因此无论粘贴到哪里都能保持原有外观。',
            ],
            [
                'question' => '为什么我看到的是空方框?',
                'answer' => '你的设备或应用没有包含这些字符的字体。请尝试其他样式,粗体和斜体的兼容性最好。',
            ],
            [
                'question' => '有什么缺点吗?',
                'answer' => '屏幕阅读器可能会跳过这些字母或逐个朗读,搜索也不一定能找到它们。请仅用于装饰,不要用来表达重要信息。',
            ],
        ],
        'labels' => [
            'bold' => '粗体',
            'italic' => '斜体',
            'bold_italic' => '粗斜体',
            'sans_bold' => '现代粗体',
            'sans_italic' => '现代斜体',
            'script' => '手写体',
            'bold_script' => '粗手写体',
            'gothic' => '哥特体',
            'double_struck' => '双线体',
            'monospace' => '打字机体',
            'circled' => '圆圈',
            'squared' => '方块',
            'wide' => '宽体',
            'strikethrough' => '删除线',
            'underline' => '下划线',
            'upside_down' => '倒置',
            'copy' => '复制',
            'copied' => '已复制!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Favicon 生成器',
        'title' => 'Favicon 生成器 - 用图片制作 favicon.ico 和应用图标',
        'description' => '将 Logo 或照片转换为 favicon.ico 以及网站所需的各种尺寸图标,并提供用于添加它们的 HTML 代码。',
        'faq' => [
            [
                'question' => '下载内容包含什么?',
                'answer' => '一个 ZIP 压缩包,内含 favicon.ico(16、32 和 48 像素)、16 至 512 像素的 PNG 图标、Apple touch 图标、Web manifest 文件以及 HTML 代码。',
            ],
            [
                'question' => '应该用什么样的图片?',
                'answer' => '至少 512 × 512 像素、形状简洁的正方形图片。细小的细节和长文字在 16 像素下会看不清。',
            ],
            [
                'question' => '为什么还是显示旧的 favicon?',
                'answer' => '浏览器会长时间缓存 favicon。请在隐私窗口中打开页面,或清除缓存,即可看到新图标。',
            ],
        ],
        'labels' => [
            'unsupported' => '无法将此文件读取为图片',
            'small_image' => '这张图片只有 :size 像素。较大的图标可能会模糊,建议尽量使用至少 512 × 512 的图片。',
            'html_heading' => '添加到 <head> 内',
        ],
    ],

    'wheel-spinner' => [
        'name' => '转盘抽签',
        'title' => '转盘抽签 - 转动转盘随机抽取名字',
        'description' => '添加名字或选项,转动转盘,随机抽出一个。适用于抽奖、课堂、游戏和做决定。',
        'faq' => [
            [
                'question' => '转盘公平吗?',
                'answer' => '公平。每次转动时,每个选项的概率都相同。在转盘开始转动之前,浏览器的安全随机数生成器就已选出获胜者。',
            ],
            [
                'question' => '可以让某个选项的中奖几率更高吗?',
                'answer' => '可以。把它添加到多行中,每一行都会获得各自的扇区。',
            ],
            [
                'question' => '如何抽取多个不同的获胜者?',
                'answer' => '开启“每次转动后移除获胜者”，这样就没有人能赢两次。',
            ],
        ],
        'labels' => [
            'entry' => '选项 :number',
            'entries' => '条目（每行一个）',
            'spin' => '转动',
            'winner' => '获胜者是',
            'history' => '历史结果',
            'need_two' => '请至少添加两个条目后再转动。',
        ],
    ],

    'time-zone-converter' => [
        'name' => '时区转换器',
        'title' => '时区转换器 - 对比世界各地时间',
        'description' => '将日期和时间转换为另一个时区的时间，并查看各大城市的当前时间。已包含夏令时。',
        'faq' => [
            [
                'question' => '是否考虑夏令时？',
                'answer' => '是的。转换器使用的是各城市在您所选日期适用的规则，而不是今天的规则。',
            ],
            [
                'question' => '什么是 UTC？',
                'answer' => '协调世界时，是所有时区计算的基准标准。UTC+7 表示比它早 7 小时。',
            ],
            [
                'question' => '列表里没有我所在的城市，该选哪个？',
                'answer' => '请选择同一时区内的城市。对大多数国家来说，选择首都或最大的城市通常比较合适。',
            ],
        ],
        'fields' => [
            'date' => '日期',
            'time' => '时间',
        ],
        'labels' => [
            'difference' => '时差',
            'ahead' => ':city 比对方早 :hours',
            'behind' => ':city 比对方晚 :hours',
            'same_time' => '时间相同',
            'skipped' => '此刻时钟会向前拨，因此第一个时区中不存在这个时间，已使用之后最近的有效时间。',
            'date_required' => '请输入日期和时间',
        ],
    ],

    'vat-calculator' => [
        'name' => '增值税计算器',
        'title' => '增值税计算器 - 加上或扣除 VAT 和 GST',
        'description' => '为价格加上增值税，或从含税价中算出不含税价和税额。支持任意税率，包括 GST 和销售税。',
        'faq' => [
            [
                'question' => '如何从价格中扣除增值税？',
                'answer' => '用价格除以 1 加税率。若增值税为 20%，120 ÷ 1.20 = 100，所以增值税为 20。',
            ],
            [
                'question' => '为什么不能直接从总价中减去 20%？',
                'answer' => '因为增值税是不含税价的 20%，而不是总价的 20%。120 的 20% 是 24，但其中实际的增值税只有 20。',
            ],
            [
                'question' => '应该使用哪个税率？',
                'answer' => '税率取决于国家和商品。请向当地税务机关查询当前税率。',
            ],
        ],
        'fields' => [
            'price' => '价格',
            'vat_rate' => '增值税税率',
        ],
        'labels' => [
            'net' => '不含税价',
            'vat' => '增值税',
            'gross' => '含税价',
            'price_required' => '请输入价格',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => '越南工资计算器',
        'title' => '2027年越南税前工资转税后工资计算器',
        'description' => '将越南工资在税前(Gross)与税后(Net)之间互相换算,采用2027年保险费率、家庭扣除额和个人所得税规则。',
        'faq' => [
            [
                'question' => '越南的税后工资是如何计算的?',
                'answer' => '税后工资等于税前工资减去强制性保险(10.5%)和个人所得税。个人所得税按扣除保险和家庭扣除额后的余额计征。',
            ],
            [
                'question' => '家庭扣除额是多少?',
                'answer' => '本人每月扣除1550万越南盾,每名已登记的被抚养人每月扣除620万越南盾。',
            ],
            [
                'question' => '什么是保险工资?',
                'answer' => '公司为社会保险申报的工资。如果低于您的税前工资,请填写该金额;填0则按全部工资计算。',
            ],
        ],
        'fields' => [
            'salary' => '月工资(越南盾)',
            'dependents' => '被抚养人数',
            'insurance_salary' => '保险工资(越南盾,0 = 全部工资)',
        ],
        'labels' => [
            'gross' => '税前工资',
            'net' => '税后工资',
            'insurance' => '保险',
            'social' => '社会保险',
            'health' => '医疗保险',
            'unemployment' => '失业保险',
            'income' => '税前收入',
            'personal_deduction' => '本人扣除额',
            'dependents_deduction' => '被抚养人扣除额',
            'taxable' => '应纳税所得额',
            'tax' => '个人所得税',
            'note' => '本结果为估算,适用于签订3个月及以上劳动合同的税收居民,采用自2027年1月1日起适用的规定,不含免税津贴。',
            'salary_required' => '请输入工资',
            'salary_too_high' => '该工资过高,无法计算',
            'insurance_too_high' => '保险工资相对于该工资过高',
        ],
    ],

    'tip-calculator' => [
        'name' => '小费计算器',
        'title' => '小费计算器 - 含小费账单分摊',
        'description' => '计算账单的小费金额,以及分摊账单时每人应付多少。',
        'faq' => [
            [
                'question' => '应该给多少小费?',
                'answer' => '因国家而异。在美国,餐厅通常给15%到20%;而在许多其他国家,账单已含服务费,或者只需给少量小费。',
            ],
            [
                'question' => '小费应按税前还是税后金额计算?',
                'answer' => '两种都可以。传统做法是按税前金额计算,小费会略低一些。',
            ],
            [
                'question' => '“向上取整”有什么作用?',
                'answer' => '每人应付金额会向上取整到下一个整数金额,多出的部分计入小费。',
            ],
        ],
        'fields' => [
            'bill' => '账单',
            'tip_percent' => '小费',
            'people' => '人数',
        ],
        'labels' => [
            'per_person' => '每人应付',
            'tip' => '小费',
            'bill' => '账单',
            'total' => '含小费总额',
            'people' => '人数',
            'tip_per_person' => '人均小费',
            'bill_required' => '请输入账单金额',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'GPA 计算器',
        'title' => 'GPA 计算器 - 按学分计算平均绩点',
        'description' => '根据 4.0 分制的字母等级计算平均绩点,或按任意分制对数字成绩进行加权平均。',
        'faq' => [
            [
                'question' => 'GPA 是如何计算的?',
                'answer' => '将每门课程的成绩绩点乘以该课程的学分,把结果相加,再除以总学分。',
            ],
            [
                'question' => '每个字母等级对应多少绩点?',
                'answer' => 'A 为 4,B 为 3,C 为 2,D 为 1,F 为 0。加号加 0.3,减号减 0.3,但 A+ 也按 4 计算。',
            ],
            [
                'question' => '可以用于 10 分制、20 分制或百分制的成绩吗?',
                'answer' => '可以。选择数字成绩,并按同一分制输入所有成绩,结果也采用该分制。',
            ],
        ],
        'labels' => [
            'course' => '课程',
            'credits' => '学分',
            'grade' => '成绩',
            'add' => '添加课程',
            'remove' => '删除课程',
            'gpa' => 'GPA',
            'average' => '平均分',
            'total_credits' => '总学分',
            'empty' => '请至少为一门课程选择成绩。',
        ],
    ],

    'online-timer' => [
        'name' => '在线计时器',
        'title' => '在线计时器、秒表与番茄钟 - 免费带提示音',
        'description' => '集倒计时(带提示音)、带分段计时的秒表和专注工作的番茄钟于一页。',
        'faq' => [
            [
                'question' => '切换到其他标签页后计时器还会继续运行吗?',
                'answer' => '会。使用其他标签页时它仍会继续计时并响铃,标签页标题中会显示剩余时间。请不要关闭标签页或让电脑进入睡眠。',
            ],
            [
                'question' => '为什么听不到声音?',
                'answer' => '请检查是否已开启声音、标签页是否被静音以及音量是否调高。在手机上,还要关闭静音模式。',
            ],
            [
                'question' => '什么是番茄工作法?',
                'answer' => '工作 25 分钟,然后休息 5 分钟。完成四个番茄钟后,再休息 15 分钟的长时间休息。',
            ],
        ],
        'labels' => [
            'hours' => '小时',
            'minutes' => '分钟',
            'seconds' => '秒',
            'minutes_short' => '分钟',
            'start' => '开始',
            'pause' => '暂停',
            'lap' => '分段',
            'skip' => '跳过',
            'finished' => '时间到!',
            'focus' => '专注',
            'short_break' => '短休息',
            'long_break' => '长休息',
            'sessions' => '已完成专注次数',
            'lap_time' => '分段用时',
            'total_time' => '总用时',
        ],
    ],
];
