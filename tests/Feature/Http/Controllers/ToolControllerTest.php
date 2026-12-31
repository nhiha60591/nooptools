<?php

/** Datasets are built before the application boots, so the config files are read directly. */
dataset('tool pages', function (): array {
    $tools = (require dirname(__DIR__, 4).'/config/tools.php')['tools'];
    $locales = (require dirname(__DIR__, 4).'/config/app.php')['supported_locales'];
    $pages = [];

    foreach (array_keys($tools) as $slug) {
        foreach (array_keys($locales) as $locale) {
            $pages["{$locale}/{$slug}"] = [$locale, $slug];
        }
    }

    return $pages;
});

it('renders every tool in every supported locale', function (string $locale, string $slug) {
    $response = $this->get("/{$locale}/{$slug}");

    $response->assertOk()
        ->assertSee('<html lang="'.config("app.supported_locales.{$locale}.hreflang").'"', escape: false)
        ->assertSee('data-tool="'.$slug.'"', escape: false)
        ->assertDontSee("tools.{$slug}.")
        ->assertDontSee('tool-options.')
        ->assertDontSee('tool-categories.');
})->with('tool pages');

it('links every locale version of a tool with hreflang and a canonical url', function () {
    $response = $this->get('/vi/json-formatter');

    $response->assertOk()
        ->assertSee('<link rel="canonical" href="'.url('/vi/json-formatter').'" />', escape: false)
        ->assertSee('<link rel="alternate" hreflang="ja" href="'.url('/ja/json-formatter').'" />', escape: false)
        ->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/en/json-formatter').'" />', escape: false);
});

it('renders the localized tool name and FAQ structured data', function () {
    $response = $this->get('/es/base64');

    $response->assertOk()
        ->assertSee('Codificar y decodificar Base64')
        ->assertSee('"@type":"FAQPage"', escape: false);
});

it('returns 404 for an unknown tool', function () {
    $this->get('/en/not-a-tool')->assertNotFound();
});

it('returns 404 for an unsupported locale', function () {
    $this->get('/zu/json-formatter')->assertNotFound();
});

it('remembers the visited locale in a cookie', function () {
    $this->get('/ja/json-formatter')->assertCookie('locale', 'ja');
});

it('renders the localized page content and worked example of a tool', function () {
    $response = $this->get('/vi/html-to-markdown');

    $response->assertOk()
        ->assertSeeInOrder([
            'Công cụ này làm được gì?',
            'Cách chuyển HTML sang Markdown',
            'Ví dụ chuyển đổi',
            '| Command | Action |',
            'Câu hỏi',
        ]);
});

it('omits the content block for a tool without page content', function () {
    $this->get('/en/json-formatter')->assertOk()->assertDontSee('id="example-heading"', escape: false);
});

it('shows a tree preview tool in a tree pane instead of an output text area', function () {
    $this->get('/en/json-viewer')
        ->assertOk()
        ->assertSee('data-tool-preview', escape: false)
        ->assertSee('Click a node to see its path')
        ->assertDontSee('x-model="output"', escape: false);

    $this->get('/en/json-formatter')
        ->assertOk()
        ->assertSee('x-model="output"', escape: false)
        ->assertDontSee('data-tool-preview', escape: false);
});

it('shows an image drop zone instead of a text area for an image input tool', function () {
    $this->get('/en/image-to-base64')
        ->assertOk()
        ->assertSee('accept="image/*"', escape: false)
        ->assertSee('Drop an image here or click to choose one')
        ->assertDontSee('x-model="input"', escape: false);
});

it('masks a secret text option as a password field', function () {
    $this->get('/en/encrypt-decrypt')
        ->assertOk()
        ->assertSee('type="password"', escape: false)
        ->assertSee('x-model="options.password"', escape: false);
});

it('lets a number option accept decimals when it defines a step', function () {
    $this->get('/en/ebay-fee-calculator')
        ->assertOk()
        ->assertSee('x-model.number="options.fee_rate" min="0" max="20" step="0.01"', escape: false);

    $this->get('/en/inches-to-pixels')
        ->assertOk()
        ->assertSee('x-model.number="options.dpi" min="1" max="2400" step="1"', escape: false);
});

it('shows a calculator tool as labelled number fields and a result panel instead of text panes', function () {
    $this->get('/en/etsy-fee-calculator')
        ->assertOk()
        ->assertSee('toolCalculator(', escape: false)
        ->assertSee('Item price')
        ->assertSee('x-model="values.price"', escape: false)
        ->assertSee('Where the money goes')
        ->assertDontSee('x-model="input"', escape: false)
        ->assertDontSee('x-model="output"', escape: false);
});

it('only shows a calculator field while its options match', function () {
    $this->get('/en/paypal-fee-calculator')
        ->assertOk()
        ->assertSee('x-show="[&quot;amount_to_request&quot;].includes(options.mode)"', escape: false)
        ->assertSee('Amount you want to receive');
});

it('draws a calculator worked example like the calculator, with numbers in the page locale', function () {
    $this->get('/en/etsy-fee-calculator')
        ->assertOk()
        ->assertSeeInOrder(['Worked example', 'Your numbers', 'Item price', '25.00', 'Shop country', 'United States', 'Result', 'Break-even price', '8.75', 'Transaction fee (6.5%)', '−1.95']);

    $this->get('/de/etsy-fee-calculator')
        ->assertOk()
        ->assertSee('14,70')
        ->assertSee('−12,00');
});

it('shows the loan term field for the chosen unit and its worked example as whole numbers', function () {
    $this->get('/en/loan-calculator')
        ->assertOk()
        ->assertSee('x-show="[&quot;years&quot;].includes(options.term_unit)"', escape: false)
        ->assertSee('x-show="[&quot;months&quot;].includes(options.term_unit)"', escape: false)
        ->assertSeeInOrder(['Worked example', 'Loan amount', '20,000.00', 'Annual interest rate', '6.5%', 'Loan term (years)', '5', 'Loan term in', 'Years', 'Monthly payment', '391.32', 'Interest', '3,479.38'])
        ->assertDontSee('5.00');
});

it('edits an image in the browser and shows the result as an image', function (string $slug) {
    $this->get("/en/{$slug}")
        ->assertOk()
        ->assertSee('accept="image/*"', escape: false)
        ->assertSee('alt="Preview"', escape: false)
        ->assertSee('Runs in your browser. Your data is never sent to our servers.');
})->with(['image-compressor', 'image-resizer', 'image-converter', 'image-rotator', 'image-cropper']);

it('shows 2FA codes as cards with a countdown instead of an output text area', function () {
    $this->get('/en/2fa-code-generator')
        ->assertOk()
        ->assertSee('role="timer"', escape: false)
        ->assertSee('x-text="item.display"', escape: false)
        ->assertSee('Paste a 2FA secret key or otpauth:// link on the left to see its code.')
        ->assertDontSee('x-model="output"', escape: false);
});

it('shows the QR code in the output pane, with style, color and logo options', function () {
    $this->get('/en/qr-code-generator')
        ->assertOk()
        ->assertSee('x-bind:src="preview?.src ?? \'\'"', escape: false)
        ->assertDontSee('x-model="output"', escape: false)
        ->assertSee('x-model.number="options.size" min="64" max="4096" step="64"', escape: false)
        ->assertSee('type="color"', escape: false)
        ->assertSee('x-model="options.foreground"', escape: false)
        ->assertSee('x-model="options.background"', escape: false)
        ->assertSee("readOptionImage('logo', \$event)", escape: false)
        ->assertSeeInOrder(['Error correction', 'Low', 'Medium', 'Quartile', 'High'])
        ->assertSeeInOrder(['Dots', 'Square', 'Rounded', 'Dots', 'Corners', 'Square', 'Rounded', 'Circle'])
        ->assertSee('What you can put in a QR code');
});

it('shows the Vietnam bank QR generator as a form, with the amount and transaction ID only for a dynamic code', function () {
    $this->get('/en/vietnam-bank-qr-generator')
        ->assertOk()
        ->assertSee('<option value="Vietcombank">Vietcombank</option>', escape: false)
        ->assertSee('placeholder="e.g. 0123456789"', escape: false)
        ->assertSee('<input type="radio" name="option-type" value="dynamic" x-model="options.type"', escape: false)
        ->assertSee('Includes the amount, so the payer only confirms.')
        ->assertSeeInOrder(['x-show="[&quot;dynamic&quot;].includes(options.type)"', 'x-model.number="options.amount"', 'x-show="[&quot;dynamic&quot;].includes(options.type)"', 'x-model="options.transaction_id"'], escape: false)
        ->assertSee('maxlength="50"', escape: false)
        ->assertDontSee('id="tool-input"', escape: false);
});

it('shows the currency converter as an amount and currency pickers instead of text panes', function () {
    $this->get('/en/currency-converter')
        ->assertOk()
        ->assertSee('toolCurrency(', escape: false)
        ->assertSee('x-model="amountText"', escape: false)
        ->assertSee('<option value="VND" >🇻🇳 VND – Vietnamese Dong</option>', escape: false)
        ->assertSee('Common amounts')
        ->assertDontSee('x-model="input"', escape: false);
});

it('names currencies in the page language and converts to the local currency by default', function () {
    $this->get('/vi/currency-converter')
        ->assertOk()
        ->assertSee('<option value="VND" selected>🇻🇳 VND – Đồng Việt Nam</option>', escape: false)
        ->assertSee('\u0022to\u0022:\u0022VND\u0022', escape: false);
});

it('converts to the configured currency when the locale has no local one other than the source', function () {
    $this->get('/en/currency-converter')
        ->assertOk()
        ->assertSee('\u0022to\u0022:\u0022EUR\u0022', escape: false);
});

it('shows a music tool as its own view under the options instead of text panes', function (string $slug, string $control) {
    $this->get("/en/{$slug}")
        ->assertOk()
        ->assertSee('toolOwnView(', escape: false)
        ->assertSee($control)
        ->assertDontSee('toolWorkspace(', escape: false)
        ->assertDontSee('x-model="output"', escape: false);
})->with([
    'virtual piano' => ['virtual-piano', 'Connect MIDI keyboard'],
    'chord finder' => ['piano-chord-finder', 'Half-diminished 7th'],
    'scale finder' => ['piano-scale-finder', 'Harmonic minor'],
    'note trainer' => ['piano-note-trainer', 'Best streak'],
    'metronome' => ['metronome', 'Tap tempo'],
]);

it('shows a widget tool as its own view, with the page locale for its numbers', function (string $slug, string $control) {
    $this->get("/de/{$slug}")
        ->assertOk()
        ->assertSee('toolOwnView(', escape: false)
        ->assertSee('\u0022locale\u0022:\u0022de\u0022', escape: false)
        ->assertSee($control, escape: false)
        ->assertDontSee('toolWorkspace(', escape: false)
        ->assertDontSee('x-model="output"', escape: false);
})->with([
    'wheel spinner' => ['wheel-spinner', 'x-on:click="tool.spin()"'],
    'GPA calculator' => ['gpa-calculator', 'x-model="course.letter"'],
    'timer' => ['online-timer', 'role="timer"'],
]);

it('shows a time field of a calculator as a time picker, with "now" left for the browser to fill in', function () {
    $this->get('/en/time-zone-converter')
        ->assertOk()
        ->assertSee('type="time" x-model="values.time"', escape: false)
        ->assertSee('\u0022time\u0022:\u0022now\u0022', escape: false)
        ->assertSee('<option value="Asia/Ho_Chi_Minh">', escape: false);
});

it('only offers time zones that exist', function () {
    $zones = array_diff(config('tools.tools.time-zone-converter.options.to_zone.choices'), ['my_time_zone']);

    expect(array_values(array_diff($zones, DateTimeZone::listIdentifiers())))->toBe([]);
});

it('recommends the piano course in a banner and a text link that open in a new tab', function (string $slug) {
    $response = $this->get("/en/{$slug}")
        ->assertOk()
        ->assertSee('Want to learn piano step by step?')
        ->assertSee('Learn piano with the Pianoforall course')
        ->assertSee('Affiliate link: we may earn a commission if you buy.');

    $link = '/<a\s+href="'.preg_quote(e(config('affiliates.pianoforall.url')), '/').'"\s+target="_blank"\s+rel="sponsored noopener"/';

    expect(preg_match_all($link, $response->getContent()))->toBe(2);
})->with(['virtual-piano', 'piano-chord-finder', 'piano-scale-finder', 'piano-note-trainer', 'metronome']);

it('shows no affiliate links on other tools', function () {
    $this->get('/en/json-formatter')
        ->assertOk()
        ->assertDontSee('clickbank', escape: false)
        ->assertDontSee('Affiliate link');
});

it('shows a date field of a calculator as a date picker, with "today" left for the browser to fill in', function () {
    $this->get('/en/age-calculator')
        ->assertOk()
        ->assertSee('type="date" x-model="values.birth_date"', escape: false)
        ->assertSee('\u0022on_date\u0022:\u0022today\u0022', escape: false)
        ->assertDontSee('type="number"', escape: false);
});

it('shows only the BMI fields of the chosen units', function () {
    $this->get('/en/bmi-calculator')
        ->assertOk()
        ->assertSeeInOrder(['x-show="[&quot;metric&quot;].includes(options.units)"', 'Height (cm)', 'x-show="[&quot;imperial&quot;].includes(options.units)"', 'Height (feet)'], escape: false);
});

it('shows a crop box over the picked image only on the cropper', function () {
    $this->get('/en/image-cropper')
        ->assertOk()
        ->assertSee('x-data="toolCropper()"', escape: false)
        ->assertSee('Crop area: drag it or use the arrow keys to move it');

    $this->get('/en/image-resizer')->assertOk()->assertDontSee('toolCropper()', escape: false);
});

it('takes multiline form input and lets the module draw the result', function (string $slug, array $textareas) {
    $response = $this->get("/en/{$slug}")
        ->assertOk()
        ->assertSee('data-tool-preview', escape: false)
        ->assertDontSee('id="tool-input"', escape: false);

    foreach ($textareas as $option) {
        expect($response->getContent())->toMatch('/<textarea\s+id="option-'.$option.'"\s+x-model="options\.'.$option.'"/');
    }
})->with([
    'text diff' => ['text-diff', ['original', 'changed']],
    'regex tester' => ['regex-tester', ['test_text']],
]);
