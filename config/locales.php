<?php

/*
|--------------------------------------------------------------------------
| Locale Catalogue
|--------------------------------------------------------------------------
|
| Every language the public site can be translated into, roughly ordered by
| number of speakers. The code is used as the URL prefix and as the lang/
| directory name. A locale only goes live once it is listed in "enabled",
| which should happen after `php artisan translations:generate {code}` has
| produced every file the TranslationsTest requires.
|
| "english" is the language's English name, used in translation prompts.
|
*/

return [

    'enabled' => [
        'en', 'zh-cn', 'hi', 'es', 'fr', 'ar', 'bn', 'pt', 'ur', 'id', 'de', 'ja', 'mr', 'te', 'tr',
        'ta', 'vi', 'ko', 'fa', 'it', 'th', 'gu', 'sw', 'fil', 'kn', 'ml', 'pa', 'my', 'am', 'nl',
        'ro', 'ms', 'az', 'el', 'hu', 'sv', 'he', 'si', 'km', 'bg',
    ],

    'catalog' => [
        'en' => ['name' => 'English', 'english' => 'English', 'hreflang' => 'en', 'og_locale' => 'en_US', 'dir' => 'ltr'],
        'zh-cn' => ['name' => '简体中文', 'english' => 'Simplified Chinese (Mainland China)', 'hreflang' => 'zh-Hans', 'og_locale' => 'zh_CN', 'dir' => 'ltr'],
        'hi' => ['name' => 'हिन्दी', 'english' => 'Hindi', 'hreflang' => 'hi', 'og_locale' => 'hi_IN', 'dir' => 'ltr'],
        'es' => ['name' => 'Español', 'english' => 'Spanish', 'hreflang' => 'es', 'og_locale' => 'es_ES', 'dir' => 'ltr'],
        'fr' => ['name' => 'Français', 'english' => 'French', 'hreflang' => 'fr', 'og_locale' => 'fr_FR', 'dir' => 'ltr'],
        'ar' => ['name' => 'العربية', 'english' => 'Arabic (Modern Standard)', 'hreflang' => 'ar', 'og_locale' => 'ar_AR', 'dir' => 'rtl'],
        'bn' => ['name' => 'বাংলা', 'english' => 'Bengali', 'hreflang' => 'bn', 'og_locale' => 'bn_BD', 'dir' => 'ltr'],
        'pt' => ['name' => 'Português', 'english' => 'Portuguese (Brazil)', 'hreflang' => 'pt', 'og_locale' => 'pt_BR', 'dir' => 'ltr'],
        'ru' => ['name' => 'Русский', 'english' => 'Russian', 'hreflang' => 'ru', 'og_locale' => 'ru_RU', 'dir' => 'ltr'],
        'ur' => ['name' => 'اردو', 'english' => 'Urdu', 'hreflang' => 'ur', 'og_locale' => 'ur_PK', 'dir' => 'rtl'],
        'id' => ['name' => 'Bahasa Indonesia', 'english' => 'Indonesian', 'hreflang' => 'id', 'og_locale' => 'id_ID', 'dir' => 'ltr'],
        'de' => ['name' => 'Deutsch', 'english' => 'German', 'hreflang' => 'de', 'og_locale' => 'de_DE', 'dir' => 'ltr'],
        'ja' => ['name' => '日本語', 'english' => 'Japanese', 'hreflang' => 'ja', 'og_locale' => 'ja_JP', 'dir' => 'ltr'],
        'mr' => ['name' => 'मराठी', 'english' => 'Marathi', 'hreflang' => 'mr', 'og_locale' => 'mr_IN', 'dir' => 'ltr'],
        'te' => ['name' => 'తెలుగు', 'english' => 'Telugu', 'hreflang' => 'te', 'og_locale' => 'te_IN', 'dir' => 'ltr'],
        'tr' => ['name' => 'Türkçe', 'english' => 'Turkish', 'hreflang' => 'tr', 'og_locale' => 'tr_TR', 'dir' => 'ltr'],
        'ta' => ['name' => 'தமிழ்', 'english' => 'Tamil', 'hreflang' => 'ta', 'og_locale' => 'ta_IN', 'dir' => 'ltr'],
        'vi' => ['name' => 'Tiếng Việt', 'english' => 'Vietnamese', 'hreflang' => 'vi', 'og_locale' => 'vi_VN', 'dir' => 'ltr'],
        'ko' => ['name' => '한국어', 'english' => 'Korean', 'hreflang' => 'ko', 'og_locale' => 'ko_KR', 'dir' => 'ltr'],
        'zh-tw' => ['name' => '繁體中文', 'english' => 'Traditional Chinese (Taiwan)', 'hreflang' => 'zh-Hant', 'og_locale' => 'zh_TW', 'dir' => 'ltr'],
        'fa' => ['name' => 'فارسی', 'english' => 'Persian (Farsi)', 'hreflang' => 'fa', 'og_locale' => 'fa_IR', 'dir' => 'rtl'],
        'it' => ['name' => 'Italiano', 'english' => 'Italian', 'hreflang' => 'it', 'og_locale' => 'it_IT', 'dir' => 'ltr'],
        'th' => ['name' => 'ไทย', 'english' => 'Thai', 'hreflang' => 'th', 'og_locale' => 'th_TH', 'dir' => 'ltr'],
        'gu' => ['name' => 'ગુજરાતી', 'english' => 'Gujarati', 'hreflang' => 'gu', 'og_locale' => 'gu_IN', 'dir' => 'ltr'],
        'sw' => ['name' => 'Kiswahili', 'english' => 'Swahili', 'hreflang' => 'sw', 'og_locale' => 'sw_KE', 'dir' => 'ltr'],
        'fil' => ['name' => 'Filipino', 'english' => 'Filipino (Tagalog)', 'hreflang' => 'fil', 'og_locale' => 'tl_PH', 'dir' => 'ltr'],
        'pl' => ['name' => 'Polski', 'english' => 'Polish', 'hreflang' => 'pl', 'og_locale' => 'pl_PL', 'dir' => 'ltr'],
        'uk' => ['name' => 'Українська', 'english' => 'Ukrainian', 'hreflang' => 'uk', 'og_locale' => 'uk_UA', 'dir' => 'ltr'],
        'kn' => ['name' => 'ಕನ್ನಡ', 'english' => 'Kannada', 'hreflang' => 'kn', 'og_locale' => 'kn_IN', 'dir' => 'ltr'],
        'ml' => ['name' => 'മലയാളം', 'english' => 'Malayalam', 'hreflang' => 'ml', 'og_locale' => 'ml_IN', 'dir' => 'ltr'],
        'pa' => ['name' => 'ਪੰਜਾਬੀ', 'english' => 'Punjabi (Gurmukhi script)', 'hreflang' => 'pa', 'og_locale' => 'pa_IN', 'dir' => 'ltr'],
        'ha' => ['name' => 'Hausa', 'english' => 'Hausa', 'hreflang' => 'ha', 'og_locale' => 'ha_NG', 'dir' => 'ltr'],
        'my' => ['name' => 'မြန်မာ', 'english' => 'Burmese', 'hreflang' => 'my', 'og_locale' => 'my_MM', 'dir' => 'ltr'],
        'am' => ['name' => 'አማርኛ', 'english' => 'Amharic', 'hreflang' => 'am', 'og_locale' => 'am_ET', 'dir' => 'ltr'],
        'nl' => ['name' => 'Nederlands', 'english' => 'Dutch', 'hreflang' => 'nl', 'og_locale' => 'nl_NL', 'dir' => 'ltr'],
        'ro' => ['name' => 'Română', 'english' => 'Romanian', 'hreflang' => 'ro', 'og_locale' => 'ro_RO', 'dir' => 'ltr'],
        'ms' => ['name' => 'Bahasa Melayu', 'english' => 'Malay', 'hreflang' => 'ms', 'og_locale' => 'ms_MY', 'dir' => 'ltr'],
        'uz' => ['name' => 'Oʻzbekcha', 'english' => 'Uzbek (Latin script)', 'hreflang' => 'uz', 'og_locale' => 'uz_UZ', 'dir' => 'ltr'],
        'yo' => ['name' => 'Yorùbá', 'english' => 'Yoruba', 'hreflang' => 'yo', 'og_locale' => 'yo_NG', 'dir' => 'ltr'],
        'az' => ['name' => 'Azərbaycanca', 'english' => 'Azerbaijani', 'hreflang' => 'az', 'og_locale' => 'az_AZ', 'dir' => 'ltr'],
        'el' => ['name' => 'Ελληνικά', 'english' => 'Greek', 'hreflang' => 'el', 'og_locale' => 'el_GR', 'dir' => 'ltr'],
        'cs' => ['name' => 'Čeština', 'english' => 'Czech', 'hreflang' => 'cs', 'og_locale' => 'cs_CZ', 'dir' => 'ltr'],
        'hu' => ['name' => 'Magyar', 'english' => 'Hungarian', 'hreflang' => 'hu', 'og_locale' => 'hu_HU', 'dir' => 'ltr'],
        'sv' => ['name' => 'Svenska', 'english' => 'Swedish', 'hreflang' => 'sv', 'og_locale' => 'sv_SE', 'dir' => 'ltr'],
        'he' => ['name' => 'עברית', 'english' => 'Hebrew', 'hreflang' => 'he', 'og_locale' => 'he_IL', 'dir' => 'rtl'],
        'ne' => ['name' => 'नेपाली', 'english' => 'Nepali', 'hreflang' => 'ne', 'og_locale' => 'ne_NP', 'dir' => 'ltr'],
        'si' => ['name' => 'සිංහල', 'english' => 'Sinhala', 'hreflang' => 'si', 'og_locale' => 'si_LK', 'dir' => 'ltr'],
        'km' => ['name' => 'ខ្មែរ', 'english' => 'Khmer', 'hreflang' => 'km', 'og_locale' => 'km_KH', 'dir' => 'ltr'],
        'sr' => ['name' => 'Српски', 'english' => 'Serbian (Cyrillic script)', 'hreflang' => 'sr', 'og_locale' => 'sr_RS', 'dir' => 'ltr'],
        'bg' => ['name' => 'Български', 'english' => 'Bulgarian', 'hreflang' => 'bg', 'og_locale' => 'bg_BG', 'dir' => 'ltr'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Machine Translation
    |--------------------------------------------------------------------------
    |
    | Settings for `php artisan translations:generate`, which translates the
    | English source files with the Claude API.
    |
    */

    'translation' => [
        'api_key' => env('ANTHROPIC_API_KEY'),
        'model' => env('TRANSLATION_MODEL', 'claude-opus-5-5'),
        'effort' => env('TRANSLATION_EFFORT', 'low'),
        'fallbacks' => (bool) env('TRANSLATION_FALLBACKS', true),

        /** Output roots; null means lang_path() and resources/views/tools/content. */
        'lang_path' => null,
        'content_path' => null,
    ],

];
