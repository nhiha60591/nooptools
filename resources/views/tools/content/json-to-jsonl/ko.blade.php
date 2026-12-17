{{-- json-to-jsonl page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON과 JSON Lines 상호 변환</h2>
<p>BigQuery와 Elasticsearch부터 OpenAI 파인튜닝까지 많은 도구가 한 줄에 JSON 레코드 하나씩을 요구합니다. JSON 배열을 JSONL로 바꾸거나, JSONL을 읽기 쉬운 배열로 다시 바꿀 수 있습니다.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>JSON 배열을 한 줄에 압축된 객체 하나씩 있는 JSONL로 변환합니다.</li>
    <li>JSONL을 보기 좋게 들여쓰기된 JSON 배열로 다시 변환합니다.</li>
    <li>JSONL 파일에서 잘못된 JSON이 있는 정확한 줄을 찾습니다.</li>
    <li>결과를 <code>.jsonl</code> 또는 <code>.json</code> 파일로 내려받습니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>JSON 배열이나 JSONL을 입력 영역에 붙여넣습니다.</li>
    <li>변환 방향을 선택하거나 바꾸기 버튼을 누릅니다.</li>
    <li>결과를 복사하거나 내려받습니다.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
