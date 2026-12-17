{{-- json-to-toml page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON을 TOML로 변환하기</h2>
<p>설정 파일을 TOML 형식으로 만들어야 하는데 데이터가 JSON으로 있나요? 여기에 붙여 넣으세요. 중첩된 객체는 TOML 테이블이 되고, 객체의 목록은 테이블 배열이 됩니다.</p>

<h2>이 도구로 할 수 있는 작업</h2>
<ul>
    <li>중첩된 객체를 <code>[tables]</code>로 바꿉니다.</li>
    <li>객체의 목록을 <code>[[arrays of tables]]</code>로 바꿉니다.</li>
    <li>TOML이 지원하지 않는 null 값은 건너뜁니다.</li>
    <li>결과를 <code>.toml</code> 파일로 다운로드합니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>입력 창에 JSON 객체를 붙여 넣으세요.</li>
    <li>TOML 출력 결과를 확인하세요.</li>
    <li>복사하거나 다운로드하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
