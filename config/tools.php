<?php

/*
|--------------------------------------------------------------------------
| Tool Registry
|--------------------------------------------------------------------------
|
| Technical definition of every public tool. Localized names, descriptions
| and FAQs live in lang/{locale}/tools.php under the same slug. Each tool's
| browser code lives in resources/js/tools/{slug}.js and exports
| transform(input, options, context).
|
| Category colors are Tailwind palette names used for icons and accents
| (see resources/views/components/category-icon.blade.php).
|
| Option types: "select" (choices), "toggle" (boolean), "number" (min/max,
| optional step for decimals).
| Option and choice labels live in lang/{locale}/tool-options.php.
|
| Long-form page content (what the tool does, how to use it) is a Blade view
| per locale: resources/views/tools/content/{slug}/{locale}.blade.php.
| "layout" => "calculator" replaces the input and output panes with number
| "fields" (labels in lang/{locale}/tools.php under "fields") and a result
| panel; its module exports calculate(values, options, context) instead.
| A field with "when" only shows while those options have those values.
| A field's "unit" is "money" (the default), "percent" or "count" (a plain
| number such as a term in years). A field of type "date" is a date picker
| whose default is "YYYY-MM-DD" or "today"; one of type "time" is a time
| picker whose default is "HH:MM" or "now".
|
| "example" is an optional worked example (input and expected output) that
| those views place with <x-tool-example :tool="$tool" />.
| A calculator's example is its field values, options and result lines
| (label keys from the tool's "labels"), placed with <x-calculator-example>.
|
| "layout" => "currency" is the currency converter's own layout (an amount,
| from/to pickers and the result with common amounts and other currencies);
| its module exports the rate helpers that tools/partials/currency uses.
|
| "layout" => "music" shows the tool's own view, tools/partials/music/{slug}
| (e.g. a piano keyboard), under its options; its module exports
| createTool({ options, t, locale }) with the state and actions of that view.
| "layout" => "widget" is the same for other interactive tools, with the view
| in tools/partials/widget/{slug}.
|
| "preview" => "rendered" is an output pane the module draws itself with
| renderPreview(); the plain-text output is still used by Copy and Download.
|
| "crop" => true shows a crop box over the picked image
| (tools/partials/crop-stage).
|
| "affiliate" shows a recommended product from config/affiliates.php as a
| banner under the tool and a text link after its FAQ.
|
| "processing" => "server" marks a tool whose module uploads the input to
| our server (e.g. the background remover); the page says so instead of
| "runs in your browser".
|
*/

return [

    'categories' => [
        'formatters' => ['icon' => 'code-bracket', 'color' => 'violet'],
        'converters' => ['icon' => 'arrows-right-left', 'color' => 'sky'],
        'units' => ['icon' => 'scale', 'color' => 'teal'],
        'encoders' => ['icon' => 'lock-closed', 'color' => 'amber'],
        'generators' => ['icon' => 'sparkles', 'color' => 'emerald'],
        'text' => ['icon' => 'document-text', 'color' => 'rose'],
        'fun' => ['icon' => 'face-smile', 'color' => 'pink'],
        'sellers' => ['icon' => 'shopping-bag', 'color' => 'orange'],
        'images' => ['icon' => 'photo', 'color' => 'indigo'],
        'everyday' => ['icon' => 'calculator', 'color' => 'zinc'],
        'finance' => ['icon' => 'banknotes', 'color' => 'cyan'],
        'music' => ['icon' => 'musical-note', 'color' => 'fuchsia'],
    ],

    'tools' => [

        'json-formatter' => [
            'category' => 'formatters',
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['format', 'minify'], 'default' => 'format'],
                'indent' => ['type' => 'select', 'choices' => ['2', '4', 'tab'], 'default' => '2'],
                'sort_keys' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => '{"name":"Tools","version":1,"tags":["json","formatter"],"active":true,"owner":{"id":42,"email":null}}',
            'example' => [
                'input' => '{"id":7,"name":"Ada","skills":["math","code"],"active":true}',
                'output' => "{\n  \"id\": 7,\n  \"name\": \"Ada\",\n  \"skills\": [\n    \"math\",\n    \"code\"\n  ],\n  \"active\": true\n}",
            ],
        ],

        'json-viewer' => [
            'category' => 'formatters',
            'preview' => 'tree',
            'options' => [
                'indent' => ['type' => 'select', 'choices' => ['2', '4', 'tab'], 'default' => '2'],
                'sort_keys' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => '{"employees":{"employee":[{"id":"1","firstName":"Tom","lastName":"Cruise","photo":"https://example.com/photos/tom.jpg"},{"id":"2","firstName":"Maria","lastName":"Sharapova","photo":"https://example.com/photos/maria.jpg"},{"id":"3","firstName":"James","lastName":"Bond","photo":"https://example.com/photos/james.jpg"}]}}',
            'example' => [
                'input' => '{"user":{"id":7,"name":"Ada","roles":["admin","editor"]}}',
                'output' => "▾ object {1}\n  ▾ user {3}\n      id: 7\n      name: \"Ada\"\n    ▾ roles [2]\n        0: \"admin\"\n        1: \"editor\"",
            ],
        ],

        'xml-formatter' => [
            'category' => 'formatters',
            'options' => [
                'indent' => ['type' => 'select', 'choices' => ['2', '4', 'tab'], 'default' => '2'],
            ],
            'sample' => '<?xml version="1.0"?><catalog><book id="1"><title>Clean Code</title><price currency="USD">29.99</price></book><book id="2"><title>Refactoring</title><!-- second edition --><price currency="USD">39.99</price></book></catalog>',
            'example' => [
                'input' => '<note><to>Ada</to><from id="7">Bob</from><body>See you at 5!</body></note>',
                'output' => "<note>\n  <to>Ada</to>\n  <from id=\"7\">Bob</from>\n  <body>See you at 5!</body>\n</note>",
            ],
        ],

        'xml-viewer' => [
            'category' => 'formatters',
            'preview' => 'tree',
            'options' => [
                'indent' => ['type' => 'select', 'choices' => ['2', '4', 'tab'], 'default' => '2'],
            ],
            'sample' => '<?xml version="1.0" encoding="UTF-8"?><catalog><book id="bk101" lang="en"><author>Gambardella, Matthew</author><title>XML Developer\'s Guide</title><price currency="USD">44.95</price></book><book id="bk102" lang="en"><author>Ralls, Kim</author><title>Midnight Rain</title><price currency="USD">5.95</price></book></catalog>',
            'example' => [
                'input' => '<note priority="high"><to>Ada</to><body>Ship it</body></note>',
                'output' => "▾ note {3}\n    @priority: \"high\"\n    to: \"Ada\"\n    body: \"Ship it\"",
            ],
        ],

        'html-viewer' => [
            'category' => 'formatters',
            'preview' => 'html',
            'options' => [
                'indent' => ['type' => 'select', 'choices' => ['2', '4', 'tab'], 'default' => '2'],
            ],
            'sample' => '<!doctype html><html><head><style>body{font-family:system-ui;padding:24px;color:#18181b}.card{max-width:320px;border:1px solid #e4e4e7;border-radius:12px;padding:16px}h1{font-size:20px;margin:0 0 8px}a{color:#4f46e5}</style></head><body><div class="card"><h1>Hello, HTML Viewer</h1><p>Edit the code on the left and see the page here.</p><a href="https://example.com">A link</a></div></body></html>',
            'example' => [
                'input' => '<div><h1>Hello</h1><p>World</p></div>',
                'output' => "<div>\n  <h1>Hello</h1>\n  <p>World</p>\n</div>",
            ],
        ],

        'css-validator' => [
            'category' => 'formatters',
            'options' => [],
            'sample' => ".card {\n  display: flex;\n  colr: red;\n  padding: 12px 16px;\n  margin: auto auto auto auto auto;\n}\n\n.card:hover {\n  box-shadow: 0 2px 8px rgb(0 0 0 / 0.1);\n}\n\n@media (min-width: 640px) {\n  .card { width: 50%; }\n}",
            'example' => [
                'input' => ".box {\n  colr: red;\n  width: 10 px;\n}",
                'output' => "Found 2 problems\n\nLine 2: Unknown property \"colr\"\nLine 3: Invalid value for \"width\": 10 px",
            ],
        ],

        'sql-formatter' => [
            'category' => 'formatters',
            'options' => [
                'dialect' => ['type' => 'select', 'choices' => ['sql', 'mysql', 'postgresql', 'sqlite', 'transactsql', 'plsql'], 'default' => 'sql'],
                'keyword_case' => ['type' => 'select', 'choices' => ['upper', 'lower', 'preserve'], 'default' => 'upper'],
                'indent' => ['type' => 'select', 'choices' => ['2', '4', 'tab'], 'default' => '2'],
            ],
            'sample' => "select u.id, u.name, count(o.id) as orders from users u left join orders o on o.user_id = u.id where u.active = 1 and o.created_at > '2026-01-01' group by u.id, u.name order by orders desc limit 10;",
            'example' => [
                'input' => "select id, name, email from users where active = 1 and created_at > '2026-01-01' order by name;",
                'output' => "SELECT\n  id,\n  name,\n  email\nFROM\n  users\nWHERE\n  active = 1\n  AND created_at > '2026-01-01'\nORDER BY\n  name;",
            ],
        ],

        'code-beautifier' => [
            'category' => 'formatters',
            'options' => [
                'language' => ['type' => 'select', 'choices' => ['html', 'css', 'javascript'], 'default' => 'html'],
                'indent' => ['type' => 'select', 'choices' => ['2', '4', 'tab'], 'default' => '2'],
            ],
            'sample' => '<!doctype html><html><head><title>Demo</title><style>body{margin:0;font-family:sans-serif}</style></head><body><main><h1>Hello</h1><p>Beautify <b>me</b>.</p></main><script>function hi(n){return "Hi "+n}</script></body></html>',
            'example' => [
                'input' => '<nav><ul><li><a href="/">Home</a></li><li><a href="/about">About</a></li></ul></nav>',
                'output' => "<nav>\n  <ul>\n    <li><a href=\"/\">Home</a></li>\n    <li><a href=\"/about\">About</a></li>\n  </ul>\n</nav>",
            ],
        ],

        'data-converter' => [
            'category' => 'converters',
            'swappable' => true,
            'options' => [
                'from' => ['type' => 'select', 'choices' => ['json', 'yaml', 'xml', 'csv', 'toml'], 'default' => 'json'],
                'to' => ['type' => 'select', 'choices' => ['json', 'yaml', 'xml', 'csv', 'toml'], 'default' => 'yaml'],
            ],
            'sample' => '[{"id":1,"name":"Alice","role":"admin"},{"id":2,"name":"Bob","role":"editor"}]',
            'example' => [
                'input' => '[{"id":1,"name":"Alice","role":"admin"},{"id":2,"name":"Bob","role":"editor"}]',
                'output' => "- id: 1\n  name: Alice\n  role: admin\n- id: 2\n  name: Bob\n  role: editor",
            ],
        ],

        'excel-to-html' => [
            'category' => 'converters',
            'preview' => 'html',
            'options' => [
                'header' => ['type' => 'toggle', 'default' => true],
            ],
            'sample' => "Product\tPrice\tStock\nKeyboard\t49.99\t120\nMouse\t19.99\t340\nMonitor\t229.00\t45",
            'example' => [
                'input' => "Name\tRole\nAda\tAdmin",
                'output' => "<table>\n  <thead>\n    <tr>\n      <th>Name</th>\n      <th>Role</th>\n    </tr>\n  </thead>\n  <tbody>\n    <tr>\n      <td>Ada</td>\n      <td>Admin</td>\n    </tr>\n  </tbody>\n</table>",
            ],
        ],

        'number-base-converter' => [
            'category' => 'converters',
            'options' => [
                'from' => ['type' => 'select', 'choices' => ['auto', 'decimal', 'hex', 'binary', 'octal'], 'default' => 'auto'],
                'uppercase' => ['type' => 'toggle', 'default' => true],
            ],
            'sample' => "255\n0x1F4\n0b101010",
            'example' => [
                'input' => '255',
                'output' => "Decimal: 255\nHexadecimal: FF\nBinary: 1111 1111\nOctal: 377",
            ],
        ],

        'rem-to-px' => [
            'category' => 'units',
            'swappable' => true,
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['rem_to_px', 'px_to_rem'], 'default' => 'rem_to_px'],
                'base' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 16],
            ],
            'sample' => "1\n1.5\n.button {\n  padding: 0.5rem 1.25rem;\n  font-size: 0.875rem;\n}",
            'example' => [
                'input' => '.title { font-size: 2rem; margin: 0.75rem 0; }',
                'output' => '.title { font-size: 32px; margin: 12px 0; }',
            ],
        ],

        'markdown-to-html' => [
            'category' => 'converters',
            'preview' => 'html',
            'options' => [],
            'sample' => "# Release notes\n\n**Version 1.2** adds:\n\n- Dark mode\n- [Keyboard shortcuts](https://example.com)\n\n```js\nconsole.log('hello');\n```",
            'example' => [
                'input' => "## Hello\n\nThis is **bold** and a [link](https://example.com).\n\n- One\n- Two",
                'output' => "<h2>Hello</h2>\n<p>This is <strong>bold</strong> and a <a href=\"https://example.com\">link</a>.</p>\n<ul>\n<li>One</li>\n<li>Two</li>\n</ul>",
            ],
        ],

        'html-to-markdown' => [
            'category' => 'converters',
            'options' => [
                'flavor' => ['type' => 'select', 'choices' => ['gfm', 'commonmark'], 'default' => 'gfm'],
            ],
            'sample' => '<h1>Release notes</h1><p>Version <strong>1.2</strong> adds <em>dark mode</em> and <a href="https://example.com/docs">new docs</a>.</p><ul><li>Faster search</li><li>Keyboard shortcuts<ul><li><code>Ctrl + K</code> opens the palette</li></ul></li><li><del>Legacy export</del></li></ul><pre><code class="language-js">console.log(\'hello\');</code></pre><table><thead><tr><th>Plan</th><th align="right">Price</th></tr></thead><tbody><tr><td>Free</td><td align="right">$0</td></tr><tr><td>Pro</td><td align="right">$9</td></tr></tbody></table>',
            'example' => [
                'input' => "<h2>Getting started</h2>\n<p>Install the <strong>CLI</strong>, then read the <a href=\"https://example.com/docs\">docs</a>.</p>\n<ol>\n  <li>Download</li>\n  <li>Run <code>setup</code></li>\n</ol>\n<table>\n  <tr><th>Command</th><th>Action</th></tr>\n  <tr><td>build</td><td>Compile</td></tr>\n</table>",
                'output' => "## Getting started\n\nInstall the **CLI**, then read the [docs](https://example.com/docs).\n\n1. Download\n2. Run `setup`\n\n| Command | Action |\n| --- | --- |\n| build | Compile |",
            ],
        ],

        'timestamp-converter' => [
            'category' => 'units',
            'options' => [],
            'sample' => '1767225600',
        ],

        'color-converter' => [
            'category' => 'converters',
            'preview' => 'color',
            'options' => [],
            'sample' => '#3b82f6',
            'example' => [
                'input' => '#3b82f6',
                'output' => "HEX: #3b82f6\nRGB: rgb(59 130 246)\nHSL: hsl(217.2 91.2% 59.8%)\nOKLCH: oklch(62.31% 0.188 259.81)",
            ],
        ],

        'color-shades' => [
            'category' => 'converters',
            'preview' => 'swatches',
            'options' => [],
            'sample' => '#3b82f6',
            'example' => [
                'input' => '#3b82f6',
                'output' => "Tints:\n0%  #3b82f6\n10%  #4f8ff7\n20%  #629bf8\n…",
            ],
        ],

        'case-converter' => [
            'category' => 'converters',
            'options' => [
                'case' => ['type' => 'select', 'choices' => ['camel', 'pascal', 'snake', 'kebab', 'constant', 'title', 'sentence', 'lower', 'upper'], 'default' => 'camel'],
            ],
            'sample' => "user profile settings\nHTTP response code\nget_user_by_id",
            'example' => [
                'input' => "user profile settings\nHTTP response code\nget_user_by_id",
                'output' => "userProfileSettings\nhttpResponseCode\ngetUserById",
            ],
        ],

        'base64' => [
            'category' => 'encoders',
            'swappable' => true,
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['encode', 'decode'], 'default' => 'encode'],
                'url_safe' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => 'Hello, world! Xin chào! こんにちは',
            'example' => [
                'input' => 'Hello, world!',
                'output' => 'SGVsbG8sIHdvcmxkIQ==',
            ],
        ],

        'image-to-base64' => [
            'category' => 'encoders',
            'input' => 'image',
            'preview' => 'image',
            'options' => [
                'format' => ['type' => 'select', 'choices' => ['data_url', 'base64', 'css', 'html', 'markdown'], 'default' => 'data_url'],
            ],
            'sample' => null,
        ],

        'background-remover' => [
            'category' => 'images',
            'input' => 'image',
            'preview' => 'image-output',
            'processing' => 'server',
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['auto', 'ai', 'solid'], 'default' => 'auto'],
                'tolerance' => ['type' => 'number', 'min' => 1, 'max' => 60, 'default' => 12],
                'transparent' => ['type' => 'toggle', 'default' => true],
                'background' => ['type' => 'color', 'default' => '#ffffff'],
            ],
            'sample' => null,
        ],

        'image-compressor' => [
            'category' => 'images',
            'input' => 'image',
            'preview' => 'image-output',
            'options' => [
                'format' => ['type' => 'select', 'choices' => ['smart', 'jpeg', 'webp'], 'default' => 'smart'],
                'quality' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 75],
            ],
            'sample' => null,
        ],

        'image-resizer' => [
            'category' => 'images',
            'input' => 'image',
            'preview' => 'image-output',
            'options' => [
                'width' => ['type' => 'number', 'min' => 0, 'max' => 10000, 'default' => 800],
                'height' => ['type' => 'number', 'min' => 0, 'max' => 10000, 'default' => 0],
                'fit' => ['type' => 'select', 'choices' => ['keep_ratio', 'stretch'], 'default' => 'keep_ratio'],
            ],
            'sample' => null,
        ],

        'image-converter' => [
            'category' => 'images',
            'input' => 'image',
            'preview' => 'image-output',
            'options' => [
                'format' => ['type' => 'select', 'choices' => ['png', 'jpeg', 'webp'], 'default' => 'jpeg'],
                'quality' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 90],
                'background' => ['type' => 'color', 'default' => '#ffffff'],
            ],
            'sample' => null,
        ],

        'image-rotator' => [
            'category' => 'images',
            'input' => 'image',
            'preview' => 'image-output',
            'options' => [
                'rotate' => ['type' => 'select', 'choices' => ['rotate_0', 'rotate_90', 'rotate_180', 'rotate_270'], 'default' => 'rotate_90'],
                'flip_horizontal' => ['type' => 'toggle', 'default' => false],
                'flip_vertical' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => null,
        ],

        'image-cropper' => [
            'category' => 'images',
            'input' => 'image',
            'crop' => true,
            'preview' => 'image-output',
            'options' => [
                'aspect' => ['type' => 'select', 'choices' => ['free', 'square', '4:3', '3:2', '16:9', '4:5', '9:16'], 'default' => 'free'],
                'crop_x' => ['type' => 'number', 'min' => 0, 'max' => 10000, 'default' => 0],
                'crop_y' => ['type' => 'number', 'min' => 0, 'max' => 10000, 'default' => 0],
                'width' => ['type' => 'number', 'min' => 0, 'max' => 10000, 'default' => 0],
                'height' => ['type' => 'number', 'min' => 0, 'max' => 10000, 'default' => 0],
            ],
            'sample' => null,
        ],

        'base64-to-image' => [
            'category' => 'encoders',
            'preview' => 'image',
            'options' => [],
            'sample' => 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMjAiIGhlaWdodD0iMTIwIiB2aWV3Qm94PSIwIDAgMTIwIDEyMCI+PHJlY3Qgd2lkdGg9IjEyMCIgaGVpZ2h0PSIxMjAiIHJ4PSIyNCIgZmlsbD0iIzRmNDZlNSIvPjxjaXJjbGUgY3g9IjYwIiBjeT0iNjAiIHI9IjI4IiBmaWxsPSIjZmZmIi8+PC9zdmc+',
        ],

        'binary-to-text' => [
            'category' => 'encoders',
            'swappable' => true,
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['decode', 'encode'], 'default' => 'decode'],
                'format' => ['type' => 'select', 'choices' => ['binary', 'hex', 'decimal', 'octal'], 'default' => 'binary'],
            ],
            'sample' => '01001000 01100101 01101100 01101100 01101111 00100001',
            'example' => [
                'input' => '01001000 01101001',
                'output' => 'Hi',
            ],
        ],

        'encrypt-decrypt' => [
            'category' => 'encoders',
            'swappable' => true,
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['encrypt', 'decrypt'], 'default' => 'encrypt'],
                'password' => ['type' => 'text', 'secret' => true, 'default' => ''],
            ],
            'sample' => 'Meet me at the usual place at 7pm.',
        ],

        'url-encoder' => [
            'category' => 'encoders',
            'swappable' => true,
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['encode', 'decode'], 'default' => 'encode'],
                'scope' => ['type' => 'select', 'choices' => ['component', 'full'], 'default' => 'component'],
            ],
            'sample' => 'https://example.com/search?q=café & crème&page=1',
            'example' => [
                'input' => 'café & crème = 100%',
                'output' => 'caf%C3%A9%20%26%20cr%C3%A8me%20%3D%20100%25',
            ],
        ],

        'jwt-decoder' => [
            'category' => 'encoders',
            'options' => [],
            'sample' => 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJzdWIiOiIxMjM0NTY3ODkwIiwibmFtZSI6IkpvaG4gRG9lIiwiaWF0IjoxNTE2MjM5MDIyfQ.SflKxwRJSMeKKF2QT4fwpMeJf36POk6yJV_adQssw5c',
        ],

        'uuid-generator' => [
            'category' => 'generators',
            'input' => false,
            'options' => [
                'version' => ['type' => 'select', 'choices' => ['v4', 'v7', 'ulid'], 'default' => 'v4'],
                'count' => ['type' => 'number', 'min' => 1, 'max' => 500, 'default' => 5],
                'uppercase' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => null,
        ],

        'random-emoji-generator' => [
            'category' => 'generators',
            'input' => false,
            'options' => [
                'category' => ['type' => 'select', 'choices' => ['all', 'smileys', 'people', 'animals', 'food', 'travel', 'activities', 'objects', 'symbols', 'flags'], 'default' => 'all'],
                'count' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 10],
            ],
            'sample' => null,
        ],

        'hash-generator' => [
            'category' => 'generators',
            'options' => [
                'uppercase' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => 'The quick brown fox jumps over the lazy dog',
            'example' => [
                'input' => 'hello',
                'output' => "MD5: 5d41402abc4b2a76b9719d911017c592\nSHA-1: aaf4c61ddcc5e8a2dabede0f3b482cd9aea9434d\nSHA-256: 2cf24dba5fb0a30e26e83b2ac5b9e29e1b161e5c1fa7425e73043362938b9824\nSHA-384: 59e1748777448c69de6b800d7a33bbfb9ff1b463e44354c3553bcdb9c666fa90125a3c79f90397bdf5f6a13de828684f\nSHA-512: 9b71d224bd62f3785d96d46ad3ea3d73319bfbc2890caadae2dff72519673ca72323c3d99ba5c11d7c7acc6e14b8c5da0c4663475c2e5c3adef46f73bcdec043",
            ],
        ],

        '2fa-code-generator' => [
            'category' => 'generators',
            'preview' => 'totp',
            'options' => [
                'digits' => ['type' => 'select', 'choices' => ['6', '7', '8'], 'default' => '6'],
                'period' => ['type' => 'number', 'min' => 1, 'max' => 300, 'default' => 30],
                'algorithm' => ['type' => 'select', 'choices' => ['sha1', 'sha256', 'sha512'], 'default' => 'sha1'],
            ],
            'sample' => "JBSWY3DPEHPK3PXP\notpauth://totp/Example:ada@example.com?secret=KRSXG5CTMVRXEZLUKN2XAZLSKNSWG4TFOQ&issuer=Example",
        ],

        'qr-code-generator' => [
            'category' => 'generators',
            'preview' => 'image-output',
            'options' => [
                'format' => ['type' => 'select', 'choices' => ['svg', 'png'], 'default' => 'svg'],
                'error_correction' => ['type' => 'select', 'choices' => ['low', 'medium', 'quartile', 'high'], 'default' => 'medium'],
                'size' => ['type' => 'number', 'min' => 64, 'max' => 4096, 'step' => 64, 'default' => 512],
                'margin' => ['type' => 'number', 'min' => 0, 'max' => 20, 'default' => 4],
                'dot_style' => ['type' => 'select', 'choices' => ['square', 'rounded', 'dots'], 'default' => 'square'],
                'corner_style' => ['type' => 'select', 'choices' => ['square', 'rounded', 'circle'], 'default' => 'square'],
                'corner_dot_style' => ['type' => 'select', 'choices' => ['square', 'rounded', 'circle'], 'default' => 'square'],
                'foreground' => ['type' => 'color', 'default' => '#000000'],
                'background' => ['type' => 'color', 'default' => '#ffffff'],
                'transparent' => ['type' => 'toggle', 'default' => false],
                'logo' => ['type' => 'image', 'default' => ''],
                'logo_size' => ['type' => 'number', 'min' => 10, 'max' => 30, 'step' => 2, 'default' => 22],
            ],
            'sample' => 'https://example.com',
        ],

        'vietnam-bank-qr-generator' => [
            'category' => 'generators',
            'input' => 'form',
            'preview' => 'image-output',
            'options' => [
                'bank' => ['type' => 'select', 'choices' => ['Vietcombank', 'VietinBank', 'BIDV', 'Agribank', 'MBBank', 'Techcombank', 'ACB', 'VPBank', 'TPBank', 'Sacombank', 'HDBank', 'VIB', 'SHB', 'Eximbank', 'MSB', 'OCB', 'LPBank', 'SeABank', 'VietCapitalBank', 'SCB', 'ABBANK', 'BacABank', 'NamABank', 'PVcomBank', 'PVcomBank Pay', 'VietABank', 'VietBank', 'NCB', 'PGBank', 'BaoVietBank', 'KienLongBank', 'SaigonBank', 'MBV', 'COOPBANK', 'CBBank', 'CAKE', 'Ubank', 'Timo', 'MoMo', 'ZaloPay', 'ShinhanBank', 'Woori', 'IndovinaBank', 'CIMB', 'KBank', 'KookminHN', 'KookminHCM'], 'default' => 'Vietcombank', 'form' => true],
                'account' => ['type' => 'text', 'default' => '', 'form' => true, 'max_length' => 19],
                'type' => ['type' => 'select', 'choices' => ['static', 'dynamic'], 'default' => 'dynamic', 'form' => true],
                'amount' => ['type' => 'number', 'min' => 0, 'max' => 9999999999999, 'step' => 1000, 'default' => '', 'form' => true, 'currency' => 'VND', 'when' => ['type' => ['dynamic']]],
                'transaction_id' => ['type' => 'text', 'default' => '', 'form' => true, 'max_length' => 25, 'when' => ['type' => ['dynamic']]],
                'note' => ['type' => 'text', 'default' => '', 'form' => true, 'max_length' => 50],
                'format' => ['type' => 'select', 'choices' => ['svg', 'png'], 'default' => 'svg'],
                'size' => ['type' => 'number', 'min' => 64, 'max' => 4096, 'step' => 64, 'default' => 512],
                'dot_style' => ['type' => 'select', 'choices' => ['square', 'rounded', 'dots'], 'default' => 'square'],
                'corner_style' => ['type' => 'select', 'choices' => ['square', 'rounded', 'circle'], 'default' => 'square'],
                'foreground' => ['type' => 'color', 'default' => '#000000'],
            ],
            'sample' => null,
        ],

        'number-to-words' => [
            'category' => 'text',
            'options' => [
                'language' => ['type' => 'select', 'choices' => ['auto', 'en', 'es', 'vi', 'ja'], 'default' => 'auto'],
            ],
            'sample' => "42\n1999\n1000000\n-3.14",
            'example' => [
                'input' => "42\n1999",
                'output' => "forty-two\none thousand nine hundred ninety-nine",
            ],
        ],

        'word-counter' => [
            'category' => 'text',
            'options' => [],
            'sample' => "Online tools save time. They format, convert and check text in seconds.\n\nThis counter works in every language.",
        ],

        'toml-validator' => [
            'category' => 'formatters',
            'options' => [],
            'sample' => "title = \"Example\"\n\n[database]\nhost = \"localhost\"\nports = [8000, 8001]\nenabled = true\n\n[owner]\nname = \"Ada\"\nborn = 1815-12-10",
            'example' => [
                'input' => "[server]\nport = 8080\nhost = localhost",
                'output' => 'Invalid TOML: invalid value (line 3, column 8)',
            ],
        ],

        'javascript-validator' => [
            'category' => 'formatters',
            'options' => [
                'source_type' => ['type' => 'select', 'choices' => ['auto', 'module', 'script'], 'default' => 'auto'],
            ],
            'sample' => "import { format } from './utils.js';\n\nexport function greet(name) {\n  const message = `Hello, \${name}!`;\n  return format(message;\n}",
            'example' => [
                'input' => 'const total = items.reduce((sum, item) => sum + item.price, 0;',
                'output' => 'Invalid JavaScript: Unexpected token (line 1, column 63)',
            ],
        ],

        'lua-beautifier' => [
            'category' => 'formatters',
            'options' => [
                'indent' => ['type' => 'select', 'choices' => ['2', '4', 'tab'], 'default' => '4'],
                'quotes' => ['type' => 'select', 'choices' => ['double', 'single'], 'default' => 'double'],
            ],
            'sample' => "local function greet(name) if name==nil then return 'Hello, stranger' end local parts={'Hello',name} return table.concat(parts,', ')..'!' end\nfor i=1,3 do print(greet('player '..i)) end",
            'example' => [
                'input' => 'local t={a=1,b=2} for k,v in pairs(t) do print(k,v) end',
                'output' => "local t = { a = 1, b = 2 }\nfor k, v in pairs(t) do\n    print(k, v)\nend",
            ],
        ],

        'json-to-jsonl' => [
            'category' => 'converters',
            'swappable' => true,
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['to_jsonl', 'to_json'], 'default' => 'to_jsonl'],
                'indent' => ['type' => 'select', 'choices' => ['2', '4', 'tab'], 'default' => '2'],
            ],
            'sample' => '[{"id":1,"name":"Ada","role":"admin"},{"id":2,"name":"Grace","role":"editor"},{"id":3,"name":"Linus","role":"viewer"}]',
            'example' => [
                'input' => '[{"id":1,"name":"Ada"},{"id":2,"name":"Grace"}]',
                'output' => "{\"id\":1,\"name\":\"Ada\"}\n{\"id\":2,\"name\":\"Grace\"}",
            ],
        ],

        'toml-to-json' => [
            'category' => 'converters',
            'options' => [
                'indent' => ['type' => 'select', 'choices' => ['2', '4', 'tab'], 'default' => '2'],
            ],
            'sample' => "title = \"Example\"\n\n[database]\nhost = \"localhost\"\nports = [8000, 8001]\nenabled = true\n\n[[users]]\nname = \"Ada\"\n\n[[users]]\nname = \"Grace\"",
            'example' => [
                'input' => "name = \"app\"\n[server]\nport = 8080",
                'output' => "{\n  \"name\": \"app\",\n  \"server\": {\n    \"port\": 8080\n  }\n}",
            ],
        ],

        'json-to-toml' => [
            'category' => 'converters',
            'options' => [],
            'sample' => '{"title":"Example","database":{"host":"localhost","ports":[8000,8001],"enabled":true},"users":[{"name":"Ada"},{"name":"Grace"}]}',
            'example' => [
                'input' => '{"name":"app","server":{"port":8080}}',
                'output' => "name = \"app\"\n\n[server]\nport = 8080",
            ],
        ],

        'html-to-jsx' => [
            'category' => 'converters',
            'options' => [
                'component' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => "<div class=\"card\" style=\"margin-top: 12px; background-color: #fff\">\n  <label for=\"email\">Email</label>\n  <input id=\"email\" type=\"email\" tabindex=\"1\" value=\"ada@example.com\" required>\n  <button onclick=\"save()\">Save</button>\n  <!-- footer -->\n  <img src=\"logo.png\" alt=\"Logo\">\n</div>",
            'example' => [
                'input' => "<label for=\"name\" class=\"label\">Name</label>\n<input id=\"name\" style=\"font-size: 14px\">",
                'output' => "<>\n  <label htmlFor=\"name\" className=\"label\">Name</label>\n  <input id=\"name\" style={{ fontSize: '14px' }} />\n</>",
            ],
        ],

        'markdown-table-generator' => [
            'category' => 'converters',
            'options' => [
                'header' => ['type' => 'toggle', 'default' => true],
                'align' => ['type' => 'select', 'choices' => ['left', 'center', 'right'], 'default' => 'left'],
            ],
            'sample' => "Feature\tFree\tPro\nUsers\t1\tUnlimited\nStorage\t1 GB\t100 GB\nSupport\tCommunity\tPriority",
            'example' => [
                'input' => "Name\tRole\nAda\tAdmin\nGrace\tEditor",
                'output' => "| Name  | Role   |\n| :---- | :----- |\n| Ada   | Admin  |\n| Grace | Editor |",
            ],
        ],

        'latex-table-generator' => [
            'category' => 'converters',
            'options' => [
                'header' => ['type' => 'toggle', 'default' => true],
                'align' => ['type' => 'select', 'choices' => ['left', 'center', 'right'], 'default' => 'center'],
                'borders' => ['type' => 'toggle', 'default' => true],
            ],
            'sample' => "Method\tAccuracy\tTime (s)\nBaseline\t81.2%\t12\nOurs\t89.7%\t9",
            'example' => [
                'input' => "Name\tScore\nAda\t95",
                'output' => "\\begin{table}[h]\n  \\centering\n  \\begin{tabular}{|c|c|}\n    \\hline\n    \\textbf{Name} & \\textbf{Score} \\\\ \\hline\n    Ada & 95 \\\\ \\hline\n  \\end{tabular}\n  \\caption{Table caption}\n\\end{table}",
            ],
        ],

        'inches-to-pixels' => [
            'category' => 'units',
            'swappable' => true,
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['in_to_px', 'px_to_in'], 'default' => 'in_to_px'],
                'dpi' => ['type' => 'number', 'min' => 1, 'max' => 2400, 'default' => 96],
            ],
            'sample' => "1\n2.5\n8.5\n11",
            'example' => [
                'input' => "1\n8.5",
                'output' => "1 in = 96 px\n8.5 in = 816 px",
            ],
        ],

        'roman-numeral-converter' => [
            'category' => 'converters',
            'options' => [],
            'sample' => "2026\nMCMXC\n12.25.2020",
            'example' => [
                'input' => "1990\nMMXXVI\n07/04/1776",
                'output' => "MCMXC\n2026\nVII/IV/MDCCLXXVI",
            ],
        ],

        'playback-speed-calculator' => [
            'category' => 'converters',
            'options' => [
                'speed' => ['type' => 'select', 'choices' => ['0.5x', '0.75x', '1.25x', '1.5x', '1.75x', '2x', '2.5x', '3x'], 'default' => '1.5x'],
            ],
            'sample' => "1:45:00\n42:30\n1h 20m",
            'example' => [
                'input' => '1:30:00',
                'output' => '1:30:00 @ 1.5× = 1:00:00 (saves 30:00)',
            ],
        ],

        'json-multiline-string' => [
            'category' => 'encoders',
            'swappable' => true,
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['encode', 'decode'], 'default' => 'encode'],
                'wrap_quotes' => ['type' => 'toggle', 'default' => true],
            ],
            'sample' => "Dear Ada,\n\nThanks for the \"quick\" review.\n\tSee you soon!",
            'example' => [
                'input' => "Hello\n\"World\"",
                'output' => '"Hello\\n\\"World\\""',
            ],
        ],

        'multiline-to-single-line' => [
            'category' => 'text',
            'options' => [
                'separator' => ['type' => 'select', 'choices' => ['space', 'comma', 'comma_space', 'semicolon', 'none'], 'default' => 'space'],
                'trim_lines' => ['type' => 'toggle', 'default' => true],
            ],
            'sample' => "apples\nbananas\n  cherries  \n\ndates",
            'example' => [
                'input' => "apples\nbananas\ncherries",
                'output' => 'apples bananas cherries',
            ],
        ],

        'small-text-generator' => [
            'category' => 'text',
            'options' => [],
            'sample' => 'Hello World 2026',
            'example' => [
                'input' => 'tiny text',
                'output' => "Small caps:\nᴛɪɴʏ ᴛᴇxᴛ\n\nSuperscript:\nᵗⁱⁿʸ ᵗᵉˣᵗ\n\nSubscript:\nₜᵢₙy ₜₑₓₜ",
            ],
        ],

        'vertical-text-generator' => [
            'category' => 'text',
            'options' => [
                'direction' => ['type' => 'select', 'choices' => ['ltr', 'rtl'], 'default' => 'ltr'],
            ],
            'sample' => "HELLO\nWORLD",
            'example' => [
                'input' => "HI\nYO",
                'output' => "H Y\nI O",
            ],
        ],

        'glitch-text-generator' => [
            'category' => 'text',
            'options' => [
                'intensity' => ['type' => 'select', 'choices' => ['low', 'medium', 'high'], 'default' => 'medium'],
            ],
            'sample' => 'Something is not right',
        ],

        'readability-score' => [
            'category' => 'text',
            'options' => [],
            'sample' => 'Readability formulas estimate how easy a text is to read. They look at the length of sentences and the length of words. Short sentences with short words are easier to read. Long sentences full of complicated vocabulary are harder.',
            'example' => [
                'input' => 'The cat sat on the mat. It was a sunny day.',
                'output' => "Flesch Reading Ease: 116.1 (Very easy)\nFlesch-Kincaid Grade Level: 0.0\n…",
            ],
        ],

        'random-color-generator' => [
            'category' => 'generators',
            'input' => false,
            'preview' => 'swatches',
            'options' => [
                'count' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 12],
                'format' => ['type' => 'select', 'choices' => ['hex_color', 'rgb', 'hsl'], 'default' => 'hex_color'],
                'tone' => ['type' => 'select', 'choices' => ['any', 'pastel', 'vivid', 'dark'], 'default' => 'any'],
            ],
            'sample' => null,
        ],

        'memorable-password-generator' => [
            'category' => 'generators',
            'input' => false,
            'options' => [
                'words' => ['type' => 'number', 'min' => 3, 'max' => 10, 'default' => 5],
                'separator' => ['type' => 'select', 'choices' => ['hyphen', 'space', 'dot', 'underscore', 'none'], 'default' => 'hyphen'],
                'capitalize' => ['type' => 'toggle', 'default' => true],
                'add_number' => ['type' => 'toggle', 'default' => true],
            ],
            'sample' => null,
        ],

        'password-generator' => [
            'category' => 'generators',
            'input' => false,
            'options' => [
                'length' => ['type' => 'number', 'min' => 4, 'max' => 128, 'default' => 16],
                'count' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 5],
                'include_uppercase' => ['type' => 'toggle', 'default' => true],
                'include_lowercase' => ['type' => 'toggle', 'default' => true],
                'include_numbers' => ['type' => 'toggle', 'default' => true],
                'include_symbols' => ['type' => 'toggle', 'default' => true],
                'exclude_similar' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => null,
        ],

        'lorem-ipsum-generator' => [
            'category' => 'generators',
            'input' => false,
            'options' => [
                'lorem_unit' => ['type' => 'select', 'choices' => ['paragraphs', 'sentences', 'words'], 'default' => 'paragraphs'],
                'count' => ['type' => 'number', 'min' => 1, 'max' => 1000, 'default' => 3],
                'start_with_lorem' => ['type' => 'toggle', 'default' => true],
                'html_tags' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => null,
        ],

        'text-diff' => [
            'category' => 'text',
            'input' => 'form',
            'preview' => 'rendered',
            'options' => [
                'original' => ['type' => 'text', 'form' => true, 'multiline' => true, 'default' => ''],
                'changed' => ['type' => 'text', 'form' => true, 'multiline' => true, 'default' => ''],
                'ignore_case' => ['type' => 'toggle', 'default' => false],
                'ignore_whitespace' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => null,
        ],

        'regex-tester' => [
            'category' => 'text',
            'input' => 'form',
            'preview' => 'rendered',
            'options' => [
                'pattern' => ['type' => 'text', 'form' => true, 'default' => ''],
                'test_text' => ['type' => 'text', 'form' => true, 'multiline' => true, 'default' => ''],
                'replacement' => ['type' => 'text', 'form' => true, 'default' => ''],
                'flag_g' => ['type' => 'toggle', 'default' => true],
                'flag_i' => ['type' => 'toggle', 'default' => false],
                'flag_m' => ['type' => 'toggle', 'default' => false],
                'flag_s' => ['type' => 'toggle', 'default' => false],
                'flag_u' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => null,
        ],

        'username-generator' => [
            'category' => 'generators',
            'input' => false,
            'options' => [
                'count' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 10],
                'case' => ['type' => 'select', 'choices' => ['pascal', 'camel', 'snake', 'kebab', 'lower'], 'default' => 'pascal'],
                'add_number' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => null,
        ],

        'yes-or-no-generator' => [
            'category' => 'fun',
            'input' => false,
            'options' => [
                'include_maybe' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => null,
        ],

        'truth-or-dare-generator' => [
            'category' => 'fun',
            'input' => false,
            'options' => [
                'type' => ['type' => 'select', 'choices' => ['random', 'truth', 'dare'], 'default' => 'random'],
            ],
            'sample' => null,
        ],

        'random-tongue-twister' => [
            'category' => 'fun',
            'input' => false,
            'options' => [],
            'sample' => null,
        ],

        'random-proverb-generator' => [
            'category' => 'fun',
            'input' => false,
            'options' => [],
            'sample' => null,
        ],

        'random-trivia-generator' => [
            'category' => 'fun',
            'input' => false,
            'options' => [
                'count' => ['type' => 'number', 'min' => 1, 'max' => 20, 'default' => 1],
            ],
            'sample' => null,
        ],

        'random-word-generator' => [
            'category' => 'fun',
            'input' => false,
            'options' => [
                'word_type' => ['type' => 'select', 'choices' => ['noun', 'adjective', 'verb', 'french', 'spanish'], 'default' => 'noun'],
                'count' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 10],
            ],
            'sample' => null,
        ],

        'random-japanese-name-generator' => [
            'category' => 'fun',
            'input' => false,
            'options' => [
                'gender' => ['type' => 'select', 'choices' => ['any', 'female', 'male'], 'default' => 'any'],
                'count' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 10],
            ],
            'sample' => null,
        ],

        'fantasy-name-generator' => [
            'category' => 'fun',
            'input' => false,
            'options' => [
                'style' => ['type' => 'select', 'choices' => ['fantasy', 'elf', 'dwarf', 'wizard', 'vampire', 'dragonborn', 'tiefling', 'cultist', 'god', 'villager', 'goth', 'victorian'], 'default' => 'fantasy'],
                'count' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 10],
            ],
            'sample' => null,
        ],

        'place-name-generator' => [
            'category' => 'fun',
            'input' => false,
            'options' => [
                'place' => ['type' => 'select', 'choices' => ['town', 'kingdom', 'location', 'magic_school', 'school', 'setting'], 'default' => 'town'],
                'count' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 10],
            ],
            'sample' => null,
        ],

        'book-title-generator' => [
            'category' => 'fun',
            'input' => false,
            'options' => [
                'genre' => ['type' => 'select', 'choices' => ['any', 'fantasy', 'mystery', 'romance', 'scifi', 'thriller'], 'default' => 'any'],
                'count' => ['type' => 'number', 'min' => 1, 'max' => 100, 'default' => 10],
            ],
            'sample' => null,
        ],

        'halloween-costume-generator' => [
            'category' => 'fun',
            'input' => false,
            'options' => [
                'group' => ['type' => 'toggle', 'default' => false],
                'count' => ['type' => 'number', 'min' => 1, 'max' => 50, 'default' => 5],
            ],
            'sample' => null,
        ],

        'random-sports-generator' => [
            'category' => 'fun',
            'input' => false,
            'options' => [
                'count' => ['type' => 'number', 'min' => 1, 'max' => 60, 'default' => 5],
            ],
            'sample' => null,
        ],

        'length-converter' => [
            'category' => 'units',
            'swappable' => true,
            'options' => [
                'from' => ['type' => 'select', 'choices' => ['mm', 'cm', 'm', 'km', 'in', 'ft', 'yd', 'mi', 'nmi', 'um', 'nm'], 'default' => 'km'],
                'to' => ['type' => 'select', 'choices' => ['mm', 'cm', 'm', 'km', 'in', 'ft', 'yd', 'mi', 'nmi', 'um', 'nm', 'all_units'], 'default' => 'mi'],
            ],
            'sample' => "5\n10 km\n6 ft\n12 in",
            'example' => [
                'input' => "10\n42.195",
                'output' => "6.213711922 mi\n26.21875746 mi",
            ],
        ],

        'weight-converter' => [
            'category' => 'units',
            'swappable' => true,
            'options' => [
                'from' => ['type' => 'select', 'choices' => ['mg', 'g', 'kg', 'tonne', 'oz', 'lb', 'st', 'us_ton', 'uk_ton', 'ct'], 'default' => 'kg'],
                'to' => ['type' => 'select', 'choices' => ['mg', 'g', 'kg', 'tonne', 'oz', 'lb', 'st', 'us_ton', 'uk_ton', 'ct', 'all_units'], 'default' => 'lb'],
            ],
            'sample' => "70\n500 g\n12 st",
            'example' => [
                'input' => "1\n70",
                'output' => "2.204622622 lb\n154.3235835 lb",
            ],
        ],

        'volume-converter' => [
            'category' => 'units',
            'swappable' => true,
            'options' => [
                'from' => ['type' => 'select', 'choices' => ['ml', 'l', 'm3', 'tsp_us', 'tbsp_us', 'floz_us', 'cup_us', 'pt_us', 'qt_us', 'gal_us', 'floz_uk', 'pt_uk', 'gal_uk', 'in3', 'ft3'], 'default' => 'l'],
                'to' => ['type' => 'select', 'choices' => ['ml', 'l', 'm3', 'tsp_us', 'tbsp_us', 'floz_us', 'cup_us', 'pt_us', 'qt_us', 'gal_us', 'floz_uk', 'pt_uk', 'gal_uk', 'in3', 'ft3', 'all_units'], 'default' => 'gal_us'],
            ],
            'sample' => "1\n2 cups\n500 mL",
            'example' => [
                'input' => "1\n3.785411784",
                'output' => "0.2641720524 gal\n1 gal",
            ],
        ],

        'area-converter' => [
            'category' => 'units',
            'swappable' => true,
            'options' => [
                'from' => ['type' => 'select', 'choices' => ['mm2', 'cm2', 'm2', 'ha', 'km2', 'in2', 'ft2', 'yd2', 'acre', 'mi2'], 'default' => 'm2'],
                'to' => ['type' => 'select', 'choices' => ['mm2', 'cm2', 'm2', 'ha', 'km2', 'in2', 'ft2', 'yd2', 'acre', 'mi2', 'all_units'], 'default' => 'ft2'],
            ],
            'sample' => "50\n1 acre\n2 ha",
            'example' => [
                'input' => "1\n100",
                'output' => "10.76391042 ft²\n1076.391042 ft²",
            ],
        ],

        'time-converter' => [
            'category' => 'units',
            'swappable' => true,
            'options' => [
                'from' => ['type' => 'select', 'choices' => ['ns', 'us', 'ms', 's', 'min', 'h', 'd', 'wk', 'mo', 'yr', 'decade', 'century'], 'default' => 'h'],
                'to' => ['type' => 'select', 'choices' => ['ns', 'us', 'ms', 's', 'min', 'h', 'd', 'wk', 'mo', 'yr', 'decade', 'century', 'all_units'], 'default' => 'min'],
            ],
            'sample' => "1.5\n3 d\n90 s",
            'example' => [
                'input' => "1.5\n24",
                'output' => "90 min\n1440 min",
            ],
        ],

        'temperature-converter' => [
            'category' => 'units',
            'swappable' => true,
            'options' => [
                'from' => ['type' => 'select', 'choices' => ['c', 'f', 'k', 'r'], 'default' => 'c'],
                'to' => ['type' => 'select', 'choices' => ['c', 'f', 'k', 'r', 'all_units'], 'default' => 'f'],
            ],
            'sample' => "25\n100\n-40\n300 K",
            'example' => [
                'input' => "0\n37\n100",
                'output' => "32 °F\n98.6 °F\n212 °F",
            ],
        ],

        'speed-converter' => [
            'category' => 'units',
            'swappable' => true,
            'options' => [
                'from' => ['type' => 'select', 'choices' => ['m_s', 'km_h', 'mph', 'kn', 'ft_s', 'mach'], 'default' => 'km_h'],
                'to' => ['type' => 'select', 'choices' => ['m_s', 'km_h', 'mph', 'kn', 'ft_s', 'mach', 'all_units'], 'default' => 'mph'],
            ],
            'sample' => "100\n30 m/s\n20 kn",
            'example' => [
                'input' => "50\n100",
                'output' => "31.06855961 mph\n62.13711922 mph",
            ],
        ],

        'data-storage-converter' => [
            'category' => 'units',
            'swappable' => true,
            'options' => [
                'from' => ['type' => 'select', 'choices' => ['bit', 'byte', 'kb', 'mb', 'gb', 'tb', 'pb', 'kib', 'mib', 'gib', 'tib', 'pib'], 'default' => 'gb'],
                'to' => ['type' => 'select', 'choices' => ['bit', 'byte', 'kb', 'mb', 'gb', 'tb', 'pb', 'kib', 'mib', 'gib', 'tib', 'pib', 'all_units'], 'default' => 'gib'],
            ],
            'sample' => "1\n500\n1 TB",
            'example' => [
                'input' => "1\n500",
                'output' => "0.9313225746 GiB\n465.6612873 GiB",
            ],
        ],

        'currency-converter' => [
            'category' => 'units',
            'layout' => 'currency',
            'options' => [
                'from' => ['type' => 'select', 'choices' => ['USD', 'EUR', 'GBP', 'JPY', 'CNY', 'VND', 'KRW', 'INR', 'AUD', 'CAD', 'CHF', 'HKD', 'SGD', 'NZD', 'TWD', 'THB', 'MYR', 'IDR', 'PHP', 'KHR', 'LAK', 'MMK', 'BDT', 'PKR', 'LKR', 'NPR', 'AED', 'SAR', 'QAR', 'KWD', 'ILS', 'IRR', 'TRY', 'EGP', 'MAD', 'NGN', 'KES', 'TZS', 'ETB', 'ZAR', 'SEK', 'NOK', 'DKK', 'PLN', 'CZK', 'HUF', 'RON', 'BGN', 'RSD', 'UAH', 'RUB', 'KZT', 'UZS', 'AZN', 'BRL', 'MXN', 'ARS', 'CLP', 'COP', 'PEN'], 'default' => 'USD'],
                'to' => ['type' => 'select', 'choices' => ['USD', 'EUR', 'GBP', 'JPY', 'CNY', 'VND', 'KRW', 'INR', 'AUD', 'CAD', 'CHF', 'HKD', 'SGD', 'NZD', 'TWD', 'THB', 'MYR', 'IDR', 'PHP', 'KHR', 'LAK', 'MMK', 'BDT', 'PKR', 'LKR', 'NPR', 'AED', 'SAR', 'QAR', 'KWD', 'ILS', 'IRR', 'TRY', 'EGP', 'MAD', 'NGN', 'KES', 'TZS', 'ETB', 'ZAR', 'SEK', 'NOK', 'DKK', 'PLN', 'CZK', 'HUF', 'RON', 'BGN', 'RSD', 'UAH', 'RUB', 'KZT', 'UZS', 'AZN', 'BRL', 'MXN', 'ARS', 'CLP', 'COP', 'PEN'], 'default' => 'EUR'],
            ],
        ],

        'etsy-fee-calculator' => [
            'category' => 'sellers',
            'layout' => 'calculator',
            'fields' => [
                'price' => ['default' => 25, 'unit' => 'money'],
                'shipping' => ['default' => 5, 'unit' => 'money'],
                'costs' => ['default' => 12, 'unit' => 'money'],
            ],
            'options' => [
                'region' => ['type' => 'select', 'choices' => ['united_states', 'canada', 'united_kingdom', 'european_union', 'australia'], 'default' => 'united_states'],
                'offsite_ads' => ['type' => 'select', 'choices' => ['no_ads', 'ads_15', 'ads_12'], 'default' => 'no_ads'],
            ],
            'example' => [
                'values' => ['price' => 25, 'shipping' => 5, 'costs' => 12],
                'options' => ['region' => 'united_states', 'offsite_ads' => 'no_ads'],
                'summary' => [
                    ['label' => 'profit', 'value' => 14.7, 'unit' => 'money', 'tone' => 'positive'],
                    ['label' => 'margin', 'value' => 49, 'unit' => 'percent', 'tone' => 'positive'],
                    ['label' => 'total_fees', 'value' => 3.3, 'unit' => 'money'],
                    ['label' => 'break_even', 'value' => 8.75, 'unit' => 'money'],
                ],
                'rows' => [
                    ['label' => 'order_total', 'value' => 30, 'unit' => 'money', 'kind' => 'total'],
                    ['label' => 'listing_fee', 'value' => -0.2, 'unit' => 'money', 'kind' => 'fee'],
                    ['label' => 'transaction_fee', 'suffix' => '6.5%', 'value' => -1.95, 'unit' => 'money', 'kind' => 'fee'],
                    ['label' => 'processing_fee', 'suffix' => '3% + 0.25', 'value' => -1.15, 'unit' => 'money', 'kind' => 'fee'],
                    ['label' => 'costs', 'value' => -12, 'unit' => 'money', 'kind' => 'cost'],
                    ['label' => 'profit', 'value' => 14.7, 'unit' => 'money', 'kind' => 'result'],
                ],
            ],
        ],

        'shopify-fee-calculator' => [
            'category' => 'sellers',
            'layout' => 'calculator',
            'fields' => [
                'price' => ['default' => 40, 'unit' => 'money'],
                'shipping' => ['default' => 0, 'unit' => 'money'],
                'costs' => ['default' => 15, 'unit' => 'money'],
            ],
            'options' => [
                'plan' => ['type' => 'select', 'choices' => ['basic', 'grow', 'advanced'], 'default' => 'basic'],
                'payments' => ['type' => 'select', 'choices' => ['shopify_payments', 'paypal', 'other_gateway'], 'default' => 'shopify_payments'],
            ],
            'example' => [
                'values' => ['price' => 40, 'shipping' => 0, 'costs' => 15],
                'options' => ['plan' => 'basic', 'payments' => 'shopify_payments'],
                'summary' => [
                    ['label' => 'profit', 'value' => 23.54, 'unit' => 'money', 'tone' => 'positive'],
                    ['label' => 'margin', 'value' => 58.85, 'unit' => 'percent', 'tone' => 'positive'],
                    ['label' => 'total_fees', 'value' => 1.46, 'unit' => 'money'],
                    ['label' => 'break_even', 'value' => 15.76, 'unit' => 'money'],
                ],
                'rows' => [
                    ['label' => 'order_total', 'value' => 40, 'unit' => 'money', 'kind' => 'total'],
                    ['label' => 'card_fee', 'suffix' => '2.9% + 0.30', 'value' => -1.46, 'unit' => 'money', 'kind' => 'fee'],
                    ['label' => 'costs', 'value' => -15, 'unit' => 'money', 'kind' => 'cost'],
                    ['label' => 'profit', 'value' => 23.54, 'unit' => 'money', 'kind' => 'result'],
                ],
            ],
        ],

        'ebay-fee-calculator' => [
            'category' => 'sellers',
            'layout' => 'calculator',
            'fields' => [
                'price' => ['default' => 50, 'unit' => 'money'],
                'shipping' => ['default' => 10, 'unit' => 'money'],
                'costs' => ['default' => 20, 'unit' => 'money'],
            ],
            'options' => [
                'fee_rate' => ['type' => 'number', 'min' => 0, 'max' => 20, 'step' => 0.01, 'default' => 13.6],
                'promoted_rate' => ['type' => 'number', 'min' => 0, 'max' => 100, 'step' => 0.1, 'default' => 0],
            ],
            'example' => [
                'values' => ['price' => 50, 'shipping' => 10, 'costs' => 20],
                'options' => ['fee_rate' => 13.6, 'promoted_rate' => 0],
                'summary' => [
                    ['label' => 'profit', 'value' => 31.44, 'unit' => 'money', 'tone' => 'positive'],
                    ['label' => 'margin', 'value' => 52.4, 'unit' => 'percent', 'tone' => 'positive'],
                    ['label' => 'total_fees', 'value' => 8.56, 'unit' => 'money'],
                    ['label' => 'break_even', 'value' => 13.61, 'unit' => 'money'],
                ],
                'rows' => [
                    ['label' => 'order_total', 'value' => 60, 'unit' => 'money', 'kind' => 'total'],
                    ['label' => 'final_value_fee', 'suffix' => '13.6%', 'value' => -8.16, 'unit' => 'money', 'kind' => 'fee'],
                    ['label' => 'per_order_fee', 'value' => -0.4, 'unit' => 'money', 'kind' => 'fee'],
                    ['label' => 'costs', 'value' => -20, 'unit' => 'money', 'kind' => 'cost'],
                    ['label' => 'profit', 'value' => 31.44, 'unit' => 'money', 'kind' => 'result'],
                ],
            ],
        ],

        'paypal-fee-calculator' => [
            'category' => 'sellers',
            'layout' => 'calculator',
            'fields' => [
                'amount' => ['default' => 100, 'unit' => 'money', 'when' => ['mode' => ['fees_from_amount']]],
                'target' => ['default' => 100, 'unit' => 'money', 'when' => ['mode' => ['amount_to_request']]],
            ],
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['fees_from_amount', 'amount_to_request'], 'default' => 'fees_from_amount'],
                'fee_type' => ['type' => 'select', 'choices' => ['paypal_checkout', 'card', 'goods_services'], 'default' => 'paypal_checkout'],
                'international' => ['type' => 'toggle', 'default' => false],
            ],
            'example' => [
                'values' => ['amount' => 100],
                'options' => ['mode' => 'fees_from_amount', 'fee_type' => 'paypal_checkout', 'international' => false],
                'summary' => [
                    ['label' => 'you_receive', 'value' => 96.02, 'unit' => 'money', 'tone' => 'positive'],
                    ['label' => 'fee', 'value' => 3.98, 'unit' => 'money'],
                ],
                'rows' => [
                    ['label' => 'payment', 'value' => 100, 'unit' => 'money', 'kind' => 'total'],
                    ['label' => 'fee', 'suffix' => '3.49% + 0.49', 'value' => -3.98, 'unit' => 'money', 'kind' => 'fee'],
                    ['label' => 'you_receive', 'value' => 96.02, 'unit' => 'money', 'kind' => 'result'],
                ],
            ],
        ],

        'profit-margin-calculator' => [
            'category' => 'sellers',
            'layout' => 'calculator',
            'fields' => [
                'cost' => ['default' => 40, 'unit' => 'money'],
                'price' => ['default' => 100, 'unit' => 'money', 'when' => ['mode' => ['from_price']]],
                'margin' => ['default' => 60, 'unit' => 'percent', 'when' => ['mode' => ['from_margin']]],
                'markup' => ['default' => 50, 'unit' => 'percent', 'when' => ['mode' => ['from_markup']]],
            ],
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['from_price', 'from_margin', 'from_markup'], 'default' => 'from_price'],
            ],
            'example' => [
                'values' => ['cost' => 40, 'price' => 100],
                'options' => ['mode' => 'from_price'],
                'summary' => [
                    ['label' => 'profit', 'value' => 60, 'unit' => 'money', 'tone' => 'positive'],
                    ['label' => 'margin', 'value' => 60, 'unit' => 'percent', 'tone' => 'positive'],
                    ['label' => 'markup', 'value' => 150, 'unit' => 'percent'],
                ],
                'rows' => [
                    ['label' => 'price', 'value' => 100, 'unit' => 'money', 'kind' => 'total'],
                    ['label' => 'cost', 'value' => -40, 'unit' => 'money', 'kind' => 'cost'],
                    ['label' => 'profit', 'value' => 60, 'unit' => 'money', 'kind' => 'result'],
                ],
            ],
        ],

        'loan-calculator' => [
            'category' => 'finance',
            'layout' => 'calculator',
            'fields' => [
                'amount' => ['default' => 20000, 'unit' => 'money'],
                'rate' => ['default' => 6.5, 'max' => 100, 'unit' => 'percent'],
                'term_years' => ['default' => 5, 'min' => 1, 'max' => 100, 'step' => 1, 'unit' => 'count', 'when' => ['term_unit' => ['years']]],
                'term_months' => ['default' => 60, 'min' => 1, 'max' => 1200, 'step' => 1, 'unit' => 'count', 'when' => ['term_unit' => ['months']]],
                'extra' => ['default' => 0, 'unit' => 'money'],
            ],
            'options' => [
                'term_unit' => ['type' => 'select', 'choices' => ['years', 'months'], 'default' => 'years'],
            ],
            'example' => [
                'values' => ['amount' => 20000, 'rate' => 6.5, 'term_years' => 5],
                'options' => ['term_unit' => 'years'],
                'summary' => [
                    ['label' => 'monthly_payment', 'value' => 391.32, 'unit' => 'money', 'tone' => 'positive'],
                    ['label' => 'total_interest', 'value' => 3479.38, 'unit' => 'money'],
                    ['label' => 'total_paid', 'value' => 23479.38, 'unit' => 'money'],
                ],
                'rows' => [
                    ['label' => 'principal', 'value' => 20000, 'unit' => 'money', 'kind' => 'total'],
                    ['label' => 'interest', 'value' => 3479.38, 'unit' => 'money', 'kind' => 'fee'],
                    ['label' => 'total_paid', 'value' => 23479.38, 'unit' => 'money', 'kind' => 'result'],
                ],
            ],
        ],

        'mortgage-calculator' => [
            'category' => 'finance',
            'layout' => 'calculator',
            'fields' => [
                'price' => ['default' => 400000, 'unit' => 'money'],
                'down_payment' => ['default' => 20, 'max' => 100, 'unit' => 'percent'],
                'rate' => ['default' => 6.5, 'max' => 100, 'unit' => 'percent'],
                'term_years' => ['default' => 30, 'min' => 1, 'max' => 50, 'step' => 1, 'unit' => 'count'],
                'property_tax' => ['default' => 4800, 'unit' => 'money'],
                'insurance' => ['default' => 1500, 'unit' => 'money'],
                'hoa' => ['default' => 0, 'unit' => 'money'],
            ],
            'options' => [],
            'example' => [
                'values' => ['price' => 400000, 'down_payment' => 20, 'rate' => 6.5, 'term_years' => 30, 'property_tax' => 4800, 'insurance' => 1500, 'hoa' => 0],
                'options' => [],
                'summary' => [
                    ['label' => 'monthly_payment', 'value' => 2547.62, 'unit' => 'money', 'tone' => 'positive'],
                    ['label' => 'principal_interest', 'value' => 2022.62, 'unit' => 'money'],
                    ['label' => 'loan_amount', 'value' => 320000, 'unit' => 'money'],
                    ['label' => 'total_interest', 'value' => 408142.36, 'unit' => 'money'],
                ],
                'rows' => [
                    ['label' => 'principal_interest', 'value' => 2022.62, 'unit' => 'money', 'kind' => 'total'],
                    ['label' => 'property_tax', 'value' => 400, 'unit' => 'money', 'kind' => 'fee'],
                    ['label' => 'insurance', 'value' => 125, 'unit' => 'money', 'kind' => 'fee'],
                    ['label' => 'monthly_payment', 'value' => 2547.62, 'unit' => 'money', 'kind' => 'result'],
                ],
            ],
        ],

        'compound-interest-calculator' => [
            'category' => 'finance',
            'layout' => 'calculator',
            'fields' => [
                'principal' => ['default' => 10000, 'unit' => 'money'],
                'contribution' => ['default' => 200, 'unit' => 'money'],
                'rate' => ['default' => 7, 'max' => 100, 'unit' => 'percent'],
                'years' => ['default' => 10, 'max' => 100, 'step' => 1, 'unit' => 'count'],
            ],
            'options' => [
                'compounding' => ['type' => 'select', 'choices' => ['annually', 'quarterly', 'monthly', 'daily'], 'default' => 'monthly'],
            ],
            'example' => [
                'values' => ['principal' => 10000, 'contribution' => 200, 'rate' => 7, 'years' => 10],
                'options' => ['compounding' => 'monthly'],
                'summary' => [
                    ['label' => 'final_balance', 'value' => 54713.58, 'unit' => 'money', 'tone' => 'positive'],
                    ['label' => 'interest_earned', 'value' => 20713.58, 'unit' => 'money', 'tone' => 'positive'],
                    ['label' => 'total_contributions', 'value' => 34000, 'unit' => 'money'],
                    ['label' => 'effective_rate', 'value' => 7.23, 'unit' => 'percent'],
                ],
                'rows' => [
                    ['label' => 'principal', 'value' => 10000, 'unit' => 'money', 'kind' => 'total'],
                    ['label' => 'contributions', 'value' => 24000, 'unit' => 'money', 'kind' => 'cost'],
                    ['label' => 'interest', 'value' => 20713.58, 'unit' => 'money', 'kind' => 'cost'],
                    ['label' => 'final_balance', 'value' => 54713.58, 'unit' => 'money', 'kind' => 'result'],
                ],
            ],
        ],

        'savings-goal-calculator' => [
            'category' => 'finance',
            'layout' => 'calculator',
            'fields' => [
                'goal' => ['default' => 50000, 'unit' => 'money'],
                'current' => ['default' => 5000, 'unit' => 'money'],
                'rate' => ['default' => 4, 'max' => 100, 'unit' => 'percent'],
                'years' => ['default' => 5, 'min' => 1, 'max' => 100, 'step' => 1, 'unit' => 'count'],
            ],
            'options' => [],
            'example' => [
                'values' => ['goal' => 50000, 'current' => 5000, 'rate' => 4, 'years' => 5],
                'options' => [],
                'summary' => [
                    ['label' => 'monthly_deposit', 'value' => 662.08, 'unit' => 'money', 'tone' => 'positive'],
                    ['label' => 'total_deposits', 'value' => 39724.61, 'unit' => 'money'],
                    ['label' => 'interest_earned', 'value' => 5275.39, 'unit' => 'money'],
                    ['label' => 'final_balance', 'value' => 50000, 'unit' => 'money'],
                ],
                'rows' => [
                    ['label' => 'current', 'value' => 5000, 'unit' => 'money', 'kind' => 'total'],
                    ['label' => 'deposits', 'value' => 39724.61, 'unit' => 'money', 'kind' => 'cost'],
                    ['label' => 'interest', 'value' => 5275.39, 'unit' => 'money', 'kind' => 'cost'],
                    ['label' => 'final_balance', 'value' => 50000, 'unit' => 'money', 'kind' => 'result'],
                ],
            ],
        ],

        'roi-calculator' => [
            'category' => 'finance',
            'layout' => 'calculator',
            'fields' => [
                'invested' => ['default' => 10000, 'unit' => 'money'],
                'returned' => ['default' => 15000, 'unit' => 'money'],
                'years' => ['default' => 3, 'max' => 100, 'step' => 0.5, 'unit' => 'count'],
            ],
            'options' => [],
            'example' => [
                'values' => ['invested' => 10000, 'returned' => 15000, 'years' => 3],
                'options' => [],
                'summary' => [
                    ['label' => 'roi', 'value' => 50, 'unit' => 'percent', 'tone' => 'positive'],
                    ['label' => 'gain', 'value' => 5000, 'unit' => 'money', 'tone' => 'positive'],
                    ['label' => 'annualized_roi', 'value' => 14.47, 'unit' => 'percent'],
                ],
                'rows' => [
                    ['label' => 'returned', 'value' => 15000, 'unit' => 'money', 'kind' => 'total'],
                    ['label' => 'invested', 'value' => -10000, 'unit' => 'money', 'kind' => 'cost'],
                    ['label' => 'gain', 'value' => 5000, 'unit' => 'money', 'kind' => 'result'],
                ],
            ],
        ],

        'percentage-calculator' => [
            'category' => 'everyday',
            'layout' => 'calculator',
            'fields' => [
                'percent' => ['default' => 20, 'min' => -1000000000000, 'unit' => 'percent', 'when' => ['mode' => ['percent_of', 'add_percent', 'subtract_percent']]],
                'number' => ['default' => 150, 'min' => -1000000000000, 'unit' => 'count', 'when' => ['mode' => ['percent_of', 'add_percent', 'subtract_percent']]],
                'part' => ['default' => 30, 'min' => -1000000000000, 'unit' => 'count', 'when' => ['mode' => ['what_percent']]],
                'whole' => ['default' => 120, 'min' => -1000000000000, 'unit' => 'count', 'when' => ['mode' => ['what_percent']]],
                'from_value' => ['default' => 80, 'min' => -1000000000000, 'unit' => 'count', 'when' => ['mode' => ['percent_change']]],
                'to_value' => ['default' => 100, 'min' => -1000000000000, 'unit' => 'count', 'when' => ['mode' => ['percent_change']]],
            ],
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['percent_of', 'what_percent', 'percent_change', 'add_percent', 'subtract_percent'], 'default' => 'percent_of'],
            ],
        ],

        'age-calculator' => [
            'category' => 'everyday',
            'layout' => 'calculator',
            'fields' => [
                'birth_date' => ['type' => 'date', 'default' => '2000-01-01'],
                'on_date' => ['type' => 'date', 'default' => 'today'],
            ],
            'options' => [],
        ],

        'bmi-calculator' => [
            'category' => 'everyday',
            'layout' => 'calculator',
            'fields' => [
                'height_cm' => ['default' => 170, 'max' => 300, 'step' => 0.1, 'unit' => 'count', 'when' => ['units' => ['metric']]],
                'weight_kg' => ['default' => 65, 'max' => 700, 'step' => 0.1, 'unit' => 'count', 'when' => ['units' => ['metric']]],
                'height_ft' => ['default' => 5, 'max' => 9, 'step' => 1, 'unit' => 'count', 'when' => ['units' => ['imperial']]],
                'height_in' => ['default' => 7, 'max' => 12, 'step' => 0.1, 'unit' => 'count', 'when' => ['units' => ['imperial']]],
                'weight_lb' => ['default' => 143, 'max' => 1500, 'step' => 0.1, 'unit' => 'count', 'when' => ['units' => ['imperial']]],
            ],
            'options' => [
                'units' => ['type' => 'select', 'choices' => ['metric', 'imperial'], 'default' => 'metric'],
                'bmi_standard' => ['type' => 'select', 'choices' => ['who', 'asia_pacific'], 'default' => 'who'],
            ],
        ],

        'virtual-piano' => [
            'category' => 'music',
            'layout' => 'music',
            'affiliate' => 'pianoforall',
            'options' => [
                'show_names' => ['type' => 'toggle', 'default' => true],
                'show_keys' => ['type' => 'toggle', 'default' => true],
                'sustain' => ['type' => 'toggle', 'default' => false],
            ],
        ],

        'piano-chord-finder' => [
            'category' => 'music',
            'layout' => 'music',
            'affiliate' => 'pianoforall',
            'options' => [
                'root' => ['type' => 'select', 'choices' => ['C', 'C♯ / D♭', 'D', 'E♭ / D♯', 'E', 'F', 'F♯ / G♭', 'G', 'A♭ / G♯', 'A', 'B♭ / A♯', 'B'], 'default' => 'C'],
                'chord' => ['type' => 'select', 'choices' => ['chord_major', 'chord_minor', 'chord_diminished', 'chord_augmented', 'chord_sus2', 'chord_sus4', 'chord_dominant7', 'chord_major7', 'chord_minor7', 'chord_half_diminished7', 'chord_diminished7', 'chord_major6', 'chord_minor6', 'chord_add9'], 'default' => 'chord_major'],
                'inversion' => ['type' => 'select', 'choices' => ['root_position', 'first_inversion', 'second_inversion', 'third_inversion'], 'default' => 'root_position'],
            ],
        ],

        'piano-scale-finder' => [
            'category' => 'music',
            'layout' => 'music',
            'affiliate' => 'pianoforall',
            'options' => [
                'root' => ['type' => 'select', 'choices' => ['C', 'C♯ / D♭', 'D', 'E♭ / D♯', 'E', 'F', 'F♯ / G♭', 'G', 'A♭ / G♯', 'A', 'B♭ / A♯', 'B'], 'default' => 'C'],
                'scale' => ['type' => 'select', 'choices' => ['scale_major', 'scale_natural_minor', 'scale_harmonic_minor', 'scale_melodic_minor', 'scale_major_pentatonic', 'scale_minor_pentatonic', 'scale_blues', 'scale_dorian', 'scale_mixolydian'], 'default' => 'scale_major'],
                'hand' => ['type' => 'select', 'choices' => ['right_hand', 'left_hand'], 'default' => 'right_hand'],
            ],
        ],

        'piano-note-trainer' => [
            'category' => 'music',
            'layout' => 'music',
            'affiliate' => 'pianoforall',
            'options' => [
                'clef' => ['type' => 'select', 'choices' => ['treble', 'bass', 'both_clefs'], 'default' => 'treble'],
                'accidentals' => ['type' => 'toggle', 'default' => false],
            ],
        ],

        'metronome' => [
            'category' => 'music',
            'layout' => 'music',
            'affiliate' => 'pianoforall',
            'options' => [
                'beats' => ['type' => 'number', 'min' => 1, 'max' => 12, 'default' => 4],
                'subdivision' => ['type' => 'select', 'choices' => ['quarter_notes', 'eighth_notes', 'triplets', 'sixteenth_notes'], 'default' => 'quarter_notes'],
            ],
        ],

        'code-minifier' => [
            'category' => 'formatters',
            'options' => [
                'language' => ['type' => 'select', 'choices' => ['html', 'css', 'javascript'], 'default' => 'html'],
            ],
            'sample' => "<!doctype html>\n<html>\n  <head>\n    <title>Demo</title>\n    <style>\n      /* Page */\n      body { margin: 0; color: #333; }\n    </style>\n  </head>\n  <body>\n    <!-- Greeting -->\n    <h1>Hello</h1>\n    <p>Minify <b>me</b>, please.</p>\n    <script>\n      // Say hi\n      function hi(name) {\n        return 'Hi ' + name;\n      }\n    </script>\n  </body>\n</html>",
            'example' => [
                'input' => "<ul>\n  <!-- Menu -->\n  <li><a href=\"/\">Home</a></li>\n  <li><a href=\"/about\">About</a></li>\n</ul>",
                'output' => '<ul><li><a href="/">Home</a></li><li><a href="/about">About</a></li></ul>',
            ],
        ],

        'yaml-formatter' => [
            'category' => 'formatters',
            'options' => [
                'indent' => ['type' => 'select', 'choices' => ['2', '4'], 'default' => '2'],
                'sort_keys' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => "# Web service\nservices:\n    web:\n        image:   nginx:1.10\n        ports: [ \"80:80\",   \"443:443\" ]   # HTTP and HTTPS\n        environment:\n        - DEBUG=false\n        -   TZ=UTC\nversion:    \"3.9\"",
            'example' => [
                'input' => "app:\n    name:   Demo\n    ports:\n    - 80\n    -   443   # HTTPS",
                'output' => "app:\n  name: Demo\n  ports:\n    - 80\n    - 443 # HTTPS",
            ],
        ],

        'cron-explainer' => [
            'category' => 'formatters',
            'sample' => '*/15 9-17 * * 1-5',
        ],

        'html-entities' => [
            'category' => 'encoders',
            'swappable' => true,
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['encode', 'decode'], 'default' => 'encode'],
                'encode_all' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => '<p class="note">Fish & chips – "£9.50"</p>',
            'example' => [
                'input' => '<a href="/?a=1&b=2">Tom & Jerry</a>',
                'output' => '&lt;a href=&quot;/?a=1&amp;b=2&quot;&gt;Tom &amp; Jerry&lt;/a&gt;',
            ],
        ],

        'remove-duplicate-lines' => [
            'category' => 'text',
            'options' => [
                'ignore_case' => ['type' => 'toggle', 'default' => false],
                'trim_lines' => ['type' => 'toggle', 'default' => true],
                'remove_empty' => ['type' => 'toggle', 'default' => false],
            ],
            'sample' => "anna@example.com\nben@example.com\nanna@example.com\ncarla@example.com\nBen@example.com",
            'example' => [
                'input' => "apple\nbanana\napple\ncherry\nbanana",
                'output' => "apple\nbanana\ncherry",
            ],
        ],

        'sort-lines' => [
            'category' => 'text',
            'options' => [
                'sort_order' => ['type' => 'select', 'choices' => ['a_to_z', 'z_to_a', 'shortest', 'longest', 'shuffle'], 'default' => 'a_to_z'],
                'number_sort' => ['type' => 'toggle', 'default' => true],
                'ignore_case' => ['type' => 'toggle', 'default' => true],
                'remove_empty' => ['type' => 'toggle', 'default' => true],
            ],
            'sample' => "file10.txt\nfile2.txt\nFile1.txt\nnotes.txt\nbudget.xlsx",
            'example' => [
                'input' => "item 10\nitem 2\nItem 1",
                'output' => "Item 1\nitem 2\nitem 10",
            ],
        ],

        'fancy-text-generator' => [
            'category' => 'text',
            'preview' => 'rendered',
            'sample' => 'Hello World 123',
        ],

        'favicon-generator' => [
            'category' => 'images',
            'input' => 'image',
            'preview' => 'rendered',
            'options' => [
                'site_name' => ['type' => 'text', 'default' => ''],
                'transparent' => ['type' => 'toggle', 'default' => true],
                'background' => ['type' => 'color', 'default' => '#ffffff'],
            ],
            'sample' => null,
        ],

        'wheel-spinner' => [
            'category' => 'fun',
            'layout' => 'widget',
            'options' => [
                'remove_winner' => ['type' => 'toggle', 'default' => false],
            ],
        ],

        'time-zone-converter' => [
            'category' => 'units',
            'layout' => 'calculator',
            'fields' => [
                'date' => ['type' => 'date', 'default' => 'today'],
                'time' => ['type' => 'time', 'default' => 'now'],
            ],
            'options' => [
                'from_zone' => ['type' => 'select', 'choices' => [
                    'my_time_zone', 'Pacific/Honolulu', 'America/Anchorage', 'America/Los_Angeles', 'America/Denver', 'America/Phoenix',
                    'America/Chicago', 'America/Mexico_City', 'America/New_York', 'America/Toronto', 'America/Bogota', 'America/Lima',
                    'America/Halifax', 'America/Santiago', 'America/St_Johns', 'America/Sao_Paulo', 'America/Argentina/Buenos_Aires', 'UTC',
                    'Europe/London', 'Europe/Lisbon', 'Africa/Lagos', 'Europe/Paris', 'Europe/Berlin', 'Europe/Madrid',
                    'Europe/Rome', 'Europe/Warsaw', 'Africa/Johannesburg', 'Africa/Cairo', 'Europe/Athens', 'Europe/Kyiv',
                    'Asia/Jerusalem', 'Europe/Istanbul', 'Europe/Moscow', 'Asia/Riyadh', 'Africa/Nairobi', 'Asia/Tehran',
                    'Asia/Dubai', 'Asia/Baku', 'Asia/Kabul', 'Asia/Karachi', 'Asia/Tashkent', 'Asia/Kolkata',
                    'Asia/Colombo', 'Asia/Kathmandu', 'Asia/Dhaka', 'Asia/Yangon', 'Asia/Bangkok', 'Asia/Ho_Chi_Minh',
                    'Asia/Jakarta', 'Asia/Shanghai', 'Asia/Hong_Kong', 'Asia/Singapore', 'Asia/Kuala_Lumpur', 'Asia/Manila',
                    'Asia/Taipei', 'Australia/Perth', 'Asia/Tokyo', 'Asia/Seoul', 'Australia/Adelaide', 'Australia/Brisbane',
                    'Australia/Sydney', 'Pacific/Auckland',
                ], 'default' => 'my_time_zone'],
                'to_zone' => ['type' => 'select', 'choices' => [
                    'my_time_zone', 'Pacific/Honolulu', 'America/Anchorage', 'America/Los_Angeles', 'America/Denver', 'America/Phoenix',
                    'America/Chicago', 'America/Mexico_City', 'America/New_York', 'America/Toronto', 'America/Bogota', 'America/Lima',
                    'America/Halifax', 'America/Santiago', 'America/St_Johns', 'America/Sao_Paulo', 'America/Argentina/Buenos_Aires', 'UTC',
                    'Europe/London', 'Europe/Lisbon', 'Africa/Lagos', 'Europe/Paris', 'Europe/Berlin', 'Europe/Madrid',
                    'Europe/Rome', 'Europe/Warsaw', 'Africa/Johannesburg', 'Africa/Cairo', 'Europe/Athens', 'Europe/Kyiv',
                    'Asia/Jerusalem', 'Europe/Istanbul', 'Europe/Moscow', 'Asia/Riyadh', 'Africa/Nairobi', 'Asia/Tehran',
                    'Asia/Dubai', 'Asia/Baku', 'Asia/Kabul', 'Asia/Karachi', 'Asia/Tashkent', 'Asia/Kolkata',
                    'Asia/Colombo', 'Asia/Kathmandu', 'Asia/Dhaka', 'Asia/Yangon', 'Asia/Bangkok', 'Asia/Ho_Chi_Minh',
                    'Asia/Jakarta', 'Asia/Shanghai', 'Asia/Hong_Kong', 'Asia/Singapore', 'Asia/Kuala_Lumpur', 'Asia/Manila',
                    'Asia/Taipei', 'Australia/Perth', 'Asia/Tokyo', 'Asia/Seoul', 'Australia/Adelaide', 'Australia/Brisbane',
                    'Australia/Sydney', 'Pacific/Auckland',
                ], 'default' => 'America/New_York'],
            ],
        ],

        'vat-calculator' => [
            'category' => 'finance',
            'layout' => 'calculator',
            'fields' => [
                'price' => ['default' => 100, 'unit' => 'money'],
                'vat_rate' => ['default' => 20, 'max' => 1000, 'unit' => 'percent'],
            ],
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['add_vat', 'remove_vat'], 'default' => 'add_vat'],
            ],
        ],

        'vietnam-salary-calculator' => [
            'category' => 'finance',
            'layout' => 'calculator',
            'fields' => [
                'salary' => ['default' => 25000000, 'step' => 1, 'unit' => 'count'],
                'dependents' => ['default' => 0, 'max' => 20, 'step' => 1, 'unit' => 'count'],
                'insurance_salary' => ['default' => 0, 'step' => 1, 'unit' => 'count'],
            ],
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['gross_to_net', 'net_to_gross'], 'default' => 'gross_to_net'],
                'wage_region' => ['type' => 'select', 'choices' => ['region_1', 'region_2', 'region_3', 'region_4'], 'default' => 'region_1'],
            ],
        ],

        'tip-calculator' => [
            'category' => 'everyday',
            'layout' => 'calculator',
            'fields' => [
                'bill' => ['default' => 80, 'unit' => 'money'],
                'tip_percent' => ['default' => 15, 'max' => 100, 'unit' => 'percent'],
                'people' => ['default' => 4, 'min' => 1, 'max' => 1000, 'step' => 1, 'unit' => 'count'],
            ],
            'options' => [
                'round_up' => ['type' => 'toggle', 'default' => false],
            ],
        ],

        'gpa-calculator' => [
            'category' => 'everyday',
            'layout' => 'widget',
            'options' => [
                'grade_type' => ['type' => 'select', 'choices' => ['letter_grades', 'number_grades'], 'default' => 'letter_grades'],
            ],
        ],

        'online-timer' => [
            'category' => 'everyday',
            'layout' => 'widget',
            'options' => [
                'mode' => ['type' => 'select', 'choices' => ['countdown', 'stopwatch', 'pomodoro'], 'default' => 'countdown'],
                'sound' => ['type' => 'toggle', 'default' => true],
            ],
        ],
    ],

];
