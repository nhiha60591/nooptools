{{-- vietqr-generator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Receba por transferência bancária com um QR Code</h2>
<p>O VietQR é o padrão nacional de QR Code para transferências bancárias no Vietnã, mantido pela NAPAS. Quem paga escaneia o seu código no app do banco, vê o banco, a conta e o nome já preenchidos e confirma a transferência. Sem erros de digitação e sem taxas pelo QR Code.</p>
<p>Esta ferramenta cria QR Codes VietQR no seu navegador. O número da conta e os valores nunca são enviados aos nossos servidores, e os códigos não expiram.</p>

<h2>Como usar</h2>
<ol>
    <li>Escolha o seu <strong>Banco</strong> e informe o <strong>Número da conta</strong>.</li>
    <li>Escolha o <strong>Tipo</strong>: <strong>Estático</strong> para que quem paga digite o valor, ou <strong>Dinâmico</strong> para incluir o valor.</li>
    <li>Para um QR Code dinâmico, informe o <strong>Valor (VND)</strong>. Se quiser, adicione uma <strong>Mensagem da transferência</strong>, como o número de um pedido.</li>
    <li>Escolha o estilo dos <strong>Pontos</strong> e dos <strong>Cantos</strong>, a <strong>Cor</strong> e o <strong>Formato</strong> da imagem.</li>
    <li>Clique em <strong>Baixar</strong> e escaneie o código com o seu próprio app de banco para conferir os dados antes de compartilhar.</li>
</ol>

<h2>Estático ou dinâmico?</h2>
<table>
    <thead>
        <tr><th></th><th>Estático</th><th>Dinâmico</th></tr>
    </thead>
    <tbody>
        <tr><td>Contém</td><td>Banco e número da conta</td><td>Banco, número da conta e valor</td></tr>
        <tr><td>Valor</td><td>Quem paga digita</td><td>Já preenchido para quem paga</td></tr>
        <tr><td>Ideal para</td><td>Uma placa no balcão de uma loja, uma barraca ou um pote de gorjetas</td><td>Faturas, pedidos online, aluguel e contas divididas</td></tr>
        <tr><td>Reutilização</td><td>Imprima uma vez e use em todos os pagamentos</td><td>Crie um novo código para cada valor</td></tr>
    </tbody>
</table>
<p>Os dois tipos podem incluir uma mensagem da transferência. Coloque nela o número do pedido ou da fatura para identificar cada pagamento no extrato do banco.</p>

<h2>O que há dentro de um QR Code VietQR</h2>
<p>O código guarda um texto no formato EMVCo, usado por bancos no mundo todo, com estes campos:</p>
<ul>
    <li>O identificador do esquema VietQR e o número de identificação bancária (BIN) de 6 dígitos do banco, como <code>970436</code> para o Vietcombank.</li>
    <li>O número da sua conta e o código de serviço para transferência para uma conta.</li>
    <li>A moeda (dong vietnamita) e o país (Vietnã).</li>
    <li>Em um código dinâmico, o valor; e a mensagem da transferência, se você adicionar uma.</li>
    <li>Um checksum, para que os apps de banco percebam se o código foi danificado ou alterado.</li>
</ul>

<h2>Dicas</h2>
<ul>
    <li>Sempre escaneie um código novo com o seu próprio app de banco primeiro e confira o nome da conta exibido.</li>
    <li>Use o número da conta que aparece no app do banco, não o número do cartão.</li>
    <li>Mantenha as mensagens da transferência curtas e sem acentos. Os acentos são removidos automaticamente.</li>
    <li>Ao imprimir um QR Code estático para um balcão, faça com pelo menos 3 cm de largura e mantenha-o plano e limpo.</li>
</ul>
