{{-- rem-to-px page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>rem을 px로, px를 rem으로 변환하는 방법</h2>
<p>디자인은 보통 픽셀(px) 단위로 작업하지만 CSS는 rem으로 작성하는 경우가 많습니다. 사이트의 기준 글꼴 크기를 기준으로 단일 값, 여러 값의 목록, 또는 CSS 블록 전체를 변환해 보세요.</p>

<h2>이 변환기로 할 수 있는 일</h2>
<ul>
    <li>스위치 하나로 rem을 px로, px를 rem으로 변환합니다.</li>
    <li>원하는 기준 글꼴 크기를 설정할 수 있습니다. 브라우저 기본값은 16px입니다.</li>
    <li>CSS를 붙여 넣으면 텍스트 안의 모든 값이 변환되고, 나머지 내용은 그대로 유지됩니다.</li>
    <li>한 줄에 하나씩 입력하면 여러 값을 한 번에 변환할 수 있습니다.</li>
</ul>

<h2>rem을 px로 변환하는 방법</h2>
<ol>
    <li>사이트가 16px을 사용하지 않는다면 기준 글꼴 크기를 설정하세요.</li>
    <li>입력 창에 값이나 CSS를 붙여 넣으세요.</li>
    <li>반대 방향으로 변환하려면 바꾸기를 사용하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
