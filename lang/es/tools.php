<?php

return [

    'json-formatter' => [
        'name' => 'Formateador JSON',
        'title' => 'Formateador y validador de JSON en línea',
        'description' => 'Formatea, valida, minifica y ordena JSON. Los errores indican la línea y columna exactas.',
        'faq' => [
            ['question' => '¿Se envía mi JSON a un servidor?', 'answer' => 'No. El formato y la validación se ejecutan por completo en tu navegador.'],
            ['question' => '¿También puedo minificar JSON?', 'answer' => 'Sí. Elige Minificar en Modo para quitar todos los espacios.'],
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
            ['question' => '¿Se envía mi JSON a un servidor?', 'answer' => 'No. El JSON se analiza y se dibuja como árbol por completo en tu navegador.'],
            ['question' => '¿Cómo obtengo la ruta de un valor?', 'answer' => 'Haz clic en cualquier fila del árbol. Su ruta, como $.users[0].name, aparece debajo del árbol con un botón para copiarla.'],
            ['question' => '¿Puede abrir archivos grandes?', 'answer' => 'Sí. Al principio solo se dibujan los primeros niveles y los más profundos se dibujan al abrirlos, así que los documentos grandes siguen siendo rápidos.'],
        ],
        'labels' => [
            'invalid' => 'JSON no válido',
            'location' => 'línea :line, columna :column',
            'expand_all' => 'Expandir todo',
            'collapse_all' => 'Contraer todo',
            'search' => 'Buscar claves y valores',
            'matches' => ':count coincidencias',
            'no_matches' => 'Sin coincidencias',
            'select_node' => 'Haz clic en un nodo para ver su ruta',
            'copy_path' => 'Copiar ruta',
            'empty' => 'Pega JSON a la izquierda para verlo como árbol.',
        ],
    ],

    'xml-formatter' => [
        'name' => 'Formateador XML',
        'title' => 'Formateador y embellecedor de XML en línea',
        'description' => 'Da formato a XML y lo valida con la sangría que elijas.',
        'faq' => [
            ['question' => '¿Valida mi XML?', 'answer' => 'Sí. El analizador XML de tu navegador revisa el documento e informa del primer error.'],
            ['question' => '¿Se conservan los comentarios y CDATA?', 'answer' => 'Sí. Los comentarios, secciones CDATA e instrucciones de procesamiento se mantienen.'],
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
            ['question' => '¿Qué dialectos SQL se admiten?', 'answer' => 'SQL estándar, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) y Oracle PL/SQL.'],
            ['question' => '¿Se ejecuta mi consulta?', 'answer' => 'No. La consulta solo se reformatea en tu navegador y nunca se ejecuta.'],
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
            ['question' => '¿Puede desminificar código?', 'answer' => 'Sí. Pega código minificado y se volverá a sangrar en líneas legibles.'],
            ['question' => '¿Cambia el funcionamiento de mi código?', 'answer' => 'No. Solo cambian los espacios y saltos de línea.'],
        ],
        'labels' => [],
    ],

    'data-converter' => [
        'name' => 'Conversor JSON, YAML, XML y CSV',
        'title' => 'Convertir JSON a YAML, XML o CSV en línea',
        'description' => 'Convierte datos entre JSON, YAML, XML y CSV en cualquier dirección.',
        'faq' => [
            ['question' => '¿Cómo se escriben los objetos anidados en CSV?', 'answer' => 'Cada fila debe ser un objeto. Los valores anidados se escriben como texto JSON en su celda.'],
            ['question' => '¿Cómo se asigna XML a JSON?', 'answer' => 'Los atributos son claves que empiezan por @, los elementos repetidos son arrays y el texto mixto va en #text.'],
        ],
        'labels' => [
            'invalid_input' => 'Entrada no válida',
            'xml_unsupported' => 'La entrada XML necesita un navegador con DOMParser.',
            'csv_needs_rows' => 'La salida CSV necesita una lista de objetos, por ejemplo [{"id": 1}].',
            'row' => 'fila :row',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown a HTML',
        'title' => 'Conversor de Markdown a HTML con vista previa',
        'description' => 'Convierte Markdown al estilo GitHub en HTML y previsualiza el resultado.',
        'faq' => [
            ['question' => '¿Qué variante de Markdown se usa?', 'answer' => 'Markdown al estilo GitHub, con tablas, listas de tareas y bloques de código.'],
            ['question' => '¿Es segura la vista previa?', 'answer' => 'Sí. La vista previa se muestra en un entorno aislado donde no se ejecutan scripts.'],
        ],
        'labels' => [],
    ],

    'html-to-markdown' => [
        'name' => 'HTML a Markdown',
        'title' => 'Conversor de HTML a Markdown en línea',
        'description' => 'Convierte HTML en Markdown limpio, CommonMark o al estilo GitHub, en tu navegador.',
        'faq' => [
            ['question' => '¿Qué diferencia hay entre CommonMark y GFM?', 'answer' => 'CommonMark es el estándar estricto de Markdown. Markdown al estilo GitHub lo amplía con tablas, tachado y listas de tareas. En modo CommonMark, las tablas y el tachado se mantienen como HTML, algo que CommonMark permite.'],
            ['question' => '¿Se convierten los scripts y estilos?', 'answer' => 'No. Los elementos de script, estilo y formulario se eliminan, porque Markdown no tiene equivalente.'],
            ['question' => '¿Puedo convertir Markdown de nuevo a HTML?', 'answer' => 'Sí. Usa el conversor de Markdown a HTML, que además muestra una vista previa en vivo.'],
        ],
        'labels' => [],
    ],

    'timestamp-converter' => [
        'name' => 'Conversor de marca de tiempo Unix',
        'title' => 'Convertir marca de tiempo Unix a fecha',
        'description' => 'Convierte marcas de tiempo Unix a fechas y fechas a marcas de tiempo, en UTC y en tu zona horaria.',
        'faq' => [
            ['question' => '¿Segundos o milisegundos?', 'answer' => 'Ambos. Los números de 12 o más dígitos se leen como milisegundos.'],
            ['question' => '¿Qué formatos de fecha puedo escribir?', 'answer' => 'ISO 8601, como 2026-01-31T09:00:00Z, y la mayoría de formatos comunes.'],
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
            ['question' => '¿Qué formatos de entrada funcionan?', 'answer' => 'HEX (#rgb, #rrggbb, con alfa), rgb(), hsl() y oklch() con sintaxis moderna o con comas.'],
            ['question' => '¿Qué es OKLCH?', 'answer' => 'Un espacio de color en el que cambios iguales se perciben igual de distintos. Lo admiten todos los navegadores modernos.'],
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
            ['question' => '¿Puedo convertir varias líneas a la vez?', 'answer' => 'Sí. Cada línea se convierte por separado.'],
            ['question' => '¿Se tratan bien las siglas?', 'answer' => 'Sí. "getUserByID" y "HTTPResponse" se separan en las palabras correctas.'],
        ],
        'labels' => [],
    ],

    'base64' => [
        'name' => 'Codificar y decodificar Base64',
        'title' => 'Codificador y decodificador Base64 en línea',
        'description' => 'Codifica texto en Base64 o decodifica Base64 a texto, con soporte completo de UTF-8.',
        'faq' => [
            ['question' => '¿Qué es Base64 seguro para URL?', 'answer' => 'Usa - y _ en lugar de + y /, y quita el relleno =, para que quepa en URLs.'],
            ['question' => '¿Admite tildes y emojis?', 'answer' => 'Sí. El texto se codifica primero como UTF-8.'],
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
            ['question' => '¿Componente de URL o URL completa?', 'answer' => 'Componente de URL también codifica / ? & =. URL completa los conserva para que la URL siga funcionando.'],
            ['question' => '¿Se decodifica + como espacio?', 'answer' => 'Sí, al decodificar un componente de URL, como en los formularios HTML.'],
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
            ['question' => '¿Es seguro pegar un token aquí?', 'answer' => 'El token solo se decodifica en tu navegador. Aun así, evita compartir tokens de producción activos.'],
            ['question' => '¿Verifica la firma?', 'answer' => 'No. Verificarla requiere el secreto o la clave pública, que nunca deben salir de tu servidor.'],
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
            ['question' => '¿Qué versión debo usar?', 'answer' => 'UUID v7 y ULID se ordenan por fecha de creación, ideal para claves de bases de datos. UUID v4 es totalmente aleatorio.'],
            ['question' => '¿Son lo bastante aleatorios?', 'answer' => 'Sí. Usan el generador aleatorio criptográficamente seguro de tu navegador.'],
        ],
        'labels' => [],
    ],

    'hash-generator' => [
        'name' => 'Generador de hash',
        'title' => 'Generador de hash MD5, SHA-1, SHA-256 y SHA-512',
        'description' => 'Genera hashes MD5, SHA-1, SHA-256, SHA-384 y SHA-512 de cualquier texto.',
        'faq' => [
            ['question' => '¿Puedo usarlo para contraseñas?', 'answer' => 'No guardes contraseñas como hashes simples. Usa bcrypt o Argon2 en tu servidor.'],
            ['question' => '¿Sigue siendo seguro MD5?', 'answer' => 'Solo para sumas de verificación. MD5 y SHA-1 no son seguros para usos de seguridad.'],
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
            ['question' => '¿Cuenta palabras en japonés o chino?', 'answer' => 'Sí. Las palabras se detectan con el segmentador de texto de tu navegador, que conoce cada idioma.'],
            ['question' => '¿Cómo se calcula el tiempo de lectura?', 'answer' => 'A 200 palabras por minuto, redondeando hacia arriba.'],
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

];
