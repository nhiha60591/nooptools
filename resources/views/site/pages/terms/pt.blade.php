{{-- terms page content (pt). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Estes termos se aplicam ao uso do {{ config('app.name') }} (o “site”) e de suas ferramentas. Ao usar o site, você concorda com eles. Se não concordar, não use o site.</p>

<h2>Uso das ferramentas</h2>
<p>As ferramentas são gratuitas para uso pessoal e comercial. Você mantém todos os direitos sobre o conteúdo que insere em uma ferramenta e sobre os resultados gerados. Como as ferramentas funcionam no seu navegador, você é responsável pelos dados que decide processar com elas.</p>

<h2>Uso aceitável</h2>
<p>Pedimos que você não:</p>
<ul>
    <li>use o site para violar a lei ou os direitos de outras pessoas;</li>
    <li>tente interromper, sobrecarregar ou acessar sem autorização o site ou sua infraestrutura;</li>
    <li>extraia ou copie o site em uma escala que afete sua disponibilidade, nem apresente as páginas do site como suas.</li>
</ul>

<h2>Contas</h2>
<p>Se você criar uma conta, mantenha seus dados de acesso seguros e nos avise se suspeitar que outra pessoa a usou. Você é responsável pela atividade na sua conta. Podemos suspender ou encerrar contas que violem estes termos. Você pode excluir sua conta a qualquer momento nas configurações.</p>

<h2>Resultados fornecidos “no estado em que se encontram”</h2>
<p>Nos esforçamos para que as ferramentas sejam precisas, mas conversões, cálculos, valores gerados e outros resultados podem conter erros. Confira resultados importantes antes de confiar neles, principalmente em decisões financeiras, jurídicas, médicas, de segurança ou de segurança da informação. Valores de geradores, como senhas e identificadores, são produzidos pelo seu navegador; avalie você mesmo se atendem aos seus requisitos de segurança.</p>
<p>O site e suas ferramentas são fornecidos “no estado em que se encontram” e “conforme disponíveis”, sem garantias de qualquer tipo, expressas ou implícitas, incluindo garantias de precisão, adequação a uma finalidade específica e não violação.</p>

<h2>Limitação de responsabilidade</h2>
<p>Na máxima extensão permitida por lei, o {{ config('app.name') }} não será responsável por danos indiretos, incidentais, especiais, consequenciais ou punitivos, nem por perdas de dados, lucros ou receitas decorrentes do uso ou da impossibilidade de uso do site ou de suas ferramentas. Nada nestes termos limita responsabilidades que não podem ser limitadas pela lei aplicável.</p>

<h2>Nosso conteúdo</h2>
<p>O design, os textos, o código e a marca do site pertencem ao {{ config('app.name') }} e a seus licenciadores. Você pode criar links para qualquer página do site.</p>

<h2>Links e serviços de terceiros</h2>
<p>O site pode ter links para outros sites e usa serviços de terceiros descritos na nossa <a href="{{ route('site.privacy') }}">Política de Privacidade</a>. Não somos responsáveis pelo conteúdo ou pelas práticas de outros sites.</p>

<h2>Alterações</h2>
<p>Podemos alterar o site, adicionar ou remover ferramentas e atualizar estes termos. Quando isso acontecer, alteraremos a data de “Última atualização” no topo. Continuar usando o site após uma alteração significa aceitar os termos atualizados.</p>

<h2>Contato</h2>
<p>Dúvidas sobre estes termos? Escreva para <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Se uma tradução destes termos divergir da versão em inglês, prevalece a versão em inglês.</p>
