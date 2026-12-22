{{-- compound-interest-calculator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>내 돈이 불어나는 모습을 확인해 보세요</h2>
<p>초기 금액, 매월 납입할 금액, 이자율, 저축할 기간(년)을 입력하세요. 최종 잔액과 그중 이자가 차지하는 금액, 선택한 복리 방식에 따른 실효 연이율을 확인할 수 있습니다.</p>

<h2>사용 방법</h2>
<ol>
    <li><strong>초기 금액</strong>과 <strong>월 납입금</strong>을 입력하세요.</li>
    <li><strong>연 이자율</strong>과 <strong>기간(년)</strong>을 입력하세요.</li>
    <li><strong>설정</strong>에서 이자를 복리로 계산할 주기를 선택하세요.</li>
    <li>결과를 확인하세요. 입력하는 동안 결과가 바로 갱신됩니다.</li>
</ol>

<h2>계산 공식</h2>
<table>
    <thead>
        <tr><th>결과</th><th>공식</th></tr>
    </thead>
    <tbody>
        <tr><td>월 성장률 (g)</td><td>(1 + 이자율 ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>최종 잔액</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>실효 연이율</td><td>(1 + 이자율 ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>발생 이자</td><td>최종 잔액 − P − C × n</td></tr>
    </tbody>
</table>
<p>P는 초기 금액, C는 월 납입금, n은 개월 수, k는 1년에 이자를 복리로 계산하는 횟수(1, 4, 12 또는 365)입니다.</p>

<h2>계산 예시</h2>
<p>초기 금액 10,000.00으로 시작해 연 7% 월 복리로 매월 200.00을 추가하면 10년 후 54,713.58이 됩니다. 직접 넣은 돈은 34,000.00이므로 20,713.58이 이자입니다.</p>
<x-calculator-example :tool="$tool" />

<h2>시간이 가장 큰 일을 합니다</h2>
<p>이자에도 이자가 붙기 때문에 기간이 길수록 성장 속도는 더 빨라집니다. 위의 금액으로 10년 대신 20년을 저축하면 추가 납입금은 24,000.00뿐인데도 결과는 두 배 이상이 됩니다. 복리 주기보다 일찍 시작하는 것이 더 중요합니다.</p>
