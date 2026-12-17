{{-- roman-numeral-converter page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>로마 숫자 변환하기</h2>
<p>건물에 적힌 연도나 영화 크레딧을 읽을 때, 또는 중요한 날짜를 넣은 타투를 디자인할 때 사용해 보세요. 이 변환기는 양방향으로 작동하며 날짜 전체도 처리합니다.</p>

<h2>무엇을 할 수 있나요?</h2>
<ul>
    <li>1부터 3999까지의 숫자를 로마 숫자로 변환합니다.</li>
    <li>로마 숫자를 숫자로 되돌리며, IIII처럼 올바르지 않은 표기는 거부합니다.</li>
    <li>날짜를 부분별로 변환합니다: <code>07.04.1776</code>은 <code>VII.IV.MDCCLXXVI</code>가 됩니다.</li>
    <li>여러 줄을 한 번에 변환합니다.</li>
</ul>

<h2>사용 방법</h2>
<ol>
    <li>각 줄에 숫자, 로마 숫자 또는 날짜를 입력하세요.</li>
    <li>옆에 나오는 결과를 확인하세요.</li>
    <li>결과를 복사하세요. 타투에 사용할 경우에는 원하는 날짜 순서가 맞는지 한 번 더 확인하세요.</li>
</ol>

<h2>예시</h2>
<x-tool-example :tool="$tool" />
