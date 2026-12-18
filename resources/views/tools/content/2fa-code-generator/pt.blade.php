{{-- 2fa-code-generator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Obtenha um código 2FA a partir da sua chave secreta</h2>
<p>A autenticação em duas etapas (2FA) pede um código de 6 dígitos que muda a cada 30 segundos. Os aplicativos autenticadores geram esse código a partir de uma chave secreta, e esta ferramenta faz o mesmo. Cole a chave e o código atual aparece, com uma contagem regressiva para o próximo.</p>
<p>Tudo é executado no seu navegador. Sua chave secreta nunca é enviada aos nossos servidores nem salva.</p>

<h2>Como usar</h2>
<ol>
    <li>Copie a chave secreta 2FA do site que você está configurando ou do seu backup.</li>
    <li>Cole à esquerda. Você também pode colar um link <code>otpauth://</code> ou várias chaves, uma por linha.</li>
    <li>Copie o código antes que a contagem regressiva termine. Um novo código aparece automaticamente.</li>
    <li>Altere <strong>Dígitos</strong>, <strong>Período (segundos)</strong> ou <strong>Algoritmo</strong> somente se o site exigir configurações fora do padrão.</li>
</ol>

<h2>O que você pode colar</h2>
<table>
    <thead>
        <tr><th>Entrada</th><th>Exemplo</th></tr>
    </thead>
    <tbody>
        <tr><td>Chave secreta</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Chave secreta com espaços</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Link otpauth:// de um QR code</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>As configurações dentro de um link <code>otpauth://</code>, como dígitos ou período, têm prioridade sobre as opções.</p>

<h2>Como funcionam os códigos 2FA</h2>
<p>Os códigos seguem o padrão TOTP (RFC 6238), usado pelo Google Authenticator, Microsoft Authenticator, Authy e pela maioria dos sites.</p>
<ol>
    <li>A chave secreta é decodificada de Base32 em bytes que você e o site compartilham.</li>
    <li>A hora atual é dividida em intervalos de 30 segundos, para que todos obtenham o mesmo número de intervalo.</li>
    <li>Um HMAC-SHA1 do número do intervalo, usando a chave secreta, é reduzido a um número de 6 dígitos.</li>
    <li>O site faz o mesmo cálculo. Se os números forem iguais, você entra na conta.</li>
</ol>
<p>Como só são necessários a hora e a chave secreta, os códigos funcionam offline. Porém, o relógio do seu dispositivo precisa estar correto.</p>

<h2>Mantenha sua chave secreta segura</h2>
<ul>
    <li>Uma chave secreta 2FA é tão sensível quanto uma senha. Quem a tiver pode gerar os seus códigos.</li>
    <li>Guarde backups em um gerenciador de senhas ou em uma nota criptografada, nunca em e-mail ou chat sem proteção.</li>
    <li>Cole chaves secretas somente em ferramentas que rodam no seu navegador, como esta.</li>
</ul>
