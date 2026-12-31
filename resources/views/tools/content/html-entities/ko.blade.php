{{-- html-entities page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>코드와 기호를 HTML에서 안전하게 표시하기</h2>
<p>블로그 글에 코드 샘플을 넣거나, <code>&amp;amp;</code>, <code>&amp;#39;</code> 같은 코드가 가득한 텍스트를 정리할 때 이 도구를 사용하세요.</p>

<h2>예시</h2>
<x-tool-example :tool="$tool" />

<h2>자주 쓰는 엔티티</h2>
<table>
    <thead>
        <tr><th>문자</th><th>엔티티</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>줄바꿈 없는 공백</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>악센트 문자도 인코딩해야 하나요?</h2>
<p>일반적인 페이지에서는 그럴 필요가 없습니다. UTF-8로 저장했다면 é 같은 문자도 그대로 올바르게 표시됩니다. 이런 문자가 깨지는 오래된 시스템이나 이메일에서만 인코딩하세요.</p>
