{{-- qr-code-generator page content (pt). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Crie um QR code a partir de qualquer texto</h2>
<p>Um QR code é um código de barras quadrado que a câmera do celular consegue ler. Ao escaneá-lo, você abre um site, entra em uma rede Wi-Fi, salva um contato ou vê uma mensagem. Digite ou cole seu conteúdo e o QR code aparece na hora, pronto para baixar.</p>
<p>Os códigos são estáticos: o conteúdo fica armazenado no próprio desenho. Eles nunca expiram, não têm limite de leituras e não redirecionam as pessoas por um link de rastreamento. Tudo é feito no seu navegador, então nada do que você digita é enviado aos nossos servidores.</p>

<h2>Como usar</h2>
<ol>
    <li>Cole um link ou digite seu texto à esquerda. Para Wi-Fi, contatos e outros tipos, use um dos formatos abaixo.</li>
    <li>Escolha <strong>SVG</strong> para impressão e ferramentas de design, ou <strong>PNG</strong> para documentos, chats e sites.</li>
    <li>Defina o <strong>Tamanho (px)</strong> e a <strong>Margem</strong> ao redor do código.</li>
    <li>Personalize: escolha os formatos de <strong>Pontos</strong>, <strong>Cantos</strong> e <strong>Pontos dos cantos</strong>, selecione a <strong>Cor</strong> e o <strong>Fundo</strong> e, se quiser, adicione seu <strong>Logotipo</strong>.</li>
    <li>Clique em <strong>Baixar</strong> para salvar a imagem ou em <strong>Copiar</strong> para copiar o código SVG ou a data URL do PNG.</li>
    <li>Escaneie o código com o celular antes de imprimir ou compartilhar.</li>
</ol>

<h2>O que você pode colocar em um QR code</h2>
<p>Os celulares reconhecem estes formatos e oferecem a ação correspondente, como entrar na rede ou ligar para o número.</p>
<table>
    <thead>
        <tr><th>Tipo</th><th>Texto a inserir</th></tr>
    </thead>
    <tbody>
        <tr><td>Site</td><td><code>https://example.com</code></td></tr>
        <tr><td>Rede Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-mail</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Ligação telefônica</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Mensagem de texto</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Localização</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Cartão de contato</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Texto simples</td><td>Qualquer texto, em qualquer idioma</td></tr>
    </tbody>
</table>
<p>Para Wi-Fi, use <code>T:WPA</code> para redes WPA e WPA2, <code>T:WEP</code> para redes mais antigas ou <code>T:nopass</code> para uma rede aberta. Coloque uma barra invertida antes de qualquer <code>;</code>, <code>,</code>, <code>:</code> ou <code>\</code> no nome da rede ou na senha.</p>

<h2>Personalize seu QR code</h2>
<table>
    <thead>
        <tr><th>Opção</th><th>Escolhas</th></tr>
    </thead>
    <tbody>
        <tr><td>Pontos</td><td>Quadrado, Arredondado (pontos vizinhos se unem em formas suaves) ou Pontos (pontos redondos)</td></tr>
        <tr><td>Cantos</td><td>Quadrado, Arredondado ou Círculo para os três quadrados grandes nos cantos</td></tr>
        <tr><td>Pontos dos cantos</td><td>Quadrado, Arredondado ou Círculo para o ponto dentro de cada quadrado dos cantos</td></tr>
        <tr><td>Fundo transparente</td><td>Deixa o fundo vazio, para você colocar o código sobre o seu próprio design</td></tr>
        <tr><td>Logotipo</td><td>Uma imagem do seu dispositivo, posicionada no centro sobre uma pequena base; <strong>Tamanho do logotipo (%)</strong> define a largura dele</td></tr>
    </tbody>
</table>
<p>Quando você adiciona um logotipo, o código sempre usa correção de erros alta, para continuar legível mesmo com o logotipo cobrindo parte dele. Seu logotipo é lido no seu navegador e nunca é enviado.</p>

<h2>Níveis de correção de erros</h2>
<p>Os QR codes armazenam dados extras de recuperação, para que possam ser lidos mesmo quando parte do código está danificada ou coberta. Um nível mais alto é mais robusto, mas deixa o código mais denso.</p>
<table>
    <thead>
        <tr><th>Nível</th><th>Recupera</th><th>Ideal para</th></tr>
    </thead>
    <tbody>
        <tr><td>Baixo</td><td>Cerca de 7%</td><td>Textos longos exibidos em telas</td></tr>
        <tr><td>Médio</td><td>Cerca de 15%</td><td>A maioria dos usos</td></tr>
        <tr><td>Quartil</td><td>Cerca de 25%</td><td>Códigos impressos que podem se desgastar</td></tr>
        <tr><td>Alto</td><td>Cerca de 30%</td><td>Impressões pequenas, superfícies ásperas ou logotipo sobre o código</td></tr>
    </tbody>
</table>

<h2>Dicas para um código que sempre escaneia</h2>
<ul>
    <li>Mantenha um bom contraste: código escuro sobre fundo claro. Códigos invertidos ou claros demais falham em muitos celulares.</li>
    <li>Com fundo transparente, coloque o código sobre uma área clara e lisa, não sobre uma foto ou uma cor escura.</li>
    <li>Deixe uma margem de pelo menos 4 módulos ao redor do código. Os leitores precisam dessa zona de silêncio para encontrá-lo.</li>
    <li>Imprima com pelo menos 2 cm de largura, e maior se as pessoas forem escanear de longe.</li>
    <li>Conteúdo mais curto gera um código mais simples. Use um link curto em vez de uma URL longa com parâmetros de rastreamento.</li>
    <li>Use SVG ao imprimir em tamanho grande, para que as bordas fiquem nítidas.</li>
</ul>
