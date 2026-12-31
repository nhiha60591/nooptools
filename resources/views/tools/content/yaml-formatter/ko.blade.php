{{-- yaml-formatter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>믿을 수 있는 YAML 정리</h2>
<p>YAML은 들여쓰기에 따라 구조가 정해지기 때문에 공백 하나만 잘못되어도 설정 파일이 깨질 수 있습니다. 이 도구는 파일을 검사한 뒤 값은 전혀 바꾸지 않고 들여쓰기를 일정하게 맞춰 다시 작성합니다.</p>

<h2>YAML 포맷하는 방법</h2>
<ol>
    <li>YAML을 붙여넣거나 파일을 여세요.</li>
    <li>공백 2칸 또는 4칸을 선택하세요.</li>
    <li>키를 알파벳순으로 정렬하려면 <strong>키 정렬</strong>을 켜세요.</li>
    <li>결과를 복사하거나 다운로드하세요. 파일에 오류가 있으면 해당 줄과 열이 표시됩니다.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />

<h2>자주 발생하는 YAML 실수</h2>
<ul>
    <li>공백 대신 탭을 사용하는 경우</li>
    <li><code>name:Demo</code>처럼 콜론 뒤에 공백을 빼먹는 경우</li>
    <li><code>1.10</code> 같은 버전을 따옴표 없이 쓰는 경우. 많은 프로그램이 이를 숫자 1.1로 읽습니다.</li>
</ul>
