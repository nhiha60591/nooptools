{{-- contact page content (zh-cn). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>我们会阅读每一条消息。联系我们最快的方式是发送电子邮件：</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>邮件中请注明</h2>
<ul>
    <li><strong>错误反馈：</strong>工具的网址、你输入的内容、预期结果以及实际发生的情况。请不要包含敏感信息。</li>
    <li><strong>翻译修正：</strong>页面、语言以及你建议的译文。</li>
    <li><strong>工具建议：</strong>你想完成什么，以及你目前是怎么做的。</li>
    <li><strong>隐私请求：</strong>你的账号邮箱（如有）以及希望我们做什么。你的权利请参阅<a href="{{ route('site.privacy') }}">隐私政策</a>。</li>
</ul>

<p>我们通常会在几个工作日内回复。我们可以用英文回复，也可能借助翻译工具用其他语言回复。</p>
