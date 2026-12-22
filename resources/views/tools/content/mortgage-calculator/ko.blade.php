{{-- mortgage-calculator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>월 주택 비용 전체 계산하기</h2>
<p>주택담보대출 상환액은 대출 원리금만이 아닙니다. 주택 가격, 계약금, 이자율, 대출 기간을 입력한 뒤 재산세, 주택 보험료, 관리비(HOA)를 더하면 매달 실제로 내야 할 금액을 확인할 수 있습니다.</p>

<h2>사용 방법</h2>
<ol>
    <li><strong>주택 가격</strong>과 그에 대한 비율(%)로 <strong>계약금</strong>을 입력하세요.</li>
    <li><strong>연 이자율</strong>과 <strong>대출 기간(년)</strong>을 입력하세요.</li>
    <li>연간 <strong>재산세</strong>와 <strong>주택 보험료</strong>, 그리고 월 <strong>관리비(HOA)</strong>가 있으면 함께 입력하세요. 원금과 이자만 보려면 0으로 두세요.</li>
    <li>결과를 확인하세요. 입력하는 동안 바로 업데이트됩니다.</li>
</ol>

<h2>계산식</h2>
<table>
    <thead>
        <tr><th>결과</th><th>계산식</th></tr>
    </thead>
    <tbody>
        <tr><td>대출 금액 (P)</td><td>주택 가격 − 계약금</td></tr>
        <tr><td>원금 및 이자</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>월 상환액</td><td>원금 및 이자 + (재산세 + 보험료) ÷ 12 + 관리비(HOA)</td></tr>
        <tr><td>총 이자</td><td>원금 및 이자 × n − P</td></tr>
    </tbody>
</table>
<p>r은 월 이율(연 이자율 ÷ 12), n은 월 상환 횟수(년 × 12)입니다.</p>

<h2>계산 예시</h2>
<p>400,000.00짜리 주택에 계약금 20%를 내면 대출 금액은 320,000.00이 됩니다. 연 6.5%, 30년 조건이면 월 원리금은 2,022.62입니다. 연간 재산세 4,800.00과 주택 보험료 1,500.00을 더하면 월 전체 상환액은 2,547.62입니다.</p>
<x-calculator-example :tool="$tool" />

<h2>대출 신청 전에 확인하세요</h2>
<ul>
    <li><strong>PMI.</strong> 계약금이 20% 미만이면 대출 기관이 모기지 보험(PMI)을 추가하는 경우가 많습니다. 연간 비용을 주택 보험료 항목에 더해 입력하세요.</li>
    <li><strong>종결 비용.</strong> 계약 시 내는 수수료는 보통 대출금의 2~5%이며, 월 상환액에는 포함되지 않습니다.</li>
    <li><strong>대출 기간.</strong> 15년 대출은 30년 대출보다 월 상환액이 높지만 총 이자는 훨씬 적습니다.</li>
</ul>
