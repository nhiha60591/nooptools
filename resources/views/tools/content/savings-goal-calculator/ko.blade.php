{{-- savings-goal-calculator page content (ko). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>목표를 월별 저축 계획으로 바꿔 보세요</h2>
<p>내 집 마련 보증금이든, 자동차든, 비상금이든 필요한 금액, 지금까지 모은 금액, 이자율, 돈이 필요한 시점을 입력해 보세요. 목표를 달성하려면 매달 얼마를 저축해야 하는지 바로 확인할 수 있습니다.</p>

<h2>사용 방법</h2>
<ol>
    <li><strong>저축 목표액</strong>과 <strong>현재 저축액</strong>을 입력하세요.</li>
    <li>저축에 적용되는 <strong>연이율</strong>을 입력하세요. 현금이라면 0%를 입력하세요.</li>
    <li><strong>목표 달성 기간(년)</strong>을 입력하세요.</li>
    <li>월 저축액을 확인하세요. 입력하는 대로 바로 업데이트됩니다.</li>
</ol>

<h2>계산 공식</h2>
<table>
    <thead>
        <tr><th>결과</th><th>공식</th></tr>
    </thead>
    <tbody>
        <tr><td>월 성장률 (g)</td><td>1 + 이율 ÷ 12</td></tr>
        <tr><td>추가로 필요한 금액</td><td>목표액 − 현재 저축액 × g<sup>n</sup></td></tr>
        <tr><td>월 저축액</td><td>추가로 필요한 금액 × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n은 개월 수입니다. 이자가 없으면 월 저축액은 추가로 필요한 금액 ÷ n으로 간단히 계산됩니다.</p>

<h2>계산 예시</h2>
<p>이미 5,000.00을 저축해 두었고 연이율이 4%일 때, 5년 안에 50,000.00을 모으려면 매달 662.08을 저축해야 합니다. 직접 넣는 금액은 39,724.61이고, 이자로 5,275.39가 더해집니다.</p>
<x-calculator-example :tool="$tool" />

<h2>꾸준히 실천하는 방법</h2>
<ul>
    <li><strong>자동화하세요.</strong> 월급날에 자동이체를 설정해 두면 쓰기 전에 먼저 저축할 수 있습니다.</li>
    <li><strong>기간을 더 늘려 보세요.</strong> 1년만 더 늘려도 월 저축액이 줄어들고, 이자가 더 많은 몫을 해 줍니다.</li>
    <li><strong>다시 확인하세요.</strong> 이율이나 저축액이 바뀌면 새 숫자를 입력해 계획을 계속 맞춰 가세요.</li>
</ul>
