{{-- encrypt-decrypt page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Criptografar e descriptografar texto com senha</h2>
<p>Precisa enviar uma anotação, uma chave ou uma mensagem privada por um canal não confiável? Criptografe aqui com uma senha, envie o resultado e compartilhe a senha por outro meio. A outra pessoa descriptografa o texto nesta página.</p>

<h2>Como funciona?</h2>
<ul>
    <li>O texto é criptografado com AES-256-GCM, um padrão moderno que também detecta alterações.</li>
    <li>A chave é gerada a partir da sua senha com PBKDF2-SHA-256 e 250.000 iterações.</li>
    <li>Um salt e um IV aleatórios são adicionados a cada vez, então o mesmo texto gera um resultado diferente.</li>
    <li>Tudo é executado no seu navegador: nem o texto nem a senha são enviados para lugar nenhum.</li>
</ul>

<h2>Como criptografar texto</h2>
<ol>
    <li>Escolha Criptografar e digite uma senha forte.</li>
    <li>Cole seu texto no painel de entrada.</li>
    <li>Copie o texto criptografado. Para lê-lo, escolha Descriptografar, digite a mesma senha e cole o texto.</li>
</ol>
