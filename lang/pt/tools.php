<?php

return [
    'json-formatter' => [
        'name' => 'Formatador de JSON',
        'title' => 'Formatador e Validador de JSON Online',
        'description' => 'Formate, valide, minifique e ordene JSON. Os erros mostram a linha e a coluna exatas.',
        'faq' => [
            [
                'question' => 'Meu JSON é enviado para um servidor?',
                'answer' => 'Não. A formatação e a validação são feitas inteiramente no seu navegador.',
            ],
            [
                'question' => 'Também posso minificar JSON?',
                'answer' => 'Sim. Defina o Modo como Minificar para remover todos os espaços em branco.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON inválido',
            'location' => 'linha :line, coluna :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'Visualizador de JSON',
        'title' => 'Visualizador de JSON Online - Explore JSON em Árvore',
        'description' => 'Visualize JSON como uma árvore recolhível. Pesquise chaves e valores e copie o caminho de qualquer nó.',
        'faq' => [
            [
                'question' => 'Meu JSON é enviado para um servidor?',
                'answer' => 'Não. O JSON é analisado e exibido como árvore inteiramente no seu navegador.',
            ],
            [
                'question' => 'Como obtenho o caminho de um valor?',
                'answer' => 'Clique em qualquer linha da árvore. O caminho, como $.users[0].name, aparece abaixo da árvore com um botão para copiá-lo.',
            ],
            [
                'question' => 'Ele abre arquivos grandes?',
                'answer' => 'Sim. Apenas os primeiros níveis são exibidos de início, e os níveis mais profundos são exibidos quando você os abre, então documentos grandes continuam rápidos.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON inválido',
            'location' => 'linha :line, coluna :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'Formatador de XML',
        'title' => 'Formatador e Embelezador de XML Online',
        'description' => 'Formate e valide XML com a indentação que preferir.',
        'faq' => [
            [
                'question' => 'Ele valida meu XML?',
                'answer' => 'Sim. O analisador de XML do seu navegador verifica o documento e informa o primeiro erro.',
            ],
            [
                'question' => 'Comentários e CDATA são mantidos?',
                'answer' => 'Sim. Comentários, seções CDATA e instruções de processamento são mantidos como estão.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML inválido',
        ],
    ],

    'sql-formatter' => [
        'name' => 'Formatador de SQL',
        'title' => 'Formatador e Embelezador de SQL Online',
        'description' => 'Formate consultas SQL para MySQL, PostgreSQL, SQLite, SQL Server e Oracle.',
        'faq' => [
            [
                'question' => 'Quais dialetos SQL são suportados?',
                'answer' => 'SQL padrão, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) e Oracle PL/SQL.',
            ],
            [
                'question' => 'Ele executa minha consulta?',
                'answer' => 'Não. A consulta é apenas reformatada no seu navegador e nunca é executada.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não foi possível formatar o SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'Embelezador de HTML, CSS e JS',
        'title' => 'Embelezador de HTML, CSS e JavaScript Online',
        'description' => 'Embeleze código HTML, CSS e JavaScript minificado ou bagunçado.',
        'faq' => [
            [
                'question' => 'Ele consegue desminificar código?',
                'answer' => 'Sim. Cole o código minificado e ele será reindentado em linhas legíveis.',
            ],
            [
                'question' => 'Isso altera o funcionamento do meu código?',
                'answer' => 'Não. Só os espaços em branco e as quebras de linha mudam.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'Conversor de JSON, YAML, XML e CSV',
        'title' => 'Converter JSON para YAML, XML, CSV ou TOML online',
        'description' => 'Converta dados entre JSON, YAML, XML, CSV e TOML em qualquer direção.',
        'faq' => [
            [
                'question' => 'Como os objetos aninhados são gravados no CSV?',
                'answer' => 'Cada linha deve ser um objeto. Valores aninhados são gravados como texto JSON na respectiva célula.',
            ],
            [
                'question' => 'Como o XML é mapeado para JSON?',
                'answer' => 'Atributos viram chaves iniciadas com @, elementos repetidos viram arrays e texto misto vai para #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Entrada inválida',
            'xml_unsupported' => 'A entrada em XML requer um navegador com DOMParser.',
            'csv_needs_rows' => 'A saída em CSV requer uma lista de objetos, por exemplo [{"id": 1}].',
            'row' => 'linha :row',
            'toml_needs_table' => 'A saída em TOML requer um objeto JSON no nível superior, por exemplo {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown para HTML',
        'title' => 'Conversor de Markdown para HTML com pré-visualização ao vivo',
        'description' => 'Converta Markdown no estilo GitHub para HTML e visualize o resultado.',
        'faq' => [
            [
                'question' => 'Qual variante de Markdown é usada?',
                'answer' => 'GitHub Flavored Markdown, incluindo tabelas, listas de tarefas e blocos de código delimitados.',
            ],
            [
                'question' => 'A pré-visualização é segura?',
                'answer' => 'Sim. A pré-visualização é exibida em um sandbox onde scripts não podem ser executados.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML para Markdown',
        'title' => 'Conversor de HTML para Markdown online',
        'description' => 'Converta HTML em Markdown limpo no padrão CommonMark ou GitHub Flavored Markdown no seu navegador.',
        'faq' => [
            [
                'question' => 'Qual é a diferença entre CommonMark e GFM?',
                'answer' => 'CommonMark é o padrão estrito do Markdown. O GitHub Flavored Markdown se baseia nele e adiciona tabelas, tachado e listas de tarefas. No modo CommonMark, tabelas e tachado são mantidos como HTML, o que o CommonMark permite.',
            ],
            [
                'question' => 'Scripts e estilos são convertidos?',
                'answer' => 'Não. Elementos de script, estilo e formulário são removidos, pois o Markdown não tem equivalente para eles.',
            ],
            [
                'question' => 'Posso converter Markdown de volta para HTML?',
                'answer' => 'Sim. Use o conversor de Markdown para HTML, que também mostra uma pré-visualização ao vivo.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Conversor de timestamp Unix',
        'title' => 'Conversor de timestamp Unix para data',
        'description' => 'Converta timestamps Unix em datas e datas em timestamps, em UTC e no seu fuso horário.',
        'faq' => [
            [
                'question' => 'Segundos ou milissegundos?',
                'answer' => 'Ambos. Números com 12 ou mais dígitos são lidos como milissegundos.',
            ],
            [
                'question' => 'Quais formatos de data posso inserir?',
                'answer' => 'ISO 8601, como 2026-01-31T09:00:00Z, e a maioria dos formatos de data comuns.',
            ],
        ],
        'labels' => [
            'invalid' => 'Insira um timestamp Unix ou uma data.',
            'unix_seconds' => 'Segundos Unix',
            'unix_milliseconds' => 'Unix em milissegundos',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Local (:zone)',
            'relative' => 'Relativo',
        ],
    ],

    'color-converter' => [
        'name' => 'Conversor de Cores',
        'title' => 'Conversor de Cores: HEX, RGB, HSL e OKLCH',
        'description' => 'Converta cores entre HEX, RGB, HSL e OKLCH, com transparência.',
        'faq' => [
            [
                'question' => 'Quais formatos de entrada são aceitos?',
                'answer' => 'HEX (#rgb, #rrggbb, com alfa), rgb(), hsl() e oklch() na sintaxe moderna ou com vírgulas.',
            ],
            [
                'question' => 'O que é OKLCH?',
                'answer' => 'Um espaço de cores em que mudanças iguais parecem igualmente diferentes aos olhos. É compatível com todos os navegadores modernos.',
            ],
        ],
        'labels' => [
            'invalid' => 'Cor não reconhecida. Use HEX, rgb(), hsl() ou oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Conversor de Maiúsculas e Minúsculas',
        'title' => 'Conversor de Maiúsculas e Minúsculas: camelCase, snake_case, kebab-case',
        'description' => 'Converta texto para camelCase, PascalCase, snake_case, kebab-case, Title Case e mais.',
        'faq' => [
            [
                'question' => 'Posso converter várias linhas de uma vez?',
                'answer' => 'Sim. Cada linha é convertida separadamente.',
            ],
            [
                'question' => 'Siglas são tratadas corretamente?',
                'answer' => 'Sim. "getUserByID" e "HTTPResponse" são divididos nas palavras certas.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Codificar e Decodificar Base64',
        'title' => 'Codificador e Decodificador Base64 Online',
        'description' => 'Codifique texto em Base64 ou decodifique Base64 para texto, com suporte completo a UTF-8.',
        'faq' => [
            [
                'question' => 'O que é Base64 seguro para URL?',
                'answer' => 'Usa - e _ no lugar de + e / e remove o preenchimento =, para caber em URLs.',
            ],
            [
                'question' => 'Suporta emojis e acentos?',
                'answer' => 'Sim. O texto é codificado em UTF-8 primeiro.',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 inválido, ou o resultado não é texto UTF-8.',
        ],
    ],

    'url-encoder' => [
        'name' => 'Codificar e Decodificar URL',
        'title' => 'Codificador e Decodificador de URL Online',
        'description' => 'Codifique ou decodifique URLs e valores de query string com codificação percentual.',
        'faq' => [
            [
                'question' => 'Componente de URL ou URL completa?',
                'answer' => 'Componente de URL também codifica caracteres como / ? & =. URL completa os mantém para que a URL continue funcionando.',
            ],
            [
                'question' => 'O + é decodificado como espaço?',
                'answer' => 'Sim, ao decodificar um componente de URL, como em dados de formulários HTML.',
            ],
        ],
        'labels' => [
            'invalid' => 'Codificação percentual inválida na linha :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'Decodificador JWT',
        'title' => 'Decodificador JWT: Leia as Claims do JSON Web Token',
        'description' => 'Decodifique um JSON Web Token para ler o header, o payload e a expiração.',
        'faq' => [
            [
                'question' => 'É seguro colar um token aqui?',
                'answer' => 'O token é decodificado apenas no seu navegador. Mesmo assim, evite compartilhar tokens ativos de produção.',
            ],
            [
                'question' => 'Ele verifica a assinatura?',
                'answer' => 'Não. A verificação exige a chave secreta ou a chave pública, que nunca devem sair do seu servidor.',
            ],
        ],
        'labels' => [
            'invalid' => 'Um JWT tem três partes separadas por pontos.',
            'invalid_part' => 'Não foi possível decodificar o :part.',
            'header' => 'Header',
            'payload' => 'Payload',
            'claims' => 'Claims de tempo',
            'issued_at' => 'Emitido em',
            'not_before' => 'Não antes de',
            'expires_at' => 'Expira em',
            'expired' => 'expirado',
            'not_expired' => 'ainda válido',
            'signature_note' => 'Assinatura não verificada: a verificação exige a chave secreta ou a chave pública.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'Gerador de UUID e ULID',
        'title' => 'Gerador de UUID v4, UUID v7 e ULID',
        'description' => 'Gere em massa valores UUID v4 aleatórios, UUID v7 ordenados por tempo e ULID.',
        'faq' => [
            [
                'question' => 'Qual versão devo usar?',
                'answer' => 'UUID v7 e ULID são ordenados pela data de criação, o que é ideal para chaves de banco de dados. O UUID v4 é totalmente aleatório.',
            ],
            [
                'question' => 'Eles são aleatórios o suficiente?',
                'answer' => 'Sim. Eles usam o gerador de números aleatórios criptograficamente seguro do seu navegador.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Gerador de Hash',
        'title' => 'Gerador de Hash MD5, SHA-1, SHA-256 e SHA-512',
        'description' => 'Gere hashes MD5, SHA-1, SHA-256, SHA-384 e SHA-512 de qualquer texto.',
        'faq' => [
            [
                'question' => 'Posso gerar hash de senhas com isto?',
                'answer' => 'Não armazene senhas como hashes simples. Em vez disso, use bcrypt ou Argon2 no seu servidor.',
            ],
            [
                'question' => 'O MD5 ainda é seguro?',
                'answer' => 'Apenas para checksums. MD5 e SHA-1 estão quebrados para fins de segurança.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Hashes SHA exigem uma conexão segura (HTTPS). Abra esta página via HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Contador de Palavras e Caracteres',
        'title' => 'Contador de Palavras e Contador de Caracteres Online',
        'description' => 'Conte palavras, caracteres, frases, parágrafos e tempo de leitura em qualquer idioma.',
        'faq' => [
            [
                'question' => 'Ele conta palavras em japonês ou chinês?',
                'answer' => 'Sim. As palavras são identificadas pelo segmentador de texto do seu navegador, que reconhece o idioma.',
            ],
            [
                'question' => 'Como o tempo de leitura é calculado?',
                'answer' => 'Com base em 200 palavras por minuto, arredondado para cima.',
            ],
        ],
        'labels' => [
            'words' => 'Palavras',
            'characters' => 'Caracteres',
            'characters_no_spaces' => 'Caracteres sem espaços',
            'sentences' => 'Frases',
            'paragraphs' => 'Parágrafos',
            'lines' => 'Linhas',
            'reading_time' => 'Tempo de leitura',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'Visualizador de XML',
        'title' => 'Visualizador de XML Online - Explore XML em Árvore',
        'description' => 'Veja XML como uma árvore recolhível, com atributos, busca e caminhos dos nós. Também formata e valida.',
        'faq' => [
            [
                'question' => 'Meu XML é enviado para um servidor?',
                'answer' => 'Não. O XML é analisado e exibido como árvore no seu navegador.',
            ],
            [
                'question' => 'Como os atributos são exibidos?',
                'answer' => 'Os atributos aparecem como chaves que começam com @, como @id. Texto misturado com elementos filhos aparece como #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML inválido',
        ],
    ],

    'html-viewer' => [
        'name' => 'Visualizador de HTML',
        'title' => 'Visualizador de HTML Online - Visualize e Formate HTML',
        'description' => 'Cole HTML para vê-lo renderizado e com indentação organizada. Scripts são bloqueados, então a visualização é segura.',
        'faq' => [
            [
                'question' => 'O JavaScript do meu HTML é executado?',
                'answer' => 'Não. A visualização é um frame isolado (sandbox) com scripts desativados, então o código colado não pode ser executado nem acessar esta página.',
            ],
            [
                'question' => 'Meu HTML é enviado para algum lugar?',
                'answer' => 'Não. A formatação e a visualização acontecem no seu navegador.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'Validador de CSS',
        'title' => 'Validador de CSS Online - Verifique Erros no CSS',
        'description' => 'Encontre propriedades desconhecidas, valores inválidos, seletores incorretos e chaves não fechadas, com números de linha.',
        'faq' => [
            [
                'question' => 'Como o validador decide o que é válido?',
                'answer' => 'Ele consulta o mecanismo de CSS do seu navegador. Uma propriedade ou valor que seu navegador não suporta é apontado, então os resultados seguem os navegadores modernos.',
            ],
            [
                'question' => 'Por que uma propriedade com prefixo de fornecedor é sinalizada?',
                'answer' => 'Prefixos como -moz- só funcionam em um navegador. Se o seu navegador atual não os reconhece, a propriedade é listada para que você verifique se ainda é necessária.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Seu navegador não consegue verificar CSS.',
            'missing_colon' => 'Esperado "propriedade: valor", mas foi encontrado ":text"',
            'empty_value' => '":property" não tem valor',
            'unknown_property' => 'Propriedade desconhecida ":property"',
            'unknown_vendor_property' => 'A propriedade com prefixo de fornecedor ":property" não é suportada por este navegador',
            'invalid_value' => 'Valor inválido para ":property": :value',
            'unknown_at_rule' => 'At-rule desconhecida :name',
            'missing_selector' => 'Uma regra está sem seletor',
            'invalid_selector' => 'Seletor inválido ":selector"',
            'unexpected_brace' => '"}" inesperado sem bloco aberto',
            'unexpected_text' => 'Texto inesperado ":text"',
            'unclosed_block' => 'O bloco aberto aqui nunca é fechado',
            'valid' => 'Nenhum erro encontrado.',
            'summary' => ':rules regras e :declarations declarações verificadas.',
            'found' => 'Foram encontrados :count problemas',
            'line' => 'Linha :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel para tabela HTML',
        'title' => 'Conversor de Excel para tabela HTML online',
        'description' => 'Cole células do Excel ou do Google Sheets, ou CSV, e obtenha uma tabela HTML limpa com pré-visualização ao vivo.',
        'faq' => [
            [
                'question' => 'Posso enviar um arquivo .xlsx?',
                'answer' => 'Não diretamente. Selecione as células no Excel, copie e cole aqui. Você também pode abrir um arquivo CSV.',
            ],
            [
                'question' => 'O HTML é escapado?',
                'answer' => 'Sim. Caracteres como < e & nas suas células são escapados, então a tabela mostra exatamente o que você colou.',
            ],
        ],
        'labels' => [
            'empty' => 'Nenhuma linha encontrada',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Conversor de bases numéricas',
        'title' => 'Conversor de hexadecimal para decimal, decimal para hexadecimal e binário',
        'description' => 'Converta números entre decimal, hexadecimal, binário e octal. Funciona com números muito grandes e negativos.',
        'faq' => [
            [
                'question' => 'Como ele sabe qual base eu digitei?',
                'answer' => 'Use um prefixo: 0x para hexadecimal, 0b para binário, 0o para octal. Sem prefixo, apenas dígitos significam decimal e letras de A a F significam hexadecimal. Você também pode escolher a base em De.',
            ],
            [
                'question' => 'Existe limite de tamanho?',
                'answer' => 'Não há limite prático. Os números são tratados como inteiros grandes, então todos os dígitos são mantidos.',
            ],
        ],
        'labels' => [
            'invalid' => 'Número inválido: :value',
            'decimal' => 'Decimal',
            'hex' => 'Hexadecimal',
            'binary' => 'Binário',
            'octal' => 'Octal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Conversor de REM para PX',
        'title' => 'Conversor de REM para PX e de PX para REM',
        'description' => 'Converta rem para px e px para rem com qualquer tamanho de fonte base. Funciona com valores individuais e blocos inteiros de CSS.',
        'faq' => [
            [
                'question' => 'Qual tamanho de fonte base devo usar?',
                'answer' => 'Os navegadores usam 16px por padrão, então 1rem = 16px. Altere se o seu site definir outro tamanho de fonte no elemento html.',
            ],
            [
                'question' => 'Posso colar CSS?',
                'answer' => 'Sim. Todos os valores em rem (ou em px, ao converter no sentido inverso) no texto são convertidos e o resto é mantido.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'O tamanho de fonte base deve ser maior que 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Gerador de tons de cores',
        'title' => 'Gerador de tons, matizes claros e escuros de cores a partir de HEX',
        'description' => 'Crie tons claros, escuros e acinzentados de qualquer cor HEX, RGB ou HSL em passos de 10%. Clique em uma amostra para copiá-la.',
        'faq' => [
            [
                'question' => 'Qual é a diferença entre tons claros, escuros e acinzentados?',
                'answer' => 'Um tom claro adiciona branco, um tom escuro adiciona preto e um tom acinzentado adiciona cinza. Cada linha vai da sua cor até a mistura pura em passos de 10%.',
            ],
            [
                'question' => 'Quais formatos de cor posso inserir?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() e oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Cor inválida. Tente #3b82f6, rgb(59 130 246) ou hsl(217 91% 60%).',
            'tints' => 'Tons claros',
            'shades' => 'Tons escuros',
            'tones' => 'Tons',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Imagem para Base64',
        'title' => 'Conversor de imagem para Base64 online',
        'description' => 'Transforme uma imagem em data URL Base64, background CSS, tag img HTML ou Markdown. Funciona offline.',
        'faq' => [
            [
                'question' => 'Minha imagem é enviada para algum servidor?',
                'answer' => 'Não. O arquivo é lido pelo seu navegador e nunca sai do seu dispositivo.',
            ],
            [
                'question' => 'Quando devo incorporar uma imagem em Base64?',
                'answer' => 'Para ícones e imagens pequenas, para economizar uma requisição. O Base64 fica cerca de um terço maior que o arquivo, então continue usando arquivos normais para imagens grandes.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não foi possível ler este arquivo como imagem',
        ],
    ],

    'background-remover' => [
        'name' => 'Removedor de Fundo',
        'title' => 'Remover Fundo de Imagem Online e Grátis',
        'description' => 'Remova o fundo de uma foto em segundos. Obtenha um PNG transparente ou coloque o objeto em uma cor sólida.',
        'faq' => [
            [
                'question' => 'Minha imagem é enviada para um servidor?',
                'answer' => 'Somente no método de IA. Imagens com fundo liso de uma só cor, como a maioria dos logotipos e ícones, são processadas no seu navegador e nunca saem do seu dispositivo. Fotos são enviadas por HTTPS para o nosso servidor para o modelo de IA e excluídas em até uma hora. Elas nunca são compartilhadas nem usadas para qualquer outra finalidade.',
            ],
            [
                'question' => 'O que fazem Automático, IA e Fundo sólido?',
                'answer' => 'Fundo sólido remove uma cor de fundo uniforme com bordas suaves, o que dá o resultado mais nítido para logotipos, ícones e gráficos. IA encontra o objeto em uma foto. Automático usa Fundo sólido quando as bordas da sua imagem são de uma só cor e IA nos demais casos. Aumente a tolerância de cor se sobrar parte do fundo e diminua se partes do objeto sumirem.',
            ],
            [
                'question' => 'Quais imagens funcionam melhor?',
                'answer' => 'Fotos com um único objeto bem definido, como uma pessoa, um produto ou um animal de estimação, sobre um fundo que se destaque dele. Cabelos finos e objetos transparentes podem precisar de um retoque rápido.',
            ],
            [
                'question' => 'Quais formatos e tamanhos são compatíveis?',
                'answer' => 'Imagens PNG, JPG e WebP de até 20 MB e 6000 × 6000 pixels. O resultado é sempre um PNG, do mesmo tamanho da sua imagem.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Use uma imagem PNG, JPG ou WebP de até 20 MB e 6000 × 6000 pixels',
            'rate_limited' => 'Muitas imagens em pouco tempo. Aguarde um minuto e tente novamente',
            'timeout' => 'Isso está demorando demais. Tente novamente ou use uma imagem menor',
            'failed' => 'Não foi possível remover o fundo desta imagem. Tente outra',
            'network' => 'Não foi possível conectar ao servidor. Verifique sua conexão e tente novamente',
            'method_solid' => 'Fundo sólido · no seu navegador',
            'method_ai' => 'IA',
        ],
    ],

    'image-compressor' => [
        'name' => 'Compressor de imagens',
        'title' => 'Compactar imagens online - Reduza o tamanho de arquivos JPG, PNG e WebP',
        'description' => 'Reduza o tamanho de imagens JPG, PNG e WebP no navegador. Escolha a qualidade e veja quanto espaço você economiza. Nada é enviado.',
        'faq' => [
            [
                'question' => 'Minha imagem é enviada para algum servidor?',
                'answer' => 'Não. A imagem é compactada no seu navegador e nunca sai do seu dispositivo.',
            ],
            [
                'question' => 'O que o modo Inteligente faz?',
                'answer' => 'Ele mantém fotos JPG como JPG e salva todo o resto, como capturas de tela e gráficos em PNG, como WebP. O WebP é bem menor que o PNG e mantém a transparência.',
            ],
            [
                'question' => 'Qual qualidade devo usar?',
                'answer' => 'De 70% a 80% é um bom equilíbrio para fotos na web: o arquivo fica bem menor e a diferença é difícil de notar. Use um valor menor para miniaturas e maior para imagens que serão ampliadas.',
            ],
            [
                'question' => 'Por que minha imagem não ficou menor?',
                'answer' => 'Ela já está bem compactada. Quando compactar de novo não economizaria espaço, você recebe o original de volta.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Seu navegador não consegue abrir esta imagem. Tente um arquivo PNG, JPG, GIF ou WebP',
            'size_change' => 'era :from (:percent)',
            'already_small' => 'já bem compactada, original mantido',
        ],
    ],

    'image-resizer' => [
        'name' => 'Redimensionador de imagens',
        'title' => 'Redimensionar imagens online - Altere largura e altura em pixels',
        'description' => 'Redimensione uma imagem JPG, PNG ou WebP para uma largura e altura exatas em pixels, mantendo as proporções se quiser. Funciona no seu navegador.',
        'faq' => [
            [
                'question' => 'Como mantenho as proporções?',
                'answer' => 'Informe apenas a largura ou apenas a altura e deixe a outra em 0. O valor é calculado para você. Com os dois preenchidos e a opção Manter proporções marcada, a imagem se ajusta dentro desse tamanho.',
            ],
            [
                'question' => 'Posso aumentar uma imagem?',
                'answer' => 'Sim, até 10.000 pixels em cada lado. Ampliar não adiciona detalhes, então uma imagem pequena ficará mais suave.',
            ],
            [
                'question' => 'Qual formato eu recebo?',
                'answer' => 'O mesmo da sua imagem: JPG continua JPG, PNG continua PNG e WebP continua WebP. Outros formatos, como GIF, são salvos como PNG.',
            ],
            [
                'question' => 'Minha imagem é enviada para algum servidor?',
                'answer' => 'Não. Ela é redimensionada no seu navegador e nunca sai do seu dispositivo.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Seu navegador não consegue abrir esta imagem. Tente um arquivo PNG, JPG, GIF ou WebP',
            'size_required' => 'Informe uma largura, uma altura ou ambas',
            'too_large' => 'O resultado pode ter no máximo :max pixels em cada lado',
            'original_size' => 'era :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Conversor de imagens',
        'title' => 'Conversor de imagens - Converta PNG, JPG e WebP online',
        'description' => 'Converta imagens entre PNG, JPG e WebP no navegador: WebP para PNG, PNG para JPG, JPG para WebP e mais. Nada é enviado.',
        'faq' => [
            [
                'question' => 'Quais formatos posso converter?',
                'answer' => 'Qualquer imagem que o seu navegador consiga abrir, incluindo PNG, JPG, GIF, WebP, SVG, BMP e AVIF, para PNG, JPG ou WebP.',
            ],
            [
                'question' => 'O que acontece com a transparência?',
                'answer' => 'PNG e WebP a mantêm. O JPG não consegue armazenar transparência, então as áreas transparentes são preenchidas com a cor de fundo que você escolher.',
            ],
            [
                'question' => 'O que a Qualidade altera?',
                'answer' => 'O nível de compressão de JPG e WebP. Qualidade menor gera um arquivo menor. O PNG não tem perdas, então a qualidade não se aplica a ele.',
            ],
            [
                'question' => 'GIFs animados são compatíveis?',
                'answer' => 'Apenas o primeiro quadro é convertido.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Seu navegador não consegue abrir esta imagem. Tente um arquivo PNG, JPG, GIF ou WebP',
            'format_unsupported' => 'seu navegador não consegue salvar este formato, salvo como PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Girar e Espelhar Imagem',
        'title' => 'Girar Imagem Online - Girar 90° e Espelhar Imagens',
        'description' => 'Gire uma imagem em 90°, 180° ou 270° e espelhe na horizontal ou na vertical. Funciona no seu navegador, nada é enviado.',
        'faq' => [
            [
                'question' => 'Por que minha foto está de lado?',
                'answer' => 'Os celulares guardam a orientação em que foram segurados separadamente da imagem, e alguns aplicativos a ignoram. Gire a foto aqui e baixe para corrigir de vez.',
            ],
            [
                'question' => 'Como espelhar uma imagem?',
                'answer' => 'Ative Espelhar na horizontal para trocar esquerda e direita, como em um espelho. Espelhar na vertical vira a imagem de cabeça para baixo.',
            ],
            [
                'question' => 'Girar reduz a qualidade?',
                'answer' => 'Imagens PNG mantêm todos os pixels. JPG e WebP são salvos novamente em alta qualidade, então a diferença é muito difícil de notar.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Seu navegador não consegue abrir esta imagem. Tente um arquivo PNG, JPG, GIF ou WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 para imagem',
        'title' => 'Decodificador de Base64 para imagem online',
        'description' => 'Cole Base64 ou uma data URL para visualizar a imagem, ver o tamanho dela e baixá-la como arquivo.',
        'faq' => [
            [
                'question' => 'Preciso do prefixo data:image/...?',
                'answer' => 'Não. Base64 puro também funciona. O tipo da imagem é detectado pelos primeiros bytes do arquivo.',
            ],
            [
                'question' => 'Quais formatos são compatíveis?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO e AVIF, desde que seu navegador consiga exibi-los.',
            ],
        ],
        'labels' => [
            'invalid' => 'Este não é um Base64 válido',
            'not_image' => 'Este Base64 não contém uma imagem que seu navegador consiga exibir',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binário para texto',
        'title' => 'Conversor de binário para texto e ASCII online',
        'description' => 'Converta códigos ASCII em binário, hexadecimal, octal ou decimal para texto e vice-versa. Suporta UTF-8 e emojis.',
        'faq' => [
            [
                'question' => 'O que o formato Decimal faz?',
                'answer' => 'Ele lê e escreve códigos de caracteres, como 72 105 para "Hi". São os códigos ASCII para texto em inglês e code points Unicode para todo o resto.',
            ],
            [
                'question' => 'Preciso de espaços entre os bytes?',
                'answer' => 'Não. Uma sequência longa como 0100100001101001 é dividida automaticamente em bytes de 8 bits.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" não é válido para este formato',
            'byte_range' => '":token" é maior que um byte (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Criptografar e descriptografar texto',
        'title' => 'Criptografar e descriptografar texto online com AES-256',
        'description' => 'Criptografe texto com uma senha usando AES-256-GCM e depois descriptografe com a mesma senha.',
        'faq' => [
            [
                'question' => 'Quão forte é a criptografia?',
                'answer' => 'Ela usa AES-256-GCM. A chave é gerada a partir da sua senha com PBKDF2-SHA-256, 250.000 iterações e um salt aleatório, então uma senha longa é o que mais importa.',
            ],
            [
                'question' => 'Por que o resultado é diferente a cada vez?',
                'answer' => 'Um novo salt e IV aleatórios são usados a cada vez, então o mesmo texto nunca gera o mesmo resultado criptografado. Qualquer um dos resultados pode ser descriptografado.',
            ],
            [
                'question' => 'Posso descriptografar texto gerado por outras ferramentas?',
                'answer' => 'Apenas texto gerado por esta ferramenta. Outras ferramentas usam formatos diferentes.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Seu navegador não suporta criptografia aqui. Use uma página segura (https).',
            'password_required' => 'Digite uma senha',
            'invalid' => 'Este não é um texto criptografado por esta ferramenta',
            'wrong_password' => 'Senha incorreta ou o texto foi alterado',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Gerador de Emojis Aleatórios',
        'title' => 'Gerador de Emojis Aleatórios - Escolha Emojis Aleatórios',
        'description' => 'Gere emojis aleatórios de todas as categorias ou só de carinhas, animais, comidas, bandeiras e muito mais.',
        'faq' => [
            [
                'question' => 'Os emojis são realmente aleatórios?',
                'answer' => 'Sim. Eles usam o gerador de números aleatórios seguro do seu navegador.',
            ],
            [
                'question' => 'Por que alguns emojis aparecem diferentes?',
                'answer' => 'Cada sistema desenha os emojis com sua própria fonte, por isso eles ficam um pouco diferentes no Apple, Android e Windows.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Gerador de código 2FA',
        'title' => 'Gerador de código 2FA - Obtenha códigos 2FA a partir de uma chave secreta (TOTP)',
        'description' => 'Cole uma chave secreta 2FA ou um link otpauth:// e obtenha o código atual de verificação em duas etapas com 6 dígitos. Os códigos são gerados no seu navegador e atualizados automaticamente.',
        'faq' => [
            [
                'question' => 'Minha chave secreta 2FA é enviada para algum lugar?',
                'answer' => 'Não. Os códigos são calculados no seu navegador com a Web Crypto API. Sua chave secreta nunca é enviada aos nossos servidores nem armazenada.',
            ],
            [
                'question' => 'Onde encontro minha chave secreta 2FA?',
                'answer' => 'Ao ativar a autenticação em duas etapas, a maioria dos sites mostra um QR code com um link "não consegue escanear?" que revela a chave, uma sequência de letras de A a Z e dígitos de 2 a 7.',
            ],
            [
                'question' => 'Por que meu código é recusado?',
                'answer' => 'Os códigos dependem do horário, então verifique se o relógio do seu dispositivo está correto. Verifique também os dígitos, o período e o algoritmo caso o site use configurações fora do padrão.',
            ],
            [
                'question' => 'Posso usar para várias contas?',
                'answer' => 'Sim. Coloque cada chave secreta ou link otpauth:// em uma linha separada para ver todos os códigos de uma vez.',
            ],
            [
                'question' => 'Devo usar isto em vez de um aplicativo autenticador?',
                'answer' => 'Use para testar uma chave secreta, configurar uma conta ou obter um código quando o celular não estiver por perto. Para logins do dia a dia, mantenha suas chaves em um aplicativo autenticador ou gerenciador de senhas.',
            ],
        ],
        'labels' => [
            'empty' => 'Cole uma chave secreta 2FA ou um link otpauth:// à esquerda para ver o código.',
            'next' => 'Próximo:',
            'refreshes' => 'Novo código em :seconds segundos',
            'invalid_secret' => 'Chave secreta 2FA inválida: :value. Use letras de A a Z e dígitos de 2 a 7.',
            'invalid_uri' => 'Não foi possível ler este link otpauth://.',
            'hotp_unsupported' => 'Somente códigos baseados em tempo (otpauth://totp) são compatíveis.',
            'needs_https' => 'Seu navegador só permite esta ferramenta em uma página segura (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Gerador de QR Code',
        'title' => 'Gerador de QR Code Grátis - Crie QR Codes em SVG ou PNG',
        'description' => 'Transforme um link, texto, login de Wi-Fi ou cartão de contato em um QR code. Escolha as cores, o tamanho e a correção de erros e baixe em SVG ou PNG. Sem cadastro, sem marca d\'água.',
        'faq' => [
            [
                'question' => 'Esses QR codes expiram?',
                'answer' => 'Não. O texto fica armazenado no próprio QR code, não em um servidor, então ele funciona enquanto o conteúdo for válido. Não há redirecionamento de rastreamento que possa ser desativado.',
            ],
            [
                'question' => 'Devo baixar em SVG ou PNG?',
                'answer' => 'SVG é uma imagem vetorial que continua nítida em qualquer tamanho, ideal para impressão e ferramentas de design. PNG é uma imagem em pixels que funciona em qualquer lugar, como documentos, chats e sites.',
            ],
            [
                'question' => 'Qual nível de correção de erros devo escolher?',
                'answer' => 'O nível Médio serve para a maioria dos usos. Escolha Alto se o código for impresso em tamanho pequeno, puder sujar ou tiver um logo por cima. O nível Baixo gera o menor código para textos longos exibidos em uma tela.',
            ],
            [
                'question' => 'Quanto texto cabe em um QR code?',
                'answer' => 'Até 2.953 bytes de texto no nível Baixo, ou 7.089 dígitos. Quanto mais conteúdo, mais denso fica o código e mais difícil de escanear, então mantenha os links curtos.',
            ],
            [
                'question' => 'Posso mudar as cores?',
                'answer' => 'Sim. Informe qualquer cor HEX, mas mantenha o código escuro sobre um fundo claro, com forte contraste. Muitos leitores não conseguem ler códigos claros sobre fundo escuro.',
            ],
            [
                'question' => 'Meu texto é enviado para algum lugar?',
                'answer' => 'Não. O QR code é gerado no seu navegador, então o texto, incluindo senhas de Wi-Fi, nunca chega aos nossos servidores.',
            ],
            [
                'question' => 'Posso adicionar meu logotipo?',
                'answer' => 'Sim. Clique em Abrir arquivo ao lado de Logotipo e escolha uma imagem. Ela é colocada no centro do código, e o código passa para a correção de erros Alta para continuar sendo lido. Mantenha o tamanho do logotipo em 30% ou menos e teste o código com o seu celular.',
            ],
        ],
        'labels' => [
            'details' => 'Versão :version · :modules × :modules módulos',
            'too_long' => 'Este texto é longo demais para um QR code. Neste nível de correção de erros, o limite é de :limit bytes. Reduza o texto ou escolha um nível mais baixo.',
            'invalid_color' => '":value" não é uma cor válida. Use um código HEX, como #000000.',
            'logo_level' => 'Correção de erros alta (logotipo)',
            'invalid_logo' => 'O logotipo deve ser um arquivo de imagem, como PNG, JPG ou SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Gerador de QR Code Bancário do Vietnã',
        'title' => 'Gerador de QR Code Bancário do Vietnã - Crie um QR Code de transferência bancária (estático ou dinâmico)',
        'description' => 'Crie um QR code de transferência bancária que qualquer app bancário vietnamita consegue ler. Escolha o banco, informe o número da conta e adicione o valor e uma descrição da transferência para gerar um QR code dinâmico.',
        'faq' => [
            [
                'question' => 'Qual é a diferença entre um QR code estático e um dinâmico?',
                'answer' => 'Um QR code estático contém apenas o seu banco e o número da conta, então quem paga digita o valor. Imprima uma vez e use para todos os pagamentos. Um QR code dinâmico também contém o valor, então quem paga só precisa confirmar a transferência. Crie um novo para cada pedido ou fatura.',
            ],
            [
                'question' => 'Quais apps conseguem ler o código?',
                'answer' => 'Todos os apps bancários do Vietnã que oferecem suporte a transferências NAPAS 247, incluindo Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB e VPBank, além de carteiras digitais como MoMo e ZaloPay.',
            ],
            [
                'question' => 'Um QR code dinâmico expira?',
                'answer' => 'Não. "Dinâmico" aqui significa que o código inclui o valor, e não que ele fica armazenado online. Os dados estão no próprio código, então ele funciona enquanto a conta estiver aberta.',
            ],
            [
                'question' => 'Por que os acentos foram removidos da minha descrição da transferência?',
                'answer' => 'Os bancos só aceitam letras sem acento, números e espaços na descrição da transferência, então "Thanh toán" vira "Thanh toan". A descrição pode ter até 50 caracteres.',
            ],
            [
                'question' => 'Preciso informar o nome do titular da conta?',
                'answer' => 'Não. O app bancário de quem paga busca o nome a partir do banco e do número da conta e o exibe antes de confirmar a transferência, para que a pessoa possa conferir.',
            ],
            [
                'question' => 'Meus dados bancários são enviados para algum lugar?',
                'answer' => 'Não. O QR code é gerado no seu navegador, então o número da conta, o valor e a descrição nunca chegam aos nossos servidores.',
            ],
            [
                'question' => 'Para que serve o ID da transação?',
                'answer' => 'Use para o número de um pedido, fatura ou reserva, para conciliar cada pagamento. Ele é guardado no campo de referência do QR code e também adicionado ao início da descrição da transferência, porque a maioria dos bancos mostra apenas a descrição no extrato. Use somente letras e números, com até 25 caracteres.',
            ],
        ],
        'labels' => [
            'hint_account' => 'O número da sua conta no app do banco, sem espaços. Não é o número do cartão.',
            'hint_type_static' => 'Contém apenas a sua conta. Quem paga digita o valor, então você pode imprimir uma vez e reutilizar.',
            'hint_type_dynamic' => 'Inclui o valor, então quem paga só confirma. Crie um novo código para cada pagamento.',
            'hint_transaction_id' => 'Um número de pedido ou fatura, para conciliar o pagamento. Ele é adicionado ao início da descrição da transferência.',
            'hint_note' => 'Aparece na transferência. Os acentos são removidos automaticamente.',
            'placeholder_account' => 'ex.: 0123456789',
            'placeholder_amount' => 'ex.: 250000',
            'placeholder_transaction_id' => 'ex.: DH1024',
            'placeholder_note' => 'ex.: Pagamento do pedido',
            'any_amount' => 'Valor informado por quem paga',
            'invalid_account' => 'Informe um número de conta válido: até 19 letras ou números.',
            'invalid_bank' => 'Escolha um banco da lista.',
            'invalid_amount' => 'Informe um valor para o QR code dinâmico ou escolha Estático para que quem paga digite o valor.',
            'note_too_long' => 'O ID da transação e a descrição da transferência juntos podem ter no máximo :max caracteres.',
            'invalid_transaction_id' => 'O ID da transação só pode conter letras e números, com até :max caracteres.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Número por Extenso',
        'title' => 'Conversor de Número por Extenso Online',
        'description' => 'Escreva números por extenso em inglês, espanhol, vietnamita ou japonês, incluindo decimais.',
        'faq' => [
            [
                'question' => 'Qual o tamanho máximo do número?',
                'answer' => 'Até 30 dígitos, com qualquer quantidade de casas decimais.',
            ],
            [
                'question' => 'Como os decimais são lidos?',
                'answer' => 'Dígito por dígito após o separador decimal, como "three point one four" para 3.14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não é um número: :value',
            'too_large' => 'Os números podem ter no máximo :digits dígitos',
        ],
    ],

    'toml-validator' => [
        'name' => 'Validador de TOML',
        'title' => 'Validador de TOML Online - Verifique a Sintaxe TOML',
        'description' => 'Verifique arquivos TOML como Cargo.toml ou pyproject.toml em busca de erros de sintaxe, com a linha e a coluna exatas.',
        'faq' => [
            [
                'question' => 'Qual versão do TOML é suportada?',
                'answer' => 'TOML 1.0, a versão atual usada pelo Cargo, Poetry, uv e pela maioria das outras ferramentas.',
            ],
            [
                'question' => 'Meu arquivo é enviado para algum servidor?',
                'answer' => 'Não. O arquivo é analisado no seu navegador.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML inválido',
            'location' => 'linha :line, coluna :column',
            'valid' => 'TOML válido.',
            'summary' => ':tables tabelas e :keys chaves.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Validador de JavaScript',
        'title' => 'Validador de JavaScript Online - Verifique a Sintaxe JS',
        'description' => 'Encontre erros de sintaxe em JavaScript com a linha e a coluna exatas. Seu código é apenas analisado, nunca executado.',
        'faq' => [
            [
                'question' => 'Meu código é executado?',
                'answer' => 'Não. Ele é apenas analisado com o parser acorn, então nada nele é executado.',
            ],
            [
                'question' => 'Ele verifica bugs ou estilo?',
                'answer' => 'Não. Ele verifica apenas a sintaxe: chaves, vírgulas, palavras-chave e assim por diante. Um linter como o ESLint encontra bugs e problemas de estilo.',
            ],
        ],
        'labels' => [
            'invalid' => 'JavaScript inválido',
            'location' => 'linha :line, coluna :column',
            'valid' => 'Nenhum erro de sintaxe encontrado.',
            'summary' => 'Analisado como :type com :statements instruções de nível superior.',
            'module' => 'um módulo',
            'script' => 'um script',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Formatador de Lua',
        'title' => 'Formatador e Embelezador de Lua Online',
        'description' => 'Formate código Lua com indentação e espaçamento consistentes. Usa o StyLua, o popular formatador de Lua.',
        'faq' => [
            [
                'question' => 'Quais versões do Lua são compatíveis?',
                'answer' => 'Lua 5.1 a 5.4 e Luau (Roblox).',
            ],
            [
                'question' => 'Meu código é enviado para algum servidor?',
                'answer' => 'Não. O StyLua roda no seu navegador como WebAssembly, então o código fica no seu dispositivo.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não foi possível formatar o Lua',
            'location' => 'linha :line, coluna :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Conversor de JSON para JSONL',
        'title' => 'Conversor de JSON para JSONL (JSON Lines) Online',
        'description' => 'Transforme um array JSON em JSON Lines, um objeto por linha, ou converta JSONL de volta em um array JSON.',
        'faq' => [
            [
                'question' => 'O que é JSONL?',
                'answer' => 'JSON Lines é um formato de texto com um valor JSON por linha. É usado em logs, exportações de dados e datasets de machine learning porque pode ser lido linha por linha.',
            ],
            [
                'question' => 'E se meu JSON não for um array?',
                'answer' => 'Um único objeto vira uma única linha.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON inválido',
            'location' => 'linha :line, coluna :column',
            'invalid_line' => 'JSON inválido na linha :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Conversor de TOML para JSON',
        'title' => 'Conversor de TOML para JSON Online',
        'description' => 'Converta arquivos de configuração TOML para JSON. Tabelas, arrays de tabelas e datas são todos suportados.',
        'faq' => [
            [
                'question' => 'Como as datas do TOML são convertidas?',
                'answer' => 'Datas e horas viram strings ISO 8601, porque o JSON não tem tipo de data.',
            ],
            [
                'question' => 'Meu arquivo é enviado para algum servidor?',
                'answer' => 'Não. A conversão é feita no seu navegador.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML inválido',
            'location' => 'linha :line, coluna :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Conversor de JSON para TOML',
        'title' => 'Conversor de JSON para TOML Online',
        'description' => 'Converta JSON para TOML para arquivos de configuração. Objetos aninhados viram tabelas.',
        'faq' => [
            [
                'question' => 'O que acontece com os valores null?',
                'answer' => 'O TOML não tem null, então chaves com valores null são omitidas.',
            ],
            [
                'question' => 'Por que o JSON precisa ser um objeto?',
                'answer' => 'Um documento TOML é sempre uma tabela de chaves, então o nível superior do JSON precisa ser um objeto, e não um array ou um valor único.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON inválido',
            'location' => 'linha :line, coluna :column',
            'needs_object' => 'O nível superior precisa ser um objeto JSON, por exemplo {"name": "app"}.',
            'cannot_convert' => 'Não foi possível converter para TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Conversor de HTML para JSX',
        'title' => 'Conversor de HTML para JSX para React',
        'description' => 'Converta HTML em JSX para React: className, htmlFor, objetos de estilo, atributos em camelCase e tags autofechadas.',
        'faq' => [
            [
                'question' => 'O que é alterado?',
                'answer' => 'class vira className, for vira htmlFor, estilos inline viram objetos, atributos como tabindex passam para camelCase, tags vazias são autofechadas e comentários viram comentários JSX.',
            ],
            [
                'question' => 'O HTML é executado?',
                'answer' => 'Não. Ele é analisado em um template inerte, então scripts e manipuladores de eventos nunca são executados.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Gerador de Tabelas Markdown',
        'title' => 'Gerador de Tabelas Markdown a partir de Excel ou CSV',
        'description' => 'Cole células do Excel, Google Sheets ou CSV e obtenha uma tabela Markdown bem alinhada.',
        'faq' => [
            [
                'question' => 'Onde a tabela funciona?',
                'answer' => 'No GitHub, GitLab, Notion, Obsidian e em qualquer lugar que suporte tabelas Markdown no estilo GitHub.',
            ],
            [
                'question' => 'E o caractere | nas minhas células?',
                'answer' => 'Ele é escapado como \\| para não quebrar a tabela.',
            ],
        ],
        'labels' => [
            'empty' => 'Nenhuma linha encontrada',
            'column' => 'Coluna :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Gerador de Tabelas LaTeX',
        'title' => 'Gerador de Tabelas LaTeX a partir de Excel ou CSV',
        'description' => 'Cole células de uma planilha ou CSV e obtenha um tabular LaTeX, com caracteres especiais escapados.',
        'faq' => [
            [
                'question' => 'Os caracteres especiais são tratados?',
                'answer' => 'Sim. Caracteres como &, %, $, # e _ são escapados para que a tabela compile.',
            ],
            [
                'question' => 'Posso remover as bordas?',
                'answer' => 'Sim. Desative Bordas para uma tabela limpa com uma linha abaixo do cabeçalho.',
            ],
        ],
        'labels' => [
            'empty' => 'Nenhuma linha encontrada',
            'caption' => 'Legenda da tabela',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Conversor de Polegadas para Pixels',
        'title' => 'Conversor de Polegadas para Pixels (e Pixels para Polegadas)',
        'description' => 'Converta polegadas em pixels e vice-versa com qualquer DPI, para telas, impressão e tamanhos de imagem.',
        'faq' => [
            [
                'question' => 'Qual DPI devo usar?',
                'answer' => '96 para CSS e a maioria das telas, 72 para Macs antigos e algumas ferramentas de design, e 300 para impressão.',
            ],
            [
                'question' => 'Posso converter vários valores?',
                'answer' => 'Sim. Digite um valor por linha.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'O DPI deve ser maior que 0',
            'invalid' => 'Não é um número: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Conversor de Números Romanos',
        'title' => 'Conversor de Números Romanos e de Datas para Tatuagens',
        'description' => 'Converta números em algarismos romanos e vice-versa, e transforme datas em números romanos para tatuagens e gravações.',
        'faq' => [
            [
                'question' => 'Como escrevo uma data em números romanos?',
                'answer' => 'Digite-a com pontos, barras ou hifens, como 25.12.2020. Cada parte é convertida e os separadores são mantidos: XXV.XII.MMXX.',
            ],
            [
                'question' => 'Qual é o maior número?',
                'answer' => '3999 (MMMCMXCIX), o maior número em algarismos romanos padrão.',
            ],
        ],
        'labels' => [
            'range' => ':value está fora do intervalo. Os algarismos romanos vão de 1 a 3999.',
            'invalid' => 'Não é um número nem um algarismo romano: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Calculadora de Velocidade de Reprodução',
        'title' => 'Calculadora de Velocidade de Reprodução para Vídeos e Podcasts',
        'description' => 'Descubra quanto tempo dura um vídeo, curso ou podcast em 1,25×, 1,5×, 2× ou qualquer outra velocidade.',
        'faq' => [
            [
                'question' => 'Quais formatos de tempo posso digitar?',
                'answer' => '1:23:45, 23:45, um número de segundos ou 1h 20m 30s.',
            ],
            [
                'question' => 'Posso somar uma playlist?',
                'answer' => 'Digite uma duração por linha para ver cada uma na nova velocidade.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não é uma duração: :value',
            'saves' => 'economiza :time',
            'adds' => 'acrescenta :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'String JSON Multilinha',
        'title' => 'Conversor de String JSON Multilinha - Escapar Texto para JSON',
        'description' => 'Transforme texto com várias linhas em uma string JSON com \\n e aspas escapadas, ou transforme uma string JSON de volta em texto.',
        'faq' => [
            [
                'question' => 'Por que strings JSON não podem ter várias linhas?',
                'answer' => 'O JSON não permite quebras de linha literais em strings. Elas devem ser escritas como \\n, e as aspas como \\".',
            ],
            [
                'question' => 'Posso converter de volta?',
                'answer' => 'Sim. Escolha Decodificar ou clique em Inverter para transformar uma string JSON de volta em texto normal.',
            ],
        ],
        'labels' => [
            'invalid' => 'Esta não é uma string JSON válida',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Várias Linhas para Uma Linha',
        'title' => 'Conversor de Várias Linhas para Uma Linha - Juntar Linhas Online',
        'description' => 'Junte várias linhas em uma só com espaço, vírgula ou qualquer separador.',
        'faq' => [
            [
                'question' => 'Posso criar uma lista separada por vírgulas?',
                'answer' => 'Sim. Escolha Vírgula ou Vírgula + espaço como separador.',
            ],
            [
                'question' => 'O que faz a opção Aparar linhas?',
                'answer' => 'Ela remove os espaços no início e no fim de cada linha e descarta as linhas em branco.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Gerador de Letras Pequenas',
        'title' => 'Gerador de Letras Pequenas - Texto ᴍɪɴúsᴄᴜʟᴏ, Sobrescrito e Subscrito',
        'description' => 'Crie letras pequenas com versaletes, sobrescrito e subscrito para colar em qualquer lugar.',
        'faq' => [
            [
                'question' => 'Por que algumas letras continuam normais?',
                'answer' => 'O Unicode não tem uma versão pequena de todas as letras, principalmente em subscrito. Essas letras são mantidas como estão.',
            ],
            [
                'question' => 'Onde posso usar?',
                'answer' => 'Em bios de redes sociais, nomes de usuário, chats e documentos. É texto Unicode simples, não uma fonte.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Versalete',
            'superscript' => 'Sobrescrito',
            'subscript' => 'Subscrito',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Gerador de Texto Vertical',
        'title' => 'Gerador de Texto Vertical - Escreva de Cima para Baixo',
        'description' => 'Escreva texto na vertical, de cima para baixo. Cada linha vira uma coluna, da esquerda para a direita ou da direita para a esquerda.',
        'faq' => [
            [
                'question' => 'Como faço várias colunas?',
                'answer' => 'Escreva cada coluna em uma linha separada da entrada.',
            ],
            [
                'question' => 'Funciona com japonês e chinês?',
                'answer' => 'Sim. Escolha Da direita para a esquerda para o layout vertical tradicional.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Gerador de Texto Glitch',
        'title' => 'Gerador de Texto Glitch - Texto Zalgo Assustador',
        'description' => 'Transforme texto em texto glitch (Zalgo) assustador com marcas Unicode empilhadas. Copie e cole em qualquer lugar.',
        'faq' => [
            [
                'question' => 'Como funciona o texto glitch?',
                'answer' => 'Marcas combinantes Unicode são adicionadas acima, através e abaixo de cada letra. Elas se empilham e invadem as linhas vizinhas.',
            ],
            [
                'question' => 'Ele aparece em todo lugar?',
                'answer' => 'A maioria dos apps exibe, mas alguns sites limitam ou removem marcas combinantes. Use a intensidade Baixa para melhores resultados.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Índice de Legibilidade',
        'title' => 'Calculadora de Legibilidade e Nível Escolar Flesch-Kincaid',
        'description' => 'Obtenha o índice Flesch Reading Ease e o nível escolar Flesch-Kincaid de textos em inglês.',
        'faq' => [
            [
                'question' => 'O que é um bom índice?',
                'answer' => 'Para o público em geral, busque um Reading Ease de 60 ou mais, ou um nível escolar de 8 ou menos.',
            ],
            [
                'question' => 'Funciona em outros idiomas?',
                'answer' => 'As fórmulas foram criadas para o inglês. Os resultados para outros idiomas não são confiáveis.',
            ],
        ],
        'labels' => [
            'no_words' => 'Digite algum texto em inglês',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Nível Escolar Flesch-Kincaid',
            'sentences' => 'Frases',
            'words' => 'Palavras',
            'syllables' => 'Sílabas',
            'words_per_sentence' => 'Palavras por frase',
            'syllables_per_word' => 'Sílabas por palavra',
            'very_easy' => 'Muito fácil',
            'easy' => 'Fácil',
            'fairly_easy' => 'Razoavelmente fácil',
            'standard' => 'Linguagem simples',
            'fairly_difficult' => 'Razoavelmente difícil',
            'difficult' => 'Difícil',
            'very_difficult' => 'Muito difícil',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Gerador de Cores Aleatórias',
        'title' => 'Gerador de Cores Aleatórias - HEX, RGB e HSL',
        'description' => 'Gere cores aleatórias em HEX, RGB ou HSL, de qualquer cor ou só em tons pastel, vivos ou escuros.',
        'faq' => [
            [
                'question' => 'Como as cores são escolhidas?',
                'answer' => 'Matiz, saturação e luminosidade são escolhidas aleatoriamente dentro da faixa do tom selecionado.',
            ],
            [
                'question' => 'Posso copiar uma cor?',
                'answer' => 'Sim. Clique em uma amostra para copiar o valor dela.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Gerador de senhas fáceis de lembrar',
        'title' => 'Gerador de senhas fáceis de lembrar - Frases-senha aleatórias',
        'description' => 'Crie senhas fortes formadas por palavras aleatórias, fáceis de lembrar e de digitar.',
        'faq' => [
            [
                'question' => 'Essas senhas são seguras?',
                'answer' => 'Sim, quando são longas o suficiente. Cada palavra adiciona cerca de 8,8 bits de aleatoriedade; 5 palavras com um número dão cerca de 51 bits. Use 6 ou mais palavras para contas importantes.',
            ],
            [
                'question' => 'As senhas são enviadas para algum lugar?',
                'answer' => 'Não. Elas são criadas no seu navegador com o gerador seguro de números aleatórios dele.',
            ],
        ],
        'labels' => [
            'strength' => 'Cada senha tem cerca de :bits bits de aleatoriedade.',
        ],
    ],

    'username-generator' => [
        'name' => 'Gerador de nomes de usuário',
        'title' => 'Gerador de nomes de usuário aleatórios para jogos e Twitch',
        'description' => 'Gere nomes de usuário únicos para jogos, Twitch, redes sociais ou contas de teste.',
        'faq' => [
            [
                'question' => 'Como os nomes são criados?',
                'answer' => 'Um adjetivo e um substantivo aleatórios são combinados, com um número opcional para deixá-los mais únicos.',
            ],
            [
                'question' => 'Esses nomes estão disponíveis?',
                'answer' => 'Eles são aleatórios, então verifique no site em que você quer usá-los.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Gerador de sim ou não',
        'title' => 'Gerador de sim ou não - Decisão aleatória',
        'description' => 'Não consegue decidir? Receba uma resposta aleatória de sim ou não, com "talvez" como opção.',
        'faq' => [
            [
                'question' => 'A resposta é realmente aleatória?',
                'answer' => 'Sim. Todas as respostas têm a mesma chance e são escolhidas com o gerador seguro de números aleatórios do seu navegador.',
            ],
            [
                'question' => 'Ele pode responder talvez?',
                'answer' => 'Sim. Ative Incluir "Talvez".',
            ],
        ],
        'labels' => [
            'yes' => 'Sim',
            'no' => 'Não',
            'maybe' => 'Talvez',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Gerador de verdade ou desafio',
        'title' => 'Gerador de verdade ou desafio - Perguntas e desafios aleatórios',
        'description' => 'Receba perguntas de verdade e desafios aleatórios para festas e noites de jogos. Para toda a família.',
        'faq' => [
            [
                'question' => 'As perguntas são adequadas para toda a família?',
                'answer' => 'Sim. Todas as perguntas e desafios são adequados para amigos e família.',
            ],
            [
                'question' => 'Em qual idioma estão as perguntas?',
                'answer' => 'As perguntas e os desafios estão em inglês.',
            ],
        ],
        'labels' => [
            'truth' => 'Verdade',
            'dare' => 'Desafio',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Trava-língua aleatório',
        'title' => 'Gerador de trava-línguas aleatórios',
        'description' => 'Receba um trava-língua clássico aleatório em inglês para praticar a pronúncia ou desafiar os amigos.',
        'faq' => [
            [
                'question' => 'Como devo usá-los?',
                'answer' => 'Diga cada um três vezes, mais rápido a cada vez. Eles são ótimos para treinar a fala e se aquecer antes de apresentações.',
            ],
            [
                'question' => 'Em qual idioma eles estão?',
                'answer' => 'São trava-línguas clássicos em inglês.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Gerador de Provérbios Aleatórios',
        'title' => 'Gerador de Provérbios Aleatórios - Provérbios em Inglês',
        'description' => 'Receba um provérbio tradicional inglês aleatório para se inspirar, tirar lições ou usar como ideia de escrita.',
        'faq' => [
            [
                'question' => 'De onde vêm os provérbios?',
                'answer' => 'São ditados tradicionais ingleses bem conhecidos.',
            ],
            [
                'question' => 'Posso gerar outro?',
                'answer' => 'Sim. Clique em Gerar para receber um novo provérbio.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Gerador de Perguntas de Conhecimentos Gerais',
        'title' => 'Perguntas Aleatórias de Conhecimentos Gerais com Respostas',
        'description' => 'Receba perguntas aleatórias de conhecimentos gerais com respostas para quizzes e noites de jogos.',
        'faq' => [
            [
                'question' => 'Quais temas são abordados?',
                'answer' => 'Ciência, geografia, natureza, corpo humano, números e muito mais.',
            ],
            [
                'question' => 'Em que idioma estão as perguntas?',
                'answer' => 'As perguntas estão em inglês.',
            ],
        ],
        'labels' => [
            'question' => 'Pergunta',
            'answer' => 'Resposta',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Gerador de Palavras Aleatórias',
        'title' => 'Gerador de Palavras Aleatórias - Substantivos e Palavras em Francês e Espanhol',
        'description' => 'Receba substantivos, adjetivos ou verbos aleatórios em inglês, ou palavras em francês e espanhol com o significado.',
        'faq' => [
            [
                'question' => 'Para que posso usar palavras aleatórias?',
                'answer' => 'Temas para desenhar, ideias de escrita, jogos de palavras, nomes e prática de idiomas.',
            ],
            [
                'question' => 'As palavras em francês e espanhol têm tradução?',
                'answer' => 'Sim. Cada uma mostra o significado em inglês entre parênteses.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Gerador de Nomes Japoneses Aleatórios',
        'title' => 'Gerador de Nomes Japoneses Aleatórios com Kanji',
        'description' => 'Receba nomes japoneses aleatórios em kanji com a leitura em romaji, usando sobrenomes e nomes próprios comuns.',
        'faq' => [
            [
                'question' => 'Esses nomes japoneses são reais?',
                'answer' => 'Sim. Eles combinam sobrenomes japoneses comuns e nomes próprios populares.',
            ],
            [
                'question' => 'Por que o sobrenome vem primeiro?',
                'answer' => 'Em japonês, o sobrenome vem primeiro. O romaji entre parênteses usa a ordem com o nome próprio primeiro, comum em inglês.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Gerador de Nomes de Fantasia',
        'title' => 'Gerador de Nomes de Fantasia - Nomes de Anão, Mago, Vampiro e D&D',
        'description' => 'Crie nomes para personagens de fantasia: elfos, anões, magos, vampiros, draconatos, tieflings, deuses e muito mais.',
        'faq' => [
            [
                'question' => 'Os nomes são únicos?',
                'answer' => 'Eles são formados a partir de sílabas e títulos, então você obtém muitas combinações novas.',
            ],
            [
                'question' => 'Posso usá-los no meu jogo ou livro?',
                'answer' => 'Sim. Os nomes são gerados, então use-os como quiser.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Gerador de Nomes de Lugares',
        'title' => 'Gerador de Nomes de Cidades, Reinos e Escolas de Fantasia',
        'description' => 'Gere nomes para cidades, reinos, pontos de referência, escolas de magia e escolas, além de ideias de cenários para histórias.',
        'faq' => [
            [
                'question' => 'O que é um cenário de história?',
                'answer' => 'Uma ideia de uma linha sobre onde a história acontece, como uma cidade flutuante onde não chove há cem anos.',
            ],
            [
                'question' => 'Posso usar os nomes no meu jogo ou livro?',
                'answer' => 'Sim. Eles são gerados automaticamente, então use como quiser.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Gerador de Títulos de Livros',
        'title' => 'Gerador de Títulos de Livros - Fantasia, Mistério, Romance e Ficção Científica',
        'description' => 'Receba ideias de títulos de livros para histórias de fantasia, mistério, romance, ficção científica e suspense.',
        'faq' => [
            [
                'question' => 'Esses títulos são de livros reais?',
                'answer' => 'Não. Eles são criados a partir de modelos, embora um título curto possa coincidir com o de um livro existente.',
            ],
            [
                'question' => 'Posso escolher um gênero?',
                'answer' => 'Sim, ou escolha Qualquer para uma mistura.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Gerador de Fantasias de Halloween',
        'title' => 'Gerador Aleatório de Ideias de Fantasias de Halloween',
        'description' => 'Receba ideias aleatórias de fantasias de Halloween para uma pessoa ou um grupo inteiro.',
        'faq' => [
            [
                'question' => 'Que tipo de ideias ele dá?',
                'answer' => 'Um toque diferente mais um personagem clássico, como um vampiro disco ou uma múmia sonolenta.',
            ],
            [
                'question' => 'Ele tem fantasias para grupos?',
                'answer' => 'Sim. Ative Fantasia em grupo para ideias para amigos e famílias.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Gerador Aleatório de Esportes',
        'title' => 'Gerador de Esporte Aleatório',
        'description' => 'Sorteie esportes aleatórios para jogos, aulas de educação física, desafios de desenho ou para experimentar algo novo.',
        'faq' => [
            [
                'question' => 'Quantos esportes existem?',
                'answer' => 'Mais de 60, do arco e flecha à ioga.',
            ],
            [
                'question' => 'Ele pode sortear sem repetir?',
                'answer' => 'Sim. Cada lista nunca repete um esporte.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Conversor de Comprimento',
        'title' => 'Conversor de Comprimento: Metros, Pés, Polegadas, Milhas e Mais',
        'description' => 'Converta entre medidas de comprimento métricas e imperiais: milímetros, centímetros, metros, quilômetros, polegadas, pés, jardas, milhas e milhas náuticas.',
        'faq' => [
            [
                'question' => 'Quantos centímetros tem uma polegada?',
                'answer' => 'Exatamente 2,54. Uma polegada é definida como 25,4 mm desde 1959.',
            ],
            [
                'question' => 'Posso misturar unidades em uma lista?',
                'answer' => 'Sim. Adicione uma unidade depois do número, como 6 ft ou 12 in, e essa linha será convertida a partir dessa unidade.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não é um número: :value',
            'invalid_unit' => 'Unidade desconhecida: :value',
            'unknown_unit' => 'Escolha as unidades de origem e de destino',
        ],
    ],

    'weight-converter' => [
        'name' => 'Conversor de Peso',
        'title' => 'Conversor de Peso: Quilogramas, Libras, Onças, Stones e Mais',
        'description' => 'Converta peso e massa entre gramas, quilogramas, toneladas, onças, libras, stones, toneladas americanas e britânicas e quilates.',
        'faq' => [
            [
                'question' => 'Quantas libras tem um quilograma?',
                'answer' => 'Cerca de 2,2046. Uma libra equivale a exatamente 0,45359237 kg.',
            ],
            [
                'question' => 'Qual é a diferença entre a tonelada americana e a britânica?',
                'answer' => 'A tonelada americana (curta) tem 2.000 lb, cerca de 907 kg. A tonelada britânica (longa) tem 2.240 lb, cerca de 1.016 kg. A tonelada métrica tem 1.000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não é um número: :value',
            'invalid_unit' => 'Unidade desconhecida: :value',
            'unknown_unit' => 'Escolha as unidades de origem e de destino',
        ],
    ],

    'volume-converter' => [
        'name' => 'Conversor de Volume',
        'title' => 'Conversor de Volume: Litros, Galões, Xícaras, Onças Fluidas e Mais',
        'description' => 'Converta volumes de líquidos e de culinária entre mililitros, litros, metros cúbicos, colheres de chá, colheres de sopa, xícaras, pints, quarts e galões americanos ou britânicos.',
        'faq' => [
            [
                'question' => 'Os galões americano e britânico são iguais?',
                'answer' => 'Não. Um galão americano tem cerca de 3,785 L e um galão britânico (imperial) tem cerca de 4,546 L. Pints e onças fluidas também diferem, então escolha a unidade certa.',
            ],
            [
                'question' => 'Qual xícara é usada?',
                'answer' => 'A xícara do sistema americano, 1/16 de galão americano, cerca de 236,6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não é um número: :value',
            'invalid_unit' => 'Unidade desconhecida: :value',
            'unknown_unit' => 'Escolha as unidades de origem e de destino',
        ],
    ],

    'area-converter' => [
        'name' => 'Conversor de Área',
        'title' => 'Conversor de Área: Metros Quadrados, Pés Quadrados, Acres, Hectares e Mais',
        'description' => 'Converta áreas entre milímetros, centímetros, metros e quilômetros quadrados, hectares, polegadas, pés, jardas e milhas quadradas, e acres.',
        'faq' => [
            [
                'question' => 'Quantos pés quadrados há em um metro quadrado?',
                'answer' => 'Cerca de 10,764.',
            ],
            [
                'question' => 'Qual é o tamanho de um acre?',
                'answer' => '43.560 pés quadrados, cerca de 4.047 m² ou 0,405 hectare.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não é um número: :value',
            'invalid_unit' => 'Unidade desconhecida: :value',
            'unknown_unit' => 'Escolha as unidades de origem e de destino',
        ],
    ],

    'time-converter' => [
        'name' => 'Conversor de Tempo',
        'title' => 'Conversor de Unidades de Tempo: Segundos, Minutos, Horas, Dias, Anos e Mais',
        'description' => 'Converta durações entre nanossegundos, milissegundos, segundos, minutos, horas, dias, semanas, meses, anos, décadas e séculos.',
        'faq' => [
            [
                'question' => 'Quanto dura um mês ou um ano aqui?',
                'answer' => 'Um ano gregoriano médio de 365,2425 dias, e um mês de um doze avos disso, cerca de 30,44 dias. Use dias para períodos exatos do calendário.',
            ],
            [
                'question' => 'Posso converter um timestamp em data?',
                'answer' => 'Para isso, use o Conversor de Unix Timestamp. Esta ferramenta converte intervalos de tempo.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não é um número: :value',
            'invalid_unit' => 'Unidade desconhecida: :value',
            'unknown_unit' => 'Escolha as unidades de origem e de destino',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Conversor de Temperatura',
        'title' => 'Conversor de Temperatura: Celsius, Fahrenheit, Kelvin e Rankine',
        'description' => 'Converta temperaturas entre Celsius, Fahrenheit, Kelvin e Rankine.',
        'faq' => [
            [
                'question' => 'Qual é a fórmula para converter Celsius em Fahrenheit?',
                'answer' => '°F = °C × 9/5 + 32. Por exemplo, 20 °C equivalem a 68 °F.',
            ],
            [
                'question' => 'Posso converter temperaturas negativas?',
                'answer' => 'Sim. Digite um sinal de menos, como -40. Em -40 as escalas Celsius e Fahrenheit se encontram.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não é um número: :value',
            'invalid_unit' => 'Unidade desconhecida: :value',
            'unknown_unit' => 'Escolha as unidades de origem e de destino',
        ],
    ],

    'speed-converter' => [
        'name' => 'Conversor de Velocidade',
        'title' => 'Conversor de Velocidade: km/h, mph, m/s, Nós e Mach',
        'description' => 'Converta velocidade entre metros por segundo, quilômetros por hora, milhas por hora, nós, pés por segundo e Mach.',
        'faq' => [
            [
                'question' => 'Como converter km/h em mph?',
                'answer' => 'Divida por 1,609344. Por exemplo, 100 km/h equivalem a cerca de 62,14 mph.',
            ],
            [
                'question' => 'Qual velocidade corresponde a Mach 1 aqui?',
                'answer' => '343 m/s, a velocidade do som no ar seco a 20 °C. O valor real varia com a temperatura e a altitude.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não é um número: :value',
            'invalid_unit' => 'Unidade desconhecida: :value',
            'unknown_unit' => 'Escolha as unidades de origem e de destino',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Conversor de Armazenamento de Dados',
        'title' => 'Conversor de Armazenamento de Dados: Bytes, KB, MB, GB, TB e GiB',
        'description' => 'Converta tamanhos de arquivos e discos entre bits, bytes, kilobytes, megabytes, gigabytes e terabytes, e suas versões binárias KiB, MiB, GiB e TiB.',
        'faq' => [
            [
                'question' => 'Por que meu HD de 1 TB mostra cerca de 931 GB?',
                'answer' => 'Os fabricantes usam unidades decimais (1 TB = 10¹² bytes) e muitos sistemas mostram unidades binárias (1 TiB = 2⁴⁰ bytes). 1 TB equivale a cerca de 0,909 TiB, exibido como "931 GB".',
            ],
            [
                'question' => 'Qual é a diferença entre b e B?',
                'answer' => 'O b minúsculo é um bit e o B maiúsculo é um byte, que tem 8 bits. Velocidades de rede costumam ser dadas em bits.',
            ],
        ],
        'labels' => [
            'invalid' => 'Não é um número: :value',
            'invalid_unit' => 'Unidade desconhecida: :value',
            'unknown_unit' => 'Escolha as unidades de origem e de destino',
        ],
    ],

    'currency-converter' => [
        'name' => 'Conversor de moedas',
        'title' => 'Conversor de moedas: USD, EUR, GBP, JPY, VND e 60 moedas',
        'description' => 'Converta dinheiro entre 60 moedas do mundo, incluindo dólar americano, euro, libra, iene e dong vietnamita, com câmbio atualizado diariamente.',
        'faq' => [
            [
                'question' => 'Com que frequência as cotações são atualizadas?',
                'answer' => 'Uma vez por dia. São taxas médias de mercado, entre o preço de compra e o de venda, então seu banco ou cartão pode usar uma taxa um pouco diferente.',
            ],
            [
                'question' => 'Posso compartilhar uma conversão?',
                'answer' => 'Sim. O endereço da página guarda o valor e as moedas, então você pode salvá-lo nos favoritos ou enviar o link.',
            ],
        ],
        'labels' => [
            'amount' => 'Valor',
            'rate_updated' => 'Taxa média de mercado · atualizada :date',
            'common_amounts' => 'Valores comuns',
            'other_currencies' => 'Em outras moedas',
            'invalid' => 'Não é um valor: :value',
            'rates_unavailable' => 'Não foi possível carregar as cotações. Verifique sua conexão e tente novamente.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Calculadora de Taxas do Etsy',
        'title' => 'Calculadora de Taxas do Etsy - Taxas, Lucro e Preço de Equilíbrio',
        'description' => 'Calcule as taxas de listagem, de transação, de processamento de pagamento e de Offsite Ads do Etsy e veja seu lucro e sua margem em cada venda.',
        'faq' => [
            [
                'question' => 'Quais taxas o Etsy cobra por venda?',
                'answer' => 'Uma taxa de listagem de US$ 0,20, uma taxa de transação de 6,5% sobre o preço do item mais o frete e uma taxa de processamento de pagamento, que é de 3% + US$ 0,25 nos EUA. O Offsite Ads acrescenta 12% ou 15% quando um anúncio gera a venda.',
            ],
            [
                'question' => 'O que devo informar como meus custos?',
                'answer' => 'Tudo o que o item custa para você: materiais, embalagem e o frete que você paga. Deixe o frete ou os custos em 0 se não se aplicarem.',
            ],
            [
                'question' => 'O que é o preço de equilíbrio?',
                'answer' => 'O menor preço do item em que a venda cobre todas as taxas do Etsy e os seus custos, deixando o lucro em zero.',
            ],
            [
                'question' => 'As taxas são sempre exatas?',
                'answer' => 'Elas seguem as taxas padrão publicadas pelo Etsy. Alguns países acrescentam uma taxa operacional regulatória ou uma taxa de conversão de moeda, e o imposto sobre vendas não está incluído. Por isso, confira o valor final na sua conta de pagamentos do Etsy.',
            ],
        ],
        'fields' => [
            'price' => 'Preço do item',
            'shipping' => 'Frete cobrado',
            'costs' => 'Seus custos',
        ],
        'labels' => [
            'order_total' => 'Total do pedido',
            'total_fees' => 'Total de taxas',
            'of_order' => ':percent do pedido',
            'costs' => 'Seus custos',
            'profit' => 'Lucro',
            'margin' => 'Margem',
            'break_even' => 'Preço de equilíbrio',
            'break_even_hint' => 'Menor preço sem prejuízo',
            'listing_fee' => 'Taxa de listagem',
            'transaction_fee' => 'Taxa de transação',
            'processing_fee' => 'Processamento de pagamento',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Calculadora de Taxas da Shopify',
        'title' => 'Calculadora de Taxas da Shopify - Taxas de Transação e Lucro por Pedido',
        'description' => 'Calcule as taxas de cartão do Shopify Payments e as taxas de transação de terceiros nos planos Basic, Grow e Advanced e veja seu lucro por pedido.',
        'faq' => [
            [
                'question' => 'Quanto a Shopify cobra por venda?',
                'answer' => 'Com o Shopify Payments nos EUA, os pagamentos online com cartão custam 2,9% + US$ 0,30 no Basic, 2,7% + US$ 0,30 no Grow e 2,5% + US$ 0,30 no Advanced.',
            ],
            [
                'question' => 'O que é a taxa de transação de terceiros?',
                'answer' => 'Se você usa outro provedor de pagamento, como o PayPal, a Shopify cobra 2% no Basic, 1% no Grow e 0,6% no Advanced, além da taxa do próprio provedor.',
            ],
            [
                'question' => 'O preço mensal do plano está incluído?',
                'answer' => 'Não. A calculadora mostra as taxas de cada pedido. Divida o preço mensal do seu plano pelo número de pedidos para ver o custo dele por pedido.',
            ],
        ],
        'fields' => [
            'price' => 'Preço do item',
            'shipping' => 'Frete cobrado',
            'costs' => 'Seus custos',
        ],
        'labels' => [
            'order_total' => 'Total do pedido',
            'total_fees' => 'Total de taxas',
            'of_order' => ':percent do pedido',
            'costs' => 'Seus custos',
            'profit' => 'Lucro',
            'margin' => 'Margem',
            'break_even' => 'Preço de equilíbrio',
            'break_even_hint' => 'Menor preço sem prejuízo',
            'card_fee' => 'Taxa do cartão',
            'third_party_fee' => 'Taxa de terceiros',
            'paypal_fee' => 'Taxa do PayPal',
            'gateway_note' => 'As taxas do seu provedor de pagamento não estão incluídas.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Calculadora de taxas do eBay',
        'title' => 'Calculadora de taxas do eBay - Taxas de valor final e lucro',
        'description' => 'Calcule as taxas de valor final do eBay, a taxa por pedido e os custos do Promoted Listings, e veja seu lucro e o preço de equilíbrio.',
        'faq' => [
            [
                'question' => 'Qual é a taxa de valor final do eBay?',
                'answer' => 'Para a maioria das categorias nos EUA, é de 13,6% do total pago pelo comprador, até US$ 7.500, e de 2,35% acima disso. Algumas categorias usam outras taxas, então você pode alterar a porcentagem.',
            ],
            [
                'question' => 'O que é a taxa por pedido?',
                'answer' => 'US$ 0,30 para pedidos de até US$ 10 e US$ 0,40 para pedidos maiores.',
            ],
            [
                'question' => 'Como o Promoted Listings é calculado?',
                'answer' => 'Informe a sua taxa de anúncio. A calculadora a aplica sobre o total do pedido, que é como uma venda promovida é cobrada.',
            ],
            [
                'question' => 'O imposto sobre vendas está incluído?',
                'answer' => 'Não. O eBay também cobra a taxa de valor final sobre o imposto sobre vendas que ele arrecada, então sua taxa real pode ser um pouco maior.',
            ],
        ],
        'fields' => [
            'price' => 'Preço do item',
            'shipping' => 'Frete cobrado',
            'costs' => 'Seus custos',
        ],
        'labels' => [
            'order_total' => 'Total do pedido',
            'total_fees' => 'Total de taxas',
            'of_order' => ':percent do pedido',
            'costs' => 'Seus custos',
            'profit' => 'Lucro',
            'margin' => 'Margem',
            'break_even' => 'Preço de equilíbrio',
            'break_even_hint' => 'Menor preço sem prejuízo',
            'final_value_fee' => 'Taxa de valor final',
            'per_order_fee' => 'Taxa por pedido',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Calculadora de taxas do PayPal',
        'title' => 'Calculadora de taxas do PayPal - Taxas e quanto cobrar',
        'description' => 'Veja quanto o PayPal retém de um pagamento ou quanto solicitar para receber um valor exato depois das taxas.',
        'faq' => [
            [
                'question' => 'Quanto o PayPal cobra?',
                'answer' => 'Nos EUA, os pagamentos do PayPal Checkout custam 3,49% + US$ 0,49, os pagamentos com cartão 2,99% + US$ 0,49 e os pagamentos de bens e serviços 2,99%. Pagamentos internacionais acrescentam 1,5%.',
            ],
            [
                'question' => 'Como recebo um valor exato?',
                'answer' => 'Escolha "Valor a cobrar" e digite o valor que você quer receber. A calculadora encontra o valor a cobrar para que você receba esse montante depois das taxas.',
            ],
            [
                'question' => 'Qual tipo de pagamento devo escolher?',
                'answer' => 'PayPal Checkout para pagamentos feitos por um botão do PayPal no seu site, pagamento com cartão para cartões pagos pelo PayPal e produtos e serviços para pagamentos enviados a você a partir de uma conta PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Valor do pagamento',
            'target' => 'Valor que você quer receber',
        ],
        'labels' => [
            'payment' => 'Pagamento',
            'fee' => 'Taxa do PayPal',
            'you_receive' => 'Você recebe',
            'request' => 'Valor a cobrar',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Calculadora de Margem de Lucro',
        'title' => 'Calculadora de Margem de Lucro - Margem, Markup e Preço de Venda',
        'description' => 'Calcule lucro, margem e markup a partir do custo e do preço, ou encontre o preço de venda para uma margem ou markup desejado.',
        'faq' => [
            [
                'question' => 'Qual é a diferença entre margem e markup?',
                'answer' => 'A margem é o lucro como porcentagem do preço de venda. O markup é o lucro como porcentagem do custo. Um item de R$ 40 vendido por R$ 100 tem margem de 60% e markup de 150%.',
            ],
            [
                'question' => 'Como encontro o preço para uma margem desejada?',
                'answer' => 'Escolha "Preço a partir da margem" e informe o custo e a margem desejada. O preço é custo ÷ (1 − margem).',
            ],
            [
                'question' => 'Por que a margem não pode ser 100%?',
                'answer' => 'Uma margem de 100% significa que o item não custa nada, então nenhum preçoChegaria a ela a partir de um custo real.',
            ],
        ],
        'fields' => [
            'cost' => 'Custo',
            'price' => 'Preço de venda',
            'margin' => 'Margem desejada',
            'markup' => 'Markup desejado',
        ],
        'labels' => [
            'margin_too_high' => 'A margem deve ser menor que 100%',
            'cost' => 'Custo',
            'price' => 'Preço',
            'profit' => 'Lucro',
            'margin' => 'Margem',
            'markup' => 'Markup',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Calculadora de Empréstimo',
        'title' => 'Calculadora de Empréstimo - Parcela Mensal, Juros e Prazo de Quitação',
        'description' => 'Calcule a parcela mensal, o total de juros e o custo total de um empréstimo e veja como pagamentos extras o encurtam.',
        'faq' => [
            [
                'question' => 'Como a parcela mensal é calculada?',
                'answer' => 'Usa a fórmula padrão de amortização (Tabela Price): parcela = P × r ÷ (1 − (1 + r)^−n), em que P é o valor do empréstimo, r a taxa mensal (taxa anual ÷ 12) e n o número de meses.',
            ],
            [
                'question' => 'O que um pagamento extra mensal faz?',
                'answer' => 'Todo valor extra vai direto para o principal, então se acumulam menos juros a cada mês. O empréstimo termina mais cedo e custa menos no total.',
            ],
            [
                'question' => 'Inclui tarifas, seguro ou impostos?',
                'answer' => 'Não. Considera apenas o principal e os juros a uma taxa fixa. Some separadamente as tarifas do empréstimo, o seguro ou os impostos sobre o imóvel.',
            ],
            [
                'question' => 'E se a taxa de juros for 0%?',
                'answer' => 'O valor do empréstimo é simplesmente dividido pelo número de meses, sem cobrança de juros.',
            ],
        ],
        'fields' => [
            'amount' => 'Valor do empréstimo',
            'rate' => 'Taxa de juros anual',
            'term_years' => 'Prazo do empréstimo (anos)',
            'term_months' => 'Prazo do empréstimo (meses)',
            'extra' => 'Pagamento extra mensal',
        ],
        'labels' => [
            'term_required' => 'Informe um prazo de pelo menos 1 mês',
            'term_too_long' => 'O prazo do empréstimo pode ser de no máximo 100 anos',
            'monthly_payment' => 'Parcela mensal',
            'includes_extra' => 'Inclui :amount extra',
            'total_interest' => 'Total de juros',
            'of_total' => 'Ou seja, :percent do total pago',
            'interest_saved' => 'Economia de :amount em juros',
            'total_paid' => 'Total pago',
            'payoff_time' => 'Prazo de quitação',
            'payments' => ':count parcelas mensais',
            'time_saved' => ':time mais cedo',
            'principal' => 'Valor do empréstimo',
            'interest' => 'Juros',
            'note' => 'Considera taxa de juros fixa, parcelas mensais e nenhuma tarifa.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Calculadora de Financiamento Imobiliário',
        'title' => 'Calculadora de Financiamento Imobiliário - Parcela Mensal com Impostos e Seguro',
        'description' => 'Calcule a parcela mensal do seu financiamento imobiliário a partir do valor do imóvel, entrada, taxa e prazo, incluindo IPTU, seguro e taxa de condomínio.',
        'faq' => [
            [
                'question' => 'O que está incluído na parcela mensal?',
                'answer' => 'Amortização e juros do empréstimo, mais um doze avos do IPTU anual e do seguro residencial, mais a taxa de condomínio mensal, se houver.',
            ],
            [
                'question' => 'De quanto preciso para a entrada?',
                'answer' => 'Depende do banco e do tipo de financiamento. 20% é um valor comum porque normalmente evita o seguro hipotecário privado (PMI), mas muitos financiamentos aceitam menos.',
            ],
            [
                'question' => 'O PMI está incluído?',
                'answer' => 'Não. Se a sua entrada for inferior a 20%, o credor pode cobrar PMI. Some o custo anual dele ao campo de seguro residencial para incluí-lo.',
            ],
            [
                'question' => 'Funciona para financiamentos com taxa variável?',
                'answer' => 'Ele pressupõe uma taxa fixa durante todo o prazo. Em um financiamento com taxa variável, mostra a parcela apenas para a taxa atual.',
            ],
        ],
        'fields' => [
            'price' => 'Valor do imóvel',
            'down_payment' => 'Entrada',
            'rate' => 'Taxa de juros anual',
            'term_years' => 'Prazo do financiamento (anos)',
            'property_tax' => 'IPTU por ano',
            'insurance' => 'Seguro residencial por ano',
            'hoa' => 'Taxa de condomínio por mês',
        ],
        'labels' => [
            'down_payment_too_high' => 'A entrada pode ser de no máximo 100%',
            'term_required' => 'Informe um prazo de financiamento de pelo menos 1 ano',
            'monthly_payment' => 'Parcela mensal',
            'principal_interest' => 'Amortização e juros',
            'of_payment' => 'Corresponde a :percent da parcela',
            'loan_amount' => 'Valor financiado',
            'down_payment_amount' => ':amount de entrada',
            'total_interest' => 'Total de juros',
            'over_term' => 'Em :count parcelas mensais',
            'property_tax' => 'IPTU',
            'insurance' => 'Seguro residencial',
            'hoa' => 'Taxa de condomínio',
            'taxes_fees' => 'Impostos, seguro e condomínio',
            'note' => 'Pressupõe uma taxa de juros fixa. PMI e custos de fechamento não estão incluídos.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Calculadora de Juros Compostos',
        'title' => 'Calculadora de Juros Compostos - Crescimento de Poupança e Investimentos',
        'description' => 'Veja como um valor inicial e aportes mensais crescem com juros compostos, capitalizados anualmente, trimestralmente, mensalmente ou diariamente.',
        'faq' => [
            [
                'question' => 'O que são juros compostos?',
                'answer' => 'Juros que são somados ao seu saldo e passam a render juros também. Com o tempo, os juros sobre juros crescem mais rápido que os depósitos.',
            ],
            [
                'question' => 'O que muda com a frequência de capitalização?',
                'answer' => 'Com que frequência os juros são somados. Quanto mais frequente, mais você ganha à mesma taxa: 7% capitalizados mensalmente equivalem a uma taxa efetiva de 7,23% ao ano.',
            ],
            [
                'question' => 'Quando os aportes são adicionados?',
                'answer' => 'No final de cada mês. Cada aporte rende juros pelos meses restantes.',
            ],
            [
                'question' => 'Inclui impostos ou inflação?',
                'answer' => 'Não. O resultado é o saldo antes de impostos, taxas e inflação.',
            ],
        ],
        'fields' => [
            'principal' => 'Valor inicial',
            'contribution' => 'Aporte mensal',
            'rate' => 'Taxa de juros anual',
            'years' => 'Anos',
        ],
        'labels' => [
            'years_too_long' => 'Informe no máximo 100 anos',
            'final_balance' => 'Saldo final',
            'interest_earned' => 'Juros ganhos',
            'of_balance' => ':percent do saldo final',
            'total_contributions' => 'Total de aportes',
            'effective_rate' => 'Taxa anual efetiva',
            'effective_rate_hint' => 'Taxa com a capitalização incluída',
            'principal' => 'Valor inicial',
            'contributions' => 'Aportes mensais',
            'interest' => 'Juros',
            'note' => 'Os aportes são feitos no final de cada mês. Impostos, taxas e inflação não estão incluídos.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Calculadora de Meta de Poupança',
        'title' => 'Calculadora de Meta de Poupança - Quanto Guardar por Mês',
        'description' => 'Descubra quanto guardar por mês para atingir uma meta de poupança até um prazo, considerando o que você já tem e os juros que rende.',
        'faq' => [
            [
                'question' => 'Como é calculado o depósito mensal?',
                'answer' => 'Sua poupança atual cresce com juros até o prazo final. A calculadora encontra o depósito mensal fixo que cobre o restante da meta, incluindo os juros que esses depósitos rendem.',
            ],
            [
                'question' => 'E se não houver juros?',
                'answer' => 'Informe 0%. O depósito mensal será então o valor que ainda falta dividido pelo número de meses.',
            ],
            [
                'question' => 'Por que o depósito mensal é 0?',
                'answer' => 'Sua poupança atual atinge a meta sozinha com os juros que rende, então não são necessários depósitos.',
            ],
        ],
        'fields' => [
            'goal' => 'Meta de poupança',
            'current' => 'Poupança atual',
            'rate' => 'Taxa de juros anual',
            'years' => 'Anos para atingir a meta',
        ],
        'labels' => [
            'years_required' => 'Informe pelo menos 1 ano',
            'years_too_long' => 'Informe no máximo 100 anos',
            'monthly_deposit' => 'Depósito mensal',
            'for_months' => 'Por :count meses',
            'total_deposits' => 'Total de depósitos',
            'interest_earned' => 'Juros ganhos',
            'final_balance' => 'Saldo final',
            'reached_without_deposits' => 'Sua poupança atual atinge a meta sozinha',
            'current' => 'Poupança atual',
            'deposits' => 'Depósitos mensais',
            'interest' => 'Juros',
            'note' => 'Os juros são capitalizados mensalmente e os depósitos são feitos no final de cada mês.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Calculadora de ROI',
        'title' => 'Calculadora de ROI - Retorno sobre o Investimento e ROI Anualizado',
        'description' => 'Calcule o retorno sobre o investimento, o ganho ou a perda e o ROI anualizado a partir do valor investido, do valor recebido e do tempo de aplicação.',
        'faq' => [
            [
                'question' => 'Como o ROI é calculado?',
                'answer' => 'ROI = (valor recebido − valor investido) ÷ valor investido. Um investimento de 10.000 que retorna 15.000 tem um ROI de 50%.',
            ],
            [
                'question' => 'O que é ROI anualizado?',
                'answer' => 'A taxa de crescimento anual que gera o mesmo resultado, também chamada de CAGR: (recebido ÷ investido)^(1 ÷ anos) − 1. Ela permite comparar investimentos mantidos por períodos diferentes.',
            ],
            [
                'question' => 'O ROI pode ser negativo?',
                'answer' => 'Sim. Se você receber de volta menos do que investiu, o ROI será negativo e mostrará o percentual que você perdeu.',
            ],
        ],
        'fields' => [
            'invested' => 'Valor investido',
            'returned' => 'Valor recebido',
            'years' => 'Anos de aplicação',
        ],
        'labels' => [
            'invested_required' => 'Informe o valor investido',
            'roi' => 'ROI',
            'gain' => 'Ganho',
            'annualized_roi' => 'ROI anualizado',
            'annualized_hint' => 'Informe os anos de aplicação para ver',
            'multiple' => 'Múltiplo do capital',
            'returned' => 'Valor recebido',
            'invested' => 'Valor investido',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Piano Virtual',
        'title' => 'Piano Virtual - Toque Piano Online com o Teclado do Computador',
        'description' => 'Toque piano no navegador com mouse, toque na tela, teclado do computador ou teclado MIDI e veja o nome de cada nota e acorde que você tocar.',
        'faq' => [
            [
                'question' => 'Quais teclas do computador tocam o piano?',
                'answer' => 'A, S, D, F, G, H, J, K, L e ; tocam as teclas brancas, e W, E, T, Y, U, O e P tocam as teclas pretas. Z e X descem e sobem uma oitava.',
            ],
            [
                'question' => 'Por que alguns acordes não soam no teclado do computador?',
                'answer' => 'Muitos teclados de computador não conseguem registrar certas combinações de três ou mais teclas ao mesmo tempo. Na tela sensível ao toque ou em um teclado MIDI não há esse limite.',
            ],
            [
                'question' => 'Posso conectar um piano digital de verdade?',
                'answer' => 'Sim, se ele tiver MIDI por USB ou Bluetooth e o seu navegador for compatível com Web MIDI, como Chrome, Edge e Firefox. O botão de conexão fica oculto quando o navegador não oferece suporte.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Teclado de piano',
            'playing' => 'Você está tocando',
            'octave' => 'As teclas do computador começam em',
            'octave_down' => 'Uma oitava abaixo',
            'octave_up' => 'Uma oitava acima',
            'connect_midi' => 'Conectar teclado MIDI',
            'midi_connected' => 'Conectado: :name',
            'midi_none' => 'Nenhum teclado MIDI encontrado. Conecte um e ele se conecta sozinho.',
            'midi_denied' => 'O navegador bloqueou o acesso ao MIDI. Permita nas configurações do site e tente novamente.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Localizador de Acordes de Piano',
        'title' => 'Localizador de Acordes de Piano - Acordes, Notas e Inversões',
        'description' => 'Veja quais teclas do piano formam qualquer acorde. Escolha uma tônica, um tipo de acorde e uma inversão para obter as notas, a cifra do acorde e o som.',
        'faq' => [
            [
                'question' => 'O que é uma inversão?',
                'answer' => 'O mesmo acorde com outra nota na base. Dó maior é C–E–G em posição fundamental, E–G–C na primeira inversão e G–C–E na segunda inversão.',
            ],
            [
                'question' => 'O que significa a barra em C/E?',
                'answer' => 'A letra depois da barra é a nota mais grave. C/E é um acorde de Dó maior com Mi no baixo, que é a sua primeira inversão.',
            ],
            [
                'question' => 'Por que uma tecla preta se chama D♭ em um acorde e C♯ em outro?',
                'answer' => 'É a mesma tecla. O nome depende do acorde, pois cada nota do acorde usa a sua própria letra. O localizador escolhe o nome da tônica que exige menos sustenidos e bemóis.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Teclado de piano',
            'inversion_missing' => 'Este acorde não tem 3ª inversão aqui, então a 2ª inversão é exibida.',
            'play_chord' => 'Tocar acorde',
            'play_notes' => 'Uma nota por vez',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Localizador de Escalas de Piano',
        'title' => 'Localizador de Escalas de Piano - Escalas, Notas e Dedilhado',
        'description' => 'Veja as teclas, as notas e os números dos dedos das escalas maiores, menores, pentatônicas, de blues e modais no piano, e ouça cada uma tocada.',
        'faq' => [
            [
                'question' => 'O que significam os números dos dedos?',
                'answer' => 'As duas mãos contam a partir do polegar: 1 é o polegar, 2 o indicador, 3 o dedo médio, 4 o anelar e 5 o mínimo.',
            ],
            [
                'question' => 'Este é o único dedilhado correto?',
                'answer' => 'Não. É um dedilhado bastante ensinado para uma oitava subindo; toque ao contrário para descer. Professores e livros divergem em algumas escalas, e trechos mais longos mudam o dedo na nota mais aguda.',
            ],
            [
                'question' => 'Qual é a diferença entre as escalas menores?',
                'answer' => 'A menor natural usa as notas da sua armadura de clave. A menor harmônica eleva a 7ª nota. A menor melódica eleva a 6ª e a 7ª; tradicionalmente ela é tocada assim na subida e como menor natural na descida. Aqui ela é tocada igual nos dois sentidos.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Teclado de piano',
            'notes' => 'Notas',
            'degrees' => 'Graus',
            'finger_numbers' => '1 é o polegar e 5 é o dedo mínimo.',
            'no_fingering' => 'A digitação é exibida para as escalas maior, menor natural e menor harmônica.',
            'play_scale' => 'Tocar escala',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Treino de Notas de Piano',
        'title' => 'Treino de Notas de Piano - Pratique a Leitura de Partituras',
        'description' => 'Aprenda a ler notas de piano. Veja uma nota na clave de sol ou de fá, pressione a tecla correspondente e acompanhe sua precisão e sequência de acertos.',
        'faq' => [
            [
                'question' => 'Como a pontuação é calculada?',
                'answer' => 'Só a sua primeira tentativa em cada nota conta. Usar uma dica conta como erro, e pular uma nota não altera a pontuação.',
            ],
            [
                'question' => 'A oitava importa?',
                'answer' => 'Sim. Cada posição na pauta corresponde a uma tecla exata, então a letra certa em outra oitava é marcada como errada. Todos os Dós do teclado são identificados para ajudar você a se orientar.',
            ],
            [
                'question' => 'Posso responder no meu próprio piano?',
                'answer' => 'Sim, com um piano digital conectado por MIDI em um navegador compatível, como Chrome, Edge ou Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Teclado de piano',
            'staff' => 'Pauta com uma nota para ler',
            'prompt' => 'Qual é a tecla desta nota?',
            'correct_answer' => 'Correto, é :note',
            'wrong_answer' => 'Foi :note. Tente de novo.',
            'score' => 'Primeira tentativa',
            'accuracy' => 'Precisão',
            'streak' => 'Sequência',
            'best_streak' => 'Melhor sequência',
            'hint' => 'Mostrar tecla',
            'skip' => 'Pular',
            'reset' => 'Recomeçar',
            'connect_midi' => 'Conectar teclado MIDI',
            'midi_connected' => 'Conectado: :name',
            'midi_none' => 'Nenhum teclado MIDI encontrado. Conecte um e ele se conecta sozinho.',
            'midi_denied' => 'O navegador bloqueou o acesso ao MIDI. Permita nas configurações do site e tente novamente.',
        ],
    ],

    'metronome' => [
        'name' => 'Metrônomo',
        'title' => 'Metrônomo Online - Click de BPM Grátis com Tap Tempo',
        'description' => 'Mantenha o ritmo com um metrônomo online de 30 a 250 BPM, com primeiro tempo acentuado, subdivisões e tap tempo.',
        'faq' => [
            [
                'question' => 'O que significa BPM?',
                'answer' => 'Batidas por minuto. A 60 BPM há uma batida por segundo, e a 120 BPM, duas.',
            ],
            [
                'question' => 'Como descobrir o andamento de uma música?',
                'answer' => 'Toque em Tap a cada batida. Após alguns toques, o metrônomo mostra o andamento médio. Espere dois segundos para recomeçar.',
            ],
            [
                'question' => 'Em que andamento devo praticar?',
                'answer' => 'Comece numa velocidade em que você não erre, mesmo que pareça lenta. Aumente de 2 a 5 BPM quando conseguir tocar o trecho sem erros várias vezes seguidas.',
            ],
        ],
        'labels' => [
            'tempo' => 'Andamento',
            'slower' => '1 BPM mais lento',
            'faster' => '1 BPM mais rápido',
            'start' => 'Iniciar',
            'stop' => 'Parar',
            'tap' => 'Marcar o tempo',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Calculadora de Porcentagem',
        'title' => 'Calculadora de Porcentagem - Porcentagem de um Número, Aumento e Desconto',
        'description' => 'Calcule a porcentagem de um número, quantos por cento um número representa de outro, a variação percentual ou o preço após um desconto ou acréscimo.',
        'faq' => [
            [
                'question' => 'Como calcular a porcentagem de um número?',
                'answer' => 'Multiplique o número pela porcentagem e divida por 100. 20% de 150 é 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Como calcular o aumento percentual?',
                'answer' => 'Subtraia o número antigo do novo, divida pelo número antigo e multiplique por 100. De 80 para 100 é (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Por que um aumento de 20% seguido de uma redução de 20% não volta ao valor inicial?',
                'answer' => 'Cada porcentagem incide sobre um número diferente. 100 mais 20% é 120, e 20% de 120 é 24, então você termina em 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Porcentagem',
            'number' => 'Número',
            'part' => 'Parte',
            'whole' => 'Total',
            'from_value' => 'Número antigo',
            'to_value' => 'Número novo',
        ],
        'labels' => [
            'result' => 'Resultado',
            'remaining' => 'Restante',
            'increase' => 'Aumento',
            'decrease' => 'Redução',
            'difference' => 'Diferença',
            'added' => 'Acrescentado',
            'saved' => 'Descontado',
            'percent' => 'Porcentagem',
            'number' => 'Número',
            'part' => 'Parte',
            'whole' => 'Total',
            'from_value' => 'Número antigo',
            'to_value' => 'Número novo',
            'formula' => 'Fórmula',
            'whole_required' => 'O total não pode ser 0',
            'from_required' => 'O número antigo não pode ser 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Calculadora de Idade',
        'title' => 'Calculadora de Idade - Idade Exata em Anos, Meses e Dias',
        'description' => 'Descubra sua idade exata em anos, meses e dias a partir da data de nascimento, além do total de dias vividos e do tempo até o próximo aniversário.',
        'faq' => [
            [
                'question' => 'Como a idade é calculada?',
                'answer' => 'Ela conta os anos completos desde a data de nascimento, depois os meses completos e, por fim, os dias restantes. Os anos bissextos e os diferentes tamanhos dos meses são levados em conta.',
            ],
            [
                'question' => 'Posso descobrir minha idade em outra data?',
                'answer' => 'Sim. Altere a segunda data para qualquer dia posterior à data de nascimento, no passado ou no futuro.',
            ],
            [
                'question' => 'E se eu nasci em 29 de fevereiro?',
                'answer' => 'Nos anos sem 29 de fevereiro, esta calculadora considera seu aniversário em 28 de fevereiro.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Data de nascimento',
            'on_date' => 'Idade na data',
        ],
        'labels' => [
            'age' => 'Idade',
            'next_birthday' => 'Tempo até o próximo aniversário',
            'born_on' => 'Nascimento em',
            'total_months' => 'Total de meses',
            'total_weeks' => 'Total de semanas',
            'total_days' => 'Total de dias',
            'total_hours' => 'Total de horas',
            'next_age' => 'Idade no próximo aniversário',
            'date_required' => 'Informe as duas datas',
            'birth_after' => 'A data de nascimento deve ser anterior à outra data',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Calculadora de IMC',
        'title' => 'Calculadora de IMC - Índice de Massa Corporal em kg ou lb',
        'description' => 'Calcule seu índice de massa corporal (IMC) a partir da altura e do peso, veja a sua categoria e descubra a faixa de peso saudável para a sua altura.',
        'faq' => [
            [
                'question' => 'Como o IMC é calculado?',
                'answer' => 'O IMC é o seu peso em quilogramas dividido pelo quadrado da sua altura em metros. Com 65 kg e 1,70 m, fica 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Qual categoria devo escolher?',
                'answer' => 'As categorias da OMS são usadas internacionalmente. As da Ásia-Pacífico consideram sobrepeso a partir de 23 e obesidade a partir de 25, porque os riscos à saúde surgem com um IMC menor em muitas populações asiáticas.',
            ],
            [
                'question' => 'O IMC é preciso para todo mundo?',
                'answer' => 'Não. Ele não diferencia músculo de gordura, então pode enganar no caso de atletas e idosos. Não é indicado na gravidez, e crianças precisam de curvas de crescimento para a idade e o sexo. Um médico pode avaliar sua saúde de forma adequada.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Altura (cm)',
            'weight_kg' => 'Peso (kg)',
            'height_ft' => 'Altura (pés)',
            'height_in' => 'Altura (polegadas)',
            'weight_lb' => 'Peso (libras)',
        ],
        'labels' => [
            'bmi' => 'IMC',
            'healthy_weight' => 'Faixa de peso saudável',
            'for_your_height' => 'para a sua altura',
            'underweight' => 'Abaixo do peso',
            'healthy' => 'Peso saudável',
            'overweight' => 'Sobrepeso',
            'obese' => 'Obesidade',
            'size_required' => 'Informe sua altura e seu peso',
            'height_unlikely' => 'Verifique a altura. Ela deve estar entre 50 e 300 cm',
            'note' => 'Somente para adultos. O IMC é uma medida de triagem, não um diagnóstico.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Cortar Imagem',
        'title' => 'Cortar Imagens Online - Recortador de Fotos Grátis',
        'description' => 'Corte uma imagem JPG, PNG ou WebP arrastando uma caixa, com proporções fixas como quadrado, 16:9 e 4:5 ou um tamanho exato em pixels. Funciona no seu navegador.',
        'faq' => [
            [
                'question' => 'Como cortar em um tamanho exato?',
                'answer' => 'Digite a largura e a altura em pixels e depois arraste a caixa até a parte que você quer manter.',
            ],
            [
                'question' => 'Cortar reduz a qualidade?',
                'answer' => 'A parte que você mantém não é redimensionada. Um PNG continua sem perdas, enquanto um JPG ou WebP é salvo novamente em alta qualidade.',
            ],
            [
                'question' => 'Minha imagem é enviada para algum servidor?',
                'answer' => 'Não. A imagem é cortada no seu navegador e nunca sai do seu dispositivo.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Área de corte: arraste ou use as setas do teclado para movê-la',
            'unsupported' => 'Seu navegador não consegue abrir esta imagem. Tente um arquivo PNG, JPG, GIF ou WebP',
            'original_size' => 'era :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Gerador de Senhas',
        'title' => 'Gerador de Senhas Fortes - Aleatórias e Seguras',
        'description' => 'Gere senhas aleatórias e fortes. Escolha o tamanho e se quer usar letras maiúsculas, minúsculas, números e símbolos. Criadas no seu navegador.',
        'faq' => [
            [
                'question' => 'Qual deve ser o tamanho de uma senha?',
                'answer' => 'Use pelo menos 12 caracteres, e 16 ou mais para contas importantes. Mais tamanho deixa a senha mais forte do que mais símbolos.',
            ],
            [
                'question' => 'Essas senhas são seguras?',
                'answer' => 'Sim. Elas vêm do gerador aleatório criptográfico do seu navegador e nunca são enviadas nem armazenadas. Salve a que você usar em um gerenciador de senhas.',
            ],
            [
                'question' => 'O que são caracteres parecidos?',
                'answer' => 'Caracteres fáceis de confundir: I, l e 1, e O, o e 0. Deixe-os de fora se alguém precisar ler ou digitar a senha manualmente.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Ative pelo menos um tipo de caractere',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Gerador de Lorem Ipsum',
        'title' => 'Gerador de Lorem Ipsum - Texto de Preenchimento',
        'description' => 'Gere texto de preenchimento lorem ipsum por parágrafos, frases ou palavras, em texto simples ou com tags HTML de parágrafo.',
        'faq' => [
            [
                'question' => 'O que é lorem ipsum?',
                'answer' => 'Latim embaralhado usado para preencher um layout antes de o texto real ficar pronto. É baseado em uma obra de Cícero de 45 a.C.',
            ],
            [
                'question' => 'Por que não usar texto de verdade?',
                'answer' => 'Um texto legível chama atenção para o seu significado. O texto de preenchimento permite avaliar o layout, as fontes e o espaçamento.',
            ],
            [
                'question' => 'Posso obter em HTML?',
                'answer' => 'Sim. Ative a opção de tags HTML para envolver cada parágrafo em tags <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Comparador de Texto',
        'title' => 'Comparar Textos - Compare Dois Textos Online',
        'description' => 'Compare dois textos e veja o que foi adicionado, removido ou alterado, linha por linha e palavra por palavra. Seu texto fica no seu navegador.',
        'faq' => [
            [
                'question' => 'O que significam as cores?',
                'answer' => 'Linhas vermelhas existem apenas no texto original e linhas verdes apenas no texto alterado. As palavras que diferem dentro de uma linha ficam mais destacadas.',
            ],
            [
                'question' => 'Posso ignorar espaços ou letras maiúsculas?',
                'answer' => 'Sim. Ative Ignorar espaços ou Ignorar maiúsculas/minúsculas, e as linhas que diferem apenas assim são consideradas iguais.',
            ],
            [
                'question' => 'O que o botão Copiar me dá?',
                'answer' => 'Um diff unificado, o formato usado pelo Git e por ferramentas de patch, com − para linhas removidas e + para linhas adicionadas.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Cole a primeira versão aqui',
            'placeholder_changed' => 'Cole a segunda versão aqui',
            'empty' => 'Cole duas versões de um texto para ver as diferenças.',
            'identical' => 'Os textos são iguais',
            'added' => 'Linhas adicionadas: :count',
            'removed' => 'Linhas removidas: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Testador de Regex',
        'title' => 'Testador de Regex - Teste Expressões Regulares Online',
        'description' => 'Teste uma expressão regular no seu texto. Veja cada correspondência destacada com sua posição e grupos, e visualize uma substituição.',
        'faq' => [
            [
                'question' => 'Qual sintaxe de regex ele usa?',
                'answer' => 'JavaScript, executado pelo seu navegador. A maioria dos padrões funciona igual em PHP, Python e Java, mas alguns recursos diferem, como lookbehind e grupos nomeados.',
            ],
            [
                'question' => 'Como uso grupos na substituição?',
                'answer' => 'Escreva $1 para o primeiro grupo, $2 para o segundo, $<name> para um grupo nomeado e $& para toda a correspondência.',
            ],
            [
                'question' => 'Por que aparece que meu padrão demora demais?',
                'answer' => 'Repetições aninhadas, como (a+)+, podem fazer o mecanismo tentar um número enorme de combinações. O teste é interrompido após 2 segundos para que a página não trave.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'ex.: (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Cole o texto a ser pesquisado',
            'placeholder_replacement' => 'ex.: $1',
            'hint_pattern' => 'Sem barras ao redor. Defina as flags acima.',
            'hint_replacement' => 'Opcional. Preencha para ver o texto após a substituição.',
            'empty' => 'Digite um padrão para ver as correspondências.',
            'match_count' => 'Correspondências: :count',
            'replaced' => 'Após a substituição',
            'too_slow' => 'Este padrão demora demais. Simplifique-o, por exemplo, removendo repetições aninhadas.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Minificador de HTML, CSS e JavaScript',
        'title' => 'Minificador de HTML, CSS e JS - Reduza o código online',
        'description' => 'Remova comentários e espaços extras de HTML, CSS ou JavaScript para as páginas carregarem mais rápido. O código é processado no seu navegador.',
        'faq' => [
            [
                'question' => 'Minificar altera o funcionamento do meu código?',
                'answer' => 'Não. Esta ferramenta apenas remove comentários e espaços em branco que os navegadores ignoram. Ela não renomeia variáveis nem reescreve seu código.',
            ],
            [
                'question' => 'Posso transformar o código minificado de volta em código legível?',
                'answer' => 'Sim, use o Embelezador de código para adicionar quebras de linha e indentação novamente. Os comentários são perdidos definitivamente, então guarde o arquivo original.',
            ],
            [
                'question' => 'Por que o resultado em JavaScript fica maior do que em outros minificadores?',
                'answer' => 'Ferramentas de build como o Terser também encurtam nomes de variáveis e reescrevem expressões. Isso economiza mais, mas pode quebrar códigos que dependem de nomes.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Este JavaScript tem um erro de sintaxe',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Formatador de YAML',
        'title' => 'Formatador e validador de YAML - Corrija a indentação online',
        'description' => 'Formate YAML com indentação consistente, verifique erros e ordene as chaves. Comentários, aspas e números permanecem como você escreveu.',
        'faq' => [
            [
                'question' => 'Meus comentários são mantidos?',
                'answer' => 'Sim. Os comentários ficam ao lado da chave ou do valor a que pertencem. As linhas em branco são removidas.',
            ],
            [
                'question' => 'A formatação altera meus valores?',
                'answer' => 'Não. Valores como 1.10, yes e 0o14 são escritos exatamente como foram digitados, e textos entre aspas continuam entre aspas.',
            ],
            [
                'question' => 'Por que o YAML não aceita tabulações?',
                'answer' => 'O padrão YAML só permite espaços na indentação. Substitua cada tabulação por espaços e formate novamente.',
            ],
        ],
        'labels' => [
            'invalid' => 'YAML inválido',
            'comments_removed' => 'Não foi possível manter os comentários neste arquivo',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Explicador de expressões Cron',
        'title' => 'Explicador de expressões Cron - Significado e próximas execuções',
        'description' => 'Cole um agendamento cron para ver o significado de cada campo e os próximos horários de execução no seu fuso horário.',
        'faq' => [
            [
                'question' => 'O que significam os cinco campos?',
                'answer' => 'Da esquerda para a direita: minuto, hora, dia do mês, mês e dia da semana. Um asterisco significa todos os valores.',
            ],
            [
                'question' => 'O que significa */15?',
                'answer' => 'A cada 15 unidades, começando pelo menor valor. No campo de minutos, significa aos 0, 15, 30 e 45 minutos de cada hora.',
            ],
            [
                'question' => 'Por que minha tarefa roda em dias que eu não esperava?',
                'answer' => 'Se você definir o dia do mês e o dia da semana, o cron executa quando qualquer um deles coincidir, não apenas quando ambos coincidirem.',
            ],
        ],
        'labels' => [
            'minute' => 'Minuto',
            'hour' => 'Hora',
            'day' => 'Dia do mês',
            'month' => 'Mês',
            'weekday' => 'Dia da semana',
            'every_minute' => 'todo minuto',
            'every_hour' => 'toda hora',
            'every_day' => 'todo dia',
            'every_month' => 'todo mês',
            'every_weekday' => 'todo dia da semana',
            'either_day' => 'Executa quando o dia do mês ou o dia da semana corresponder.',
            'next_runs' => 'Próximas execuções',
            'never' => 'Este agendamento nunca é executado, porque a data não existe.',
            'five_fields' => 'Um agendamento cron precisa de 5 campos: ":line"',
            'seconds_field' => 'Parece um agendamento com campo de segundos. Remova o primeiro campo e use 5 campos: ":line"',
            'invalid_field' => ':field: ":value" não é válido',
        ],
    ],

    'html-entities' => [
        'name' => 'Codificador e decodificador de entidades HTML',
        'title' => 'Codificador e decodificador de entidades HTML - Escape de HTML online',
        'description' => 'Transforme caracteres como <, > e & em entidades HTML para que apareçam como texto, ou converta entidades de volta em caracteres normais.',
        'faq' => [
            [
                'question' => 'Quando preciso codificar HTML?',
                'answer' => 'Quando você quer que uma página mostre código ou caracteres especiais como texto. Sem a codificação, o navegador interpreta <b> como uma tag em vez de exibi-la.',
            ],
            [
                'question' => 'Quais caracteres são sempre codificados?',
                'answer' => 'Os cinco que têm significado no HTML: &, <, >, " e \'. Ative a opção para codificar também acentos, símbolos e emojis.',
            ],
            [
                'question' => 'Codificar torna seguro o que o usuário digita?',
                'answer' => 'É seguro para texto entre tags e em atributos entre aspas. Não é suficiente dentro de scripts, estilos ou links; nesses casos, use o escape do seu próprio framework.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Remover linhas duplicadas',
        'title' => 'Remover linhas duplicadas online - Limpe uma lista',
        'description' => 'Exclua linhas repetidas de uma lista e mantenha a primeira de cada, na ordem original. Útil para e-mails, palavras-chave e logs.',
        'faq' => [
            [
                'question' => 'Qual cópia de uma linha é mantida?',
                'answer' => 'A primeira. As demais linhas continuam na mesma ordem.',
            ],
            [
                'question' => 'Por que duas linhas que parecem iguais são mantidas?',
                'answer' => 'Elas podem ter diferenças de maiúsculas e minúsculas ou de espaços. Ative Ignorar maiúsculas/minúsculas e Remover espaços das linhas para tratá-las como iguais.',
            ],
            [
                'question' => 'Existe um limite de tamanho?',
                'answer' => 'Não há um limite fixo. Listas com centenas de milhares de linhas funcionam na maioria dos computadores, porque tudo roda no seu navegador.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Ordenar linhas',
        'title' => 'Ordenar linhas em ordem alfabética online - A a Z, tamanho, aleatório',
        'description' => 'Coloque uma lista em ordem alfabética, inverta, ordene pelo tamanho da linha ou embaralhe aleatoriamente.',
        'faq' => [
            [
                'question' => 'Como os números são ordenados?',
                'answer' => 'Com Ordenar números por valor ativado, "item 2" vem antes de "item 10". Desative para comparar dígito por dígito.',
            ],
            [
                'question' => 'Como as letras com acento são ordenadas?',
                'answer' => 'Pelo alfabeto do idioma em que você está vendo este site, então letras como é ou ñ ficam onde um leitor nativo espera.',
            ],
            [
                'question' => 'Posso embaralhar uma lista mais de uma vez?',
                'answer' => 'Sim. Escolha outra ordem e depois Embaralhe novamente, ou edite o texto, para obter uma nova ordem aleatória.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Gerador de texto estilizado',
        'title' => 'Gerador de texto estilizado - Fontes para copiar e colar',
        'description' => 'Transforme texto simples em negrito, itálico, cursivo, gótico e outros estilos para copiar em bios de redes sociais, posts e chats.',
        'faq' => [
            [
                'question' => 'Essas fontes são de verdade?',
                'answer' => 'Não. São caracteres Unicode especiais que parecem letras estilizadas, por isso mantêm a aparência onde quer que você cole.',
            ],
            [
                'question' => 'Por que vejo quadrados vazios?',
                'answer' => 'O dispositivo ou o app não tem uma fonte com esses caracteres. Tente outro estilo, pois negrito e itálico funcionam na maioria dos lugares.',
            ],
            [
                'question' => 'Existem desvantagens?',
                'answer' => 'Leitores de tela podem ignorar essas letras ou lê-las uma a uma, e a busca nem sempre as encontra. Use-as para decoração, não para informações importantes.',
            ],
        ],
        'labels' => [
            'bold' => 'Negrito',
            'italic' => 'Itálico',
            'bold_italic' => 'Negrito itálico',
            'sans_bold' => 'Negrito moderno',
            'sans_italic' => 'Itálico moderno',
            'script' => 'Cursiva',
            'bold_script' => 'Cursiva em negrito',
            'gothic' => 'Gótico',
            'double_struck' => 'Traço duplo',
            'monospace' => 'Máquina de escrever',
            'circled' => 'Círculos',
            'squared' => 'Quadrados',
            'wide' => 'Largo',
            'strikethrough' => 'Tachado',
            'underline' => 'Sublinhado',
            'upside_down' => 'De cabeça para baixo',
            'copy' => 'Copiar',
            'copied' => 'Copiado!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Gerador de Favicon',
        'title' => 'Gerador de Favicon - Crie favicon.ico e ícones de app a partir de uma imagem',
        'description' => 'Transforme um logotipo ou uma foto em um favicon.ico e em todos os tamanhos de ícone que um site precisa, com o HTML para adicioná-los.',
        'faq' => [
            [
                'question' => 'O que vem no download?',
                'answer' => 'Um ZIP com favicon.ico (16, 32 e 48 pixels), ícones PNG de 16 a 512 pixels, um Apple touch icon, um web manifest e o código HTML.',
            ],
            [
                'question' => 'Com que imagem devo começar?',
                'answer' => 'Uma imagem quadrada de pelo menos 512 × 512 pixels, com uma forma simples. Pequenos detalhes e textos longos desaparecem em 16 pixels.',
            ],
            [
                'question' => 'Por que meu favicon antigo ainda aparece?',
                'answer' => 'Os navegadores guardam favicons por muito tempo. Abra a página em uma janela privada ou limpe o cache para ver o novo.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Não foi possível ler este arquivo como imagem',
            'small_image' => 'Esta imagem tem apenas :size pixels. Os ícones maiores podem ficar borrados, então use pelo menos 512 × 512, se possível.',
            'html_heading' => 'Adicione isto dentro de <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Roda da Sorte',
        'title' => 'Roda da Sorte - Gire a roda e sorteie um nome aleatório',
        'description' => 'Adicione nomes ou opções, gire a roda e deixe que ela escolha um ao acaso. Para sorteios, salas de aula, jogos e decisões.',
        'faq' => [
            [
                'question' => 'A roda é justa?',
                'answer' => 'Sim. Cada item tem a mesma chance em cada giro. O vencedor é escolhido pelo gerador aleatório seguro do seu navegador antes de a roda começar a girar.',
            ],
            [
                'question' => 'Posso dar a um item mais chance?',
                'answer' => 'Sim. Adicione-o em mais de uma linha, e cada linha ganha a sua própria fatia.',
            ],
            [
                'question' => 'Como sorteio vários vencedores diferentes?',
                'answer' => 'Ative a opção Remover o vencedor após cada giro, para que ninguém ganhe duas vezes.',
            ],
        ],
        'labels' => [
            'entry' => 'Opção :number',
            'entries' => 'Participantes (um por linha)',
            'spin' => 'Girar',
            'winner' => 'O vencedor é',
            'history' => 'Resultados anteriores',
            'need_two' => 'Adicione pelo menos duas entradas para girar.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Conversor de Fuso Horário',
        'title' => 'Conversor de Fuso Horário - Compare Horários ao Redor do Mundo',
        'description' => 'Converta uma data e hora para outro fuso horário e veja que horas são nas principais cidades. O horário de verão está incluído.',
        'faq' => [
            [
                'question' => 'O horário de verão é levado em conta?',
                'answer' => 'Sim. O conversor usa as regras que valem em cada cidade na data escolhida, não as de hoje.',
            ],
            [
                'question' => 'O que é UTC?',
                'answer' => 'Tempo Universal Coordenado, o padrão a partir do qual todos os fusos horários são medidos. UTC+7 está 7 horas à frente dele.',
            ],
            [
                'question' => 'Minha cidade não está na lista. O que devo escolher?',
                'answer' => 'Escolha uma cidade no mesmo fuso horário. Para a maioria dos países, a capital ou a maior cidade é uma boa opção.',
            ],
        ],
        'fields' => [
            'date' => 'Data',
            'time' => 'Hora',
        ],
        'labels' => [
            'difference' => 'Diferença de horário',
            'ahead' => ':city está :hours à frente',
            'behind' => ':city está :hours atrás',
            'same_time' => 'Mesmo horário',
            'skipped' => 'Os relógios são adiantados neste momento, então este horário não existe no primeiro fuso horário. Foi usado o próximo horário válido.',
            'date_required' => 'Informe uma data e uma hora',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Calculadora de IVA',
        'title' => 'Calculadora de IVA - Adicione ou Remova IVA e GST',
        'description' => 'Adicione IVA a um preço ou descubra o preço líquido e o imposto em um preço que já o inclui. Funciona com qualquer alíquota, inclusive GST e imposto sobre vendas.',
        'faq' => [
            [
                'question' => 'Como remover o IVA de um preço?',
                'answer' => 'Divida o preço por 1 mais a alíquota. Com 20% de IVA, 120 ÷ 1,20 = 100, então o IVA é 20.',
            ],
            [
                'question' => 'Por que não posso simplesmente subtrair 20% do total?',
                'answer' => 'Porque o IVA é 20% do preço líquido, não do total. 20% de 120 é 24, mas o IVA incluído é de apenas 20.',
            ],
            [
                'question' => 'Qual alíquota devo usar?',
                'answer' => 'As alíquotas dependem do país e do produto. Consulte a alíquota atual na sua autoridade fiscal.',
            ],
        ],
        'fields' => [
            'price' => 'Preço',
            'vat_rate' => 'Alíquota de IVA',
        ],
        'labels' => [
            'net' => 'Preço sem IVA',
            'vat' => 'IVA',
            'gross' => 'Preço com IVA',
            'price_required' => 'Informe um preço',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Calculadora de Salário do Vietnã',
        'title' => 'Calculadora de Salário Bruto para Líquido no Vietnã 2027',
        'description' => 'Converta um salário vietnamita de bruto para líquido ou de líquido para bruto, com as alíquotas de seguro de 2027, deduções familiares e imposto de renda pessoa física.',
        'faq' => [
            [
                'question' => 'Como é calculado o salário líquido no Vietnã?',
                'answer' => 'O salário líquido é o salário bruto menos o seguro obrigatório (10,5%) e o imposto de renda pessoa física. O imposto incide sobre o que sobra após o seguro e as deduções familiares.',
            ],
            [
                'question' => 'Quais são as deduções familiares?',
                'answer' => '15,5 milhões de VND por mês para você e 6,2 milhões de VND para cada dependente registrado.',
            ],
            [
                'question' => 'O que é o salário de contribuição do seguro?',
                'answer' => 'O salário que sua empresa declara para o seguro social. Se for menor que o seu salário bruto, informe-o. Deixe 0 para usar o salário integral.',
            ],
        ],
        'fields' => [
            'salary' => 'Salário mensal (VND)',
            'dependents' => 'Número de dependentes',
            'insurance_salary' => 'Salário de contribuição do seguro (VND, 0 = salário integral)',
        ],
        'labels' => [
            'gross' => 'Salário bruto',
            'net' => 'Salário líquido',
            'insurance' => 'Seguro',
            'social' => 'Seguro social',
            'health' => 'Seguro de saúde',
            'unemployment' => 'Seguro-desemprego',
            'income' => 'Renda antes do imposto',
            'personal_deduction' => 'Dedução pessoal',
            'dependents_deduction' => 'Dedução por dependentes',
            'taxable' => 'Renda tributável',
            'tax' => 'Imposto de renda pessoa física',
            'note' => 'Estimativa para residentes fiscais com contrato de trabalho de 3 meses ou mais, usando as regras em vigor a partir de 1º de janeiro de 2027. Auxílios isentos de imposto não estão incluídos.',
            'salary_required' => 'Informe um salário',
            'salary_too_high' => 'Este salário é alto demais para calcular',
            'insurance_too_high' => 'O salário de contribuição do seguro é alto demais para este salário',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Calculadora de Gorjeta',
        'title' => 'Calculadora de Gorjeta - Divida a Conta com a Gorjeta',
        'description' => 'Calcule a gorjeta de uma conta e quanto cada pessoa paga ao dividi-la.',
        'faq' => [
            [
                'question' => 'Quanto devo dar de gorjeta?',
                'answer' => 'Depende do país. Nos Estados Unidos, de 15% a 20% é comum em restaurantes, enquanto em muitos outros países o serviço já está incluído ou um valor pequeno basta.',
            ],
            [
                'question' => 'Devo calcular a gorjeta sobre o valor antes ou depois dos impostos?',
                'answer' => 'Qualquer um serve. O valor antes dos impostos é a opção tradicional e resulta em uma gorjeta um pouco menor.',
            ],
            [
                'question' => 'O que faz o arredondamento para cima?',
                'answer' => 'Cada parte sobe para o próximo valor inteiro, e o excedente é somado à gorjeta.',
            ],
        ],
        'fields' => [
            'bill' => 'Conta',
            'tip_percent' => 'Gorjeta',
            'people' => 'Número de pessoas',
        ],
        'labels' => [
            'per_person' => 'Cada pessoa paga',
            'tip' => 'Gorjeta',
            'bill' => 'Conta',
            'total' => 'Total com gorjeta',
            'people' => 'Pessoas',
            'tip_per_person' => 'Gorjeta por pessoa',
            'bill_required' => 'Informe o valor da conta',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Calculadora de CR',
        'title' => 'Calculadora de CR - Coeficiente de Rendimento por Créditos',
        'description' => 'Calcule seu coeficiente de rendimento a partir de notas em letras na escala de 4,0, ou uma média ponderada de notas numéricas em qualquer escala.',
        'faq' => [
            [
                'question' => 'Como se calcula o CR?',
                'answer' => 'Multiplique os pontos de cada nota pelos créditos da disciplina, some os resultados e divida pelo total de créditos.',
            ],
            [
                'question' => 'Quantos pontos vale cada letra?',
                'answer' => 'A vale 4, B vale 3, C vale 2, D vale 1 e F vale 0. Um mais soma 0,3 e um menos subtrai 0,3, mas A+ também conta como 4.',
            ],
            [
                'question' => 'Posso usar para notas de 0 a 10, 20 ou 100?',
                'answer' => 'Sim. Escolha notas numéricas e informe todas as notas na mesma escala. O resultado também fica nessa escala.',
            ],
        ],
        'labels' => [
            'course' => 'Disciplina',
            'credits' => 'Créditos',
            'grade' => 'Nota',
            'add' => 'Adicionar disciplina',
            'remove' => 'Remover disciplina',
            'gpa' => 'CR',
            'average' => 'Média',
            'total_credits' => 'Total de créditos',
            'empty' => 'Escolha uma nota para pelo menos uma disciplina.',
        ],
    ],

    'online-timer' => [
        'name' => 'Timer Online',
        'title' => 'Timer Online, Cronômetro e Pomodoro - Grátis com Som',
        'description' => 'Um timer regressivo com som, um cronômetro com voltas e um timer Pomodoro para trabalho focado, tudo em uma só página.',
        'faq' => [
            [
                'question' => 'O timer continua funcionando em outra aba?',
                'answer' => 'Sim. Ele continua contando e toca o alarme enquanto você usa outras abas, e o tempo restante aparece no título da aba. Não feche a aba nem deixe o computador entrar em repouso.',
            ],
            [
                'question' => 'Por que não ouço nenhum som?',
                'answer' => 'Verifique se o Som está ativado, se a aba não está silenciada e se o volume está alto. No celular, desative também o modo silencioso.',
            ],
            [
                'question' => 'O que é a técnica Pomodoro?',
                'answer' => 'Você trabalha por 25 minutos e descansa por 5. Após quatro sessões, faz uma pausa mais longa de 15 minutos.',
            ],
        ],
        'labels' => [
            'hours' => 'Horas',
            'minutes' => 'Minutos',
            'seconds' => 'Segundos',
            'minutes_short' => 'min',
            'start' => 'Iniciar',
            'pause' => 'Pausar',
            'lap' => 'Volta',
            'skip' => 'Pular',
            'finished' => 'O tempo acabou!',
            'focus' => 'Foco',
            'short_break' => 'Pausa curta',
            'long_break' => 'Pausa longa',
            'sessions' => 'Sessões concluídas',
            'lap_time' => 'Tempo da volta',
            'total_time' => 'Tempo total',
        ],
    ],
];
