{{-- color-converter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HEX, RGB, HSL, OKLCH 색상 형식으로 색상 변환하기</h2>
<p>CSS에서 쓰는 일반적인 형식의 색상을 붙여 넣으면 나머지 모든 형식으로 바꿔 줍니다. 색상 견본으로 결과도 바로 확인할 수 있습니다. 디자인 파일, 브랜드 가이드, CSS의 색상 형식이 제각각일 때 특히 유용합니다.</p>

<h2>이 색상 변환기로 할 수 있는 작업</h2>
<ul>
    <li>HEX(<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL 또는 OKLCH 값을 입력할 수 있습니다.</li>
    <li>투명도를 유지합니다. <code>#3b82f680</code>처럼 알파 값이 있는 색상은 모든 형식에서 투명도가 그대로 남습니다.</li>
    <li>결과를 최신 CSS 색상 문법으로 복사할 수 있습니다.</li>
</ul>

<h2>색상을 변환하는 방법</h2>
<ol>
    <li>입력 영역에 색상을 붙여 넣습니다.</li>
    <li>색상 견본을 확인한 다음, 출력 영역에서 필요한 형식을 복사합니다.</li>
</ol>

<h2>어떤 색상 형식을 써야 할까요?</h2>
<table>
    <thead><tr><th>형식</th><th>적합한 용도</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>가장 짧은 표기이며 어디서나 지원됩니다</td></tr>
        <tr><td>RGB</td><td>빨강, 초록, 파랑 채널을 직접 다룰 때</td></tr>
        <tr><td>HSL</td><td>색을 직접 밝게, 어둡게 또는 채도를 낮춰 조정할 때</td></tr>
        <tr><td>OKLCH</td><td>명도 단계가 눈으로 보기에도 동일하게 느껴져야 하는 색상 팔레트를 만들 때</td></tr>
    </tbody>
</table>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
