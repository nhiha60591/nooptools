{{-- about page content (zh-cn). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} 是一组小巧的免费工具，帮你完成日常任务：格式化和校验代码，转换单位、颜色和日期，编码和解码数据，生成测试数据，以及整理文本。</p>
<p>{{ config('app.name') }}（也写作 Noop Tools）是一个独立项目，与 nopTools 或 nopCommerce 没有任何关联。</p>

<h2>用完即走，不打扰你</h2>
<ul>
    <li><strong>快速。</strong>每个工具都能即时打开，并随你的输入实时更新。无需安装，也无需注册账号。</li>
    <li><strong>免费。</strong>所有工具均免费使用，不限次数。</li>
    <li><strong>多语言。</strong>网站已翻译成 {{ count(config('app.supported_locales')) }} 种语言，让更多人能用自己熟悉的语言使用。</li>
</ul>

<h2>隐私从设计开始</h2>
<p>工具完全在你的浏览器中运行。你输入的文本、文件和数值都在你自己的设备上处理，绝不会上传到我们的服务器。因此，你可以放心地用它们处理代码、日志以及其他不想分享的数据。</p>
<p>我们使用 Google Analytics 了解哪些工具最有用；在法律要求的地区，只有在你同意后才会使用。<a href="{{ route('site.privacy') }}">隐私政策</a>详细说明了收集哪些信息。</p>

<h2>联系我们</h2>
<p>发现了错误、不准确的翻译，或者有新工具的想法？欢迎通过<a href="{{ route('site.contact') }}">联系页面</a>告诉我们。</p>
