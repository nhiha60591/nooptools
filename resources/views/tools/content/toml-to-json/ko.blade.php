{{-- toml-to-json page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML을 JSON으로 변환하기</h2>
<p>JSON만 읽을 수 있는 코드에서 TOML 설정을 사용하거나, Cargo.toml이나 pyproject.toml을 일반 데이터로 살펴보고 싶을 때 사용하세요. TOML을 붙여넣으면 보기 좋게 정리된 JSON을 받을 수 있습니다.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>테이블, 중첩 테이블, 테이블 배열을 변환합니다.</li>
    <li>TOML의 날짜와 시간을 ISO 8601 문자열로 바꿉니다.</li>
    <li>오류가 있으면 줄과 열을 함께 보여 줍니다.</li>
    <li>JSON 들여쓰기를 공백 2칸, 공백 4칸, 탭 중에서 고를 수 있습니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>입력 창에 TOML을 붙여넣거나 <code>.toml</code> 파일을 엽니다.</li>
    <li>들여쓰기를 선택합니다.</li>
    <li>JSON을 복사하거나 다운로드합니다.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
