{{-- xml-formatter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML 형식 맞추기 및 유효성 검사</h2>
<p>한 줄로 이어진 XML을 보기 좋게 들여쓰기한 트리 구조로 바꿔 줍니다. API 응답, SOAP 메시지, 사이트맵, RSS 피드, 안드로이드 레이아웃, Maven 파일 등에 활용하세요.</p>

<h2>이 XML 포매터로 할 수 있는 일</h2>
<ul>
    <li>중첩된 요소를 공백 2칸, 공백 4칸 또는 탭으로 들여쓰기합니다.</li>
    <li><code>&lt;name&gt;Ada&lt;/name&gt;</code>처럼 짧은 요소는 한 줄에 그대로 유지합니다.</li>
    <li>주석, CDATA 섹션, XML 선언부를 그대로 유지합니다.</li>
    <li>XML이 올바른 형식인지 확인합니다. 오류가 있으면 줄과 열 번호를 표시합니다.</li>
    <li>결과를 <code>.xml</code> 파일로 다운로드합니다.</li>
</ul>

<h2>XML 형식 맞추는 방법</h2>
<ol>
    <li>입력(Input) 영역에 XML을 붙여 넣거나 파일 열기를 클릭합니다.</li>
    <li>들여쓰기 방식을 선택합니다.</li>
    <li>형식이 맞춰진 XML을 복사하거나 다운로드합니다.</li>
</ol>

<h2>올바른 형식의 XML 요약</h2>
<p>올바른 형식의 XML은 루트 요소가 정확히 하나 있어야 하며, 모든 태그를 닫고, 태그가 서로 겹치지 않게 중첩하며, 속성 값을 따옴표로 감싸야 합니다. 텍스트 안에서 <code>&lt;</code>와 <code>&amp;</code> 문자는 각각 <code>&amp;lt;</code>와 <code>&amp;amp;</code>로 써야 합니다.</p>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
