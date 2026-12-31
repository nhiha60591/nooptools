<?php

return [
    'json-formatter' => [
        'name' => 'Formateador JSON',
        'title' => 'Formateador y validador de JSON en línea',
        'description' => 'Formatea, valida, minifica y ordena JSON. Los errores indican la línea y columna exactas.',
        'faq' => [
            [
                'question' => '¿Se envía mi JSON a un servidor?',
                'answer' => 'No. El formato y la validación se ejecutan por completo en tu navegador.',
            ],
            [
                'question' => '¿También puedo minificar JSON?',
                'answer' => 'Sí. Elige Minificar en Modo para quitar todos los espacios.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON no válido',
            'location' => 'línea :line, columna :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'Visor JSON',
        'title' => 'Visor JSON en línea: explora JSON como árbol',
        'description' => 'Visualiza JSON como un árbol plegable. Busca claves y valores y copia la ruta de cualquier nodo.',
        'faq' => [
            [
                'question' => '¿Se envía mi JSON a un servidor?',
                'answer' => 'No. El JSON se analiza y se dibuja como árbol por completo en tu navegador.',
            ],
            [
                'question' => '¿Cómo obtengo la ruta de un valor?',
                'answer' => 'Haz clic en cualquier fila del árbol. Su ruta, como $.users[0].name, aparece debajo del árbol con un botón para copiarla.',
            ],
            [
                'question' => '¿Puede abrir archivos grandes?',
                'answer' => 'Sí. Al principio solo se dibujan los primeros niveles y los más profundos se dibujan al abrirlos, así que los documentos grandes siguen siendo rápidos.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON no válido',
            'location' => 'línea :line, columna :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'Formateador XML',
        'title' => 'Formateador y embellecedor de XML en línea',
        'description' => 'Da formato a XML y lo valida con la sangría que elijas.',
        'faq' => [
            [
                'question' => '¿Valida mi XML?',
                'answer' => 'Sí. El analizador XML de tu navegador revisa el documento e informa del primer error.',
            ],
            [
                'question' => '¿Se conservan los comentarios y CDATA?',
                'answer' => 'Sí. Los comentarios, secciones CDATA e instrucciones de procesamiento se mantienen.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML no válido',
        ],
    ],

    'sql-formatter' => [
        'name' => 'Formateador SQL',
        'title' => 'Formateador de SQL en línea',
        'description' => 'Formatea consultas SQL para MySQL, PostgreSQL, SQLite, SQL Server y Oracle.',
        'faq' => [
            [
                'question' => '¿Qué dialectos SQL se admiten?',
                'answer' => 'SQL estándar, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) y Oracle PL/SQL.',
            ],
            [
                'question' => '¿Se ejecuta mi consulta?',
                'answer' => 'No. La consulta solo se reformatea en tu navegador y nunca se ejecuta.',
            ],
        ],
        'labels' => [
            'invalid' => 'No se pudo formatear el SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'Embellecedor de HTML, CSS y JS',
        'title' => 'Embellecedor de HTML, CSS y JavaScript en línea',
        'description' => 'Embellece código HTML, CSS y JavaScript minificado o desordenado.',
        'faq' => [
            [
                'question' => '¿Puede desminificar código?',
                'answer' => 'Sí. Pega código minificado y se volverá a sangrar en líneas legibles.',
            ],
            [
                'question' => '¿Cambia el funcionamiento de mi código?',
                'answer' => 'No. Solo cambian los espacios y saltos de línea.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'Conversor JSON, YAML, XML y CSV',
        'title' => 'Convertir JSON a YAML, XML, CSV o TOML en línea',
        'description' => 'Convierte datos entre JSON, YAML, XML, CSV y TOML en cualquier dirección.',
        'faq' => [
            [
                'question' => '¿Cómo se escriben los objetos anidados en CSV?',
                'answer' => 'Cada fila debe ser un objeto. Los valores anidados se escriben como texto JSON en su celda.',
            ],
            [
                'question' => '¿Cómo se asigna XML a JSON?',
                'answer' => 'Los atributos son claves que empiezan por @, los elementos repetidos son arrays y el texto mixto va en #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Entrada no válida',
            'xml_unsupported' => 'La entrada XML necesita un navegador con DOMParser.',
            'csv_needs_rows' => 'La salida CSV necesita una lista de objetos, por ejemplo [{"id": 1}].',
            'row' => 'fila :row',
            'toml_needs_table' => 'La salida TOML necesita un objeto JSON en el nivel superior, por ejemplo {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown a HTML',
        'title' => 'Conversor de Markdown a HTML con vista previa',
        'description' => 'Convierte Markdown al estilo GitHub en HTML y previsualiza el resultado.',
        'faq' => [
            [
                'question' => '¿Qué variante de Markdown se usa?',
                'answer' => 'Markdown al estilo GitHub, con tablas, listas de tareas y bloques de código.',
            ],
            [
                'question' => '¿Es segura la vista previa?',
                'answer' => 'Sí. La vista previa se muestra en un entorno aislado donde no se ejecutan scripts.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML a Markdown',
        'title' => 'Conversor de HTML a Markdown en línea',
        'description' => 'Convierte HTML en Markdown limpio, CommonMark o al estilo GitHub, en tu navegador.',
        'faq' => [
            [
                'question' => '¿Qué diferencia hay entre CommonMark y GFM?',
                'answer' => 'CommonMark es el estándar estricto de Markdown. Markdown al estilo GitHub lo amplía con tablas, tachado y listas de tareas. En modo CommonMark, las tablas y el tachado se mantienen como HTML, algo que CommonMark permite.',
            ],
            [
                'question' => '¿Se convierten los scripts y estilos?',
                'answer' => 'No. Los elementos de script, estilo y formulario se eliminan, porque Markdown no tiene equivalente.',
            ],
            [
                'question' => '¿Puedo convertir Markdown de nuevo a HTML?',
                'answer' => 'Sí. Usa el conversor de Markdown a HTML, que además muestra una vista previa en vivo.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Conversor de marca de tiempo Unix',
        'title' => 'Convertir marca de tiempo Unix a fecha',
        'description' => 'Convierte marcas de tiempo Unix a fechas y fechas a marcas de tiempo, en UTC y en tu zona horaria.',
        'faq' => [
            [
                'question' => '¿Segundos o milisegundos?',
                'answer' => 'Ambos. Los números de 12 o más dígitos se leen como milisegundos.',
            ],
            [
                'question' => '¿Qué formatos de fecha puedo escribir?',
                'answer' => 'ISO 8601, como 2026-01-31T09:00:00Z, y la mayoría de formatos comunes.',
            ],
        ],
        'labels' => [
            'invalid' => 'Escribe una marca de tiempo Unix o una fecha.',
            'unix_seconds' => 'Unix (segundos)',
            'unix_milliseconds' => 'Unix (milisegundos)',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Hora local (:zone)',
            'relative' => 'Relativo',
        ],
    ],

    'color-converter' => [
        'name' => 'Conversor de colores',
        'title' => 'Conversor de colores: HEX, RGB, HSL y OKLCH',
        'description' => 'Convierte colores entre HEX, RGB, HSL y OKLCH, con transparencia.',
        'faq' => [
            [
                'question' => '¿Qué formatos de entrada funcionan?',
                'answer' => 'HEX (#rgb, #rrggbb, con alfa), rgb(), hsl() y oklch() con sintaxis moderna o con comas.',
            ],
            [
                'question' => '¿Qué es OKLCH?',
                'answer' => 'Un espacio de color en el que cambios iguales se perciben igual de distintos. Lo admiten todos los navegadores modernos.',
            ],
        ],
        'labels' => [
            'invalid' => 'Color no reconocido. Usa HEX, rgb(), hsl() u oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Conversor de mayúsculas y minúsculas',
        'title' => 'Conversor de formato: camelCase, snake_case, kebab-case',
        'description' => 'Convierte texto a camelCase, PascalCase, snake_case, kebab-case, Tipo Título y más.',
        'faq' => [
            [
                'question' => '¿Puedo convertir varias líneas a la vez?',
                'answer' => 'Sí. Cada línea se convierte por separado.',
            ],
            [
                'question' => '¿Se tratan bien las siglas?',
                'answer' => 'Sí. "getUserByID" y "HTTPResponse" se separan en las palabras correctas.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Codificar y decodificar Base64',
        'title' => 'Codificador y decodificador Base64 en línea',
        'description' => 'Codifica texto en Base64 o decodifica Base64 a texto, con soporte completo de UTF-8.',
        'faq' => [
            [
                'question' => '¿Qué es Base64 seguro para URL?',
                'answer' => 'Usa - y _ en lugar de + y /, y quita el relleno =, para que quepa en URLs.',
            ],
            [
                'question' => '¿Admite tildes y emojis?',
                'answer' => 'Sí. El texto se codifica primero como UTF-8.',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 no válido, o el resultado no es texto UTF-8.',
        ],
    ],

    'url-encoder' => [
        'name' => 'Codificar y decodificar URL',
        'title' => 'Codificador y decodificador de URL en línea',
        'description' => 'Codifica con porcentajes o decodifica URLs y valores de query string.',
        'faq' => [
            [
                'question' => '¿Componente de URL o URL completa?',
                'answer' => 'Componente de URL también codifica / ? & =. URL completa los conserva para que la URL siga funcionando.',
            ],
            [
                'question' => '¿Se decodifica + como espacio?',
                'answer' => 'Sí, al decodificar un componente de URL, como en los formularios HTML.',
            ],
        ],
        'labels' => [
            'invalid' => 'Codificación con porcentajes no válida en la línea :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'Decodificador JWT',
        'title' => 'Decodificador JWT: lee los claims de un JSON Web Token',
        'description' => 'Decodifica un JSON Web Token para leer su cabecera, payload y caducidad.',
        'faq' => [
            [
                'question' => '¿Es seguro pegar un token aquí?',
                'answer' => 'El token solo se decodifica en tu navegador. Aun así, evita compartir tokens de producción activos.',
            ],
            [
                'question' => '¿Verifica la firma?',
                'answer' => 'No. Verificarla requiere el secreto o la clave pública, que nunca deben salir de tu servidor.',
            ],
        ],
        'labels' => [
            'invalid' => 'Un JWT tiene tres partes separadas por puntos.',
            'invalid_part' => 'No se pudo decodificar :part.',
            'header' => 'Cabecera',
            'payload' => 'Payload',
            'claims' => 'Fechas',
            'issued_at' => 'Emitido',
            'not_before' => 'Válido desde',
            'expires_at' => 'Caduca',
            'expired' => 'caducado',
            'not_expired' => 'todavía válido',
            'signature_note' => 'Firma no verificada: se necesita el secreto o la clave pública.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'Generador de UUID y ULID',
        'title' => 'Generador de UUID v4, UUID v7 y ULID',
        'description' => 'Genera en bloque UUID v4 aleatorios, UUID v7 ordenados por tiempo y ULID.',
        'faq' => [
            [
                'question' => '¿Qué versión debo usar?',
                'answer' => 'UUID v7 y ULID se ordenan por fecha de creación, ideal para claves de bases de datos. UUID v4 es totalmente aleatorio.',
            ],
            [
                'question' => '¿Son lo bastante aleatorios?',
                'answer' => 'Sí. Usan el generador aleatorio criptográficamente seguro de tu navegador.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Generador de hash',
        'title' => 'Generador de hash MD5, SHA-1, SHA-256 y SHA-512',
        'description' => 'Genera hashes MD5, SHA-1, SHA-256, SHA-384 y SHA-512 de cualquier texto.',
        'faq' => [
            [
                'question' => '¿Puedo usarlo para contraseñas?',
                'answer' => 'No guardes contraseñas como hashes simples. Usa bcrypt o Argon2 en tu servidor.',
            ],
            [
                'question' => '¿Sigue siendo seguro MD5?',
                'answer' => 'Solo para sumas de verificación. MD5 y SHA-1 no son seguros para usos de seguridad.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Los hashes SHA necesitan una conexión segura (HTTPS). Abre esta página con HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Contador de palabras y caracteres',
        'title' => 'Contador de palabras y caracteres en línea',
        'description' => 'Cuenta palabras, caracteres, frases, párrafos y tiempo de lectura en cualquier idioma.',
        'faq' => [
            [
                'question' => '¿Cuenta palabras en japonés o chino?',
                'answer' => 'Sí. Las palabras se detectan con el segmentador de texto de tu navegador, que conoce cada idioma.',
            ],
            [
                'question' => '¿Cómo se calcula el tiempo de lectura?',
                'answer' => 'A 200 palabras por minuto, redondeando hacia arriba.',
            ],
        ],
        'labels' => [
            'words' => 'Palabras',
            'characters' => 'Caracteres',
            'characters_no_spaces' => 'Caracteres sin espacios',
            'sentences' => 'Frases',
            'paragraphs' => 'Párrafos',
            'lines' => 'Líneas',
            'reading_time' => 'Tiempo de lectura',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'Visor XML',
        'title' => 'Visor XML en línea: explora XML como árbol',
        'description' => 'Visualiza XML como un árbol plegable con atributos, búsqueda y rutas. También lo formatea y valida.',
        'faq' => [
            [
                'question' => '¿Se envía mi XML a un servidor?',
                'answer' => 'No. El XML se analiza y se dibuja como árbol en tu navegador.',
            ],
            [
                'question' => '¿Cómo se muestran los atributos?',
                'answer' => 'Los atributos aparecen como claves que empiezan por @, como @id. El texto mezclado con elementos aparece como #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML no válido',
        ],
    ],

    'html-viewer' => [
        'name' => 'Visor HTML',
        'title' => 'Visor HTML en línea: previsualiza y embellece HTML',
        'description' => 'Pega HTML para verlo renderizado y bien indentado. Los scripts se bloquean, así que la vista previa es segura.',
        'faq' => [
            [
                'question' => '¿Se ejecuta el JavaScript de mi HTML?',
                'answer' => 'No. La vista previa es un marco aislado sin scripts, así que el código pegado no puede ejecutarse ni acceder a esta página.',
            ],
            [
                'question' => '¿Se sube mi HTML?',
                'answer' => 'No. El formato y la vista previa se hacen en tu navegador.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'Validador CSS',
        'title' => 'Validador CSS en línea: busca errores en CSS',
        'description' => 'Encuentra propiedades desconocidas, valores no válidos, selectores incorrectos y llaves sin cerrar, con número de línea.',
        'faq' => [
            [
                'question' => '¿Cómo decide el validador qué es válido?',
                'answer' => 'Consulta el motor CSS de tu navegador. Se informa de cualquier propiedad o valor que tu navegador no admita, así que los resultados siguen a los navegadores modernos.',
            ],
            [
                'question' => '¿Por qué se marca una propiedad con prefijo?',
                'answer' => 'Prefijos como -moz- solo funcionan en un navegador. Si tu navegador no la conoce, aparece en la lista para que compruebes si aún hace falta.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tu navegador no puede comprobar CSS.',
            'missing_colon' => 'Se esperaba "propiedad: valor" y se encontró ":text"',
            'empty_value' => '":property" no tiene valor',
            'unknown_property' => 'Propiedad desconocida ":property"',
            'unknown_vendor_property' => 'Este navegador no admite la propiedad con prefijo ":property"',
            'invalid_value' => 'Valor no válido para ":property": :value',
            'unknown_at_rule' => 'Regla @ desconocida :name',
            'missing_selector' => 'A una regla le falta el selector',
            'invalid_selector' => 'Selector no válido ":selector"',
            'unexpected_brace' => '"}" inesperada sin bloque abierto',
            'unexpected_text' => 'Texto inesperado ":text"',
            'unclosed_block' => 'El bloque abierto aquí nunca se cierra',
            'valid' => 'No se encontraron errores.',
            'summary' => 'Se revisaron :rules reglas y :declarations declaraciones.',
            'found' => 'Se encontraron :count problemas',
            'line' => 'Línea :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel a tabla HTML',
        'title' => 'Convertidor de Excel a tabla HTML en línea',
        'description' => 'Pega celdas de Excel o Google Sheets, o CSV, y obtén una tabla HTML limpia con vista previa.',
        'faq' => [
            [
                'question' => '¿Puedo subir un archivo .xlsx?',
                'answer' => 'No directamente. Selecciona las celdas en Excel, cópialas y pégalas aquí. También puedes abrir un archivo CSV.',
            ],
            [
                'question' => '¿Se escapa el HTML?',
                'answer' => 'Sí. Caracteres como < y & se escapan, así que la tabla muestra exactamente lo que pegaste.',
            ],
        ],
        'labels' => [
            'empty' => 'No se encontraron filas',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Conversor de bases numéricas',
        'title' => 'Hexadecimal a decimal, decimal a hexadecimal y binario',
        'description' => 'Convierte números entre decimal, hexadecimal, binario y octal. Admite números muy grandes y negativos.',
        'faq' => [
            [
                'question' => '¿Cómo sabe en qué base escribí?',
                'answer' => 'Usa un prefijo: 0x para hexadecimal, 0b para binario, 0o para octal. Sin prefijo, solo dígitos es decimal y letras A-F es hexadecimal. También puedes elegir la base en Desde.',
            ],
            [
                'question' => '¿Hay un límite de tamaño?',
                'answer' => 'En la práctica no. Los números se tratan como enteros grandes y se conserva cada dígito.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es un número válido: :value',
            'decimal' => 'Decimal',
            'hex' => 'Hexadecimal',
            'binary' => 'Binario',
            'octal' => 'Octal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Conversor de REM a PX',
        'title' => 'Conversor de REM a PX y de PX a REM',
        'description' => 'Convierte rem a px y px a rem con cualquier tamaño de fuente base. Sirve para valores sueltos y bloques CSS.',
        'faq' => [
            [
                'question' => '¿Qué tamaño base debo usar?',
                'answer' => 'Los navegadores usan 16px por defecto, así que 1rem = 16px. Cámbialo si tu sitio define otro tamaño en el elemento html.',
            ],
            [
                'question' => '¿Puedo pegar CSS?',
                'answer' => 'Sí. Se convierte cada valor rem (o px, en el otro sentido) del texto y el resto se mantiene.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'El tamaño base debe ser mayor que 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Generador de tonos de color',
        'title' => 'Generador de tintes, sombras y tonos desde HEX',
        'description' => 'Crea tintes, sombras y tonos de cualquier color HEX, RGB o HSL en pasos del 10%. Haz clic en una muestra para copiarla.',
        'faq' => [
            [
                'question' => '¿Qué diferencia hay entre tintes, sombras y tonos?',
                'answer' => 'Un tinte añade blanco, una sombra añade negro y un tono añade gris. Cada fila va de tu color a la mezcla pura en pasos del 10%.',
            ],
            [
                'question' => '¿Qué formatos de color puedo usar?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() y oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Color no válido. Prueba #3b82f6, rgb(59 130 246) o hsl(217 91% 60%).',
            'tints' => 'Tintes',
            'shades' => 'Sombras',
            'tones' => 'Tonos',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Imagen a Base64',
        'title' => 'Convertidor de imagen a Base64 en línea',
        'description' => 'Convierte una imagen en data URL Base64, fondo CSS, etiqueta img de HTML o Markdown. Funciona sin conexión.',
        'faq' => [
            [
                'question' => '¿Se sube mi imagen?',
                'answer' => 'No. Tu navegador lee el archivo y nunca sale de tu dispositivo.',
            ],
            [
                'question' => '¿Cuándo conviene incrustar una imagen en Base64?',
                'answer' => 'Para iconos e imágenes pequeñas, para ahorrar una petición. Base64 ocupa un tercio más que el archivo, así que usa archivos normales para imágenes grandes.',
            ],
        ],
        'labels' => [
            'invalid' => 'No se pudo leer este archivo como imagen',
        ],
    ],

    'background-remover' => [
        'name' => 'Eliminador de fondo',
        'title' => 'Quitar el fondo de una imagen online, gratis',
        'description' => 'Quita el fondo de una foto en segundos. Obtén un PNG transparente o coloca el sujeto sobre un color sólido.',
        'faq' => [
            [
                'question' => '¿Se sube mi imagen?',
                'answer' => 'Solo con el método de IA. Las imágenes con un fondo liso de un solo color, como la mayoría de los logotipos e iconos, se procesan en tu navegador y nunca salen de tu dispositivo. Las fotos se envían por HTTPS a nuestro servidor para el modelo de IA y se eliminan en una hora. Nunca se comparten ni se usan para nada más.',
            ],
            [
                'question' => '¿Qué hacen Automático, IA y Fondo sólido?',
                'answer' => 'Fondo sólido elimina un color de fondo uniforme con bordes suaves, lo que da el resultado más nítido en logotipos, iconos y gráficos. IA encuentra el sujeto en una foto. Automático usa Fondo sólido cuando los bordes de tu imagen son de un solo color, y IA en los demás casos. Sube la tolerancia de color si queda algo de fondo y bájala si desaparecen partes del sujeto.',
            ],
            [
                'question' => '¿Qué imágenes funcionan mejor?',
                'answer' => 'Fotos con un sujeto claro, como una persona, un producto o una mascota, sobre un fondo que se distinga de él. El pelo fino y los objetos translúcidos pueden requerir un pequeño retoque.',
            ],
            [
                'question' => '¿Qué formatos y tamaños se admiten?',
                'answer' => 'Imágenes PNG, JPG y WebP de hasta 20 MB y 6000 × 6000 píxeles. El resultado siempre es un PNG del mismo tamaño que tu imagen.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Usa una imagen PNG, JPG o WebP de hasta 20 MB y 6000 × 6000 píxeles',
            'rate_limited' => 'Demasiadas imágenes en poco tiempo. Espera un minuto e inténtalo de nuevo',
            'timeout' => 'Esto está tardando demasiado. Inténtalo de nuevo o prueba con una imagen más pequeña',
            'failed' => 'No se pudo quitar el fondo de esta imagen. Prueba con otra',
            'network' => 'No se pudo conectar con el servidor. Comprueba tu conexión e inténtalo de nuevo',
            'method_solid' => 'Fondo sólido · en tu navegador',
            'method_ai' => 'IA',
        ],
    ],

    'image-compressor' => [
        'name' => 'Compresor de imágenes',
        'title' => 'Comprimir imágenes online: reduce el tamaño de archivos JPG, PNG y WebP',
        'description' => 'Reduce el tamaño de tus imágenes JPG, PNG y WebP en el navegador. Elige una calidad y comprueba cuánto espacio ahorras. No se sube nada.',
        'faq' => [
            [
                'question' => '¿Se sube mi imagen?',
                'answer' => 'No. La imagen se comprime en tu navegador y nunca sale de tu dispositivo.',
            ],
            [
                'question' => '¿Qué hace la opción Inteligente?',
                'answer' => 'Mantiene las fotos JPG como JPG y guarda todo lo demás, como capturas de pantalla y gráficos PNG, como WebP. WebP pesa mucho menos que PNG y conserva la transparencia.',
            ],
            [
                'question' => '¿Qué calidad debo usar?',
                'answer' => 'Entre el 70 y el 80 % es un buen equilibrio para fotos en la web: el archivo pesa mucho menos y la diferencia apenas se nota. Usa un valor más bajo para miniaturas y uno más alto para imágenes que se van a ampliar.',
            ],
            [
                'question' => '¿Por qué mi imagen no pesa menos?',
                'answer' => 'Ya está bien comprimida. Si volver a comprimirla no ahorra espacio, recibes el original.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tu navegador no puede abrir esta imagen. Prueba con un archivo PNG, JPG, GIF o WebP',
            'size_change' => 'antes :from (:percent)',
            'already_small' => 'ya está bien comprimida, se mantiene el original',
        ],
    ],

    'image-resizer' => [
        'name' => 'Redimensionador de imágenes',
        'title' => 'Redimensionar imágenes online: cambia el ancho y el alto en píxeles',
        'description' => 'Cambia el tamaño de una imagen JPG, PNG o WebP a un ancho y alto exactos en píxeles, manteniendo las proporciones si quieres. Funciona en tu navegador.',
        'faq' => [
            [
                'question' => '¿Cómo mantengo las proporciones?',
                'answer' => 'Introduce solo el ancho o solo el alto y deja el otro en 0. Se calcula automáticamente. Si indicas ambos y eliges Mantener proporciones, la imagen se ajusta dentro de ese tamaño.',
            ],
            [
                'question' => '¿Puedo hacer más grande una imagen?',
                'answer' => 'Sí, hasta 10 000 píxeles por lado. Ampliar no puede añadir detalle, así que una imagen pequeña se verá más borrosa.',
            ],
            [
                'question' => '¿Qué formato obtengo?',
                'answer' => 'El mismo que tu imagen: JPG sigue siendo JPG, PNG sigue siendo PNG y WebP sigue siendo WebP. Otros formatos, como GIF, se guardan como PNG.',
            ],
            [
                'question' => '¿Se sube mi imagen?',
                'answer' => 'No. Se redimensiona en tu navegador y nunca sale de tu dispositivo.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tu navegador no puede abrir esta imagen. Prueba con un archivo PNG, JPG, GIF o WebP',
            'size_required' => 'Introduce un ancho, un alto o ambos',
            'too_large' => 'El resultado puede tener como máximo :max píxeles por lado',
            'original_size' => 'antes :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Conversor de imágenes',
        'title' => 'Conversor de imágenes: convierte PNG, JPG y WebP online',
        'description' => 'Convierte imágenes entre PNG, JPG y WebP en tu navegador: WebP a PNG, PNG a JPG, JPG a WebP y más. No se sube nada.',
        'faq' => [
            [
                'question' => '¿Qué formatos puedo convertir?',
                'answer' => 'Cualquier imagen que tu navegador pueda abrir, como PNG, JPG, GIF, WebP, SVG, BMP y AVIF, a PNG, JPG o WebP.',
            ],
            [
                'question' => '¿Qué pasa con la transparencia?',
                'answer' => 'PNG y WebP la conservan. JPG no admite transparencia, así que las zonas transparentes se rellenan con el color de fondo que elijas.',
            ],
            [
                'question' => '¿Qué cambia la calidad?',
                'answer' => 'El nivel de compresión de JPG y WebP. Una calidad más baja da un archivo más pequeño. PNG no tiene pérdida, por lo que la calidad no se aplica.',
            ],
            [
                'question' => '¿Se admiten GIF animados?',
                'answer' => 'Solo se convierte el primer fotograma.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tu navegador no puede abrir esta imagen. Prueba con un archivo PNG, JPG, GIF o WebP',
            'format_unsupported' => 'tu navegador no puede guardar este formato, se guardó como PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Girar y voltear imagen',
        'title' => 'Girar imagen online - Girar 90° y voltear imágenes',
        'description' => 'Gira una imagen 90°, 180° o 270° y voltéala horizontal o verticalmente para crear un efecto espejo. Funciona en tu navegador, no se sube nada.',
        'faq' => [
            [
                'question' => '¿Por qué mi foto sale de lado?',
                'answer' => 'Los teléfonos guardan la orientación con la que se sostuvieron por separado de la imagen, y algunas aplicaciones la ignoran. Gira la foto aquí y descárgala para corregirla definitivamente.',
            ],
            [
                'question' => '¿Cómo hago el efecto espejo en una imagen?',
                'answer' => 'Activa Voltear horizontalmente para intercambiar la izquierda y la derecha, como en un espejo. Voltear verticalmente la pone boca abajo.',
            ],
            [
                'question' => '¿Girar la imagen reduce la calidad?',
                'answer' => 'Las imágenes PNG conservan todos los píxeles. JPG y WebP se vuelven a guardar con alta calidad, por lo que la diferencia es muy difícil de apreciar.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tu navegador no puede abrir esta imagen. Prueba con un archivo PNG, JPG, GIF o WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 a imagen',
        'title' => 'Decodificador de Base64 a imagen en línea',
        'description' => 'Pega Base64 o una data URL para ver la imagen, su tamaño y descargarla como archivo.',
        'faq' => [
            [
                'question' => '¿Necesito el prefijo data:image/...?',
                'answer' => 'No. También funciona Base64 sin prefijo. El tipo de imagen se detecta por los primeros bytes del archivo.',
            ],
            [
                'question' => '¿Qué formatos se admiten?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO y AVIF, siempre que tu navegador pueda mostrarlos.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es Base64 válido',
            'not_image' => 'Este Base64 no contiene una imagen que tu navegador pueda mostrar',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binario a texto',
        'title' => 'Convertidor de binario a texto y ASCII en línea',
        'description' => 'Convierte binario, hexadecimal, octal o códigos ASCII decimales a texto y viceversa. Admite UTF-8 y emoji.',
        'faq' => [
            [
                'question' => '¿Qué hace el formato decimal?',
                'answer' => 'Lee y escribe códigos de carácter, como 72 105 para "Hi". Son los códigos ASCII del texto en inglés y los puntos de código Unicode para el resto.',
            ],
            [
                'question' => '¿Necesito espacios entre bytes?',
                'answer' => 'No. Una secuencia larga como 0100100001101001 se divide en bytes de 8 bits automáticamente.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" no es válido para este formato',
            'byte_range' => '":token" es mayor que un byte (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Cifrar y descifrar texto',
        'title' => 'Cifra y descifra texto en línea con AES-256',
        'description' => 'Cifra texto con una contraseña usando AES-256-GCM y descífralo con la misma contraseña.',
        'faq' => [
            [
                'question' => '¿Qué tan seguro es el cifrado?',
                'answer' => 'Usa AES-256-GCM. La clave se obtiene de tu contraseña con PBKDF2-SHA-256, 250.000 rondas y una sal aleatoria, así que lo más importante es una contraseña larga.',
            ],
            [
                'question' => '¿Por qué el resultado cambia cada vez?',
                'answer' => 'Cada vez se usan una sal y un IV aleatorios nuevos, así que el mismo texto nunca da el mismo resultado. Cualquiera de ellos se puede descifrar.',
            ],
            [
                'question' => '¿Puedo descifrar texto de otras herramientas?',
                'answer' => 'Solo el texto creado con esta herramienta. Otras usan formatos distintos.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tu navegador no admite el cifrado aquí. Usa una página segura (https).',
            'password_required' => 'Introduce una contraseña',
            'invalid' => 'Este texto no fue cifrado con esta herramienta',
            'wrong_password' => 'Contraseña incorrecta o el texto se modificó',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Generador de emojis aleatorios',
        'title' => 'Generador de emojis aleatorios',
        'description' => 'Obtén emojis aleatorios de todas las categorías o solo caras, animales, comida, banderas y más.',
        'faq' => [
            [
                'question' => '¿Son realmente aleatorios?',
                'answer' => 'Sí. Se usa el generador de números aleatorios seguro de tu navegador.',
            ],
            [
                'question' => '¿Por qué algunos emojis se ven distintos?',
                'answer' => 'Cada sistema dibuja los emojis con su propia fuente, así que se ven algo diferentes en Apple, Android y Windows.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Generador de códigos 2FA',
        'title' => 'Generador de códigos 2FA - Obtén códigos 2FA a partir de una clave secreta (TOTP)',
        'description' => 'Pega una clave secreta 2FA o un enlace otpauth:// y obtén el código actual de verificación en dos pasos de 6 dígitos. Los códigos se generan en tu navegador y se actualizan automáticamente.',
        'faq' => [
            [
                'question' => '¿Se envía mi secreto 2FA a algún sitio?',
                'answer' => 'No. Los códigos se calculan en tu navegador con la API Web Crypto. Tu secreto nunca se envía a nuestros servidores ni se almacena.',
            ],
            [
                'question' => '¿Dónde encuentro mi clave secreta 2FA?',
                'answer' => 'Al activar la autenticación en dos pasos, la mayoría de los sitios muestran un código QR con un enlace del tipo «¿No puedes escanearlo?» que revela la clave, una cadena de letras A–Z y dígitos 2–7.',
            ],
            [
                'question' => '¿Por qué se rechaza mi código?',
                'answer' => 'Los códigos dependen de la hora, así que comprueba que el reloj de tu dispositivo sea correcto. Revisa también los dígitos, el periodo y el algoritmo si el sitio usa ajustes no estándar.',
            ],
            [
                'question' => '¿Puedo usarlo para varias cuentas?',
                'answer' => 'Sí. Pon cada secreto o enlace otpauth:// en su propia línea para ver todos los códigos a la vez.',
            ],
            [
                'question' => '¿Debería usarlo en lugar de una aplicación de autenticación?',
                'answer' => 'Úsalo para probar un secreto, configurar una cuenta u obtener un código cuando no tengas el teléfono a mano. Para los inicios de sesión diarios, guarda tus secretos en una aplicación de autenticación o en un gestor de contraseñas.',
            ],
        ],
        'labels' => [
            'empty' => 'Pega a la izquierda una clave secreta 2FA o un enlace otpauth:// para ver su código.',
            'next' => 'Siguiente:',
            'refreshes' => 'Nuevo código en :seconds segundos',
            'invalid_secret' => 'No es un secreto 2FA válido: :value. Usa letras A–Z y dígitos 2–7.',
            'invalid_uri' => 'No se ha podido leer este enlace otpauth://.',
            'hotp_unsupported' => 'Solo se admiten códigos basados en tiempo (otpauth://totp).',
            'needs_https' => 'Tu navegador solo permite esta herramienta en una página segura (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Generador de códigos QR',
        'title' => 'Generador de códigos QR gratis - Crea códigos QR en SVG o PNG',
        'description' => 'Convierte un enlace, un texto, los datos de una red Wi-Fi o una tarjeta de contacto en un código QR. Elige los colores, el tamaño y la corrección de errores y descárgalo en SVG o PNG. Sin registro y sin marca de agua.',
        'faq' => [
            [
                'question' => '¿Caducan estos códigos QR?',
                'answer' => 'No. El texto se guarda en el propio código QR, no en un servidor, así que funciona mientras el contenido siga siendo válido. No hay ninguna redirección de seguimiento que se pueda desactivar.',
            ],
            [
                'question' => '¿Debo descargar SVG o PNG?',
                'answer' => 'SVG es una imagen vectorial que se ve nítida a cualquier tamaño, por lo que es ideal para imprimir y para herramientas de diseño. PNG es una imagen de píxeles que funciona en todas partes, como en documentos, chats y sitios web.',
            ],
            [
                'question' => '¿Qué nivel de corrección de errores debo elegir?',
                'answer' => 'Medio sirve para la mayoría de los usos. Elige Alto si el código se va a imprimir pequeño, puede ensuciarse o llevará un logotipo encima. Bajo genera el código más pequeño para textos largos que se muestran en una pantalla.',
            ],
            [
                'question' => '¿Cuánto texto cabe en un código QR?',
                'answer' => 'Hasta 2.953 bytes de texto con el nivel Bajo, o 7.089 dígitos. Cuanto más contenido añadas, más denso será el código y más difícil de escanear, así que usa enlaces cortos.',
            ],
            [
                'question' => '¿Puedo cambiar los colores?',
                'answer' => 'Sí. Introduce cualquier color HEX, pero mantén el código oscuro sobre un fondo claro y con mucho contraste. Muchos escáneres no pueden leer códigos claros sobre fondos oscuros.',
            ],
            [
                'question' => '¿Mi texto se envía a algún sitio?',
                'answer' => 'No. El código QR se genera en tu navegador, así que el texto, incluidas las contraseñas de Wi-Fi, nunca llega a nuestros servidores.',
            ],
            [
                'question' => '¿Puedo añadir mi logotipo?',
                'answer' => 'Sí. Haz clic en Abrir archivo junto a Logotipo y elige una imagen. Se coloca en el centro del código, y el código cambia a corrección de errores Alta para que se siga pudiendo escanear. Mantén el tamaño del logotipo en un 30 % o menos, y prueba el código con tu teléfono.',
            ],
        ],
        'labels' => [
            'details' => 'Versión :version · :modules × :modules módulos',
            'too_long' => 'Este texto es demasiado largo para un código QR. Con este nivel de corrección de errores el límite es de :limit bytes. Acorta el texto o elige un nivel más bajo.',
            'invalid_color' => '":value" no es un color válido. Usa un código HEX como #000000.',
            'logo_level' => 'Corrección de errores alta (logotipo)',
            'invalid_logo' => 'El logotipo debe ser un archivo de imagen, como PNG, JPG o SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Generador de QR bancario de Vietnam',
        'title' => 'Generador de QR bancario de Vietnam: crea un código QR de transferencia bancaria (estático o dinámico)',
        'description' => 'Crea un código QR de transferencia bancaria que cualquier app bancaria de Vietnam puede escanear. Elige el banco, introduce el número de cuenta y añade el importe y un concepto para obtener un QR dinámico.',
        'faq' => [
            [
                'question' => '¿Cuál es la diferencia entre un código QR estático y uno dinámico?',
                'answer' => 'Un código QR estático solo contiene tu banco y tu número de cuenta, así que el pagador escribe el importe. Lo imprimes una vez y lo usas para todos los pagos. Un código QR dinámico incluye también el importe, de modo que el pagador solo confirma la transferencia. Crea uno nuevo para cada pedido o factura.',
            ],
            [
                'question' => '¿Qué apps pueden escanearlo?',
                'answer' => 'Todas las apps bancarias de Vietnam compatibles con las transferencias NAPAS 247, como Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB y VPBank, además de monederos como MoMo y ZaloPay.',
            ],
            [
                'question' => '¿Caduca un código QR dinámico?',
                'answer' => 'No. «Dinámico» significa aquí que el código incluye el importe, no que esté almacenado en línea. Los datos están dentro del propio código, por lo que funciona mientras la cuenta siga abierta.',
            ],
            [
                'question' => '¿Por qué se quitan los acentos del concepto de la transferencia?',
                'answer' => 'Los bancos solo aceptan en el concepto letras sin acentos, dígitos y espacios, así que «Thanh toán» se convierte en «Thanh toan». El concepto puede tener hasta 50 caracteres.',
            ],
            [
                'question' => '¿Tengo que introducir el nombre del titular de la cuenta?',
                'answer' => 'No. La app bancaria del pagador busca el nombre a partir del banco y el número de cuenta y lo muestra antes de confirmar la transferencia, para que el pagador pueda comprobarlo.',
            ],
            [
                'question' => '¿Se envía mi información bancaria a algún sitio?',
                'answer' => 'No. El código QR se genera en tu navegador, por lo que tu número de cuenta, el importe y el concepto nunca llegan a nuestros servidores.',
            ],
            [
                'question' => '¿Para qué sirve el ID de transacción?',
                'answer' => 'Úsalo para un número de pedido, factura o reserva y así identificar cada pago. Se guarda en el campo de referencia del código QR y también se añade al principio del concepto, porque la mayoría de los bancos solo muestran el concepto en el extracto. Usa solo letras y dígitos, hasta 25 caracteres.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Tu número de cuenta en la app bancaria, sin espacios. No es el número de tarjeta.',
            'hint_type_static' => 'Solo contiene tu cuenta. El pagador escribe el importe, así que puedes imprimirlo una vez y reutilizarlo.',
            'hint_type_dynamic' => 'Incluye el importe, así que el pagador solo confirma. Crea un código nuevo para cada pago.',
            'hint_transaction_id' => 'Un número de pedido o factura para identificar el pago. Se añade al principio del concepto de la transferencia.',
            'hint_note' => 'Se muestra en la transferencia. Los acentos se quitan automáticamente.',
            'placeholder_account' => 'p. ej., 0123456789',
            'placeholder_amount' => 'p. ej., 250000',
            'placeholder_transaction_id' => 'p. ej., DH1024',
            'placeholder_note' => 'p. ej., Pago del pedido',
            'any_amount' => 'Importe introducido por el pagador',
            'invalid_account' => 'Introduce un número de cuenta válido: hasta 19 letras o dígitos.',
            'invalid_bank' => 'Elige un banco de la lista.',
            'invalid_amount' => 'Introduce un importe para un código QR dinámico o elige Estático para que lo introduzca el pagador.',
            'note_too_long' => 'El ID de transacción y el concepto de la transferencia juntos pueden tener como máximo :max caracteres.',
            'invalid_transaction_id' => 'El ID de transacción solo puede contener letras y dígitos, hasta :max caracteres.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Números a letras',
        'title' => 'Convertidor de números a letras en línea',
        'description' => 'Escribe números con letras en inglés, español, vietnamita o japonés, incluidos decimales.',
        'faq' => [
            [
                'question' => '¿Qué tan grande puede ser el número?',
                'answer' => 'Hasta 30 dígitos, con los decimales que quieras.',
            ],
            [
                'question' => '¿Cómo se leen los decimales?',
                'answer' => 'Dígito a dígito después de la coma, por ejemplo "tres coma uno cuatro" para 3.14.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es un número: :value',
            'too_large' => 'Los números pueden tener como máximo :digits dígitos',
        ],
    ],

    'toml-validator' => [
        'name' => 'Validador TOML',
        'title' => 'Validador TOML en línea: comprueba la sintaxis',
        'description' => 'Comprueba archivos TOML como Cargo.toml o pyproject.toml y encuentra errores con línea y columna exactas.',
        'faq' => [
            [
                'question' => '¿Qué versión de TOML se admite?',
                'answer' => 'TOML 1.0, la versión actual que usan Cargo, Poetry, uv y la mayoría de herramientas.',
            ],
            [
                'question' => '¿Se sube mi archivo?',
                'answer' => 'No. El archivo se analiza en tu navegador.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML no válido',
            'location' => 'línea :line, columna :column',
            'valid' => 'TOML válido.',
            'summary' => ':tables tablas y :keys claves.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Validador JavaScript',
        'title' => 'Validador JavaScript en línea: comprueba la sintaxis JS',
        'description' => 'Encuentra errores de sintaxis de JavaScript con línea y columna exactas. El código solo se analiza, nunca se ejecuta.',
        'faq' => [
            [
                'question' => '¿Se ejecuta mi código?',
                'answer' => 'No. Solo se analiza con el parser acorn, así que nada se ejecuta.',
            ],
            [
                'question' => '¿Detecta fallos o problemas de estilo?',
                'answer' => 'No. Solo comprueba la sintaxis: paréntesis, comas, palabras clave, etc. Un linter como ESLint encuentra fallos y problemas de estilo.',
            ],
        ],
        'labels' => [
            'invalid' => 'JavaScript no válido',
            'location' => 'línea :line, columna :column',
            'valid' => 'No se encontraron errores de sintaxis.',
            'summary' => 'Analizado como :type con :statements instrucciones de nivel superior.',
            'module' => 'módulo',
            'script' => 'script',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Embellecedor Lua',
        'title' => 'Embellecedor y formateador de Lua en línea',
        'description' => 'Formatea código Lua con sangría y espacios coherentes. Usa StyLua, el formateador de Lua más popular.',
        'faq' => [
            [
                'question' => '¿Qué versiones de Lua se admiten?',
                'answer' => 'Lua 5.1 a 5.4 y Luau (Roblox).',
            ],
            [
                'question' => '¿Se sube mi código?',
                'answer' => 'No. StyLua se ejecuta en tu navegador como WebAssembly y el código no sale de tu dispositivo.',
            ],
        ],
        'labels' => [
            'invalid' => 'No se pudo formatear el Lua',
            'location' => 'línea :line, columna :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Conversor de JSON a JSONL',
        'title' => 'Conversor de JSON a JSONL (JSON Lines) en línea',
        'description' => 'Convierte un array JSON en JSON Lines, un objeto por línea, o JSONL de nuevo en un array JSON.',
        'faq' => [
            [
                'question' => '¿Qué es JSONL?',
                'answer' => 'JSON Lines es un formato de texto con un valor JSON por línea. Se usa en logs, exportaciones de datos y conjuntos de datos de aprendizaje automático porque se puede leer línea a línea.',
            ],
            [
                'question' => '¿Y si mi JSON no es un array?',
                'answer' => 'Un objeto único se convierte en una sola línea.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON no válido',
            'location' => 'línea :line, columna :column',
            'invalid_line' => 'JSON no válido en la línea :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Conversor de TOML a JSON',
        'title' => 'Conversor de TOML a JSON en línea',
        'description' => 'Convierte archivos de configuración TOML a JSON. Admite tablas, arrays de tablas y fechas.',
        'faq' => [
            [
                'question' => '¿Cómo se convierten las fechas de TOML?',
                'answer' => 'Las fechas y horas pasan a cadenas ISO 8601, porque JSON no tiene tipo fecha.',
            ],
            [
                'question' => '¿Se sube mi archivo?',
                'answer' => 'No. La conversión se hace en tu navegador.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML no válido',
            'location' => 'línea :line, columna :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Conversor de JSON a TOML',
        'title' => 'Conversor de JSON a TOML en línea',
        'description' => 'Convierte JSON a TOML para archivos de configuración. Los objetos anidados se convierten en tablas.',
        'faq' => [
            [
                'question' => '¿Qué pasa con los valores null?',
                'answer' => 'TOML no tiene null, así que las claves con valor null se omiten.',
            ],
            [
                'question' => '¿Por qué el JSON debe ser un objeto?',
                'answer' => 'Un documento TOML siempre es una tabla de claves, así que el nivel superior del JSON debe ser un objeto, no un array ni un valor suelto.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON no válido',
            'location' => 'línea :line, columna :column',
            'needs_object' => 'El nivel superior debe ser un objeto JSON, por ejemplo {"name": "app"}.',
            'cannot_convert' => 'No se puede convertir a TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Conversor de HTML a JSX',
        'title' => 'Conversor de HTML a JSX para React',
        'description' => 'Convierte HTML a JSX para React: className, htmlFor, objetos de estilo, atributos en camelCase y etiquetas autocerradas.',
        'faq' => [
            [
                'question' => '¿Qué cambia?',
                'answer' => 'class pasa a className, for a htmlFor, los estilos en línea a objetos, atributos como tabindex a camelCase, las etiquetas vacías se autocierran y los comentarios pasan a comentarios JSX.',
            ],
            [
                'question' => '¿Se ejecuta el HTML?',
                'answer' => 'No. Se analiza en una plantilla inerte, así que los scripts y manejadores de eventos nunca se ejecutan.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Generador de tablas Markdown',
        'title' => 'Generador de tablas Markdown desde Excel o CSV',
        'description' => 'Pega celdas de Excel, Google Sheets o CSV y obtén una tabla Markdown bien alineada.',
        'faq' => [
            [
                'question' => '¿Dónde funciona la tabla?',
                'answer' => 'En GitHub, GitLab, Notion, Obsidian y cualquier sitio que admita tablas de GitHub Flavored Markdown.',
            ],
            [
                'question' => '¿Qué pasa con el carácter | en mis celdas?',
                'answer' => 'Se escapa como \\| para no romper la tabla.',
            ],
        ],
        'labels' => [
            'empty' => 'No se encontraron filas',
            'column' => 'Columna :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Generador de tablas LaTeX',
        'title' => 'Generador de tablas LaTeX desde Excel o CSV',
        'description' => 'Pega celdas de una hoja de cálculo o CSV y obtén un tabular de LaTeX con los caracteres especiales escapados.',
        'faq' => [
            [
                'question' => '¿Se tratan los caracteres especiales?',
                'answer' => 'Sí. Caracteres como &, %, $, # y _ se escapan para que la tabla compile.',
            ],
            [
                'question' => '¿Puedo quitar los bordes?',
                'answer' => 'Sí. Desactiva Bordes para una tabla limpia con una línea bajo el encabezado.',
            ],
        ],
        'labels' => [
            'empty' => 'No se encontraron filas',
            'caption' => 'Título de la tabla',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Conversor de pulgadas a píxeles',
        'title' => 'Conversor de pulgadas a píxeles (y de píxeles a pulgadas)',
        'description' => 'Convierte pulgadas a píxeles y viceversa con cualquier PPP, para pantallas, impresión y tamaños de imagen.',
        'faq' => [
            [
                'question' => '¿Qué PPP debo usar?',
                'answer' => '96 para CSS y la mayoría de pantallas, 72 para Mac antiguos y algunas herramientas de diseño, y 300 para impresión.',
            ],
            [
                'question' => '¿Puedo convertir varios valores?',
                'answer' => 'Sí. Escribe un valor por línea.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'Los PPP deben ser mayores que 0',
            'invalid' => 'No es un número: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Conversor de números romanos',
        'title' => 'Conversor de números romanos y fechas para tatuajes',
        'description' => 'Convierte números a números romanos y al revés, y pasa fechas a números romanos para tatuajes y grabados.',
        'faq' => [
            [
                'question' => '¿Cómo escribo una fecha en números romanos?',
                'answer' => 'Escríbela con puntos, barras o guiones, como 25.12.2020. Cada parte se convierte y se mantienen los separadores: XXV.XII.MMXX.',
            ],
            [
                'question' => '¿Cuál es el número más grande?',
                'answer' => '3999 (MMMCMXCIX), el mayor número en números romanos estándar.',
            ],
        ],
        'labels' => [
            'range' => ':value está fuera de rango. Los números romanos van de 1 a 3999.',
            'invalid' => 'No es un número ni un número romano: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Calculadora de velocidad de reproducción',
        'title' => 'Calculadora de velocidad de reproducción para vídeos y podcasts',
        'description' => 'Descubre cuánto dura un vídeo, curso o podcast a 1,25×, 1,5×, 2× o cualquier otra velocidad.',
        'faq' => [
            [
                'question' => '¿Qué formatos de tiempo puedo usar?',
                'answer' => '1:23:45, 23:45, un número de segundos o 1h 20m 30s.',
            ],
            [
                'question' => '¿Puedo calcular una lista de reproducción?',
                'answer' => 'Escribe una duración por línea para ver cada una a la nueva velocidad.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es una duración: :value',
            'saves' => 'ahorras :time',
            'adds' => 'añade :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'Cadena JSON multilínea',
        'title' => 'Conversor de cadenas JSON multilínea: escapa texto para JSON',
        'description' => 'Convierte texto de varias líneas en una cadena JSON con \\n y comillas escapadas, o una cadena JSON de nuevo en texto.',
        'faq' => [
            [
                'question' => '¿Por qué una cadena JSON no puede tener varias líneas?',
                'answer' => 'JSON no permite saltos de línea en las cadenas. Deben escribirse como \\n, y las comillas como \\".',
            ],
            [
                'question' => '¿Puedo convertir al revés?',
                'answer' => 'Sí. Elige Decodificar, o pulsa Intercambiar, para volver a texto normal.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es una cadena JSON válida',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Varias líneas a una línea',
        'title' => 'Convierte varias líneas en una sola en línea',
        'description' => 'Une varias líneas en una sola con un espacio, una coma o cualquier separador.',
        'faq' => [
            [
                'question' => '¿Puedo crear una lista separada por comas?',
                'answer' => 'Sí. Elige Coma o Coma + espacio como separador.',
            ],
            [
                'question' => '¿Qué hace Recortar líneas?',
                'answer' => 'Quita los espacios al principio y al final de cada línea y elimina las líneas vacías.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Generador de letra pequeña',
        'title' => 'Generador de letra pequeña: ᴛᴇxᴛᴏ, superíndice y subíndice',
        'description' => 'Crea texto pequeño con versalitas, superíndices y subíndices que puedes pegar en cualquier sitio.',
        'faq' => [
            [
                'question' => '¿Por qué algunas letras no cambian?',
                'answer' => 'Unicode no tiene una versión pequeña de cada letra, sobre todo en subíndice. Esas letras se mantienen igual.',
            ],
            [
                'question' => '¿Dónde puedo usarlo?',
                'answer' => 'En biografías de redes sociales, nombres de usuario, chats y documentos. Es texto Unicode, no una fuente.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Versalitas',
            'superscript' => 'Superíndice',
            'subscript' => 'Subíndice',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Generador de texto vertical',
        'title' => 'Generador de texto vertical: escribe de arriba abajo',
        'description' => 'Escribe texto en vertical, de arriba abajo. Cada línea es una columna, de izquierda a derecha o al revés.',
        'faq' => [
            [
                'question' => '¿Cómo hago varias columnas?',
                'answer' => 'Escribe cada columna en una línea distinta.',
            ],
            [
                'question' => '¿Funciona con japonés y chino?',
                'answer' => 'Sí. Elige De derecha a izquierda para la disposición vertical tradicional.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Generador de texto glitch',
        'title' => 'Generador de texto glitch: texto Zalgo terrorífico',
        'description' => 'Convierte texto en texto glitch (Zalgo) con marcas Unicode apiladas. Cópialo y pégalo donde quieras.',
        'faq' => [
            [
                'question' => '¿Cómo funciona el texto glitch?',
                'answer' => 'Se añaden marcas combinables de Unicode encima, a través y debajo de cada letra. Se apilan y se salen de la línea.',
            ],
            [
                'question' => '¿Se verá en todas partes?',
                'answer' => 'La mayoría de apps lo muestran, pero algunos sitios limitan o eliminan estas marcas. Usa la intensidad Baja para mejores resultados.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Puntuación de legibilidad',
        'title' => 'Calculadora de legibilidad Flesch-Kincaid',
        'description' => 'Obtén la puntuación Flesch Reading Ease y el nivel Flesch-Kincaid de un texto en inglés.',
        'faq' => [
            [
                'question' => '¿Qué es una buena puntuación?',
                'answer' => 'Para el público general, apunta a una facilidad de lectura de 60 o más, o un nivel de 8 o menos.',
            ],
            [
                'question' => '¿Funciona en otros idiomas?',
                'answer' => 'Las fórmulas se crearon para el inglés. Los resultados en otros idiomas no son fiables.',
            ],
        ],
        'labels' => [
            'no_words' => 'Escribe un texto en inglés',
            'reading_ease' => 'Facilidad de lectura de Flesch',
            'grade_level' => 'Nivel escolar Flesch-Kincaid',
            'sentences' => 'Oraciones',
            'words' => 'Palabras',
            'syllables' => 'Sílabas',
            'words_per_sentence' => 'Palabras por oración',
            'syllables_per_word' => 'Sílabas por palabra',
            'very_easy' => 'Muy fácil',
            'easy' => 'Fácil',
            'fairly_easy' => 'Bastante fácil',
            'standard' => 'Normal',
            'fairly_difficult' => 'Bastante difícil',
            'difficult' => 'Difícil',
            'very_difficult' => 'Muy difícil',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Generador de colores aleatorios',
        'title' => 'Generador de colores aleatorios: HEX, RGB y HSL',
        'description' => 'Genera colores aleatorios en HEX, RGB o HSL, de cualquier tipo o solo pastel, vivos u oscuros.',
        'faq' => [
            [
                'question' => '¿Cómo se eligen los colores?',
                'answer' => 'El tono, la saturación y la luminosidad se eligen al azar dentro del rango del tono elegido.',
            ],
            [
                'question' => '¿Puedo copiar un color?',
                'answer' => 'Sí. Haz clic en una muestra para copiar su valor.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Generador de contraseñas fáciles de recordar',
        'title' => 'Generador de contraseñas memorables: frases de paso aleatorias',
        'description' => 'Crea contraseñas seguras con palabras aleatorias, fáciles de recordar y de escribir.',
        'faq' => [
            [
                'question' => '¿Son seguras estas contraseñas?',
                'answer' => 'Sí, si son lo bastante largas. Cada palabra añade unos 8,8 bits de aleatoriedad; 5 palabras con un número dan unos 51 bits. Usa 6 o más palabras para cuentas importantes.',
            ],
            [
                'question' => '¿Se envían las contraseñas a algún sitio?',
                'answer' => 'No. Se crean en tu navegador con su generador seguro de números aleatorios.',
            ],
        ],
        'labels' => [
            'strength' => 'Cada contraseña tiene unos :bits bits de aleatoriedad.',
        ],
    ],

    'username-generator' => [
        'name' => 'Generador de nombres de usuario',
        'title' => 'Generador de nombres de usuario para juegos y Twitch',
        'description' => 'Genera nombres de usuario únicos para juegos, Twitch, redes sociales o cuentas de prueba.',
        'faq' => [
            [
                'question' => '¿Cómo se crean los nombres?',
                'answer' => 'Se combinan un adjetivo y un sustantivo aleatorios en inglés, con un número opcional para hacerlos más únicos.',
            ],
            [
                'question' => '¿Están disponibles estos nombres?',
                'answer' => 'Son aleatorios, así que compruébalo en el sitio donde quieras usarlos.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Generador de sí o no',
        'title' => 'Generador de sí o no: decide al azar',
        'description' => '¿No te decides? Obtén un sí o un no al azar, con "quizás" como opción.',
        'faq' => [
            [
                'question' => '¿La respuesta es realmente aleatoria?',
                'answer' => 'Sí. Cada respuesta es igual de probable y se elige con el generador seguro de tu navegador.',
            ],
            [
                'question' => '¿Puede decir quizás?',
                'answer' => 'Sí. Activa Incluir "Quizás".',
            ],
        ],
        'labels' => [
            'yes' => 'Sí',
            'no' => 'No',
            'maybe' => 'Quizás',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Generador de verdad o reto',
        'title' => 'Generador de verdad o reto: preguntas y retos al azar',
        'description' => 'Obtén preguntas de verdad y retos al azar para fiestas y noches de juegos. Aptos para toda la familia.',
        'faq' => [
            [
                'question' => '¿Son aptos para toda la familia?',
                'answer' => 'Sí. Todas las preguntas y retos son adecuados para amigos y familia.',
            ],
            [
                'question' => '¿En qué idioma están?',
                'answer' => 'Las preguntas y los retos están en inglés.',
            ],
        ],
        'labels' => [
            'truth' => 'Verdad',
            'dare' => 'Reto',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Trabalenguas aleatorio',
        'title' => 'Generador de trabalenguas aleatorios en inglés',
        'description' => 'Obtén un trabalenguas clásico en inglés para practicar la pronunciación o retar a tus amigos.',
        'faq' => [
            [
                'question' => '¿Cómo debo usarlos?',
                'answer' => 'Di cada uno tres veces, cada vez más rápido. Son ideales para practicar la dicción.',
            ],
            [
                'question' => '¿En qué idioma están?',
                'answer' => 'Son trabalenguas clásicos en inglés.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Generador de proverbios',
        'title' => 'Generador de proverbios ingleses aleatorios',
        'description' => 'Obtén un proverbio tradicional inglés al azar como inspiración, lección o idea para escribir.',
        'faq' => [
            [
                'question' => '¿De dónde salen los proverbios?',
                'answer' => 'Son refranes tradicionales ingleses muy conocidos.',
            ],
            [
                'question' => '¿Puedo obtener otro?',
                'answer' => 'Sí. Haz clic en Generar.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Generador de preguntas de cultura general',
        'title' => 'Preguntas de cultura general aleatorias con respuestas',
        'description' => 'Obtén preguntas de cultura general con respuestas para concursos y noches de juegos.',
        'faq' => [
            [
                'question' => '¿Qué temas incluye?',
                'answer' => 'Ciencia, geografía, naturaleza, el cuerpo humano, números y más.',
            ],
            [
                'question' => '¿En qué idioma están?',
                'answer' => 'Las preguntas están en inglés.',
            ],
        ],
        'labels' => [
            'question' => 'Pregunta',
            'answer' => 'Respuesta',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Generador de palabras aleatorias',
        'title' => 'Generador de palabras aleatorias: inglés, francés y español',
        'description' => 'Obtén sustantivos, adjetivos o verbos en inglés, o palabras en francés y español con su significado.',
        'faq' => [
            [
                'question' => '¿Para qué sirven las palabras aleatorias?',
                'answer' => 'Ideas para dibujar o escribir, juegos de palabras, nombres y práctica de idiomas.',
            ],
            [
                'question' => '¿Las palabras en francés y español tienen traducción?',
                'answer' => 'Sí. Cada una muestra su significado en inglés entre paréntesis.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Generador de nombres japoneses',
        'title' => 'Generador de nombres japoneses con kanji',
        'description' => 'Obtén nombres japoneses al azar en kanji con su lectura en romaji, con apellidos y nombres comunes.',
        'faq' => [
            [
                'question' => '¿Son nombres japoneses reales?',
                'answer' => 'Sí. Combinan apellidos japoneses comunes y nombres populares.',
            ],
            [
                'question' => '¿Por qué va primero el apellido?',
                'answer' => 'En japonés el apellido va primero. El romaji entre paréntesis usa el orden nombre-apellido habitual en occidente.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Generador de nombres de fantasía',
        'title' => 'Generador de nombres de fantasía: enanos, magos, vampiros y D&D',
        'description' => 'Crea nombres para personajes de fantasía: elfos, enanos, magos, vampiros, dracónidos, tiflin, dioses y más.',
        'faq' => [
            [
                'question' => '¿Los nombres son únicos?',
                'answer' => 'Se forman a partir de sílabas y títulos, así que obtienes muchas combinaciones nuevas.',
            ],
            [
                'question' => '¿Puedo usarlos en mi juego o libro?',
                'answer' => 'Sí. Son generados, úsalos como quieras.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Generador de nombres de lugares',
        'title' => 'Generador de nombres de pueblos, reinos y escuelas de fantasía',
        'description' => 'Genera nombres de pueblos, reinos, parajes, escuelas de magia y escuelas, además de ideas de ambientación.',
        'faq' => [
            [
                'question' => '¿Qué es una ambientación?',
                'answer' => 'Una idea de una línea sobre dónde ocurre una historia, como una ciudad flotante donde no llueve desde hace cien años.',
            ],
            [
                'question' => '¿Puedo usar los nombres en mi juego o libro?',
                'answer' => 'Sí. Son generados, úsalos como quieras.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Generador de títulos de libros',
        'title' => 'Generador de títulos de libros: fantasía, misterio, romance y ciencia ficción',
        'description' => 'Obtén ideas de títulos para historias de fantasía, misterio, romance, ciencia ficción y suspense.',
        'faq' => [
            [
                'question' => '¿Son títulos de libros reales?',
                'answer' => 'No. Se crean con plantillas, aunque un título corto puede coincidir con un libro existente.',
            ],
            [
                'question' => '¿Puedo elegir el género?',
                'answer' => 'Sí, o elige Cualquiera para una mezcla.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Generador de disfraces de Halloween',
        'title' => 'Generador de ideas de disfraces de Halloween',
        'description' => 'Obtén ideas de disfraces de Halloween al azar para una persona o un grupo.',
        'faq' => [
            [
                'question' => '¿Qué tipo de ideas da?',
                'answer' => 'Un giro y un personaje clásico, como un vampiro disco o una momia dormilona.',
            ],
            [
                'question' => '¿Tiene disfraces de grupo?',
                'answer' => 'Sí. Activa Disfraz de grupo para ideas para amigos y familias.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Generador de deportes aleatorios',
        'title' => 'Generador de deportes aleatorios',
        'description' => 'Elige deportes al azar para juegos, clases de educación física, dibujos o probar algo nuevo.',
        'faq' => [
            [
                'question' => '¿Cuántos deportes hay?',
                'answer' => 'Más de 60, del tiro con arco al yoga.',
            ],
            [
                'question' => '¿Puede elegir sin repetir?',
                'answer' => 'Sí. Cada lista nunca repite un deporte.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Conversor de longitud',
        'title' => 'Conversor de longitud: metros, pies, pulgadas, millas y más',
        'description' => 'Convierte longitudes métricas e imperiales: milímetros, centímetros, metros, kilómetros, pulgadas, pies, yardas, millas y millas náuticas.',
        'faq' => [
            [
                'question' => '¿Cuántos centímetros tiene una pulgada?',
                'answer' => 'Exactamente 2,54. La pulgada se define como 25,4 mm desde 1959.',
            ],
            [
                'question' => '¿Puedo mezclar unidades en una lista?',
                'answer' => 'Sí. Escribe una unidad tras el número, como 6 ft o 12 in, y esa línea se convierte desde esa unidad.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es un número: :value',
            'invalid_unit' => 'Unidad desconocida: :value',
            'unknown_unit' => 'Elige las unidades de origen y destino',
        ],
    ],

    'weight-converter' => [
        'name' => 'Conversor de peso',
        'title' => 'Conversor de peso: kilogramos, libras, onzas, stones y más',
        'description' => 'Convierte peso y masa entre gramos, kilogramos, toneladas, onzas, libras, stones, toneladas de EE. UU. y del R. U. y quilates.',
        'faq' => [
            [
                'question' => '¿Cuántas libras tiene un kilogramo?',
                'answer' => 'Unas 2,2046. Una libra es exactamente 0,45359237 kg.',
            ],
            [
                'question' => '¿Qué diferencia hay entre la tonelada corta y la larga?',
                'answer' => 'La tonelada corta (EE. UU.) son 2000 lb, unos 907 kg. La larga (R. U.) son 2240 lb, unos 1016 kg. La tonelada métrica son 1000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es un número: :value',
            'invalid_unit' => 'Unidad desconocida: :value',
            'unknown_unit' => 'Elige las unidades de origen y destino',
        ],
    ],

    'volume-converter' => [
        'name' => 'Conversor de volumen',
        'title' => 'Conversor de volumen: litros, galones, tazas, onzas líquidas y más',
        'description' => 'Convierte volúmenes de líquidos y de cocina entre mililitros, litros, metros cúbicos, cucharaditas, cucharadas, tazas, pintas, cuartos y galones de EE. UU. o del R. U.',
        'faq' => [
            [
                'question' => '¿Son iguales los galones de EE. UU. y del R. U.?',
                'answer' => 'No. El galón estadounidense son unos 3,785 L y el imperial unos 4,546 L. Las pintas y las onzas líquidas también difieren.',
            ],
            [
                'question' => '¿Qué taza se usa?',
                'answer' => 'La taza estadounidense, 1/16 de galón de EE. UU., unos 236,6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es un número: :value',
            'invalid_unit' => 'Unidad desconocida: :value',
            'unknown_unit' => 'Elige las unidades de origen y destino',
        ],
    ],

    'area-converter' => [
        'name' => 'Conversor de área',
        'title' => 'Conversor de área: metros cuadrados, pies cuadrados, acres, hectáreas y más',
        'description' => 'Convierte superficies entre milímetros, centímetros, metros y kilómetros cuadrados, hectáreas, pulgadas, pies, yardas y millas cuadradas, y acres.',
        'faq' => [
            [
                'question' => '¿Cuántos pies cuadrados tiene un metro cuadrado?',
                'answer' => 'Unos 10,764.',
            ],
            [
                'question' => '¿Cuánto mide un acre?',
                'answer' => '43 560 pies cuadrados, unos 4047 m² o 0,405 hectáreas.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es un número: :value',
            'invalid_unit' => 'Unidad desconocida: :value',
            'unknown_unit' => 'Elige las unidades de origen y destino',
        ],
    ],

    'time-converter' => [
        'name' => 'Conversor de tiempo',
        'title' => 'Conversor de unidades de tiempo: segundos, minutos, horas, días, años y más',
        'description' => 'Convierte duraciones entre nanosegundos, milisegundos, segundos, minutos, horas, días, semanas, meses, años, décadas y siglos.',
        'faq' => [
            [
                'question' => '¿Cuánto dura un mes o un año aquí?',
                'answer' => 'Un año gregoriano medio de 365,2425 días, y un mes de la doceava parte, unos 30,44 días. Usa días para periodos exactos del calendario.',
            ],
            [
                'question' => '¿Puedo convertir una marca de tiempo en una fecha?',
                'answer' => 'Para eso usa el Conversor de marcas de tiempo Unix. Esta herramienta convierte duraciones.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es un número: :value',
            'invalid_unit' => 'Unidad desconocida: :value',
            'unknown_unit' => 'Elige las unidades de origen y destino',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Conversor de temperatura',
        'title' => 'Conversor de temperatura: Celsius, Fahrenheit, Kelvin y Rankine',
        'description' => 'Convierte temperaturas entre Celsius, Fahrenheit, Kelvin y Rankine.',
        'faq' => [
            [
                'question' => '¿Cuál es la fórmula de Celsius a Fahrenheit?',
                'answer' => '°F = °C × 9/5 + 32. Por ejemplo, 20 °C son 68 °F.',
            ],
            [
                'question' => '¿Puedo convertir temperaturas negativas?',
                'answer' => 'Sí. Escribe un signo menos, como -40. A -40 las escalas Celsius y Fahrenheit coinciden.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es un número: :value',
            'invalid_unit' => 'Unidad desconocida: :value',
            'unknown_unit' => 'Elige las unidades de origen y destino',
        ],
    ],

    'speed-converter' => [
        'name' => 'Conversor de velocidad',
        'title' => 'Conversor de velocidad: km/h, mph, m/s, nudos y Mach',
        'description' => 'Convierte velocidades entre metros por segundo, kilómetros por hora, millas por hora, nudos, pies por segundo y Mach.',
        'faq' => [
            [
                'question' => '¿Cómo paso de km/h a mph?',
                'answer' => 'Divide entre 1,609344. Por ejemplo, 100 km/h son unas 62,14 mph.',
            ],
            [
                'question' => '¿Qué velocidad es Mach 1 aquí?',
                'answer' => '343 m/s, la velocidad del sonido en aire seco a 20 °C. El valor real cambia con la temperatura y la altitud.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es un número: :value',
            'invalid_unit' => 'Unidad desconocida: :value',
            'unknown_unit' => 'Elige las unidades de origen y destino',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Conversor de almacenamiento de datos',
        'title' => 'Conversor de almacenamiento: bytes, KB, MB, GB, TB y GiB',
        'description' => 'Convierte tamaños de archivos y discos entre bits, bytes, kilobytes, megabytes, gigabytes y terabytes, y sus versiones binarias KiB, MiB, GiB y TiB.',
        'faq' => [
            [
                'question' => '¿Por qué mi disco de 1 TB muestra unos 931 GB?',
                'answer' => 'Los fabricantes usan unidades decimales (1 TB = 10¹² bytes) y muchos sistemas muestran unidades binarias (1 TiB = 2⁴⁰ bytes). 1 TB son unos 0,909 TiB, que se muestran como «931 GB».',
            ],
            [
                'question' => '¿Qué diferencia hay entre b y B?',
                'answer' => 'La b minúscula es un bit y la B mayúscula un byte, que son 8 bits. Las velocidades de red suelen darse en bits.',
            ],
        ],
        'labels' => [
            'invalid' => 'No es un número: :value',
            'invalid_unit' => 'Unidad desconocida: :value',
            'unknown_unit' => 'Elige las unidades de origen y destino',
        ],
    ],

    'currency-converter' => [
        'name' => 'Conversor de divisas',
        'title' => 'Conversor de divisas: USD, EUR, GBP, JPY, VND y 60 monedas',
        'description' => 'Convierte dinero entre 60 monedas del mundo, como el dólar estadounidense, el euro, la libra, el yen y el dong vietnamita, con tipos de cambio actualizados a diario.',
        'faq' => [
            [
                'question' => '¿Cada cuánto se actualizan los tipos de cambio?',
                'answer' => 'Una vez al día. Son tipos medios de mercado, entre el precio de compra y el de venta, así que tu banco o tarjeta puede aplicar un tipo algo distinto.',
            ],
            [
                'question' => '¿Puedo compartir una conversión?',
                'answer' => 'Sí. La dirección de la página guarda el importe y las monedas, así que puedes guardarla en favoritos o enviar el enlace.',
            ],
        ],
        'labels' => [
            'amount' => 'Importe',
            'rate_updated' => 'Tipo medio de mercado · actualizado :date',
            'common_amounts' => 'Importes habituales',
            'other_currencies' => 'En otras monedas',
            'invalid' => 'No es un importe: :value',
            'rates_unavailable' => 'No se pudieron cargar los tipos de cambio. Revisa tu conexión e inténtalo de nuevo.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Calculadora de comisiones de Etsy',
        'title' => 'Calculadora de comisiones de Etsy: comisiones, beneficio y precio de equilibrio',
        'description' => 'Calcula las comisiones de publicación, transacción, procesamiento de pagos y Offsite Ads de Etsy, y consulta tu beneficio y margen en cada venta.',
        'faq' => [
            [
                'question' => '¿Qué comisiones cobra Etsy por venta?',
                'answer' => 'Una tarifa de publicación de 0,20 $, una comisión de transacción del 6,5 % sobre el precio del artículo más el envío, y una comisión de procesamiento de pagos, que en EE. UU. es del 3 % + 0,25 $. Offsite Ads añade un 12 % o un 15 % cuando un anuncio genera la venta.',
            ],
            [
                'question' => '¿Qué debo introducir como mis costes?',
                'answer' => 'Todo lo que te cuesta el artículo: materiales, embalaje y el franqueo que pagas. Deja el envío o los costes en 0 si no corresponden.',
            ],
            [
                'question' => '¿Qué es el precio de equilibrio?',
                'answer' => 'El precio de artículo más bajo con el que la venta cubre todas las comisiones de Etsy y tus costes, de modo que tu beneficio es cero.',
            ],
            [
                'question' => '¿Las comisiones son siempre exactas?',
                'answer' => 'Siguen las tarifas estándar publicadas por Etsy. Algunos países añaden una tarifa operativa regulatoria o una comisión por conversión de divisa, y el impuesto sobre las ventas no está incluido, así que revisa tu cuenta de pagos de Etsy para ver el importe final.',
            ],
        ],
        'fields' => [
            'price' => 'Precio del artículo',
            'shipping' => 'Envío cobrado',
            'costs' => 'Tus costes',
        ],
        'labels' => [
            'order_total' => 'Total del pedido',
            'total_fees' => 'Comisiones totales',
            'of_order' => ':percent del pedido',
            'costs' => 'Tus costes',
            'profit' => 'Beneficio',
            'margin' => 'Margen',
            'break_even' => 'Precio de equilibrio',
            'break_even_hint' => 'Precio mínimo sin pérdidas',
            'listing_fee' => 'Tarifa de publicación',
            'transaction_fee' => 'Comisión de transacción',
            'processing_fee' => 'Procesamiento de pagos',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Calculadora de comisiones de Shopify',
        'title' => 'Calculadora de comisiones de Shopify: comisiones de transacción y beneficio por pedido',
        'description' => 'Calcula las comisiones de tarjeta de Shopify Payments y las comisiones de transacción de terceros en los planes Basic, Grow y Advanced, y consulta tu beneficio por pedido.',
        'faq' => [
            [
                'question' => '¿Cuánto se queda Shopify por cada venta?',
                'answer' => 'Con Shopify Payments en EE. UU., los pagos online con tarjeta cuestan un 2,9 % + 0,30 $ en Basic, un 2,7 % + 0,30 $ en Grow y un 2,5 % + 0,30 $ en Advanced.',
            ],
            [
                'question' => '¿Qué es la comisión de transacción de terceros?',
                'answer' => 'Si usas otro proveedor de pago, como PayPal, Shopify cobra un 2 % en Basic, un 1 % en Grow y un 0,6 % en Advanced, además de la comisión del propio proveedor.',
            ],
            [
                'question' => '¿Incluye el precio mensual del plan?',
                'answer' => 'No. La calculadora muestra las comisiones de cada pedido. Divide el precio mensual de tu plan entre tu número de pedidos para ver su coste por pedido.',
            ],
        ],
        'fields' => [
            'price' => 'Precio del artículo',
            'shipping' => 'Envío cobrado',
            'costs' => 'Tus costes',
        ],
        'labels' => [
            'order_total' => 'Total del pedido',
            'total_fees' => 'Comisiones totales',
            'of_order' => ':percent del pedido',
            'costs' => 'Tus costes',
            'profit' => 'Beneficio',
            'margin' => 'Margen',
            'break_even' => 'Precio de equilibrio',
            'break_even_hint' => 'Precio mínimo sin pérdidas',
            'card_fee' => 'Comisión de tarjeta',
            'third_party_fee' => 'Comisión de terceros',
            'paypal_fee' => 'Comisión de PayPal',
            'gateway_note' => 'No se incluyen las comisiones propias de tu proveedor de pago.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Calculadora de comisiones de eBay',
        'title' => 'Calculadora de comisiones de eBay: tarifas de valor final y beneficio',
        'description' => 'Calcula las tarifas de valor final de eBay, la tarifa por pedido y los costes de Promoted Listings, y consulta tu beneficio y tu precio de equilibrio.',
        'faq' => [
            [
                'question' => '¿Cuál es la tarifa de valor final de eBay?',
                'answer' => 'Para la mayoría de las categorías en EE. UU. es el 13,6 % del total que paga el comprador, hasta 7500 $, y el 2,35 % por encima de esa cantidad. Algunas categorías usan otras tarifas, por lo que puedes cambiar el porcentaje.',
            ],
            [
                'question' => '¿Qué es la tarifa por pedido?',
                'answer' => '0,30 $ para pedidos de 10 $ o menos y 0,40 $ para pedidos mayores.',
            ],
            [
                'question' => '¿Cómo se cuentan los Promoted Listings?',
                'answer' => 'Introduce tu tarifa de anuncio. La calculadora la aplica sobre el total del pedido, que es como se factura una venta promocionada.',
            ],
            [
                'question' => '¿Se incluye el impuesto sobre las ventas?',
                'answer' => 'No. eBay también cobra la tarifa de valor final sobre el impuesto de ventas que recauda, así que tu tarifa real puede ser algo mayor.',
            ],
        ],
        'fields' => [
            'price' => 'Precio del artículo',
            'shipping' => 'Envío cobrado',
            'costs' => 'Tus costes',
        ],
        'labels' => [
            'order_total' => 'Total del pedido',
            'total_fees' => 'Comisiones totales',
            'of_order' => ':percent del pedido',
            'costs' => 'Tus costes',
            'profit' => 'Beneficio',
            'margin' => 'Margen',
            'break_even' => 'Precio de equilibrio',
            'break_even_hint' => 'Precio mínimo sin pérdidas',
            'final_value_fee' => 'Tarifa de valor final',
            'per_order_fee' => 'Tarifa por pedido',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Calculadora de comisiones de PayPal',
        'title' => 'Calculadora de comisiones de PayPal: comisiones y cuánto cobrar',
        'description' => 'Descubre cuánto se queda PayPal de un pago, o cuánto solicitar para recibir una cantidad exacta después de comisiones.',
        'faq' => [
            [
                'question' => '¿Cuánto cobra PayPal?',
                'answer' => 'En EE. UU., los pagos con PayPal Checkout cuestan un 3,49 % + 0,49 $, los pagos con tarjeta un 2,99 % + 0,49 $ y los pagos de bienes y servicios un 2,99 %. Los pagos internacionales añaden un 1,5 %.',
            ],
            [
                'question' => '¿Cómo recibo una cantidad exacta?',
                'answer' => 'Elige "Importe a solicitar" e introduce lo que quieres recibir. La calculadora halla el importe que debes pedir para que, tras las comisiones, recibas esa cantidad.',
            ],
            [
                'question' => '¿Qué tipo de pago debo elegir?',
                'answer' => 'PayPal Checkout para pagos mediante un botón de PayPal en tu sitio web, pago con tarjeta para tarjetas cobradas a través de PayPal, y bienes y servicios para pagos que te envían desde una cuenta de PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Importe del pago',
            'target' => 'Importe que quieres recibir',
        ],
        'labels' => [
            'payment' => 'Pago',
            'fee' => 'Comisión de PayPal',
            'you_receive' => 'Recibes',
            'request' => 'Importe a solicitar',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Calculadora de margen de beneficio',
        'title' => 'Calculadora de margen de beneficio: margen, recargo y precio de venta',
        'description' => 'Calcula el beneficio, el margen y el recargo a partir del coste y el precio, o halla el precio de venta para un margen o recargo objetivo.',
        'faq' => [
            [
                'question' => '¿Cuál es la diferencia entre margen y recargo (markup)?',
                'answer' => 'El margen es el beneficio como porcentaje del precio de venta. El recargo (markup) es el beneficio como porcentaje del coste. Un artículo de 40 $ vendido por 100 $ tiene un margen del 60 % y un recargo del 150 %.',
            ],
            [
                'question' => '¿Cómo calculo el precio para un margen objetivo?',
                'answer' => 'Elige "Precio a partir del margen" e introduce el coste y el margen que quieres. El precio es coste ÷ (1 − margen).',
            ],
            [
                'question' => '¿Por qué el margen no puede ser del 100 %?',
                'answer' => 'Un margen del 100 % significa que el artículo no cuesta nada, así que ningún precio puede alcanzarlo a partir de un coste real.',
            ],
        ],
        'fields' => [
            'cost' => 'Coste',
            'price' => 'Precio de venta',
            'margin' => 'Margen objetivo',
            'markup' => 'Recargo objetivo (markup)',
        ],
        'labels' => [
            'margin_too_high' => 'El margen debe ser inferior al 100 %',
            'cost' => 'Coste',
            'price' => 'Precio',
            'profit' => 'Beneficio',
            'margin' => 'Margen',
            'markup' => 'Recargo (markup)',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Calculadora de préstamos',
        'title' => 'Calculadora de préstamos - Cuota mensual, intereses y plazo de amortización',
        'description' => 'Calcula la cuota mensual, los intereses totales y el coste total de un préstamo, y comprueba cómo los pagos adicionales lo acortan.',
        'faq' => [
            [
                'question' => '¿Cómo se calcula la cuota mensual?',
                'answer' => 'Usa la fórmula estándar de amortización: cuota = P × r ÷ (1 − (1 + r)^−n), donde P es el importe del préstamo, r el tipo de interés mensual (tipo anual ÷ 12) y n el número de meses.',
            ],
            [
                'question' => '¿Qué efecto tiene un pago mensual adicional?',
                'answer' => 'Cada importe adicional se destina directamente al capital, de modo que cada mes se generan menos intereses. El préstamo termina antes y cuesta menos en total.',
            ],
            [
                'question' => '¿Incluye comisiones, seguros o impuestos?',
                'answer' => 'No. Solo contempla capital e intereses con un tipo fijo. Añade por separado las comisiones del préstamo, los seguros o los impuestos sobre la propiedad.',
            ],
            [
                'question' => '¿Qué pasa si el tipo de interés es del 0 %?',
                'answer' => 'El importe del préstamo se divide simplemente entre el número de meses y no se cobran intereses.',
            ],
        ],
        'fields' => [
            'amount' => 'Importe del préstamo',
            'rate' => 'Tipo de interés anual',
            'term_years' => 'Plazo del préstamo (años)',
            'term_months' => 'Plazo del préstamo (meses)',
            'extra' => 'Pago mensual adicional',
        ],
        'labels' => [
            'term_required' => 'Introduce un plazo de al menos 1 mes',
            'term_too_long' => 'El plazo del préstamo puede ser de 100 años como máximo',
            'monthly_payment' => 'Cuota mensual',
            'includes_extra' => 'Incluye :amount adicionales',
            'total_interest' => 'Intereses totales',
            'of_total' => 'El :percent del total pagado',
            'interest_saved' => 'Ahorras :amount en intereses',
            'total_paid' => 'Total pagado',
            'payoff_time' => 'Tiempo de amortización',
            'payments' => ':count cuotas mensuales',
            'time_saved' => 'Terminas :time antes',
            'principal' => 'Importe del préstamo',
            'interest' => 'Intereses',
            'note' => 'Se supone un tipo de interés fijo, pagos mensuales y sin comisiones.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Calculadora de hipoteca',
        'title' => 'Calculadora de hipoteca - Cuota mensual con impuestos y seguro',
        'description' => 'Calcula la cuota mensual de tu hipoteca a partir del precio de la vivienda, la entrada, el tipo de interés y el plazo, incluyendo el impuesto sobre bienes inmuebles, el seguro y los gastos de comunidad.',
        'faq' => [
            [
                'question' => '¿Qué incluye la cuota mensual?',
                'answer' => 'El capital y los intereses del préstamo, más una doceava parte del impuesto anual sobre bienes inmuebles y del seguro del hogar, más las cuotas mensuales de la comunidad (HOA), si las hay.',
            ],
            [
                'question' => '¿Cuánto necesito de entrada?',
                'answer' => 'Depende del prestamista y del tipo de préstamo. El 20 % es lo habitual porque normalmente evita el seguro hipotecario privado (PMI), pero muchos préstamos aceptan menos.',
            ],
            [
                'question' => '¿Incluye el PMI?',
                'answer' => 'No. Si tu entrada es inferior al 20 %, el prestamista puede añadir el PMI. Suma su coste anual al campo del seguro del hogar para incluirlo.',
            ],
            [
                'question' => '¿Sirve para hipotecas de tipo variable?',
                'answer' => 'Supone un tipo fijo durante todo el plazo. En una hipoteca de tipo variable, muestra la cuota solo con el tipo actual.',
            ],
        ],
        'fields' => [
            'price' => 'Precio de la vivienda',
            'down_payment' => 'Entrada',
            'rate' => 'Tipo de interés anual',
            'term_years' => 'Plazo del préstamo (años)',
            'property_tax' => 'Impuesto sobre bienes inmuebles al año',
            'insurance' => 'Seguro del hogar al año',
            'hoa' => 'Cuota de comunidad (HOA) al mes',
        ],
        'labels' => [
            'down_payment_too_high' => 'La entrada puede ser como máximo el 100 %',
            'term_required' => 'Introduce un plazo del préstamo de al menos 1 año',
            'monthly_payment' => 'Cuota mensual',
            'principal_interest' => 'Capital e intereses',
            'of_payment' => ':percent de la cuota',
            'loan_amount' => 'Importe del préstamo',
            'down_payment_amount' => ':amount de entrada',
            'total_interest' => 'Intereses totales',
            'over_term' => 'En :count cuotas mensuales',
            'property_tax' => 'Impuesto sobre bienes inmuebles',
            'insurance' => 'Seguro del hogar',
            'hoa' => 'Cuota de comunidad (HOA)',
            'taxes_fees' => 'Impuestos, seguro y comunidad',
            'note' => 'Supone un tipo de interés fijo. No se incluyen el PMI ni los gastos de cierre.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Calculadora de interés compuesto',
        'title' => 'Calculadora de interés compuesto - Crecimiento de ahorros e inversiones',
        'description' => 'Descubre cómo crecen un importe inicial y las aportaciones mensuales con el interés compuesto, capitalizado anual, trimestral, mensual o diariamente.',
        'faq' => [
            [
                'question' => '¿Qué es el interés compuesto?',
                'answer' => 'Es el interés que se suma a tu saldo y que a su vez genera más intereses. Con el tiempo, los intereses sobre intereses crecen más rápido que los depósitos.',
            ],
            [
                'question' => '¿Qué cambia la frecuencia de capitalización?',
                'answer' => 'Con qué frecuencia se suman los intereses. Cuanto más a menudo se suman, más ganas con el mismo tipo: un 7 % capitalizado mensualmente equivale a un 7,23 % efectivo anual.',
            ],
            [
                'question' => '¿Cuándo se añaden las aportaciones?',
                'answer' => 'Al final de cada mes. Cada aportación genera intereses durante los meses que quedan.',
            ],
            [
                'question' => '¿Incluye impuestos o inflación?',
                'answer' => 'No. El resultado es el saldo antes de impuestos, comisiones e inflación.',
            ],
        ],
        'fields' => [
            'principal' => 'Monto inicial',
            'contribution' => 'Aportación mensual',
            'rate' => 'Tasa de interés anual',
            'years' => 'Años',
        ],
        'labels' => [
            'years_too_long' => 'Introduce un máximo de 100 años',
            'final_balance' => 'Saldo final',
            'interest_earned' => 'Intereses generados',
            'of_balance' => ':percent del saldo final',
            'total_contributions' => 'Aportaciones totales',
            'effective_rate' => 'Tasa anual efectiva',
            'effective_rate_hint' => 'Tasa con la capitalización incluida',
            'principal' => 'Monto inicial',
            'contributions' => 'Aportaciones mensuales',
            'interest' => 'Intereses',
            'note' => 'Las aportaciones se suman al final de cada mes. No se incluyen impuestos, comisiones ni inflación.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Calculadora de metas de ahorro',
        'title' => 'Calculadora de metas de ahorro: cuánto ahorrar cada mes',
        'description' => 'Descubre cuánto debes ahorrar cada mes para alcanzar una meta de ahorro en una fecha límite, teniendo en cuenta lo que ya tienes y los intereses que genera.',
        'faq' => [
            [
                'question' => '¿Cómo se calcula el depósito mensual?',
                'answer' => 'Tus ahorros actuales crecen con intereses hasta la fecha límite. La calculadora halla el depósito mensual constante que cubre el resto de la meta, incluidos los intereses que generan esos depósitos.',
            ],
            [
                'question' => '¿Y si no tengo intereses?',
                'answer' => 'Introduce 0 %. El depósito mensual será entonces el monto que aún falta dividido entre el número de meses.',
            ],
            [
                'question' => '¿Por qué el depósito mensual es 0?',
                'answer' => 'Tus ahorros actuales alcanzan la meta por sí solos con los intereses que generan, así que no se necesitan depósitos.',
            ],
        ],
        'fields' => [
            'goal' => 'Meta de ahorro',
            'current' => 'Ahorros actuales',
            'rate' => 'Tasa de interés anual',
            'years' => 'Años para alcanzar la meta',
        ],
        'labels' => [
            'years_required' => 'Introduce al menos 1 año',
            'years_too_long' => 'Introduce un máximo de 100 años',
            'monthly_deposit' => 'Depósito mensual',
            'for_months' => 'Durante :count meses',
            'total_deposits' => 'Depósitos totales',
            'interest_earned' => 'Intereses generados',
            'final_balance' => 'Saldo final',
            'reached_without_deposits' => 'Tus ahorros actuales alcanzan la meta por sí solos',
            'current' => 'Ahorros actuales',
            'deposits' => 'Depósitos mensuales',
            'interest' => 'Interés',
            'note' => 'El interés se capitaliza mensualmente y los depósitos se realizan al final de cada mes.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Calculadora de ROI',
        'title' => 'Calculadora de ROI - Retorno de la inversión y ROI anualizado',
        'description' => 'Calcula el retorno de la inversión, la ganancia o pérdida y el ROI anualizado a partir del importe invertido, el importe recuperado y el tiempo de tenencia.',
        'faq' => [
            [
                'question' => '¿Cómo se calcula el ROI?',
                'answer' => 'ROI = (importe recuperado − importe invertido) ÷ importe invertido. Una inversión de 10.000 que devuelve 15.000 tiene un ROI del 50 %.',
            ],
            [
                'question' => '¿Qué es el ROI anualizado?',
                'answer' => 'La tasa de crecimiento anual que da el mismo resultado, también llamada TCAC (CAGR): (recuperado ÷ invertido)^(1 ÷ años) − 1. Permite comparar inversiones mantenidas durante periodos distintos.',
            ],
            [
                'question' => '¿Puede el ROI ser negativo?',
                'answer' => 'Sí. Si recuperas menos de lo que invertiste, el ROI es negativo e indica el porcentaje que perdiste.',
            ],
        ],
        'fields' => [
            'invested' => 'Importe invertido',
            'returned' => 'Importe recuperado',
            'years' => 'Años de tenencia',
        ],
        'labels' => [
            'invested_required' => 'Introduce el importe invertido',
            'roi' => 'ROI',
            'gain' => 'Ganancia',
            'annualized_roi' => 'ROI anualizado',
            'annualized_hint' => 'Introduce los años de tenencia para verlo',
            'multiple' => 'Múltiplo del capital',
            'returned' => 'Importe recuperado',
            'invested' => 'Importe invertido',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Piano virtual',
        'title' => 'Piano virtual - Toca el piano online con el teclado del ordenador',
        'description' => 'Toca el piano en el navegador con el ratón, la pantalla táctil, el teclado del ordenador o un teclado MIDI, y mira el nombre de cada nota y acorde que tocas.',
        'faq' => [
            [
                'question' => '¿Qué teclas del ordenador tocan el piano?',
                'answer' => 'A, S, D, F, G, H, J, K, L y ; tocan las teclas blancas, y W, E, T, Y, U, O y P tocan las teclas negras. Z y X bajan y suben una octava.',
            ],
            [
                'question' => '¿Por qué algunos acordes no suenan con el teclado del ordenador?',
                'answer' => 'Muchos teclados de ordenador no pueden registrar ciertas combinaciones de tres o más teclas a la vez. La pantalla táctil o un teclado MIDI no tienen ese límite.',
            ],
            [
                'question' => '¿Puedo conectar un piano digital real?',
                'answer' => 'Sí, si tiene MIDI por USB o Bluetooth y tu navegador es compatible con Web MIDI, como Chrome, Edge y Firefox. El botón de conectar se oculta cuando el navegador no lo admite.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Teclado de piano',
            'playing' => 'Estás tocando',
            'octave' => 'Las teclas del ordenador empiezan en',
            'octave_down' => 'Bajar una octava',
            'octave_up' => 'Subir una octava',
            'connect_midi' => 'Conectar teclado MIDI',
            'midi_connected' => 'Conectado: :name',
            'midi_none' => 'No se ha encontrado ningún teclado MIDI. Conecta uno y se conectará solo.',
            'midi_denied' => 'El navegador ha bloqueado el acceso a MIDI. Permítelo en los ajustes del sitio e inténtalo de nuevo.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Buscador de acordes de piano',
        'title' => 'Buscador de acordes de piano - Acordes, notas e inversiones',
        'description' => 'Descubre qué teclas del piano forman cualquier acorde. Elige una fundamental, un tipo de acorde y una inversión para ver las notas, el cifrado del acorde y escucharlo.',
        'faq' => [
            [
                'question' => '¿Qué es una inversión?',
                'answer' => 'El mismo acorde con una nota distinta en el bajo. Do mayor es C–E–G en estado fundamental, E–G–C en primera inversión y G–C–E en segunda inversión.',
            ],
            [
                'question' => '¿Qué significa la barra en C/E?',
                'answer' => 'La letra después de la barra es la nota más grave. C/E es un acorde de Do mayor con Mi en el bajo, es decir, su primera inversión.',
            ],
            [
                'question' => '¿Por qué una tecla negra se llama D♭ en un acorde y C♯ en otro?',
                'answer' => 'Es la misma tecla. El nombre depende del acorde, porque cada nota del acorde usa su propia letra. El buscador elige el nombre de la fundamental que necesita menos sostenidos y bemoles.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Teclado de piano',
            'inversion_missing' => 'Este acorde no tiene tercera inversión aquí, así que se muestra la segunda inversión.',
            'play_chord' => 'Tocar acorde',
            'play_notes' => 'Nota por nota',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Buscador de escalas de piano',
        'title' => 'Buscador de escalas de piano - Escalas, notas y digitación',
        'description' => 'Mira las teclas, las notas y los números de los dedos de las escalas mayores, menores, pentatónicas, de blues y modales en el piano, y escucha cada una.',
        'faq' => [
            [
                'question' => '¿Qué significan los números de los dedos?',
                'answer' => 'En ambas manos se cuenta desde el pulgar: 1 es el pulgar, 2 el índice, 3 el corazón, 4 el anular y 5 el meñique.',
            ],
            [
                'question' => '¿Es esta la única digitación correcta?',
                'answer' => 'No. Es una digitación muy extendida para una octava ascendente; tócala al revés para descender. Profesores y libros difieren en algunas escalas, y en pasajes más largos cambia el dedo de la nota más aguda.',
            ],
            [
                'question' => '¿Cuál es la diferencia entre las escalas menores?',
                'answer' => 'La menor natural usa las notas de su armadura. La menor armónica sube el 7.º grado. La menor melódica sube el 6.º y el 7.º; tradicionalmente se toca así al subir y como menor natural al bajar. Aquí suena igual en ambos sentidos.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Teclado de piano',
            'notes' => 'Notas',
            'degrees' => 'Grados',
            'finger_numbers' => 'El 1 es el pulgar y el 5 es el meñique.',
            'no_fingering' => 'La digitación se muestra para las escalas mayor, menor natural y menor armónica.',
            'play_scale' => 'Reproducir escala',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Entrenador de notas de piano',
        'title' => 'Entrenador de notas de piano: practica la lectura de partituras',
        'description' => 'Aprende a leer notas de piano. Mira una nota en el pentagrama de clave de sol o de fa, pulsa su tecla y sigue tu precisión y tu racha.',
        'faq' => [
            [
                'question' => '¿Cómo se cuenta la puntuación?',
                'answer' => 'Solo cuenta tu primer intento en cada nota. Usar una pista cuenta como fallo, y saltar una nota no cambia la puntuación.',
            ],
            [
                'question' => '¿Importa la octava?',
                'answer' => 'Sí. Cada posición del pentagrama corresponde a una tecla exacta, así que la letra correcta en otra octava se marca como incorrecta. Todos los Do del teclado están etiquetados para ayudarte a orientarte.',
            ],
            [
                'question' => '¿Puedo responder con mi propio piano?',
                'answer' => 'Sí, con un piano digital conectado por MIDI en un navegador compatible, como Chrome, Edge o Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Teclado de piano',
            'staff' => 'Pentagrama con una nota para leer',
            'prompt' => '¿Qué tecla es esta nota?',
            'correct_answer' => 'Correcto, es :note',
            'wrong_answer' => 'Esa era :note. Inténtalo de nuevo.',
            'score' => 'Primer intento',
            'accuracy' => 'Precisión',
            'streak' => 'Racha',
            'best_streak' => 'Mejor racha',
            'hint' => 'Mostrar tecla',
            'skip' => 'Saltar',
            'reset' => 'Empezar de nuevo',
            'connect_midi' => 'Conectar teclado MIDI',
            'midi_connected' => 'Conectado: :name',
            'midi_none' => 'No se encontró ningún teclado MIDI. Conecta uno y se conectará solo.',
            'midi_denied' => 'El navegador bloqueó el acceso a MIDI. Permítelo en la configuración del sitio e inténtalo de nuevo.',
        ],
    ],

    'metronome' => [
        'name' => 'Metrónomo',
        'title' => 'Metrónomo online: marca los BPM gratis con tap tempo',
        'description' => 'Mantén un tempo constante con un metrónomo online de 30 a 250 BPM, con primer tiempo acentuado, subdivisiones y tap tempo.',
        'faq' => [
            [
                'question' => '¿Qué significa BPM?',
                'answer' => 'Pulsaciones por minuto (beats per minute). A 60 BPM hay un pulso cada segundo, y a 120 BPM, dos.',
            ],
            [
                'question' => '¿Cómo averiguo el tempo de una canción?',
                'answer' => 'Pulsa Tap en cada pulso. Tras unos toques, el metrónomo muestra el tempo medio. Espera dos segundos para empezar de nuevo.',
            ],
            [
                'question' => '¿A qué tempo debería practicar?',
                'answer' => 'Empieza a una velocidad a la que no cometas errores, aunque te parezca lenta. Súbela de 2 a 5 BPM cuando puedas tocar el pasaje limpiamente varias veces seguidas.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => '1 BPM más lento',
            'faster' => '1 BPM más rápido',
            'start' => 'Iniciar',
            'stop' => 'Detener',
            'tap' => 'Marcar tempo con toques',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Calculadora de porcentajes',
        'title' => 'Calculadora de porcentajes - Porcentaje de un número, aumento y descuento',
        'description' => 'Calcula el porcentaje de un número, qué porcentaje es un número de otro, una variación porcentual o el precio tras un descuento o un aumento.',
        'faq' => [
            [
                'question' => '¿Cómo se calcula el porcentaje de un número?',
                'answer' => 'Multiplica el número por el porcentaje y divide entre 100. El 20 % de 150 es 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => '¿Cómo se calcula un aumento porcentual?',
                'answer' => 'Resta el número antiguo al nuevo, divide entre el número antiguo y multiplica por 100. De 80 a 100 es (100 − 80) ÷ 80 × 100 = 25 %.',
            ],
            [
                'question' => '¿Por qué un aumento del 20 % seguido de una disminución del 20 % no vuelve al valor inicial?',
                'answer' => 'Cada porcentaje se calcula sobre un número distinto. 100 más el 20 % es 120, y el 20 % de 120 es 24, así que terminas en 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Porcentaje',
            'number' => 'Número',
            'part' => 'Parte',
            'whole' => 'Total',
            'from_value' => 'Número anterior',
            'to_value' => 'Número nuevo',
        ],
        'labels' => [
            'result' => 'Resultado',
            'remaining' => 'Resto',
            'increase' => 'Aumento',
            'decrease' => 'Disminución',
            'difference' => 'Diferencia',
            'added' => 'Añadido',
            'saved' => 'Descontado',
            'percent' => 'Porcentaje',
            'number' => 'Número',
            'part' => 'Parte',
            'whole' => 'Total',
            'from_value' => 'Número anterior',
            'to_value' => 'Número nuevo',
            'formula' => 'Fórmula',
            'whole_required' => 'El total no puede ser 0',
            'from_required' => 'El número anterior no puede ser 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Calculadora de edad',
        'title' => 'Calculadora de edad - Edad exacta en años, meses y días',
        'description' => 'Calcula tu edad exacta en años, meses y días a partir de tu fecha de nacimiento, además del total de días vividos y el tiempo que falta para tu próximo cumpleaños.',
        'faq' => [
            [
                'question' => '¿Cómo se calcula la edad?',
                'answer' => 'Cuenta los años completos desde la fecha de nacimiento, después los meses completos y por último los días sobrantes. Se tienen en cuenta los años bisiestos y la distinta duración de los meses.',
            ],
            [
                'question' => '¿Puedo calcular mi edad en otra fecha?',
                'answer' => 'Sí. Cambia la segunda fecha por cualquier día posterior a la fecha de nacimiento, ya sea pasado o futuro.',
            ],
            [
                'question' => '¿Y si nací el 29 de febrero?',
                'answer' => 'En los años sin 29 de febrero, esta calculadora cuenta tu cumpleaños el 28 de febrero.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Fecha de nacimiento',
            'on_date' => 'Edad en esta fecha',
        ],
        'labels' => [
            'age' => 'Edad',
            'next_birthday' => 'Tiempo hasta el próximo cumpleaños',
            'born_on' => 'Nacido el',
            'total_months' => 'Total de meses',
            'total_weeks' => 'Total de semanas',
            'total_days' => 'Total de días',
            'total_hours' => 'Total de horas',
            'next_age' => 'Edad en el próximo cumpleaños',
            'date_required' => 'Introduce ambas fechas',
            'birth_after' => 'La fecha de nacimiento debe ser anterior a la otra fecha',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Calculadora de IMC',
        'title' => 'Calculadora de IMC - Índice de masa corporal en kg o lb',
        'description' => 'Calcula tu índice de masa corporal (IMC) a partir de la altura y el peso, consulta su categoría y descubre el rango de peso saludable para tu altura.',
        'faq' => [
            [
                'question' => '¿Cómo se calcula el IMC?',
                'answer' => 'El IMC es tu peso en kilogramos dividido entre el cuadrado de tu altura en metros. Con 65 kg y 1,70 m es 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => '¿Qué categorías debo elegir?',
                'answer' => 'Las categorías de la OMS se usan a nivel internacional. Las de Asia-Pacífico fijan el sobrepeso desde 23 y la obesidad desde 25, porque en muchas poblaciones asiáticas los riesgos para la salud aparecen con un IMC más bajo.',
            ],
            [
                'question' => '¿Es el IMC preciso para todo el mundo?',
                'answer' => 'No. No distingue el músculo de la grasa, por lo que puede inducir a error en deportistas y personas mayores. No está pensado para el embarazo, y los niños necesitan tablas según su edad y sexo. Un médico puede evaluar tu salud correctamente.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Altura (cm)',
            'weight_kg' => 'Peso (kg)',
            'height_ft' => 'Altura (pies)',
            'height_in' => 'Altura (pulgadas)',
            'weight_lb' => 'Peso (libras)',
        ],
        'labels' => [
            'bmi' => 'IMC',
            'healthy_weight' => 'Rango de peso saludable',
            'for_your_height' => 'para tu altura',
            'underweight' => 'Bajo peso',
            'healthy' => 'Peso saludable',
            'overweight' => 'Sobrepeso',
            'obese' => 'Obesidad',
            'size_required' => 'Introduce tu altura y tu peso',
            'height_unlikely' => 'Revisa la altura. Debe estar entre 50 y 300 cm',
            'note' => 'Solo para adultos. El IMC es una medida de cribado, no un diagnóstico.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Recortador de imágenes',
        'title' => 'Recortar imágenes online - Recortador de fotos gratis',
        'description' => 'Recorta una imagen JPG, PNG o WebP arrastrando un cuadro, con proporciones fijas como cuadrado, 16:9 y 4:5 o un tamaño exacto en píxeles. Funciona en tu navegador.',
        'faq' => [
            [
                'question' => '¿Cómo recorto a un tamaño exacto?',
                'answer' => 'Escribe el ancho y el alto en píxeles y arrastra el recuadro hasta la parte que quieras conservar.',
            ],
            [
                'question' => '¿Recortar reduce la calidad?',
                'answer' => 'La parte que conservas no se redimensiona. Un PNG se mantiene sin pérdida, mientras que un JPG o WebP se vuelve a guardar con alta calidad.',
            ],
            [
                'question' => '¿Se sube mi imagen?',
                'answer' => 'No. La imagen se recorta en tu navegador y nunca sale de tu dispositivo.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Área de recorte: arrástrala o usa las teclas de flecha para moverla',
            'unsupported' => 'Tu navegador no puede abrir esta imagen. Prueba con un archivo PNG, JPG, GIF o WebP',
            'original_size' => 'era :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Generador de contraseñas',
        'title' => 'Generador de contraseñas seguras - Aleatorias y seguras',
        'description' => 'Genera contraseñas aleatorias seguras. Elige la longitud y si quieres usar mayúsculas, minúsculas, números y símbolos. Se crean en tu navegador.',
        'faq' => [
            [
                'question' => '¿Qué longitud debe tener una contraseña?',
                'answer' => 'Usa al menos 12 caracteres, y 16 o más para cuentas importantes. Una mayor longitud aporta más seguridad que más símbolos.',
            ],
            [
                'question' => '¿Son seguras estas contraseñas?',
                'answer' => 'Sí. Proceden del generador aleatorio criptográfico de tu navegador y nunca se envían ni se almacenan. Guarda la que uses en un gestor de contraseñas.',
            ],
            [
                'question' => '¿Qué son los caracteres parecidos?',
                'answer' => 'Caracteres que se confunden fácilmente: I, l y 1, y O, o y 0. Exclúyelos si alguien tiene que leer o escribir la contraseña a mano.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Activa al menos un tipo de carácter',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Generador de Lorem Ipsum',
        'title' => 'Generador de Lorem Ipsum - Texto de relleno',
        'description' => 'Genera texto de relleno lorem ipsum por párrafos, frases o palabras, como texto sin formato o con etiquetas HTML de párrafo.',
        'faq' => [
            [
                'question' => '¿Qué es lorem ipsum?',
                'answer' => 'Latín desordenado que se usa para rellenar un diseño antes de tener el texto real. Se basa en una obra de Cicerón del año 45 a. C.',
            ],
            [
                'question' => '¿Por qué no usar texto real?',
                'answer' => 'Un texto legible atrae la atención hacia su significado. El texto de relleno permite valorar el diseño, las fuentes y los espacios.',
            ],
            [
                'question' => '¿Puedo obtenerlo en HTML?',
                'answer' => 'Sí. Activa la opción de etiquetas HTML para envolver cada párrafo en etiquetas <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Comparador de textos',
        'title' => 'Comparar textos - Diferencias entre dos textos en línea',
        'description' => 'Compara dos textos y ve qué se ha añadido, eliminado o cambiado, línea por línea y palabra por palabra. Tu texto se queda en tu navegador.',
        'faq' => [
            [
                'question' => '¿Qué significan los colores?',
                'answer' => 'Las líneas rojas solo están en el texto original y las verdes solo en el texto modificado. Las palabras que difieren dentro de una línea se resaltan con más intensidad.',
            ],
            [
                'question' => '¿Puedo ignorar los espacios o las mayúsculas?',
                'answer' => 'Sí. Activa Ignorar espacios o Ignorar mayúsculas, y las líneas que solo difieran en eso se considerarán iguales.',
            ],
            [
                'question' => '¿Qué obtengo al copiar?',
                'answer' => 'Un diff unificado, el formato que usan Git y las herramientas de parches, con − para las líneas eliminadas y + para las añadidas.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Pega aquí la primera versión',
            'placeholder_changed' => 'Pega aquí la segunda versión',
            'empty' => 'Pega dos versiones de un texto para ver las diferencias.',
            'identical' => 'Los textos son iguales',
            'added' => 'Líneas añadidas: :count',
            'removed' => 'Líneas eliminadas: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Probador de regex',
        'title' => 'Probador de regex - Prueba expresiones regulares en línea',
        'description' => 'Prueba una expresión regular con tu texto. Consulta cada coincidencia resaltada con su posición y sus grupos, y previsualiza un reemplazo.',
        'faq' => [
            [
                'question' => '¿Qué sintaxis de regex utiliza?',
                'answer' => 'JavaScript, tal como la ejecuta tu navegador. La mayoría de los patrones funcionan igual en PHP, Python y Java, pero algunas características difieren, como el lookbehind y los grupos con nombre.',
            ],
            [
                'question' => '¿Cómo uso los grupos en el reemplazo?',
                'answer' => 'Escribe $1 para el primer grupo, $2 para el segundo, $<name> para un grupo con nombre y $& para toda la coincidencia.',
            ],
            [
                'question' => '¿Por qué dice que mi patrón tarda demasiado?',
                'answer' => 'Las repeticiones anidadas, como (a+)+, pueden obligar al motor a probar un número enorme de combinaciones. La prueba se detiene a los 2 segundos para que la página no se bloquee.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'p. ej. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Pega el texto en el que buscar',
            'placeholder_replacement' => 'p. ej. $1',
            'hint_pattern' => 'Sin barras alrededor. Define los indicadores (flags) arriba.',
            'hint_replacement' => 'Opcional. Rellénalo para ver el texto después de reemplazar.',
            'empty' => 'Introduce un patrón para ver sus coincidencias.',
            'match_count' => 'Coincidencias: :count',
            'replaced' => 'Después de reemplazar',
            'too_slow' => 'Este patrón tarda demasiado. Simplifícalo, por ejemplo eliminando las repeticiones anidadas.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Minificador de HTML, CSS y JavaScript',
        'title' => 'Minificador de HTML, CSS y JS - Reduce el tamaño del código online',
        'description' => 'Elimina comentarios y espacios innecesarios de HTML, CSS o JavaScript para que las páginas carguen más rápido. El código se procesa en tu navegador.',
        'faq' => [
            [
                'question' => '¿Minificar cambia el funcionamiento de mi código?',
                'answer' => 'No. Esta herramienta solo elimina los comentarios y los espacios en blanco que los navegadores ignoran. No cambia el nombre de las variables ni reescribe tu código.',
            ],
            [
                'question' => '¿Puedo convertir el código minificado de nuevo en código legible?',
                'answer' => 'Sí, usa el Embellecedor de código para volver a añadir saltos de línea y sangría. Los comentarios se pierden para siempre, así que conserva el archivo original.',
            ],
            [
                'question' => '¿Por qué el resultado de JavaScript es más grande que con otros minificadores?',
                'answer' => 'Herramientas de compilación como Terser también acortan los nombres de variables y reescriben expresiones. Así se ahorra más, pero puede romper el código que depende de los nombres.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Este JavaScript tiene un error de sintaxis',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Formateador de YAML',
        'title' => 'Formateador y validador de YAML - Corrige la sangría online',
        'description' => 'Formatea YAML con sangría uniforme, comprueba si tiene errores y ordena sus claves. Los comentarios, las comillas y los números se mantienen tal como los escribiste.',
        'faq' => [
            [
                'question' => '¿Se conservan mis comentarios?',
                'answer' => 'Sí. Los comentarios se quedan junto a la clave o el valor al que pertenecen. Las líneas en blanco se eliminan.',
            ],
            [
                'question' => '¿Formatear cambia mis valores?',
                'answer' => 'No. Valores como 1.10, yes y 0o14 se escriben exactamente como los introdujiste, y el texto entrecomillado sigue entre comillas.',
            ],
            [
                'question' => '¿Por qué YAML no acepta tabulaciones?',
                'answer' => 'El estándar YAML solo permite espacios para la sangría. Sustituye cada tabulación por espacios y vuelve a formatear.',
            ],
        ],
        'labels' => [
            'invalid' => 'YAML no válido',
            'comments_removed' => 'No se pudieron conservar los comentarios en este archivo',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Explicador de expresiones cron',
        'title' => 'Explicador de expresiones cron - Significado y próximas ejecuciones',
        'description' => 'Pega una programación cron para ver qué significa cada campo y cuándo se ejecutará la próxima vez en tu zona horaria.',
        'faq' => [
            [
                'question' => '¿Qué significan los cinco campos?',
                'answer' => 'De izquierda a derecha: minuto, hora, día del mes, mes y día de la semana. Un asterisco significa todos los valores.',
            ],
            [
                'question' => '¿Qué significa */15?',
                'answer' => 'Cada 15 unidades, empezando por el valor más bajo. En el campo de minutos significa en los minutos 0, 15, 30 y 45 de cada hora.',
            ],
            [
                'question' => '¿Por qué mi tarea se ejecuta en días que no esperaba?',
                'answer' => 'Si indicas tanto el día del mes como el día de la semana, cron se ejecuta cuando se cumple cualquiera de los dos, no solo cuando se cumplen ambos.',
            ],
        ],
        'labels' => [
            'minute' => 'Minuto',
            'hour' => 'Hora',
            'day' => 'Día del mes',
            'month' => 'Mes',
            'weekday' => 'Día de la semana',
            'every_minute' => 'cada minuto',
            'every_hour' => 'cada hora',
            'every_day' => 'todos los días',
            'every_month' => 'cada mes',
            'every_weekday' => 'todos los días de la semana',
            'either_day' => 'Se ejecuta cuando coincide el día del mes o el día de la semana.',
            'next_runs' => 'Próximas ejecuciones',
            'never' => 'Esta programación nunca se ejecuta, porque la fecha no existe.',
            'five_fields' => 'Una programación cron necesita 5 campos: ":line"',
            'seconds_field' => 'Parece una programación con un campo de segundos. Quita el primer campo y usa 5 campos: ":line"',
            'invalid_field' => ':field: ":value" no es válido',
        ],
    ],

    'html-entities' => [
        'name' => 'Codificador y decodificador de entidades HTML',
        'title' => 'Codificador y decodificador de entidades HTML - Escapar HTML online',
        'description' => 'Convierte caracteres como <, > y & en entidades HTML para que se muestren como texto, o convierte las entidades de nuevo en caracteres normales.',
        'faq' => [
            [
                'question' => '¿Cuándo necesito codificar HTML?',
                'answer' => 'Cuando quieres que una página muestre código o caracteres especiales como texto. Sin codificar, el navegador interpreta <b> como una etiqueta en lugar de mostrarla.',
            ],
            [
                'question' => '¿Qué caracteres se codifican siempre?',
                'answer' => 'Los cinco que tienen significado en HTML: &, <, >, " y \'. Activa la opción para codificar también acentos, símbolos y emojis.',
            ],
            [
                'question' => '¿Codificar hace seguro el texto introducido por los usuarios?',
                'answer' => 'Es seguro para el texto entre etiquetas y en atributos entre comillas. No basta dentro de scripts, estilos o enlaces, así que usa ahí el escapado propio de tu framework.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Eliminar líneas duplicadas',
        'title' => 'Eliminar líneas duplicadas online - Limpiar una lista',
        'description' => 'Elimina las líneas repetidas de una lista y conserva la primera de cada una, en el orden original. Útil para correos electrónicos, palabras clave y registros.',
        'faq' => [
            [
                'question' => '¿Qué copia de una línea se conserva?',
                'answer' => 'La primera. El resto de las líneas mantiene el mismo orden.',
            ],
            [
                'question' => '¿Por qué se conservan dos líneas que parecen iguales?',
                'answer' => 'Pueden diferir en mayúsculas o en espacios. Activa Ignorar mayúsculas y minúsculas y Recortar líneas para tratarlas como iguales.',
            ],
            [
                'question' => '¿Hay un límite de tamaño?',
                'answer' => 'No hay un límite fijo. Las listas con cientos de miles de líneas funcionan en la mayoría de los ordenadores, porque todo se ejecuta en tu navegador.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Ordenar líneas',
        'title' => 'Ordenar líneas alfabéticamente online - De A a Z, longitud, aleatorio',
        'description' => 'Pon una lista en orden alfabético, invierte el orden, ordénala por longitud de línea o mézclala al azar.',
        'faq' => [
            [
                'question' => '¿Cómo se ordenan los números?',
                'answer' => 'Con Ordenar números por valor activado, "item 2" va antes que "item 10". Desactívalo para comparar dígito a dígito.',
            ],
            [
                'question' => '¿Cómo se ordenan las letras con acento?',
                'answer' => 'Según el alfabeto del idioma en el que ves este sitio, de modo que letras como é o ñ quedan donde las esperaría un lector nativo.',
            ],
            [
                'question' => '¿Puedo mezclar una lista más de una vez?',
                'answer' => 'Sí. Elige otro orden y luego vuelve a Mezclar, o edita el texto, para obtener un nuevo orden aleatorio.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Generador de texto elegante',
        'title' => 'Generador de texto elegante - Fuentes para copiar y pegar',
        'description' => 'Convierte texto normal en negrita, cursiva, caligrafía, gótica y otros estilos para copiar en biografías, publicaciones y chats de redes sociales.',
        'faq' => [
            [
                'question' => '¿Son fuentes reales?',
                'answer' => 'No. Son caracteres Unicode especiales que parecen letras con estilo, así que conservan su aspecto dondequiera que los pegues.',
            ],
            [
                'question' => '¿Por qué veo cuadros vacíos?',
                'answer' => 'El dispositivo o la aplicación no tiene una fuente con esos caracteres. Prueba otro estilo, ya que la negrita y la cursiva funcionan en más sitios.',
            ],
            [
                'question' => '¿Tiene alguna desventaja?',
                'answer' => 'Los lectores de pantalla pueden omitir estas letras o leerlas una por una, y la búsqueda no siempre las encuentra. Úsalas como decoración, no para información importante.',
            ],
        ],
        'labels' => [
            'bold' => 'Negrita',
            'italic' => 'Cursiva',
            'bold_italic' => 'Negrita cursiva',
            'sans_bold' => 'Negrita moderna',
            'sans_italic' => 'Cursiva moderna',
            'script' => 'Caligráfica',
            'bold_script' => 'Caligráfica en negrita',
            'gothic' => 'Gótica',
            'double_struck' => 'Doble trazo',
            'monospace' => 'Máquina de escribir',
            'circled' => 'Círculos',
            'squared' => 'Cuadrados',
            'wide' => 'Ancha',
            'strikethrough' => 'Tachado',
            'underline' => 'Subrayado',
            'upside_down' => 'Al revés',
            'copy' => 'Copiar',
            'copied' => '¡Copiado!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Generador de favicon',
        'title' => 'Generador de favicon - Crea favicon.ico e iconos de app a partir de una imagen',
        'description' => 'Convierte un logotipo o una foto en un favicon.ico y en todos los tamaños de icono que necesita un sitio web, con el HTML para añadirlos.',
        'faq' => [
            [
                'question' => '¿Qué incluye la descarga?',
                'answer' => 'Un ZIP con favicon.ico (16, 32 y 48 píxeles), iconos PNG de 16 a 512 píxeles, un Apple touch icon, un manifiesto web y el código HTML.',
            ],
            [
                'question' => '¿Con qué imagen debo empezar?',
                'answer' => 'Una imagen cuadrada de al menos 512 × 512 píxeles y con una forma sencilla. Los detalles pequeños y los textos largos desaparecen a 16 píxeles.',
            ],
            [
                'question' => '¿Por qué sigue apareciendo mi favicon antiguo?',
                'answer' => 'Los navegadores guardan los favicons durante mucho tiempo. Abre la página en una ventana privada o borra la caché para ver el nuevo.',
            ],
        ],
        'labels' => [
            'unsupported' => 'No se pudo leer este archivo como imagen',
            'small_image' => 'Esta imagen mide solo :size píxeles. Los iconos más grandes pueden verse borrosos, así que usa una de al menos 512 × 512 si puedes.',
            'html_heading' => 'Añade esto dentro de <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Ruleta',
        'title' => 'Ruleta - Gira la ruleta para elegir un nombre al azar',
        'description' => 'Añade nombres u opciones, gira la ruleta y deja que elija una al azar. Para sorteos, clases, juegos y decisiones.',
        'faq' => [
            [
                'question' => '¿Es justa la ruleta?',
                'answer' => 'Sí. Cada opción tiene la misma probabilidad en cada giro. El ganador lo elige el generador aleatorio seguro de tu navegador antes de que la ruleta empiece a girar.',
            ],
            [
                'question' => '¿Puedo dar más probabilidades a una opción?',
                'answer' => 'Sí. Añádela en más de una línea y cada línea tendrá su propio sector.',
            ],
            [
                'question' => '¿Cómo elijo varios ganadores distintos?',
                'answer' => 'Activa Eliminar al ganador después de cada giro para que nadie pueda ganar dos veces.',
            ],
        ],
        'labels' => [
            'entry' => 'Opción :number',
            'entries' => 'Participantes (uno por línea)',
            'spin' => 'Girar',
            'winner' => 'El ganador es',
            'history' => 'Resultados anteriores',
            'need_two' => 'Añade al menos dos participantes para girar.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Conversor de zonas horarias',
        'title' => 'Conversor de zonas horarias: compara la hora en todo el mundo',
        'description' => 'Convierte una fecha y hora a otra zona horaria y consulta qué hora es en las principales ciudades. Incluye el horario de verano.',
        'faq' => [
            [
                'question' => '¿Se tiene en cuenta el horario de verano?',
                'answer' => 'Sí. El conversor usa las reglas vigentes en cada ciudad en la fecha que elijas, no las de hoy.',
            ],
            [
                'question' => '¿Qué es UTC?',
                'answer' => 'Tiempo universal coordinado, el estándar a partir del cual se miden todas las zonas horarias. UTC+7 va 7 horas por delante.',
            ],
            [
                'question' => 'Mi ciudad no aparece en la lista. ¿Qué debo elegir?',
                'answer' => 'Elige una ciudad de la misma zona horaria. En la mayoría de los países, la capital o la ciudad más grande es una buena opción.',
            ],
        ],
        'fields' => [
            'date' => 'Fecha',
            'time' => 'Hora',
        ],
        'labels' => [
            'difference' => 'Diferencia horaria',
            'ahead' => ':city está :hours por delante',
            'behind' => ':city está :hours por detrás',
            'same_time' => 'Misma hora',
            'skipped' => 'En ese momento los relojes se adelantan, así que esta hora no existe en la primera zona horaria. Se ha usado la siguiente hora válida.',
            'date_required' => 'Introduce una fecha y una hora',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Calculadora de IVA',
        'title' => 'Calculadora de IVA: añade o quita IVA e impuestos',
        'description' => 'Añade el IVA a un precio, o calcula el precio neto y el impuesto de un precio que ya lo incluye. Funciona con cualquier tipo, incluidos GST e impuestos sobre las ventas.',
        'faq' => [
            [
                'question' => '¿Cómo quito el IVA de un precio?',
                'answer' => 'Divide el precio entre 1 más el tipo. Con un 20 % de IVA, 120 ÷ 1,20 = 100, así que el IVA es 20.',
            ],
            [
                'question' => '¿Por qué no puedo simplemente restar el 20 % al total?',
                'answer' => 'Porque el IVA es el 20 % del precio neto, no del total. El 20 % de 120 es 24, pero el IVA que incluye es solo 20.',
            ],
            [
                'question' => '¿Qué tipo debo usar?',
                'answer' => 'Los tipos dependen del país y del producto. Consulta el tipo vigente en tu agencia tributaria.',
            ],
        ],
        'fields' => [
            'price' => 'Precio',
            'vat_rate' => 'Tipo de IVA',
        ],
        'labels' => [
            'net' => 'Precio sin IVA',
            'vat' => 'IVA',
            'gross' => 'Precio con IVA',
            'price_required' => 'Introduce un precio',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Calculadora de salario de Vietnam',
        'title' => 'Calculadora de salario bruto a neto en Vietnam 2027',
        'description' => 'Convierte un salario vietnamita de bruto a neto o de neto a bruto, con las tasas de seguro de 2027, las deducciones familiares y el impuesto sobre la renta de las personas físicas.',
        'faq' => [
            [
                'question' => '¿Cómo se calcula el salario neto en Vietnam?',
                'answer' => 'El salario neto es el salario bruto menos el seguro obligatorio (10,5 %) y el impuesto sobre la renta de las personas físicas. El impuesto se aplica sobre lo que queda después del seguro y de las deducciones familiares.',
            ],
            [
                'question' => '¿Cuáles son las deducciones familiares?',
                'answer' => '15,5 millones de VND al mes para el contribuyente y 6,2 millones de VND por cada persona dependiente registrada.',
            ],
            [
                'question' => '¿Qué es el salario de cotización del seguro?',
                'answer' => 'El salario que tu empresa declara para el seguro social. Si es inferior a tu salario bruto, introdúcelo. Deja 0 para usar el salario completo.',
            ],
        ],
        'fields' => [
            'salary' => 'Salario mensual (VND)',
            'dependents' => 'Número de dependientes',
            'insurance_salary' => 'Salario de cotización (VND, 0 = salario completo)',
        ],
        'labels' => [
            'gross' => 'Salario bruto',
            'net' => 'Salario neto',
            'insurance' => 'Seguro',
            'social' => 'Seguro social',
            'health' => 'Seguro de salud',
            'unemployment' => 'Seguro de desempleo',
            'income' => 'Ingresos antes de impuestos',
            'personal_deduction' => 'Deducción personal',
            'dependents_deduction' => 'Deducción por dependientes',
            'taxable' => 'Renta imponible',
            'tax' => 'Impuesto sobre la renta de las personas físicas',
            'note' => 'Estimación para residentes fiscales con un contrato laboral de 3 meses o más, según las normas aplicables desde el 1 de enero de 2027. No se incluyen los complementos exentos de impuestos.',
            'salary_required' => 'Introduce un salario',
            'salary_too_high' => 'Este salario es demasiado alto para calcularlo',
            'insurance_too_high' => 'El salario de cotización es demasiado alto para este salario',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Calculadora de propinas',
        'title' => 'Calculadora de propinas: divide la cuenta con propina',
        'description' => 'Calcula la propina de una cuenta y cuánto paga cada persona al dividirla.',
        'faq' => [
            [
                'question' => '¿Cuánta propina debo dejar?',
                'answer' => 'Depende del país. En Estados Unidos lo habitual en los restaurantes es entre el 15 % y el 20 %, mientras que en muchos otros países el servicio está incluido o basta con una pequeña cantidad.',
            ],
            [
                'question' => '¿Debo calcular la propina sobre el importe antes o después de impuestos?',
                'answer' => 'Cualquiera de las dos opciones vale. El importe antes de impuestos es la opción tradicional y da una propina algo menor.',
            ],
            [
                'question' => '¿Qué hace el redondeo hacia arriba?',
                'answer' => 'Cada parte sube al siguiente importe entero y la diferencia se suma a la propina.',
            ],
        ],
        'fields' => [
            'bill' => 'Cuenta',
            'tip_percent' => 'Propina',
            'people' => 'Número de personas',
        ],
        'labels' => [
            'per_person' => 'Cada persona paga',
            'tip' => 'Propina',
            'bill' => 'Cuenta',
            'total' => 'Total con propina',
            'people' => 'Personas',
            'tip_per_person' => 'Propina por persona',
            'bill_required' => 'Introduce el importe de la cuenta',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Calculadora de promedio (GPA)',
        'title' => 'Calculadora de GPA - Promedio de notas por créditos',
        'description' => 'Calcula tu promedio a partir de calificaciones con letras en la escala de 4.0, o una media ponderada de notas numéricas en cualquier escala.',
        'faq' => [
            [
                'question' => '¿Cómo se calcula el GPA?',
                'answer' => 'Multiplica los puntos de cada nota por los créditos de la asignatura, suma los resultados y divide entre el total de créditos.',
            ],
            [
                'question' => '¿Cuántos puntos vale cada letra?',
                'answer' => 'A vale 4, B vale 3, C vale 2, D vale 1 y F vale 0. Un más suma 0,3 y un menos resta 0,3, pero A+ también cuenta como 4.',
            ],
            [
                'question' => '¿Puedo usarla con notas sobre 10, 20 o 100?',
                'answer' => 'Sí. Elige notas numéricas e introduce todas las notas en la misma escala. El resultado también estará en esa escala.',
            ],
        ],
        'labels' => [
            'course' => 'Asignatura',
            'credits' => 'Créditos',
            'grade' => 'Nota',
            'add' => 'Añadir asignatura',
            'remove' => 'Quitar asignatura',
            'gpa' => 'GPA',
            'average' => 'Promedio',
            'total_credits' => 'Total de créditos',
            'empty' => 'Elige una nota para al menos una asignatura.',
        ],
    ],

    'online-timer' => [
        'name' => 'Temporizador online',
        'title' => 'Temporizador online, cronómetro y Pomodoro - Gratis con sonido',
        'description' => 'Un temporizador de cuenta atrás con sonido, un cronómetro con vueltas y un temporizador Pomodoro para trabajar con concentración, todo en una sola página.',
        'faq' => [
            [
                'question' => '¿El temporizador sigue funcionando en otra pestaña?',
                'answer' => 'Sí. Sigue contando y suena aunque uses otras pestañas, y el tiempo restante aparece en el título de la pestaña. No cierres la pestaña ni dejes que el ordenador se suspenda.',
            ],
            [
                'question' => '¿Por qué no oigo ningún sonido?',
                'answer' => 'Comprueba que el sonido esté activado, que la pestaña no esté silenciada y que el volumen esté alto. En el móvil, desactiva también el modo silencio.',
            ],
            [
                'question' => '¿Qué es la técnica Pomodoro?',
                'answer' => 'Trabajas durante 25 minutos y descansas 5. Después de cuatro sesiones haces un descanso más largo de 15 minutos.',
            ],
        ],
        'labels' => [
            'hours' => 'Horas',
            'minutes' => 'Minutos',
            'seconds' => 'Segundos',
            'minutes_short' => 'min',
            'start' => 'Iniciar',
            'pause' => 'Pausar',
            'lap' => 'Vuelta',
            'skip' => 'Saltar',
            'finished' => '¡Se acabó el tiempo!',
            'focus' => 'Concentración',
            'short_break' => 'Descanso corto',
            'long_break' => 'Descanso largo',
            'sessions' => 'Sesiones completadas',
            'lap_time' => 'Tiempo de vuelta',
            'total_time' => 'Tiempo total',
        ],
    ],
];
