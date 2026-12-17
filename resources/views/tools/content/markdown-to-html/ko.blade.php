{{-- markdown-to-html page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown을 HTML로 변환하기</h2>
<p>Markdown으로 작성하고 CMS, 이메일 템플릿이나 웹 페이지에 붙여넣을 수 있는 깔끔한 HTML을 받아보세요. 입력하는 동안 실시간 미리보기로 결과가 어떻게 보일지 바로 확인할 수 있습니다.</p>

<h2>이 변환기로 무엇을 할 수 있나요?</h2>
<ul>
    <li>GitHub 스타일 Markdown을 변환합니다: 제목, 목록, 링크, 이미지, 표, 작업 목록, 펜스 코드 블록을 지원합니다.</li>
    <li>편집기 아래에서 렌더링된 HTML의 실시간 미리보기를 볼 수 있습니다.</li>
    <li><code>.md</code> 파일을 열고 결과를 <code>.html</code> 파일로 다운로드할 수 있습니다.</li>
</ul>

<h2>Markdown을 HTML로 변환하는 방법</h2>
<ol>
    <li>입력 창에 Markdown을 입력하거나 붙여넣거나, 파일 열기를 클릭하세요.</li>
    <li>미리보기에서 결과를 확인하세요.</li>
    <li>HTML을 복사하거나 다운로드하세요.</li>
</ol>

<h2>Markdown 치트시트</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>반대 방향의 변환이 필요하신가요? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML을 Markdown으로 변환기</a>를 사용해 보세요.</p>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
