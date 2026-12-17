{{-- contact page content (ja). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>いただいたメッセージにはすべて目を通しています。最も早く連絡がつくのはメールです。</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>お知らせいただきたい内容</h2>
<ul>
    <li><strong>不具合の報告：</strong>ツールのアドレス、入力した内容、期待した結果、実際に起きたこと。機密情報は含めないでください。</li>
    <li><strong>翻訳の修正：</strong>ページ、言語、ご提案の表現。</li>
    <li><strong>ツールのアイデア：</strong>やりたいことと、現在の方法。</li>
    <li><strong>プライバシーに関するご依頼：</strong>アカウントのメールアドレス（お持ちの場合）と、ご希望の対応。お客様の権利については<a href="{{ route('site.privacy') }}">プライバシーポリシー</a>をご覧ください。</li>
</ul>

<p>通常、数営業日以内に返信します。返信は英語で行い、その他の言語では翻訳ツールを使用する場合があります。</p>
