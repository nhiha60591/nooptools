{{-- profit-margin-calculator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>마진율, 마크업, 판매가를 한곳에서</h2>
<p>상품의 원가와 판매가를 입력하면 이익, 마진율, 마크업을 바로 확인할 수 있습니다. 목표 마진율이나 마크업에서 출발해 적정 판매가를 구할 수도 있습니다.</p>

<h2>사용 방법</h2>
<ol>
    <li><strong>설정</strong>에서 <strong>모드</strong>를 선택하세요.</li>
    <li>상품의 <strong>원가</strong>를 입력하세요.</li>
    <li>모드에 따라 <strong>판매가</strong>, <strong>목표 마진율</strong> 또는 <strong>목표 마크업</strong>을 입력하세요.</li>
    <li>결과를 확인하세요. 입력하는 동안 결과가 바로 업데이트됩니다.</li>
</ol>

<h2>계산 공식</h2>
<table>
    <thead>
        <tr><th>결과</th><th>공식</th></tr>
    </thead>
    <tbody>
        <tr><td>이익</td><td>판매가 − 원가</td></tr>
        <tr><td>마진율</td><td>(판매가 − 원가) ÷ 판매가</td></tr>
        <tr><td>마크업</td><td>(판매가 − 원가) ÷ 원가</td></tr>
        <tr><td>마진율로 구한 판매가</td><td>원가 ÷ (1 − 마진율)</td></tr>
        <tr><td>마크업으로 구한 판매가</td><td>원가 × (1 + 마크업)</td></tr>
    </tbody>
</table>

<h2>계산 예시</h2>
<p>원가가 40.00이고 판매가가 100.00인 상품이 있습니다. 이익은 60.00이며, 마진율은 60%, 마크업은 150%입니다.</p>
<x-calculator-example :tool="$tool" />

<h2>마진율과 마크업, 무엇이 다를까요?</h2>
<p>같은 판매가라면 마진율은 항상 마크업보다 낮습니다. 마크업 50%는 마진율로 따지면 33.33%에 불과하므로, 목표 가격이 둘 중 어느 쪽 기준인지 꼭 확인하세요.</p>
