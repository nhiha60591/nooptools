{{-- privacy page content (pt). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Esta política explica quais informações o {{ config('app.name') }} (“nós”) coleta quando você usa {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (o “site”), por que coletamos e quais escolhas você tem.</p>

<h2>Resumo</h2>
<ul>
    <li>As ferramentas funcionam no seu navegador. <strong>O que você digita, cola ou abre em uma ferramenta é processado no seu dispositivo e nunca é enviado aos nossos servidores.</strong></li>
    <li>Com o seu consentimento quando a lei exige, usamos o Google Analytics para contar visitas e ver quais ferramentas são usadas.</li>
    <li>Se você criar uma conta, guardamos os dados necessários para mantê-la.</li>
    <li>Não vendemos suas informações pessoais.</li>
</ul>

<h2>Dados que você insere nas ferramentas</h2>
<p>Texto, arquivos, imagens e configurações que você insere em uma ferramenta são processados por código executado no seu navegador. Nós não os enviamos, armazenamos nem registramos. Algumas ferramentas guardam sua entrada recente ou preferências no armazenamento local do navegador para que continuem lá quando você voltar; você pode apagá-los a qualquer momento nas configurações do navegador.</p>

<h2>Informações coletadas automaticamente</h2>
<h3>Logs do servidor</h3>
<p>Como a maioria dos sites, nossa infraestrutura de hospedagem registra informações básicas das requisições, como seu endereço IP, tipo de navegador, página solicitada e horário. Usamos isso para manter o site seguro e funcionando e guardamos apenas pelo tempo necessário para esses fins.</p>

<h3>Análise</h3>
<p>Usamos o Google Analytics, carregado pelo Google Tag Manager, para entender como o site é usado: por exemplo, quais páginas são visitadas, de onde vêm aproximadamente os visitantes e que tipo de dispositivo usam. Isso nos ajuda a decidir quais ferramentas melhorar. O Google Analytics não recebe o conteúdo que você insere nas ferramentas.</p>
<p>Visitantes do Espaço Econômico Europeu, do Reino Unido e da Suíça não são rastreados com cookies de análise, a menos que os aceitem no nosso aviso de cookies. Qualquer pessoa pode aceitar ou recusar os cookies de análise no aviso e mudar a escolha depois pelo link “Configurações de cookies” no rodapé. Se forem recusados, o Google ainda pode receber sinais básicos, sem cookies, que não identificam você. Saiba mais sobre <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">como o Google usa informações de sites que usam seus serviços</a>.</p>

<h2>Cookies e armazenamento local</h2>
<table>
    <thead>
        <tr><th>Nome</th><th>Finalidade</th><th>Tipo</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Lembra o idioma que você escolheu</td><td>Necessário</td></tr>
        <tr><td>Sessão e <code>XSRF-TOKEN</code></td><td>Mantêm você conectado e protegem formulários contra falsificação</td><td>Necessário</td></tr>
        <tr><td>Aparência, escolha de cookies e configurações das ferramentas (armazenamento local)</td><td>Lembram o modo escuro, sua escolha de cookies e suas preferências</td><td>Necessário</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: distinguir visitantes e sessões</td><td>Análise, só com consentimento quando exigido</td></tr>
    </tbody>
</table>

<h2>Contas</h2>
<p>Você pode usar todas as ferramentas sem conta. Se você se cadastrar, guardamos seu nome, e-mail, uma senha protegida com hash seguro e, se você ativar, dados de autenticação em dois fatores e de chaves de acesso. Usamos essas informações apenas para oferecer sua conta, mantê-la segura e enviar mensagens sobre ela, como verificação de e-mail e redefinição de senha. Você pode excluir sua conta a qualquer momento nas configurações, o que remove essas informações.</p>

<h2>Bases legais</h2>
<p>Onde se aplicam o GDPR, a LGPD ou leis semelhantes, nos baseamos no seu consentimento para cookies de análise, na execução do nosso acordo com você para as contas e no nosso legítimo interesse em manter o site seguro e funcionando para logs do servidor e cookies necessários.</p>

<h2>Compartilhamento</h2>
<p>Compartilhamos informações apenas com prestadores de serviço que nos ajudam a manter o site, como nosso provedor de hospedagem, nosso serviço de envio de e-mails e o Google para análise, e só na medida necessária para que prestem seus serviços. Também podemos divulgar informações se a lei exigir. Não vendemos nem alugamos informações pessoais. Alguns prestadores podem tratar dados fora do seu país, com as salvaguardas exigidas pela legislação aplicável.</p>

<h2>Retenção</h2>
<p>As informações da conta são guardadas até você excluí-la. Os logs do servidor são guardados por um período limitado para segurança e solução de problemas. Os dados de análise são guardados conforme o período de retenção definido no Google Analytics.</p>

<h2>Seus direitos</h2>
<p>Dependendo de onde você mora, você pode ter o direito de acessar, corrigir, excluir ou exportar suas informações pessoais, de se opor ou restringir o uso que fazemos delas e de retirar o consentimento a qualquer momento. Você também pode reclamar à autoridade de proteção de dados local. Para fazer um pedido, escreva para <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Crianças</h2>
<p>O site não se destina a crianças menores de 13 anos, ou de 16 onde a lei local define uma idade maior, e não coletamos intencionalmente suas informações pessoais. As contas não são destinadas a elas.</p>

<h2>Alterações nesta política</h2>
<p>Podemos atualizar esta política conforme o site muda. Alteraremos a data de “Última atualização” no topo e, em mudanças importantes, faremos esforços razoáveis para avisar você.</p>

<h2>Contato</h2>
<p>Dúvidas sobre esta política? Escreva para <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Se uma tradução desta política divergir da versão em inglês, prevalece a versão em inglês.</p>
