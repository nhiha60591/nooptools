{{-- contact page content (pt). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Lemos todas as mensagens. A forma mais rápida de falar com a gente é por e-mail:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>O que incluir</h2>
<ul>
    <li><strong>Relatos de erro:</strong> o endereço da ferramenta, o que você inseriu, o que esperava e o que aconteceu. Não inclua nada sensível.</li>
    <li><strong>Correções de tradução:</strong> a página, o idioma e o texto que você sugere.</li>
    <li><strong>Ideias de ferramentas:</strong> o que você quer fazer e como faz hoje.</li>
    <li><strong>Pedidos de privacidade:</strong> o e-mail da sua conta, se tiver uma, e o que você quer que façamos. Veja a <a href="{{ route('site.privacy') }}">Política de Privacidade</a> para conhecer seus direitos.</li>
</ul>

<p>Costumamos responder em poucos dias úteis. Podemos responder em inglês e usar ferramentas de tradução para responder em outros idiomas.</p>
