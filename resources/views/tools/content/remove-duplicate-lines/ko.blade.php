{{-- remove-duplicate-lines page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>몇 초 만에 목록 정리하기</h2>
<p>이메일, 키워드, 이름, 로그 줄을 붙여넣으면 각 줄이 한 번만 남습니다. 순서는 바뀌지 않습니다.</p>

<h2>예시</h2>
<x-tool-example :tool="$tool" />

<h2>어떤 옵션을 사용해야 할까요?</h2>
<ul>
    <li><strong>대소문자 무시</strong>를 선택하면 Anna와 ANNA를 같은 줄로 취급합니다.</li>
    <li><strong>줄 앞뒤 공백 제거</strong>는 줄 앞뒤의 공백을 지웁니다. 복사한 목록에서는 이 공백 때문에 중복이 가려지는 경우가 많습니다.</li>
    <li><strong>빈 줄 제거</strong>는 빈 줄도 함께 삭제합니다. 선택하지 않으면 빈 줄은 그대로 유지됩니다.</li>
</ul>
