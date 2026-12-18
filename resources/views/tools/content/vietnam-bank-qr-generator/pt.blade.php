{{-- vietnam-bank-qr-generator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Receba por transferência bancária com um QR code</h2>
<p>Os bancos do Vietnã compartilham um único padrão de QR code para transferências, operado pela NAPAS, a rede nacional de pagamentos. Quem paga escaneia o seu código no app do banco, vê o seu banco, a sua conta e o seu nome já preenchidos e confirma a transferência. Sem erros de digitação e sem nenhuma taxa pelo QR code.</p>
<p>Esta ferramenta cria esses QR codes de transferência bancária no seu navegador. O número da sua conta e os valores nunca são enviados aos nossos servidores, e os códigos não expiram.</p>

<h2>Como usar</h2>
<ol>
    <li>Escolha o seu <strong>Banco</strong> e informe o <strong>Número da conta</strong>.</li>
    <li>Escolha o <strong>Tipo</strong>: <strong>Estático</strong>, para que quem paga digite o valor, ou <strong>Dinâmico</strong>, para incluir o valor.</li>
    <li>Para um código dinâmico, informe o <strong>Valor (VND)</strong>.</li>
    <li>Se quiser, adicione um <strong>ID da transação</strong>, como um número de pedido ou de fatura, e uma <strong>Descrição da transferência</strong>.</li>
    <li>Escolha o estilo dos <strong>Pontos</strong> e dos <strong>Cantos</strong>, a <strong>Cor</strong> e o <strong>Formato</strong> da imagem.</li>
    <li>Clique em <strong>Baixar</strong> e escaneie o código com o seu próprio app bancário para conferir os dados antes de compartilhar.</li>
</ol>

<h2>Estático ou dinâmico?</h2>
<table>
    <thead>
        <tr><th></th><th>Estático</th><th>Dinâmico</th></tr>
    </thead>
    <tbody>
        <tr><td>Contém</td><td>Banco e número da conta</td><td>Banco, número da conta e valor</td></tr>
        <tr><td>Valor</td><td>Quem paga digita</td><td>Já preenchido para quem paga</td></tr>
        <tr><td>Ideal para</td><td>Uma placa no balcão da loja, uma barraca ou um pote de gorjetas</td><td>Faturas, pedidos online, aluguel e contas compartilhadas</td></tr>
        <tr><td>Reutilização</td><td>Imprima uma vez e use em todos os pagamentos</td><td>Crie um novo código para cada valor</td></tr>
    </tbody>
</table>
<p>Os dois tipos podem incluir um ID da transação e uma descrição da transferência. O ID da transação é adicionado ao início da descrição, então aparece no seu extrato bancário e você consegue associar cada pagamento ao respectivo pedido.</p>

<h2>O que há dentro de um QR code de transferência bancária</h2>
<p>O código guarda um texto no formato EMVCo, usado por bancos do mundo todo, com estes campos:</p>
<ul>
    <li>O ID do esquema NAPAS e o número de identificação bancária (BIN) de 6 dígitos do banco, como <code>970436</code> para o Vietcombank.</li>
    <li>O número da sua conta e o código de serviço para transferência para uma conta.</li>
    <li>A moeda (dong vietnamita) e o país (Vietnã).</li>
    <li>Em um código dinâmico, o valor.</li>
    <li>O ID da transação no campo de referência e a descrição da transferência, se você os adicionar.</li>
    <li>Um checksum, para que os apps bancários saibam se o código foi danificado ou alterado.</li>
</ul>

<h2>Dicas</h2>
<ul>
    <li>Sempre escaneie um código novo primeiro com o seu próprio app bancário e confira o nome da conta exibido.</li>
    <li>Use o número da conta que aparece no app do banco, não o número do cartão.</li>
    <li>Mantenha as descrições curtas e sem acentos. Os acentos são removidos automaticamente.</li>
    <li>Ao imprimir um código estático para um balcão, faça com pelo menos 3 cm de largura e mantenha-o plano e limpo.</li>
</ul>
