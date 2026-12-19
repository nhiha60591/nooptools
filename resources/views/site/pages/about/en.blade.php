{{-- about page content (en). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} is a collection of small, free tools for everyday tasks: formatting and validating code, converting units, colors and dates, encoding and decoding data, generating test values and cleaning up text.</p>
<p>{{ config('app.name') }} (also written Noop Tools) is an independent project. It is not affiliated with nopTools or nopCommerce.</p>

<h2>Built to stay out of your way</h2>
<ul>
    <li><strong>Fast.</strong> Every tool opens instantly and updates as you type. There is nothing to install and no account to create.</li>
    <li><strong>Free.</strong> All tools are free to use, with no limits on how often you use them.</li>
    <li><strong>Available in many languages.</strong> The site is translated into {{ count(config('app.supported_locales')) }} languages, so more people can use it in the language they think in.</li>
</ul>

<h2>Private by design</h2>
<p>The tools run entirely in your browser. The text, files and values you enter are processed on your own device and are never uploaded to our servers. That makes the tools safe to use with code, logs and other data you would rather not share.</p>
<p>We use Google Analytics, only with your consent where the law requires it, to learn which tools are useful. The <a href="{{ route('site.privacy') }}">Privacy Policy</a> explains exactly what is collected.</p>

<h2>Get in touch</h2>
<p>Found a bug, spotted a bad translation or have an idea for a new tool? We would like to hear from you on the <a href="{{ route('site.contact') }}">contact page</a>.</p>
