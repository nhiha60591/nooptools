{{-- about page content (pt). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>O {{ config('app.name') }} é uma coleção de ferramentas pequenas e gratuitas para tarefas do dia a dia: formatar e validar código, converter unidades, cores e datas, codificar e decodificar dados, gerar valores de teste e organizar textos.</p>
<p>{{ config('app.name') }} (também escrito Noop Tools) é um projeto independente. Não tem afiliação com nopTools nem com nopCommerce.</p>

<h2>Feitas para não atrapalhar</h2>
<ul>
    <li><strong>Rápidas.</strong> Cada ferramenta abre na hora e atualiza enquanto você digita. Não há nada para instalar nem conta para criar.</li>
    <li><strong>Gratuitas.</strong> Todas as ferramentas são gratuitas, sem limite de uso.</li>
    <li><strong>Em vários idiomas.</strong> O site está traduzido para {{ count(config('app.supported_locales')) }} idiomas, para que mais pessoas possam usá-lo na própria língua.</li>
</ul>

<h2>Privacidade desde a concepção</h2>
<p>As ferramentas funcionam inteiramente no seu navegador. O texto, os arquivos e os valores que você insere são processados no seu próprio dispositivo e nunca são enviados aos nossos servidores. Por isso, é seguro usá-las com código, logs e outros dados que você prefere não compartilhar.</p>
<p>Usamos o Google Analytics, só com o seu consentimento quando a lei exige, para saber quais ferramentas são úteis. A <a href="{{ route('site.privacy') }}">Política de Privacidade</a> explica exatamente o que é coletado.</p>

<h2>Fale conosco</h2>
<p>Encontrou um erro, uma tradução ruim ou tem uma ideia de ferramenta nova? Queremos saber pela <a href="{{ route('site.contact') }}">página de contato</a>.</p>
