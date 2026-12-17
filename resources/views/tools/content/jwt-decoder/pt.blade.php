{{-- jwt-decoder page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Decodifique um JSON Web Token</h2>
<p>Um JWT tem três partes em Base64URL separadas por pontos: um header, um payload com as claims e uma assinatura. Cole um token para ler o header e o payload como JSON formatado e ver quando ele expira.</p>

<h2>O que você pode fazer com este decodificador JWT?</h2>
<ul>
    <li>Ler o header (algoritmo e tipo de token) e o payload como JSON formatado.</li>
    <li>Ver os horários de emissão, de início de validade e de expiração como datas legíveis, com um status claro de expirado ou ainda válido.</li>
    <li>Colar um header <code>Authorization</code> inteiro: o prefixo <code>Bearer</code> é removido automaticamente.</li>
</ul>

<h2>Como decodificar um JWT</h2>
<ol>
    <li>Cole o token no painel Entrada ou clique em Exemplo.</li>
    <li>Leia o header, o payload e as claims de tempo no painel Saída.</li>
</ol>

<h2>Claims comuns de JWT</h2>
<table>
    <thead><tr><th>Claim</th><th>Significado</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject (assunto): a quem o token se refere, geralmente um ID de usuário</td></tr>
        <tr><td><code>iss</code></td><td>Issuer (emissor): quem criou o token</td></tr>
        <tr><td><code>aud</code></td><td>Audience (público): a quem o token se destina</td></tr>
        <tr><td><code>iat</code></td><td>Emitido em: quando o token foi criado</td></tr>
        <tr><td><code>nbf</code></td><td>Não antes de: o token não é válido antes desse horário</td></tr>
        <tr><td><code>exp</code></td><td>Expira em: o token não é válido depois desse horário</td></tr>
    </tbody>
</table>
