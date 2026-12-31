<?php

return [
    'json-formatter' => [
        'name' => 'Formateur JSON',
        'title' => 'Formater et valider du JSON en ligne',
        'description' => 'Formatez, validez, minifiez et triez du JSON. Les erreurs indiquent la ligne et la colonne exactes.',
        'faq' => [
            [
                'question' => 'Mon JSON est-il envoyé à un serveur ?',
                'answer' => 'Non. Le formatage et la validation se font entièrement dans votre navigateur.',
            ],
            [
                'question' => 'Puis-je aussi minifier du JSON ?',
                'answer' => 'Oui. Réglez le mode sur Minifier pour supprimer tous les espaces.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON invalide',
            'location' => 'ligne :line, colonne :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'Visionneuse JSON',
        'title' => 'Visionneuse JSON en ligne - Explorer du JSON en arborescence',
        'description' => 'Affichez du JSON sous forme d\'arborescence repliable. Recherchez des clés et des valeurs et copiez le chemin de n\'importe quel nœud.',
        'faq' => [
            [
                'question' => 'Mon JSON est-il envoyé à un serveur ?',
                'answer' => 'Non. Le JSON est analysé et affiché en arborescence entièrement dans votre navigateur.',
            ],
            [
                'question' => 'Comment obtenir le chemin d\'une valeur ?',
                'answer' => 'Cliquez sur une ligne de l\'arborescence. Son chemin, par exemple $.users[0].name, s\'affiche sous l\'arborescence avec un bouton pour le copier.',
            ],
            [
                'question' => 'Peut-il ouvrir des fichiers volumineux ?',
                'answer' => 'Oui. Seuls les premiers niveaux sont affichés au départ, les niveaux plus profonds s\'affichent quand vous les ouvrez : les gros documents restent rapides.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON invalide',
            'location' => 'ligne :line, colonne :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'Formateur XML',
        'title' => 'Formater et indenter du XML en ligne',
        'description' => 'Mettez en forme et validez du XML avec l\'indentation de votre choix.',
        'faq' => [
            [
                'question' => 'Mon XML est-il validé ?',
                'answer' => 'Oui. Le parseur XML de votre navigateur vérifie le document et signale la première erreur.',
            ],
            [
                'question' => 'Les commentaires et les CDATA sont-ils conservés ?',
                'answer' => 'Oui. Les commentaires, les sections CDATA et les instructions de traitement sont conservés tels quels.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML invalide',
        ],
    ],

    'sql-formatter' => [
        'name' => 'Formateur SQL',
        'title' => 'Formater et indenter du SQL en ligne',
        'description' => 'Formatez des requêtes SQL pour MySQL, PostgreSQL, SQLite, SQL Server et Oracle.',
        'faq' => [
            [
                'question' => 'Quels dialectes SQL sont pris en charge ?',
                'answer' => 'SQL standard, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) et Oracle PL/SQL.',
            ],
            [
                'question' => 'Ma requête est-elle exécutée ?',
                'answer' => 'Non. La requête est seulement reformatée dans votre navigateur, jamais exécutée.',
            ],
        ],
        'labels' => [
            'invalid' => 'Impossible de formater le SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'Formateur HTML, CSS et JS',
        'title' => 'Formater du HTML, CSS et JavaScript en ligne',
        'description' => 'Mettez en forme du code HTML, CSS et JavaScript minifié ou désordonné.',
        'faq' => [
            [
                'question' => 'Peut-il dé-minifier du code ?',
                'answer' => 'Oui. Collez du code minifié et il sera réindenté en lignes lisibles.',
            ],
            [
                'question' => 'Est-ce que cela modifie le fonctionnement de mon code ?',
                'answer' => 'Non. Seuls les espaces et les retours à la ligne changent.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'Convertisseur JSON, YAML, XML et CSV',
        'title' => 'Convertir JSON en YAML, XML, CSV ou TOML en ligne',
        'description' => 'Convertissez des données entre JSON, YAML, XML, CSV et TOML, dans tous les sens.',
        'faq' => [
            [
                'question' => 'Comment les objets imbriqués sont-ils écrits en CSV ?',
                'answer' => 'Chaque ligne doit être un objet. Les valeurs imbriquées sont écrites sous forme de texte JSON dans leur cellule.',
            ],
            [
                'question' => 'Comment le XML est-il converti en JSON ?',
                'answer' => 'Les attributs deviennent des clés commençant par @, les éléments répétés deviennent des tableaux et le texte mixte est placé dans #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Entrée non valide',
            'xml_unsupported' => 'L’entrée XML nécessite un navigateur prenant en charge DOMParser.',
            'csv_needs_rows' => 'La sortie CSV nécessite une liste d’objets, par exemple [{"id": 1}].',
            'row' => 'ligne :row',
            'toml_needs_table' => 'La sortie TOML nécessite un objet JSON au premier niveau, par exemple {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown vers HTML',
        'title' => 'Convertisseur Markdown vers HTML avec aperçu en direct',
        'description' => 'Convertissez du Markdown au format GitHub en HTML et prévisualisez le résultat.',
        'faq' => [
            [
                'question' => 'Quelle variante de Markdown est utilisée ?',
                'answer' => 'GitHub Flavored Markdown, avec les tableaux, les listes de tâches et les blocs de code délimités.',
            ],
            [
                'question' => 'L’aperçu est-il sûr ?',
                'answer' => 'Oui. L’aperçu s’affiche dans un bac à sable où les scripts ne peuvent pas s’exécuter.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML vers Markdown',
        'title' => 'Convertisseur HTML vers Markdown en ligne',
        'description' => 'Convertissez du HTML en Markdown propre, au format CommonMark ou GitHub, dans votre navigateur.',
        'faq' => [
            [
                'question' => 'Quelle est la différence entre CommonMark et GFM ?',
                'answer' => 'CommonMark est la norme Markdown stricte. GitHub Flavored Markdown s’appuie dessus en ajoutant les tableaux, le texte barré et les listes de tâches. En mode CommonMark, les tableaux et le texte barré sont conservés en HTML, ce que CommonMark autorise.',
            ],
            [
                'question' => 'Les scripts et les styles sont-ils convertis ?',
                'answer' => 'Non. Les éléments script, style et de formulaire sont supprimés, car Markdown n’a pas d’équivalent.',
            ],
            [
                'question' => 'Puis-je reconvertir du Markdown en HTML ?',
                'answer' => 'Oui. Utilisez le convertisseur Markdown vers HTML, qui affiche aussi un aperçu en direct.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Convertisseur de timestamp Unix',
        'title' => 'Convertisseur de timestamp Unix en date',
        'description' => 'Convertissez des timestamps Unix en dates et des dates en timestamps, en UTC et dans votre fuseau horaire.',
        'faq' => [
            [
                'question' => 'Secondes ou millisecondes ?',
                'answer' => 'Les deux. Les nombres de 12 chiffres ou plus sont interprétés comme des millisecondes.',
            ],
            [
                'question' => 'Quels formats de date puis-je saisir ?',
                'answer' => 'ISO 8601, par exemple 2026-01-31T09:00:00Z, ainsi que la plupart des formats de date courants.',
            ],
        ],
        'labels' => [
            'invalid' => 'Saisissez un timestamp Unix ou une date.',
            'unix_seconds' => 'Secondes Unix',
            'unix_milliseconds' => 'Millisecondes Unix',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Heure locale (:zone)',
            'relative' => 'Relatif',
        ],
    ],

    'color-converter' => [
        'name' => 'Convertisseur de couleurs',
        'title' => 'Convertisseur de couleurs : HEX, RGB, HSL et OKLCH',
        'description' => 'Convertissez des couleurs entre HEX, RGB, HSL et OKLCH, avec transparence.',
        'faq' => [
            [
                'question' => 'Quels formats d\'entrée sont acceptés ?',
                'answer' => 'HEX (#rgb, #rrggbb, avec alpha), rgb(), hsl() et oklch(), en syntaxe moderne ou avec virgules.',
            ],
            [
                'question' => 'Qu\'est-ce que OKLCH ?',
                'answer' => 'Un espace colorimétrique où des variations égales paraissent tout aussi différentes à l\'œil. Il est pris en charge par tous les navigateurs modernes.',
            ],
        ],
        'labels' => [
            'invalid' => 'Couleur non reconnue. Utilisez HEX, rgb(), hsl() ou oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Convertisseur de casse',
        'title' => 'Convertisseur de casse : camelCase, snake_case, kebab-case',
        'description' => 'Convertissez du texte en camelCase, PascalCase, snake_case, kebab-case, Title Case et plus encore.',
        'faq' => [
            [
                'question' => 'Puis-je convertir plusieurs lignes à la fois ?',
                'answer' => 'Oui. Chaque ligne est convertie séparément.',
            ],
            [
                'question' => 'Les acronymes sont-ils gérés ?',
                'answer' => 'Oui. « getUserByID » et « HTTPResponse » sont découpés correctement en mots.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Encoder et décoder en Base64',
        'title' => 'Encodeur et décodeur Base64 en ligne',
        'description' => 'Encodez du texte en Base64 ou décodez du Base64 en texte, avec prise en charge complète de l\'UTF-8.',
        'faq' => [
            [
                'question' => 'Qu\'est-ce que le Base64 compatible URL ?',
                'answer' => 'Il utilise - et _ au lieu de + et /, et supprime le remplissage =, pour pouvoir figurer dans une URL.',
            ],
            [
                'question' => 'Les emoji et les accents sont-ils pris en charge ?',
                'answer' => 'Oui. Le texte est d\'abord encodé en UTF-8.',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 invalide, ou le résultat n\'est pas du texte UTF-8.',
        ],
    ],

    'url-encoder' => [
        'name' => 'Encoder et décoder une URL',
        'title' => 'Encodeur et décodeur d\'URL en ligne',
        'description' => 'Encodez ou décodez en pourcentage des URL et des valeurs de chaîne de requête.',
        'faq' => [
            [
                'question' => 'Composant d\'URL ou URL complète ?',
                'answer' => 'Composant d\'URL encode aussi les caractères comme / ? & =. URL complète les conserve pour que l\'URL reste fonctionnelle.',
            ],
            [
                'question' => 'Le + est-il décodé en espace ?',
                'answer' => 'Oui, lors du décodage d\'un composant d\'URL, comme dans les données de formulaire HTML.',
            ],
        ],
        'labels' => [
            'invalid' => 'Encodage en pourcentage invalide à la ligne :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'Décodeur JWT',
        'title' => 'Décodeur JWT : lire les claims d\'un JSON Web Token',
        'description' => 'Décodez un JSON Web Token pour lire son en-tête, son payload et sa date d\'expiration.',
        'faq' => [
            [
                'question' => 'Est-il sûr de coller un jeton ici ?',
                'answer' => 'Le jeton est décodé uniquement dans votre navigateur. Évitez tout de même de partager des jetons de production actifs.',
            ],
            [
                'question' => 'Vérifie-t-il la signature ?',
                'answer' => 'Non. La vérification nécessite le secret ou la clé publique, qui ne doivent jamais quitter votre serveur.',
            ],
        ],
        'labels' => [
            'invalid' => 'Un JWT comporte trois parties séparées par des points.',
            'invalid_part' => 'Impossible de décoder :part.',
            'header' => 'En-tête',
            'payload' => 'Payload',
            'claims' => 'Claims temporels',
            'issued_at' => 'Émis le',
            'not_before' => 'Pas avant',
            'expires_at' => 'Expire le',
            'expired' => 'expiré',
            'not_expired' => 'encore valide',
            'signature_note' => 'Signature non vérifiée : la vérification nécessite le secret ou la clé publique.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'Générateur d\'UUID et ULID',
        'title' => 'Générateur d\'UUID v4, UUID v7 et ULID',
        'description' => 'Générez en masse des UUID v4 aléatoires, des UUID v7 ordonnés dans le temps et des ULID.',
        'faq' => [
            [
                'question' => 'Quelle version utiliser ?',
                'answer' => 'Les UUID v7 et ULID se trient par date de création, ce qui convient aux clés de base de données. L\'UUID v4 est entièrement aléatoire.',
            ],
            [
                'question' => 'Sont-ils suffisamment aléatoires ?',
                'answer' => 'Oui. Ils utilisent le générateur aléatoire cryptographiquement sûr de votre navigateur.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Générateur de hash',
        'title' => 'Générateur de hash MD5, SHA-1, SHA-256 et SHA-512',
        'description' => 'Générez les hashs MD5, SHA-1, SHA-256, SHA-384 et SHA-512 de n\'importe quel texte.',
        'faq' => [
            [
                'question' => 'Puis-je hacher des mots de passe avec cet outil ?',
                'answer' => 'Ne stockez pas les mots de passe sous forme de simples hashs. Utilisez plutôt bcrypt ou Argon2 sur votre serveur.',
            ],
            [
                'question' => 'MD5 est-il encore sûr ?',
                'answer' => 'Uniquement pour les sommes de contrôle. MD5 et SHA-1 ne sont plus fiables pour les usages liés à la sécurité.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Les hashs SHA nécessitent une connexion sécurisée (HTTPS). Ouvrez cette page en HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Compteur de mots et de caractères',
        'title' => 'Compteur de mots et de caractères en ligne',
        'description' => 'Comptez les mots, caractères, phrases, paragraphes et le temps de lecture dans n\'importe quelle langue.',
        'faq' => [
            [
                'question' => 'Compte-t-il les mots en japonais ou en chinois ?',
                'answer' => 'Oui. Les mots sont détectés grâce au segmenteur de texte de votre navigateur, qui tient compte de la langue.',
            ],
            [
                'question' => 'Comment le temps de lecture est-il calculé ?',
                'answer' => 'Sur la base de 200 mots par minute, arrondi à l\'unité supérieure.',
            ],
        ],
        'labels' => [
            'words' => 'Mots',
            'characters' => 'Caractères',
            'characters_no_spaces' => 'Caractères sans espaces',
            'sentences' => 'Phrases',
            'paragraphs' => 'Paragraphes',
            'lines' => 'Lignes',
            'reading_time' => 'Temps de lecture',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'Visionneuse XML',
        'title' => 'Visionneuse XML en ligne - Explorez le XML sous forme d\'arbre',
        'description' => 'Affichez le XML sous forme d\'arbre repliable avec attributs, recherche et chemins des nœuds. Formate et valide aussi.',
        'faq' => [
            [
                'question' => 'Mon XML est-il envoyé à un serveur ?',
                'answer' => 'Non. Le XML est analysé et affiché sous forme d\'arbre dans votre navigateur.',
            ],
            [
                'question' => 'Comment les attributs sont-ils affichés ?',
                'answer' => 'Les attributs apparaissent comme des clés commençant par @, par exemple @id. Le texte mêlé à des éléments enfants apparaît sous la forme #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML invalide',
        ],
    ],

    'html-viewer' => [
        'name' => 'Visionneuse HTML',
        'title' => 'Visionneuse HTML en ligne - Prévisualisez et embellissez le HTML',
        'description' => 'Collez du HTML pour voir son rendu et l\'obtenir proprement indenté. Les scripts sont bloqués, l\'aperçu est donc sans risque.',
        'faq' => [
            [
                'question' => 'Le JavaScript de mon HTML est-il exécuté ?',
                'answer' => 'Non. L\'aperçu est un cadre isolé (sandbox) avec les scripts désactivés : le code collé ne peut ni s\'exécuter ni accéder à cette page.',
            ],
            [
                'question' => 'Mon HTML est-il envoyé en ligne ?',
                'answer' => 'Non. Le formatage et l\'aperçu se font tous deux dans votre navigateur.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'Validateur CSS',
        'title' => 'Validateur CSS en ligne - Vérifiez les erreurs CSS',
        'description' => 'Détectez les propriétés inconnues, valeurs invalides, sélecteurs incorrects et accolades non fermées, avec numéros de ligne.',
        'faq' => [
            [
                'question' => 'Comment le validateur détermine-t-il ce qui est valide ?',
                'answer' => 'Il interroge le moteur CSS de votre navigateur. Toute propriété ou valeur non prise en charge par votre navigateur est signalée : les résultats reflètent donc les navigateurs modernes.',
            ],
            [
                'question' => 'Pourquoi une propriété avec préfixe fournisseur est-elle signalée ?',
                'answer' => 'Les préfixes comme -moz- ne fonctionnent que dans un seul navigateur. Si votre navigateur actuel ne la connaît pas, elle est listée pour que vous vérifiiez si elle est encore nécessaire.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Votre navigateur ne peut pas vérifier le CSS.',
            'missing_colon' => '« propriété: valeur » attendu, mais « :text » trouvé',
            'empty_value' => '« :property » n\'a pas de valeur',
            'unknown_property' => 'Propriété inconnue « :property »',
            'unknown_vendor_property' => 'La propriété préfixée « :property » n\'est pas prise en charge par ce navigateur',
            'invalid_value' => 'Valeur invalide pour « :property » : :value',
            'unknown_at_rule' => 'Règle @ inconnue :name',
            'missing_selector' => 'Une règle n\'a pas de sélecteur',
            'invalid_selector' => 'Sélecteur invalide « :selector »',
            'unexpected_brace' => '« } » inattendue sans bloc ouvert',
            'unexpected_text' => 'Texte inattendu « :text »',
            'unclosed_block' => 'Le bloc ouvert ici n\'est jamais fermé',
            'valid' => 'Aucune erreur trouvée.',
            'summary' => ':rules règles et :declarations déclarations vérifiées.',
            'found' => 'Problèmes trouvés : :count',
            'line' => 'Ligne :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel vers tableau HTML',
        'title' => 'Convertisseur Excel en tableau HTML en ligne',
        'description' => 'Collez des cellules depuis Excel ou Google Sheets, ou du CSV, et obtenez un tableau HTML propre avec un aperçu en direct.',
        'faq' => [
            [
                'question' => 'Puis-je importer un fichier .xlsx ?',
                'answer' => 'Pas directement. Sélectionnez les cellules dans Excel, copiez-les et collez-les ici. Vous pouvez aussi ouvrir un fichier CSV.',
            ],
            [
                'question' => 'Le HTML est-il échappé ?',
                'answer' => 'Oui. Les caractères comme < et & dans vos cellules sont échappés, le tableau affiche donc exactement ce que vous avez collé.',
            ],
        ],
        'labels' => [
            'empty' => 'Aucune ligne trouvée',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Convertisseur de base numérique',
        'title' => 'Convertisseur hexadécimal en décimal, décimal en hexadécimal et binaire',
        'description' => 'Convertissez des nombres entre décimal, hexadécimal, binaire et octal. Gère les très grands nombres et les nombres négatifs.',
        'faq' => [
            [
                'question' => 'Comment sait-il quelle base j\'ai saisie ?',
                'answer' => 'Utilisez un préfixe : 0x pour l\'hexadécimal, 0b pour le binaire, 0o pour l\'octal. Sans préfixe, des chiffres seuls indiquent du décimal et les lettres A-F de l\'hexadécimal. Vous pouvez aussi choisir la base dans De.',
            ],
            [
                'question' => 'Y a-t-il une limite de taille ?',
                'answer' => 'Aucune limite en pratique. Les nombres sont traités comme de grands entiers, donc chaque chiffre est conservé.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nombre non valide : :value',
            'decimal' => 'Décimal',
            'hex' => 'Hexadécimal',
            'binary' => 'Binaire',
            'octal' => 'Octal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Convertisseur REM en PX',
        'title' => 'Convertisseur REM en PX et PX en REM',
        'description' => 'Convertissez des rem en px et des px en rem avec n\'importe quelle taille de police de base. Fonctionne sur des valeurs seules et des blocs CSS entiers.',
        'faq' => [
            [
                'question' => 'Quelle taille de police de base utiliser ?',
                'answer' => 'Les navigateurs utilisent 16px par défaut, donc 1rem = 16px. Modifiez-la si votre site définit une autre taille de police sur l\'élément html.',
            ],
            [
                'question' => 'Puis-je coller du CSS ?',
                'answer' => 'Oui. Chaque valeur en rem (ou en px, dans l\'autre sens) du texte est convertie et le reste est conservé.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'La taille de police de base doit être supérieure à 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Générateur de nuances de couleur',
        'title' => 'Générateur de nuances, teintes et tons de couleur à partir d\'un HEX',
        'description' => 'Créez des teintes, nuances et tons de n\'importe quelle couleur HEX, RGB ou HSL par paliers de 10 %. Cliquez sur une pastille pour la copier.',
        'faq' => [
            [
                'question' => 'Quelle est la différence entre teintes, nuances et tons ?',
                'answer' => 'Une teinte ajoute du blanc, une nuance ajoute du noir et un ton ajoute du gris. Chaque ligne va de votre couleur au mélange pur par paliers de 10 %.',
            ],
            [
                'question' => 'Quels formats de couleur puis-je saisir ?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() et oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Couleur non valide. Essayez #3b82f6, rgb(59 130 246) ou hsl(217 91% 60%).',
            'tints' => 'Teintes',
            'shades' => 'Nuances',
            'tones' => 'Tons',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Image en Base64',
        'title' => 'Convertisseur d\'image en Base64 en ligne',
        'description' => 'Transformez une image en data URL Base64, en arrière-plan CSS, en balise HTML img ou en Markdown. Fonctionne hors ligne.',
        'faq' => [
            [
                'question' => 'Mon image est-elle envoyée sur un serveur ?',
                'answer' => 'Non. Le fichier est lu par votre navigateur et ne quitte jamais votre appareil.',
            ],
            [
                'question' => 'Quand intégrer une image en Base64 ?',
                'answer' => 'Pour les petites icônes et images, afin d\'économiser une requête. Le Base64 est environ un tiers plus lourd que le fichier : continuez à utiliser des fichiers classiques pour les grandes images.',
            ],
        ],
        'labels' => [
            'invalid' => 'Impossible de lire ce fichier comme une image',
        ],
    ],

    'background-remover' => [
        'name' => 'Suppression d\'arrière-plan',
        'title' => 'Supprimer l\'arrière-plan d\'une image en ligne, gratuit',
        'description' => 'Supprimez l\'arrière-plan d\'une photo en quelques secondes. Obtenez un PNG transparent ou placez le sujet sur un fond uni.',
        'faq' => [
            [
                'question' => 'Mon image est-elle envoyée sur un serveur ?',
                'answer' => 'Uniquement pour la méthode IA. Les images sur un fond uni d’une seule couleur, comme la plupart des logos et icônes, sont traitées dans votre navigateur et ne quittent jamais votre appareil. Les photos sont envoyées en HTTPS à notre serveur pour le modèle d’IA, puis supprimées dans l’heure. Elles ne sont jamais partagées ni utilisées à d’autres fins.',
            ],
            [
                'question' => 'À quoi servent Automatique, IA et Fond uni ?',
                'answer' => 'Fond uni supprime une couleur de fond homogène avec des bords lisses, ce qui donne le résultat le plus net pour les logos, icônes et graphiques. IA repère le sujet dans une photo. Automatique utilise Fond uni lorsque les bords de votre image sont d’une seule couleur, et IA dans les autres cas. Augmentez la tolérance de couleur s’il reste du fond, réduisez-la si des parties du sujet disparaissent.',
            ],
            [
                'question' => 'Quelles images donnent les meilleurs résultats ?',
                'answer' => 'Les photos avec un sujet bien net, comme une personne, un produit ou un animal, sur un arrière-plan qui se distingue clairement. Les cheveux fins et les objets transparents peuvent nécessiter une petite retouche.',
            ],
            [
                'question' => 'Quels formats et quelles tailles sont pris en charge ?',
                'answer' => 'Les images PNG, JPG et WebP jusqu\'à 20 Mo et 6000 × 6000 pixels. Le résultat est toujours un PNG, de la même taille que votre image.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Utilisez une image PNG, JPG ou WebP de 20 Mo maximum et de 6000 × 6000 pixels maximum',
            'rate_limited' => 'Trop d\'images en peu de temps. Veuillez patienter une minute et réessayer',
            'timeout' => 'Le traitement prend trop de temps. Veuillez réessayer ou utiliser une image plus petite',
            'failed' => 'Impossible de supprimer l\'arrière-plan de cette image. Veuillez en essayer une autre',
            'network' => 'Impossible de joindre le serveur. Vérifiez votre connexion et réessayez',
            'method_solid' => 'Fond uni · dans votre navigateur',
            'method_ai' => 'IA',
        ],
    ],

    'image-compressor' => [
        'name' => 'Compresseur d\'images',
        'title' => 'Compresser des images en ligne - Réduire le poids des fichiers JPG, PNG et WebP',
        'description' => 'Réduisez la taille de vos images JPG, PNG et WebP directement dans votre navigateur. Choisissez une qualité et voyez l\'espace gagné. Rien n\'est envoyé.',
        'faq' => [
            [
                'question' => 'Mon image est-elle envoyée sur un serveur ?',
                'answer' => 'Non. L\'image est compressée dans votre navigateur et ne quitte jamais votre appareil.',
            ],
            [
                'question' => 'Que fait le mode Intelligent ?',
                'answer' => 'Il conserve les photos JPG au format JPG et enregistre tout le reste, comme les captures d\'écran et les graphiques PNG, au format WebP. Le WebP est bien plus léger que le PNG et conserve la transparence.',
            ],
            [
                'question' => 'Quelle qualité choisir ?',
                'answer' => 'Entre 70 et 80 % est un bon compromis pour les photos sur le web : le fichier est beaucoup plus léger et la différence est difficile à voir. Choisissez moins pour des miniatures, plus pour des images que l\'on va agrandir.',
            ],
            [
                'question' => 'Pourquoi mon image n\'est-elle pas plus légère ?',
                'answer' => 'Elle est déjà bien compressée. Quand une nouvelle compression ne ferait pas gagner de place, vous récupérez l\'original.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Votre navigateur ne peut pas ouvrir cette image. Essayez un fichier PNG, JPG, GIF ou WebP',
            'size_change' => 'avant : :from (:percent)',
            'already_small' => 'déjà bien compressée, original conservé',
        ],
    ],

    'image-resizer' => [
        'name' => 'Redimensionneur d\'images',
        'title' => 'Redimensionner des images en ligne - Modifier la largeur et la hauteur en pixels',
        'description' => 'Redimensionnez une image JPG, PNG ou WebP à une largeur et une hauteur exactes en pixels, en conservant ses proportions si vous le souhaitez. Fonctionne dans votre navigateur.',
        'faq' => [
            [
                'question' => 'Comment conserver les proportions ?',
                'answer' => 'Saisissez uniquement la largeur ou uniquement la hauteur et laissez l\'autre à 0. Elle est calculée automatiquement. Si les deux sont renseignées et que Conserver les proportions est activé, l\'image tient dans cette taille.',
            ],
            [
                'question' => 'Puis-je agrandir une image ?',
                'answer' => 'Oui, jusqu\'à 10 000 pixels de chaque côté. L\'agrandissement ne peut pas ajouter de détails : une petite image paraîtra plus floue.',
            ],
            [
                'question' => 'Quel format obtiens-je ?',
                'answer' => 'Le même que votre image : un JPG reste un JPG, un PNG reste un PNG et un WebP reste un WebP. Les autres formats, comme le GIF, sont enregistrés en PNG.',
            ],
            [
                'question' => 'Mon image est-elle envoyée sur un serveur ?',
                'answer' => 'Non. Elle est redimensionnée dans votre navigateur et ne quitte jamais votre appareil.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Votre navigateur ne peut pas ouvrir cette image. Essayez un fichier PNG, JPG, GIF ou WebP',
            'size_required' => 'Saisissez une largeur, une hauteur ou les deux',
            'too_large' => 'Le résultat ne peut pas dépasser :max pixels de chaque côté',
            'original_size' => 'avant : :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Convertisseur d\'images',
        'title' => 'Convertisseur d\'images - Convertir du PNG, JPG et WebP en ligne',
        'description' => 'Convertissez vos images entre PNG, JPG et WebP dans votre navigateur : WebP en PNG, PNG en JPG, JPG en WebP et plus encore. Rien n\'est envoyé.',
        'faq' => [
            [
                'question' => 'Quels formats puis-je convertir ?',
                'answer' => 'Toute image que votre navigateur peut ouvrir, dont PNG, JPG, GIF, WebP, SVG, BMP et AVIF, vers PNG, JPG ou WebP.',
            ],
            [
                'question' => 'Que devient la transparence ?',
                'answer' => 'Le PNG et le WebP la conservent. Le JPG ne gère pas la transparence : les zones transparentes sont donc remplies avec la couleur d\'arrière-plan que vous choisissez.',
            ],
            [
                'question' => 'Que change la qualité ?',
                'answer' => 'Le niveau de compression du JPG et du WebP. Une qualité plus basse donne un fichier plus léger. Le PNG est sans perte, la qualité ne s\'applique donc pas.',
            ],
            [
                'question' => 'Les GIF animés sont-ils pris en charge ?',
                'answer' => 'Seule la première image est convertie.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Votre navigateur ne peut pas ouvrir cette image. Essayez un fichier PNG, JPG, GIF ou WebP',
            'format_unsupported' => 'votre navigateur ne peut pas enregistrer ce format, image enregistrée en PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Pivoter et retourner une image',
        'title' => 'Pivoter une image en ligne - Rotation à 90° et retournement d\'images',
        'description' => 'Faites pivoter une image de 90°, 180° ou 270° et retournez-la horizontalement ou verticalement pour créer un effet miroir. Fonctionne dans votre navigateur, rien n\'est envoyé.',
        'faq' => [
            [
                'question' => 'Pourquoi ma photo est-elle couchée ?',
                'answer' => 'Les téléphones enregistrent l\'orientation dans laquelle ils étaient tenus séparément de l\'image, et certaines applications l\'ignorent. Faites pivoter la photo ici et téléchargez-la pour corriger le problème définitivement.',
            ],
            [
                'question' => 'Comment faire un effet miroir sur une image ?',
                'answer' => 'Activez Retourner horizontalement pour inverser la gauche et la droite, comme dans un miroir. Retourner verticalement la met à l\'envers.',
            ],
            [
                'question' => 'La rotation réduit-elle la qualité ?',
                'answer' => 'Les images PNG conservent chaque pixel. Les JPG et WebP sont enregistrés à nouveau en haute qualité, la différence est donc très difficile à voir.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Votre navigateur ne peut pas ouvrir cette image. Essayez un fichier PNG, JPG, GIF ou WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 en image',
        'title' => 'Décodeur Base64 en image en ligne',
        'description' => 'Collez du Base64 ou une data URL pour prévisualiser l\'image, voir sa taille et la télécharger en tant que fichier.',
        'faq' => [
            [
                'question' => 'Le préfixe data:image/... est-il nécessaire ?',
                'answer' => 'Non. Le Base64 brut fonctionne aussi. Le type d\'image est détecté à partir des premiers octets du fichier.',
            ],
            [
                'question' => 'Quels formats sont pris en charge ?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO et AVIF, à condition que votre navigateur puisse les afficher.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ce Base64 n\'est pas valide',
            'not_image' => 'Ce Base64 ne contient pas d\'image que votre navigateur peut afficher',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binaire en texte',
        'title' => 'Convertisseur binaire en texte et ASCII en ligne',
        'description' => 'Convertissez des codes ASCII binaires, hexadécimaux, octaux ou décimaux en texte, et inversement. Prend en charge l\'UTF-8 et les emoji.',
        'faq' => [
            [
                'question' => 'À quoi sert le format décimal ?',
                'answer' => 'Il lit et écrit des codes de caractères, comme 72 105 pour « Hi ». Ce sont les codes ASCII pour le texte anglais et les points de code Unicode pour tout le reste.',
            ],
            [
                'question' => 'Faut-il des espaces entre les octets ?',
                'answer' => 'Non. Une longue suite comme 0100100001101001 est automatiquement découpée en octets de 8 bits.',
            ],
        ],
        'labels' => [
            'invalid_token' => '« :token » n\'est pas valide pour ce format',
            'byte_range' => '« :token » dépasse un octet (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Chiffrer et déchiffrer du texte',
        'title' => 'Chiffrer et déchiffrer du texte en ligne avec AES-256',
        'description' => 'Chiffrez du texte avec un mot de passe grâce à AES-256-GCM, puis déchiffrez-le avec le même mot de passe.',
        'faq' => [
            [
                'question' => 'Le chiffrement est-il robuste ?',
                'answer' => 'Il utilise AES-256-GCM. La clé est dérivée de votre mot de passe avec PBKDF2-SHA-256, 250 000 itérations et un sel aléatoire : c\'est donc surtout la longueur du mot de passe qui compte.',
            ],
            [
                'question' => 'Pourquoi le résultat est-il différent à chaque fois ?',
                'answer' => 'Un nouveau sel et un nouvel IV aléatoires sont utilisés à chaque fois, donc le même texte ne donne jamais le même résultat chiffré. Chacun de ces résultats peut être déchiffré.',
            ],
            [
                'question' => 'Puis-je déchiffrer un texte créé par d\'autres outils ?',
                'answer' => 'Uniquement les textes créés par cet outil. Les autres outils utilisent des formats différents.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Votre navigateur ne prend pas en charge le chiffrement ici. Utilisez une page sécurisée (https).',
            'password_required' => 'Saisissez un mot de passe',
            'invalid' => 'Ce texte n\'a pas été chiffré par cet outil',
            'wrong_password' => 'Mot de passe incorrect, ou le texte a été modifié',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Générateur d\'emojis aléatoires',
        'title' => 'Générateur d\'emojis aléatoires - Tirer des emojis au hasard',
        'description' => 'Obtenez des emojis aléatoires parmi toutes les catégories ou seulement les smileys, animaux, nourriture, drapeaux et plus encore.',
        'faq' => [
            [
                'question' => 'Les tirages sont-ils vraiment aléatoires ?',
                'answer' => 'Oui. Ils utilisent le générateur de nombres aléatoires sécurisé de votre navigateur.',
            ],
            [
                'question' => 'Pourquoi certains emojis ont-ils un aspect différent ?',
                'answer' => 'Chaque système affiche les emojis avec sa propre police, ils sont donc légèrement différents sur Apple, Android et Windows.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Générateur de codes 2FA',
        'title' => 'Générateur de codes 2FA - Obtenir des codes 2FA à partir d\'une clé secrète (TOTP)',
        'description' => 'Collez une clé secrète 2FA ou un lien otpauth:// et obtenez le code à 6 chiffres actuel de la double authentification. Les codes sont générés dans votre navigateur et s\'actualisent automatiquement.',
        'faq' => [
            [
                'question' => 'Ma clé secrète 2FA est-elle envoyée quelque part ?',
                'answer' => 'Non. Les codes sont calculés dans votre navigateur avec l\'API Web Crypto. Votre clé secrète n\'est jamais envoyée à nos serveurs ni stockée.',
            ],
            [
                'question' => 'Où trouver ma clé secrète 2FA ?',
                'answer' => 'Lorsque vous activez l\'authentification à deux facteurs, la plupart des sites affichent un QR code accompagné d\'un lien « Impossible de scanner ? » qui révèle la clé, une chaîne de lettres A–Z et de chiffres 2–7.',
            ],
            [
                'question' => 'Pourquoi mon code est-il refusé ?',
                'answer' => 'Les codes dépendent de l\'heure : vérifiez que l\'horloge de votre appareil est correcte. Vérifiez aussi le nombre de chiffres, la période et l\'algorithme si le site utilise des paramètres non standard.',
            ],
            [
                'question' => 'Puis-je l\'utiliser pour plusieurs comptes ?',
                'answer' => 'Oui. Placez chaque clé secrète ou lien otpauth:// sur sa propre ligne pour voir tous les codes en même temps.',
            ],
            [
                'question' => 'Dois-je l\'utiliser à la place d\'une application d\'authentification ?',
                'answer' => 'Utilisez-le pour tester une clé secrète, configurer un compte ou obtenir un code quand votre téléphone n\'est pas à portée de main. Pour vos connexions quotidiennes, conservez vos clés dans une application d\'authentification ou un gestionnaire de mots de passe.',
            ],
        ],
        'labels' => [
            'empty' => 'Collez une clé secrète 2FA ou un lien otpauth:// à gauche pour afficher son code.',
            'next' => 'Suivant :',
            'refreshes' => 'Nouveau code dans :seconds secondes',
            'invalid_secret' => 'Clé secrète 2FA non valide : :value. Utilisez des lettres A–Z et des chiffres 2–7.',
            'invalid_uri' => 'Ce lien otpauth:// n\'a pas pu être lu.',
            'hotp_unsupported' => 'Seuls les codes basés sur le temps (otpauth://totp) sont pris en charge.',
            'needs_https' => 'Votre navigateur n\'autorise cet outil que sur une page sécurisée (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Générateur de QR code',
        'title' => 'Générateur de QR code gratuit - Créez des QR codes en SVG ou PNG',
        'description' => 'Transformez un lien, un texte, l\'accès à un Wi-Fi ou une carte de contact en QR code. Choisissez les couleurs, la taille et la correction d\'erreur, puis téléchargez-le en SVG ou PNG. Sans inscription, sans filigrane.',
        'faq' => [
            [
                'question' => 'Ces QR codes expirent-ils ?',
                'answer' => 'Non. Le texte est stocké dans le QR code lui-même, et non sur un serveur : il fonctionne tant que son contenu reste valide. Il n\'y a aucune redirection de suivi qui pourrait être désactivée.',
            ],
            [
                'question' => 'Dois-je télécharger du SVG ou du PNG ?',
                'answer' => 'Le SVG est une image vectorielle qui reste nette à toutes les tailles, idéale pour l\'impression et les outils de création graphique. Le PNG est une image en pixels qui fonctionne partout, par exemple dans les documents, les messageries et les sites web.',
            ],
            [
                'question' => 'Quel niveau de correction d\'erreur choisir ?',
                'answer' => 'Le niveau Moyen convient à la plupart des usages. Choisissez Élevé si le code sera imprimé en petit, risque de se salir ou sera recouvert par un logo. Le niveau Faible produit le code le plus petit pour un long texte affiché sur un écran.',
            ],
            [
                'question' => 'Quelle quantité de texte peut contenir un QR code ?',
                'answer' => 'Jusqu\'à 2 953 octets de texte au niveau Faible, ou 7 089 chiffres. Plus vous en mettez, plus le code est dense et difficile à scanner : privilégiez donc des liens courts.',
            ],
            [
                'question' => 'Puis-je changer les couleurs ?',
                'answer' => 'Oui. Saisissez n\'importe quelle couleur HEX, mais gardez un code foncé sur un fond clair avec un fort contraste. De nombreux lecteurs ne savent pas lire les codes clairs sur fond sombre.',
            ],
            [
                'question' => 'Mon texte est-il envoyé quelque part ?',
                'answer' => 'Non. Le QR code est généré dans votre navigateur : le texte, mots de passe Wi-Fi compris, n\'arrive jamais sur nos serveurs.',
            ],
            [
                'question' => 'Puis-je ajouter mon logo ?',
                'answer' => 'Oui. Cliquez sur Ouvrir un fichier à côté de Logo et choisissez une image. Elle est placée au centre du code, et le code passe en correction d\'erreur Élevée pour rester lisible. Gardez la taille du logo à 30 % ou moins, et testez le code avec votre téléphone.',
            ],
        ],
        'labels' => [
            'details' => 'Version :version · :modules × :modules modules',
            'too_long' => 'Ce texte est trop long pour un QR code. À ce niveau de correction d\'erreur, la limite est de :limit octets. Raccourcissez le texte ou choisissez un niveau inférieur.',
            'invalid_color' => '« :value » n\'est pas une couleur valide. Utilisez un code HEX tel que #000000.',
            'logo_level' => 'Correction d\'erreur élevée (logo)',
            'invalid_logo' => 'Le logo doit être un fichier image, par exemple PNG, JPG ou SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Générateur de QR code bancaire du Vietnam',
        'title' => 'Générateur de QR code bancaire du Vietnam - Créez un QR code de virement (statique ou dynamique)',
        'description' => 'Créez un QR code de virement bancaire que toutes les applications bancaires vietnamiennes peuvent scanner. Choisissez la banque, saisissez le numéro de compte, puis ajoutez le montant et un motif de virement pour obtenir un QR code dynamique.',
        'faq' => [
            [
                'question' => 'Quelle est la différence entre un QR code statique et un QR code dynamique ?',
                'answer' => 'Un QR code statique contient uniquement votre banque et votre numéro de compte : c\'est le payeur qui saisit le montant. Imprimez-le une fois et utilisez-le pour tous vos paiements. Un QR code dynamique contient aussi le montant, le payeur n\'a donc plus qu\'à confirmer le virement. Créez-en un nouveau pour chaque commande ou facture.',
            ],
            [
                'question' => 'Quelles applications peuvent le scanner ?',
                'answer' => 'Toutes les applications bancaires du Vietnam compatibles avec les virements NAPAS 247, dont Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB et VPBank, ainsi que des portefeuilles électroniques comme MoMo et ZaloPay.',
            ],
            [
                'question' => 'Un QR code dynamique expire-t-il ?',
                'answer' => 'Non. Ici, « dynamique » signifie que le code inclut le montant, et non qu\'il est stocké en ligne. Les informations sont contenues dans le code lui-même : il reste donc valable tant que le compte est ouvert.',
            ],
            [
                'question' => 'Pourquoi les accents sont-ils supprimés de mon motif de virement ?',
                'answer' => 'Les banques n\'acceptent dans un motif de virement que des lettres sans accents, des chiffres et des espaces ; « Thanh toán » devient donc « Thanh toan ». Le motif peut compter jusqu\'à 50 caractères.',
            ],
            [
                'question' => 'Dois-je saisir le nom du titulaire du compte ?',
                'answer' => 'Non. L\'application bancaire du payeur retrouve le nom à partir de la banque et du numéro de compte, et l\'affiche avant la confirmation du virement, ce qui permet au payeur de le vérifier.',
            ],
            [
                'question' => 'Mes informations bancaires sont-elles envoyées quelque part ?',
                'answer' => 'Non. Le QR code est généré dans votre navigateur : votre numéro de compte, le montant et le motif n\'atteignent jamais nos serveurs.',
            ],
            [
                'question' => 'À quoi sert l\'identifiant de transaction ?',
                'answer' => 'Utilisez-le pour un numéro de commande, de facture ou de réservation afin de rapprocher chaque paiement. Il est enregistré dans le champ de référence du QR code et ajouté au début du motif du virement, car la plupart des banques n\'affichent que le motif sur le relevé. Utilisez uniquement des lettres et des chiffres, jusqu\'à 25 caractères.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Votre numéro de compte dans l\'application bancaire, sans espaces. Pas le numéro de votre carte.',
            'hint_type_static' => 'Contient uniquement votre compte. Le payeur saisit le montant : vous pouvez donc l\'imprimer une fois et le réutiliser.',
            'hint_type_dynamic' => 'Inclut le montant : le payeur n\'a plus qu\'à confirmer. Créez un nouveau code pour chaque paiement.',
            'hint_transaction_id' => 'Un numéro de commande ou de facture pour rapprocher le paiement. Il est ajouté au début du motif du virement.',
            'hint_note' => 'Affiché dans le virement. Les accents sont supprimés automatiquement.',
            'placeholder_account' => 'p. ex. 0123456789',
            'placeholder_amount' => 'p. ex. 250000',
            'placeholder_transaction_id' => 'p. ex. DH1024',
            'placeholder_note' => 'p. ex. Paiement de la commande',
            'any_amount' => 'Montant saisi par le payeur',
            'invalid_account' => 'Saisissez un numéro de compte valide : jusqu\'à 19 lettres ou chiffres.',
            'invalid_bank' => 'Choisissez une banque dans la liste.',
            'invalid_amount' => 'Saisissez un montant pour un QR code dynamique, ou choisissez Statique pour que le payeur le saisisse.',
            'note_too_long' => 'L\'identifiant de transaction et le motif du virement ne peuvent pas dépasser :max caractères au total.',
            'invalid_transaction_id' => 'L\'identifiant de transaction ne peut contenir que des lettres et des chiffres, jusqu\'à :max caractères.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Nombre en lettres',
        'title' => 'Convertir un nombre en lettres en ligne',
        'description' => 'Écrivez des nombres en toutes lettres en anglais, espagnol, vietnamien ou japonais, décimales comprises.',
        'faq' => [
            [
                'question' => 'Jusqu\'à quelle taille de nombre ?',
                'answer' => 'Jusqu\'à 30 chiffres, avec autant de décimales que vous voulez.',
            ],
            [
                'question' => 'Comment les décimales sont-elles lues ?',
                'answer' => 'Chiffre par chiffre après la virgule, par exemple « three point one four » pour 3.14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ce n\'est pas un nombre : :value',
            'too_large' => 'Les nombres peuvent comporter au maximum :digits chiffres',
        ],
    ],

    'toml-validator' => [
        'name' => 'Validateur TOML',
        'title' => 'Validateur TOML en ligne - Vérifier la syntaxe TOML',
        'description' => 'Vérifiez les erreurs de syntaxe de fichiers TOML comme Cargo.toml ou pyproject.toml, avec la ligne et la colonne exactes.',
        'faq' => [
            [
                'question' => 'Quelle version de TOML est prise en charge ?',
                'answer' => 'TOML 1.0, la version actuelle utilisée par Cargo, Poetry, uv et la plupart des autres outils.',
            ],
            [
                'question' => 'Mon fichier est-il envoyé en ligne ?',
                'answer' => 'Non. Le fichier est analysé dans votre navigateur.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML invalide',
            'location' => 'ligne :line, colonne :column',
            'valid' => 'TOML valide.',
            'summary' => ':tables tables et :keys clés.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Validateur JavaScript',
        'title' => 'Validateur JavaScript en ligne - Vérifier la syntaxe JS',
        'description' => 'Trouvez les erreurs de syntaxe JavaScript avec la ligne et la colonne exactes. Votre code est seulement analysé, jamais exécuté.',
        'faq' => [
            [
                'question' => 'Mon code est-il exécuté ?',
                'answer' => 'Non. Il est seulement analysé avec le parseur acorn, donc rien n\'est exécuté.',
            ],
            [
                'question' => 'Détecte-t-il les bugs ou les problèmes de style ?',
                'answer' => 'Non. Il vérifie uniquement la syntaxe : parenthèses, virgules, mots-clés, etc. Un linter comme ESLint détecte les bugs et les problèmes de style.',
            ],
        ],
        'labels' => [
            'invalid' => 'JavaScript invalide',
            'location' => 'ligne :line, colonne :column',
            'valid' => 'Aucune erreur de syntaxe trouvée.',
            'summary' => 'Analysé comme :type avec :statements instructions de premier niveau.',
            'module' => 'un module',
            'script' => 'un script',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Formateur Lua',
        'title' => 'Formateur et embellisseur Lua en ligne',
        'description' => 'Formatez du code Lua avec une indentation et des espacements cohérents. Utilise StyLua, le formateur Lua populaire.',
        'faq' => [
            [
                'question' => 'Quelles versions de Lua sont prises en charge ?',
                'answer' => 'Lua 5.1 à 5.4 et Luau (Roblox).',
            ],
            [
                'question' => 'Mon code est-il envoyé sur un serveur ?',
                'answer' => 'Non. StyLua s\'exécute dans votre navigateur en WebAssembly, votre code reste donc sur votre appareil.',
            ],
        ],
        'labels' => [
            'invalid' => 'Impossible de formater le code Lua',
            'location' => 'ligne :line, colonne :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Convertisseur JSON en JSONL',
        'title' => 'Convertisseur JSON en JSONL (JSON Lines) en ligne',
        'description' => 'Transformez un tableau JSON en JSON Lines, un objet par ligne, ou reconvertissez du JSONL en tableau JSON.',
        'faq' => [
            [
                'question' => 'Qu\'est-ce que le JSONL ?',
                'answer' => 'JSON Lines est un format texte avec une valeur JSON par ligne. Il est utilisé pour les logs, les exports de données et les jeux de données de machine learning, car il peut être lu ligne par ligne.',
            ],
            [
                'question' => 'Et si mon JSON n\'est pas un tableau ?',
                'answer' => 'Un objet unique devient une seule ligne.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON invalide',
            'location' => 'ligne :line, colonne :column',
            'invalid_line' => 'JSON invalide à la ligne :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Convertisseur TOML en JSON',
        'title' => 'Convertisseur TOML en JSON en ligne',
        'description' => 'Convertissez des fichiers de configuration TOML en JSON. Les tables, tableaux de tables et dates sont tous pris en charge.',
        'faq' => [
            [
                'question' => 'Comment les dates TOML sont-elles converties ?',
                'answer' => 'Les dates et heures deviennent des chaînes ISO 8601, car JSON n\'a pas de type date.',
            ],
            [
                'question' => 'Mon fichier est-il envoyé sur un serveur ?',
                'answer' => 'Non. La conversion s\'effectue dans votre navigateur.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML invalide',
            'location' => 'ligne :line, colonne :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Convertisseur JSON en TOML',
        'title' => 'Convertisseur JSON en TOML en ligne',
        'description' => 'Convertissez du JSON en TOML pour vos fichiers de configuration. Les objets imbriqués deviennent des tables.',
        'faq' => [
            [
                'question' => 'Que deviennent les valeurs null ?',
                'answer' => 'TOML n\'a pas de null, les clés ayant une valeur null sont donc omises.',
            ],
            [
                'question' => 'Pourquoi le JSON doit-il être un objet ?',
                'answer' => 'Un document TOML est toujours une table de clés : le niveau supérieur du JSON doit donc être un objet, et non un tableau ou une valeur unique.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON invalide',
            'location' => 'ligne :line, colonne :column',
            'needs_object' => 'Le niveau supérieur doit être un objet JSON, par exemple {"name": "app"}.',
            'cannot_convert' => 'Impossible de convertir en TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Convertisseur HTML en JSX',
        'title' => 'Convertisseur HTML en JSX pour React',
        'description' => 'Convertissez du HTML en JSX pour React : className, htmlFor, objets style, attributs en camelCase et balises auto-fermantes.',
        'faq' => [
            [
                'question' => 'Qu\'est-ce qui change ?',
                'answer' => 'class devient className, for devient htmlFor, les styles en ligne deviennent des objets, les attributs comme tabindex passent en camelCase, les balises vides sont auto-fermées et les commentaires deviennent des commentaires JSX.',
            ],
            [
                'question' => 'Le HTML est-il exécuté ?',
                'answer' => 'Non. Il est analysé dans un template inerte, donc les scripts et les gestionnaires d\'événements ne s\'exécutent jamais.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Générateur de tableau Markdown',
        'title' => 'Générateur de tableau Markdown depuis Excel ou CSV',
        'description' => 'Collez des cellules depuis Excel, Google Sheets ou un CSV et obtenez un tableau Markdown bien aligné.',
        'faq' => [
            [
                'question' => 'Où le tableau fonctionne-t-il ?',
                'answer' => 'Sur GitHub, GitLab, Notion, Obsidian et partout où les tableaux Markdown au format GitHub sont pris en charge.',
            ],
            [
                'question' => 'Et le caractère | dans mes cellules ?',
                'answer' => 'Il est échappé en \\| pour ne pas casser le tableau.',
            ],
        ],
        'labels' => [
            'empty' => 'Aucune ligne trouvée',
            'column' => 'Colonne :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Générateur de tableau LaTeX',
        'title' => 'Générateur de tableau LaTeX depuis Excel ou CSV',
        'description' => 'Collez des cellules depuis un tableur ou un CSV et obtenez un tabular LaTeX, avec les caractères spéciaux échappés.',
        'faq' => [
            [
                'question' => 'Les caractères spéciaux sont-ils gérés ?',
                'answer' => 'Oui. Les caractères comme &, %, $, # et _ sont échappés pour que le tableau compile.',
            ],
            [
                'question' => 'Puis-je supprimer les bordures ?',
                'answer' => 'Oui. Désactivez Bordures pour un tableau épuré avec une seule ligne sous l\'en-tête.',
            ],
        ],
        'labels' => [
            'empty' => 'Aucune ligne trouvée',
            'caption' => 'Légende du tableau',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Convertisseur pouces en pixels',
        'title' => 'Convertisseur pouces en pixels (et pixels en pouces)',
        'description' => 'Convertissez des pouces en pixels et inversement, quel que soit le DPI, pour les écrans, l\'impression et la taille des images.',
        'faq' => [
            [
                'question' => 'Quel DPI utiliser ?',
                'answer' => '96 pour le CSS et la plupart des écrans, 72 pour les anciens Mac et certains logiciels de design, et 300 pour l\'impression.',
            ],
            [
                'question' => 'Puis-je convertir plusieurs valeurs ?',
                'answer' => 'Oui. Saisissez une valeur par ligne.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'Le DPI doit être supérieur à 0',
            'invalid' => 'Pas un nombre : :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Convertisseur de chiffres romains',
        'title' => 'Convertisseur de chiffres romains et de dates pour tatouage',
        'description' => 'Convertissez des nombres en chiffres romains et inversement, et transformez des dates en chiffres romains pour vos tatouages et gravures.',
        'faq' => [
            [
                'question' => 'Comment écrire une date en chiffres romains ?',
                'answer' => 'Saisissez-la avec des points, des barres obliques ou des tirets, par exemple 25.12.2020. Chaque partie est convertie et les séparateurs sont conservés : XXV.XII.MMXX.',
            ],
            [
                'question' => 'Quel est le plus grand nombre ?',
                'answer' => '3999 (MMMCMXCIX), le plus grand nombre en chiffres romains standard.',
            ],
        ],
        'labels' => [
            'range' => ':value est hors limites. Les chiffres romains vont de 1 à 3999.',
            'invalid' => 'Ni un nombre ni un chiffre romain : :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Calculateur de vitesse de lecture',
        'title' => 'Calculateur de vitesse de lecture pour vidéos et podcasts',
        'description' => 'Découvrez combien de temps dure une vidéo, un cours ou un podcast en vitesse 1,25×, 1,5×, 2× ou toute autre vitesse.',
        'faq' => [
            [
                'question' => 'Quels formats de durée puis-je saisir ?',
                'answer' => '1:23:45, 23:45, un nombre de secondes ou 1h 20m 30s.',
            ],
            [
                'question' => 'Puis-je additionner une playlist ?',
                'answer' => 'Saisissez une durée par ligne pour voir chacune à la nouvelle vitesse.',
            ],
        ],
        'labels' => [
            'invalid' => 'Durée non valide : :value',
            'saves' => 'gain de :time',
            'adds' => 'ajout de :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'Chaîne JSON multiligne',
        'title' => 'Convertisseur de chaîne JSON multiligne - Échapper du texte pour JSON',
        'description' => 'Transformez un texte sur plusieurs lignes en chaîne JSON avec \\n et guillemets échappés, ou retransformez une chaîne JSON en texte.',
        'faq' => [
            [
                'question' => 'Pourquoi les chaînes JSON ne peuvent-elles pas tenir sur plusieurs lignes ?',
                'answer' => 'JSON n\'autorise pas les sauts de ligne bruts dans les chaînes. Ils doivent s\'écrire \\n, et les guillemets \\".',
            ],
            [
                'question' => 'Puis-je faire la conversion inverse ?',
                'answer' => 'Oui. Choisissez Décoder, ou appuyez sur Inverser, pour retransformer une chaîne JSON en texte normal.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ce n\'est pas une chaîne JSON valide',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Multiligne vers une seule ligne',
        'title' => 'Convertisseur multiligne vers une seule ligne - Joindre des lignes en ligne',
        'description' => 'Joignez plusieurs lignes en une seule avec un espace, une virgule ou tout autre séparateur.',
        'faq' => [
            [
                'question' => 'Puis-je créer une liste séparée par des virgules ?',
                'answer' => 'Oui. Choisissez Virgule ou Virgule + espace comme séparateur.',
            ],
            [
                'question' => 'Que fait l\'option Nettoyer les lignes ?',
                'answer' => 'Elle supprime les espaces au début et à la fin de chaque ligne et retire les lignes vides.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Générateur de petit texte',
        'title' => 'Générateur de petit texte - Texte ᴍɪɴᴜsᴄᴜʟᴇ, exposant et indice',
        'description' => 'Créez du petit texte en petites capitales, exposant et indice, à coller n\'importe où.',
        'faq' => [
            [
                'question' => 'Pourquoi certaines lettres restent-elles normales ?',
                'answer' => 'Unicode n\'a pas de petite version de chaque lettre, surtout en indice. Ces lettres sont conservées telles quelles.',
            ],
            [
                'question' => 'Où puis-je l\'utiliser ?',
                'answer' => 'Dans les bios de réseaux sociaux, les pseudos, les chats et les documents. C\'est du texte Unicode brut, pas une police.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Petites capitales',
            'superscript' => 'Exposant',
            'subscript' => 'Indice',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Générateur de texte vertical',
        'title' => 'Générateur de texte vertical - Écrire du texte de haut en bas',
        'description' => 'Écrivez du texte verticalement, de haut en bas. Chaque ligne devient une colonne, de gauche à droite ou de droite à gauche.',
        'faq' => [
            [
                'question' => 'Comment créer plusieurs colonnes ?',
                'answer' => 'Écrivez chaque colonne sur sa propre ligne de saisie.',
            ],
            [
                'question' => 'Est-ce que ça fonctionne avec le japonais et le chinois ?',
                'answer' => 'Oui. Choisissez De droite à gauche pour la mise en page verticale traditionnelle.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Générateur de texte glitch',
        'title' => 'Générateur de texte glitch - Texte Zalgo effrayant',
        'description' => 'Transformez du texte en texte glitch (Zalgo) effrayant grâce à des signes Unicode empilés. Copiez-collez-le où vous voulez.',
        'faq' => [
            [
                'question' => 'Comment fonctionne le texte glitch ?',
                'answer' => 'Des signes diacritiques Unicode combinatoires sont ajoutés au-dessus, à travers et en dessous de chaque lettre. Ils s\'empilent et débordent sur les lignes voisines.',
            ],
            [
                'question' => 'S\'affichera-t-il partout ?',
                'answer' => 'La plupart des applications l\'affichent, mais certains sites limitent ou suppriment les signes combinatoires. Utilisez l\'intensité Faible pour de meilleurs résultats.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Score de lisibilité',
        'title' => 'Calculateur de lisibilité et de niveau scolaire Flesch-Kincaid',
        'description' => 'Obtenez le score de facilité de lecture de Flesch et le niveau scolaire Flesch-Kincaid d\'un texte en anglais.',
        'faq' => [
            [
                'question' => 'Qu\'est-ce qu\'un bon score ?',
                'answer' => 'Pour un public général, visez une facilité de lecture de 60 ou plus, ou un niveau scolaire de 8 ou moins.',
            ],
            [
                'question' => 'Est-ce que ça fonctionne dans d\'autres langues ?',
                'answer' => 'Les formules ont été conçues pour l\'anglais. Les résultats pour d\'autres langues ne sont pas fiables.',
            ],
        ],
        'labels' => [
            'no_words' => 'Saisissez un texte en anglais',
            'reading_ease' => 'Facilité de lecture de Flesch',
            'grade_level' => 'Niveau scolaire Flesch-Kincaid',
            'sentences' => 'Phrases',
            'words' => 'Mots',
            'syllables' => 'Syllabes',
            'words_per_sentence' => 'Mots par phrase',
            'syllables_per_word' => 'Syllabes par mot',
            'very_easy' => 'Très facile',
            'easy' => 'Facile',
            'fairly_easy' => 'Assez facile',
            'standard' => 'Anglais courant',
            'fairly_difficult' => 'Assez difficile',
            'difficult' => 'Difficile',
            'very_difficult' => 'Très difficile',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Générateur de couleurs aléatoires',
        'title' => 'Générateur de couleurs aléatoires - HEX, RGB et HSL',
        'description' => 'Générez des couleurs aléatoires en HEX, RGB ou HSL, parmi toutes les couleurs ou seulement des tons pastel, vifs ou sombres.',
        'faq' => [
            [
                'question' => 'Comment les couleurs sont-elles choisies ?',
                'answer' => 'La teinte, la saturation et la luminosité sont choisies au hasard dans la plage du ton sélectionné.',
            ],
            [
                'question' => 'Puis-je copier une seule couleur ?',
                'answer' => 'Oui. Cliquez sur un échantillon pour copier sa valeur.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Générateur de mots de passe mémorisables',
        'title' => 'Générateur de mots de passe mémorisables - Phrases de passe aléatoires',
        'description' => 'Créez des mots de passe robustes composés de mots aléatoires, faciles à retenir et à taper.',
        'faq' => [
            [
                'question' => 'Ces mots de passe sont-ils sûrs ?',
                'answer' => 'Oui, s\'ils sont assez longs. Chaque mot ajoute environ 8,8 bits d\'aléa ; 5 mots avec un chiffre donnent environ 51 bits. Utilisez au moins 6 mots pour les comptes importants.',
            ],
            [
                'question' => 'Les mots de passe sont-ils envoyés quelque part ?',
                'answer' => 'Non. Ils sont créés dans votre navigateur avec son générateur de nombres aléatoires sécurisé.',
            ],
        ],
        'labels' => [
            'strength' => 'Chaque mot de passe a environ :bits bits d\'aléa.',
        ],
    ],

    'username-generator' => [
        'name' => 'Générateur de pseudo',
        'title' => 'Générateur de pseudo aléatoire pour jeux et Twitch',
        'description' => 'Générez des pseudos uniques pour les jeux, Twitch, les réseaux sociaux ou des comptes de test.',
        'faq' => [
            [
                'question' => 'Comment les pseudos sont-ils créés ?',
                'answer' => 'Un adjectif et un nom aléatoires sont combinés, avec un nombre facultatif pour les rendre plus uniques.',
            ],
            [
                'question' => 'Ces pseudos sont-ils disponibles ?',
                'answer' => 'Ils sont aléatoires, vérifiez donc sur le site où vous voulez les utiliser.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Générateur Oui ou Non',
        'title' => 'Générateur Oui ou Non - Aide à la décision aléatoire',
        'description' => 'Vous hésitez ? Obtenez une réponse aléatoire oui ou non, avec « peut-être » en option.',
        'faq' => [
            [
                'question' => 'La réponse est-elle vraiment aléatoire ?',
                'answer' => 'Oui. Chaque réponse a la même probabilité, tirée avec le générateur de nombres aléatoires sécurisé de votre navigateur.',
            ],
            [
                'question' => 'Peut-il répondre peut-être ?',
                'answer' => 'Oui. Activez Inclure « Peut-être ».',
            ],
        ],
        'labels' => [
            'yes' => 'Oui',
            'no' => 'Non',
            'maybe' => 'Peut-être',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Générateur Action ou Vérité',
        'title' => 'Générateur Action ou Vérité - Questions et gages aléatoires',
        'description' => 'Obtenez des questions vérité et des gages aléatoires pour vos soirées et soirées jeux. Adapté à toute la famille.',
        'faq' => [
            [
                'question' => 'Les questions sont-elles adaptées à toute la famille ?',
                'answer' => 'Oui. Toutes les questions et tous les gages conviennent aux amis et à la famille.',
            ],
            [
                'question' => 'Dans quelle langue sont les questions ?',
                'answer' => 'Les questions et les gages sont en anglais.',
            ],
        ],
        'labels' => [
            'truth' => 'Vérité',
            'dare' => 'Action',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Virelangue aléatoire',
        'title' => 'Générateur de virelangues aléatoires',
        'description' => 'Obtenez un virelangue anglais classique au hasard pour travailler votre prononciation ou défier vos amis.',
        'faq' => [
            [
                'question' => 'Comment les utiliser ?',
                'answer' => 'Répétez chacun trois fois, de plus en plus vite. Ils sont parfaits pour travailler l\'élocution et s\'échauffer avant une prise de parole.',
            ],
            [
                'question' => 'Dans quelle langue sont-ils ?',
                'answer' => 'Ce sont des virelangues anglais classiques.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Générateur de proverbes aléatoires',
        'title' => 'Générateur de proverbes aléatoires - Proverbes anglais',
        'description' => 'Obtenez un proverbe anglais traditionnel au hasard pour vous inspirer, en tirer une leçon ou trouver une idée d\'écriture.',
        'faq' => [
            [
                'question' => 'D\'où viennent les proverbes ?',
                'answer' => 'Ce sont des dictons anglais traditionnels bien connus.',
            ],
            [
                'question' => 'Puis-je en obtenir un autre ?',
                'answer' => 'Oui. Cliquez sur Générer pour obtenir un nouveau proverbe.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Générateur de questions de culture générale',
        'title' => 'Questions de culture générale aléatoires avec réponses',
        'description' => 'Obtenez des questions de culture générale aléatoires avec leurs réponses pour vos quiz et soirées jeux.',
        'faq' => [
            [
                'question' => 'Quels thèmes sont abordés ?',
                'answer' => 'Les sciences, la géographie, la nature, le corps humain, les nombres et bien plus.',
            ],
            [
                'question' => 'Dans quelle langue sont les questions ?',
                'answer' => 'Les questions sont en anglais.',
            ],
        ],
        'labels' => [
            'question' => 'Question',
            'answer' => 'Réponse',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Générateur de mots aléatoires',
        'title' => 'Générateur de mots aléatoires - Noms, mots français et espagnols',
        'description' => 'Obtenez des noms, adjectifs ou verbes anglais au hasard, ou des mots français et espagnols avec leur signification.',
        'faq' => [
            [
                'question' => 'À quoi peuvent servir des mots aléatoires ?',
                'answer' => 'Idées de dessin, idées d\'écriture, jeux de mots, noms et pratique des langues.',
            ],
            [
                'question' => 'Les mots français et espagnols sont-ils traduits ?',
                'answer' => 'Oui. Chacun affiche sa signification en anglais entre parenthèses.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Générateur de noms japonais aléatoires',
        'title' => 'Générateur de noms japonais aléatoires avec kanji',
        'description' => 'Obtenez des noms japonais aléatoires en kanji avec leur lecture en romaji, à partir de noms de famille et de prénoms courants.',
        'faq' => [
            [
                'question' => 'S\'agit-il de vrais noms japonais ?',
                'answer' => 'Oui. Ils combinent des noms de famille japonais courants et des prénoms populaires.',
            ],
            [
                'question' => 'Pourquoi le nom de famille est-il en premier ?',
                'answer' => 'En japonais, le nom de famille vient en premier. Le romaji entre parenthèses place le prénom en premier, comme c\'est l\'usage en anglais.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Générateur de noms fantasy',
        'title' => 'Générateur de noms fantasy - Noms de nains, sorciers, vampires et D&D',
        'description' => 'Créez des noms pour vos personnages fantasy : elfes, nains, sorciers, vampires, drakéides, tieffelins, dieux et bien plus.',
        'faq' => [
            [
                'question' => 'Les noms sont-ils uniques ?',
                'answer' => 'Ils sont construits à partir de syllabes et de titres, ce qui donne de nombreuses combinaisons inédites.',
            ],
            [
                'question' => 'Puis-je les utiliser dans mon jeu ou mon livre ?',
                'answer' => 'Oui. Les noms sont générés, vous pouvez donc les utiliser comme bon vous semble.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Générateur de noms de lieux',
        'title' => 'Générateur de noms de villes, royaumes et écoles fantasy',
        'description' => 'Générez des noms de villes, de royaumes, de lieux emblématiques, d\'écoles de magie et d\'écoles, ainsi que des idées de cadres pour vos histoires.',
        'faq' => [
            [
                'question' => 'Qu\'est-ce qu\'un cadre d\'histoire ?',
                'answer' => 'Une idée en une ligne du lieu où se déroule une histoire, comme une cité flottante où il n\'a pas plu depuis cent ans.',
            ],
            [
                'question' => 'Puis-je utiliser ces noms dans mon jeu ou mon livre ?',
                'answer' => 'Oui. Ils sont générés automatiquement, vous pouvez donc les utiliser comme bon vous semble.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Générateur de titres de livres',
        'title' => 'Générateur de titres de livres : fantasy, policier, romance et science-fiction',
        'description' => 'Trouvez des idées de titres de livres pour des histoires de fantasy, policières, romantiques, de science-fiction et des thrillers.',
        'faq' => [
            [
                'question' => 'S\'agit-il de titres de vrais livres ?',
                'answer' => 'Non. Ils sont créés à partir de modèles, mais un titre court peut coïncider par hasard avec un livre existant.',
            ],
            [
                'question' => 'Puis-je choisir un genre ?',
                'answer' => 'Oui, ou choisissez Tous pour un mélange.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Générateur de déguisements d\'Halloween',
        'title' => 'Générateur aléatoire d\'idées de déguisements d\'Halloween',
        'description' => 'Obtenez des idées de déguisements d\'Halloween aléatoires pour une personne ou tout un groupe.',
        'faq' => [
            [
                'question' => 'Quel genre d\'idées propose-t-il ?',
                'answer' => 'Une touche originale associée à un personnage classique, comme un vampire disco ou une momie endormie.',
            ],
            [
                'question' => 'Propose-t-il des déguisements de groupe ?',
                'answer' => 'Oui. Activez Déguisement de groupe pour obtenir des idées pour vos amis et votre famille.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Générateur de sports aléatoires',
        'title' => 'Générateur de sport aléatoire',
        'description' => 'Tirez au sort des sports pour des jeux, des cours d\'EPS, des idées de dessin ou pour essayer quelque chose de nouveau.',
        'faq' => [
            [
                'question' => 'Combien y a-t-il de sports ?',
                'answer' => 'Plus de 60, du tir à l\'arc au yoga.',
            ],
            [
                'question' => 'Peut-il tirer au sort sans répétition ?',
                'answer' => 'Oui. Chaque liste ne contient jamais deux fois le même sport.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Convertisseur de longueur',
        'title' => 'Convertisseur de longueur : mètres, pieds, pouces, miles et plus',
        'description' => 'Convertissez des longueurs métriques et impériales : millimètres, centimètres, mètres, kilomètres, pouces, pieds, yards, miles et milles marins.',
        'faq' => [
            [
                'question' => 'Combien de centimètres y a-t-il dans un pouce ?',
                'answer' => 'Exactement 2,54. Le pouce est défini comme 25,4 mm depuis 1959.',
            ],
            [
                'question' => 'Puis-je mélanger les unités dans une même liste ?',
                'answer' => 'Oui. Ajoutez une unité après un nombre, comme 6 ft ou 12 in, et cette ligne sera convertie à partir de cette unité.',
            ],
        ],
        'labels' => [
            'invalid' => 'Pas un nombre : :value',
            'invalid_unit' => 'Unité inconnue : :value',
            'unknown_unit' => 'Choisissez les unités de départ et d\'arrivée',
        ],
    ],

    'weight-converter' => [
        'name' => 'Convertisseur de poids',
        'title' => 'Convertisseur de poids : kilogrammes, livres, onces, stones et plus',
        'description' => 'Convertissez le poids et la masse entre grammes, kilogrammes, tonnes, onces, livres, stones, tonnes américaines et britanniques et carats.',
        'faq' => [
            [
                'question' => 'Combien de livres y a-t-il dans un kilogramme ?',
                'answer' => 'Environ 2,2046. Une livre vaut exactement 0,45359237 kg.',
            ],
            [
                'question' => 'Quelle est la différence entre une tonne américaine et une tonne britannique ?',
                'answer' => 'Une tonne américaine (courte) vaut 2 000 lb, soit environ 907 kg. Une tonne britannique (longue) vaut 2 240 lb, soit environ 1 016 kg. Une tonne métrique vaut 1 000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Valeur non numérique : :value',
            'invalid_unit' => 'Unité inconnue : :value',
            'unknown_unit' => 'Choisissez les unités de départ et d\'arrivée',
        ],
    ],

    'volume-converter' => [
        'name' => 'Convertisseur de volume',
        'title' => 'Convertisseur de volume : litres, gallons, tasses, onces liquides et plus',
        'description' => 'Convertissez des volumes de liquides et de cuisine entre millilitres, litres, mètres cubes, cuillères à café, cuillères à soupe, tasses, pintes, quarts et gallons américains ou britanniques.',
        'faq' => [
            [
                'question' => 'Les gallons américains et britanniques sont-ils identiques ?',
                'answer' => 'Non. Un gallon américain vaut environ 3,785 L et un gallon britannique (impérial) environ 4,546 L. Les pintes et les onces liquides diffèrent aussi, choisissez donc la bonne unité.',
            ],
            [
                'question' => 'Quelle tasse est utilisée ?',
                'answer' => 'La tasse usuelle américaine, soit 1/16 de gallon américain, environ 236,6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Valeur non numérique : :value',
            'invalid_unit' => 'Unité inconnue : :value',
            'unknown_unit' => 'Choisissez les unités de départ et d\'arrivée',
        ],
    ],

    'area-converter' => [
        'name' => 'Convertisseur de surface',
        'title' => 'Convertisseur de surface : mètres carrés, pieds carrés, acres, hectares et plus',
        'description' => 'Convertissez des surfaces entre millimètres, centimètres, mètres et kilomètres carrés, hectares, pouces, pieds, yards et miles carrés, et acres.',
        'faq' => [
            [
                'question' => 'Combien de pieds carrés y a-t-il dans un mètre carré ?',
                'answer' => 'Environ 10,764.',
            ],
            [
                'question' => 'Quelle est la taille d\'un acre ?',
                'answer' => '43 560 pieds carrés, soit environ 4 047 m² ou 0,405 hectare.',
            ],
        ],
        'labels' => [
            'invalid' => 'Valeur non numérique : :value',
            'invalid_unit' => 'Unité inconnue : :value',
            'unknown_unit' => 'Choisissez les unités de départ et d\'arrivée',
        ],
    ],

    'time-converter' => [
        'name' => 'Convertisseur de temps',
        'title' => 'Convertisseur d\'unités de temps : secondes, minutes, heures, jours, années et plus',
        'description' => 'Convertissez des durées entre nanosecondes, millisecondes, secondes, minutes, heures, jours, semaines, mois, années, décennies et siècles.',
        'faq' => [
            [
                'question' => 'Quelle est la durée d\'un mois ou d\'une année ici ?',
                'answer' => 'Une année grégorienne moyenne de 365,2425 jours, et un mois d\'un douzième de celle-ci, soit environ 30,44 jours. Utilisez les jours pour des périodes calendaires exactes.',
            ],
            [
                'question' => 'Puis-je convertir un timestamp en date ?',
                'answer' => 'Utilisez pour cela le convertisseur de timestamp Unix. Cet outil convertit des durées.',
            ],
        ],
        'labels' => [
            'invalid' => 'Valeur non numérique : :value',
            'invalid_unit' => 'Unité inconnue : :value',
            'unknown_unit' => 'Choisissez les unités de départ et d\'arrivée',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Convertisseur de température',
        'title' => 'Convertisseur de température : Celsius, Fahrenheit, Kelvin et Rankine',
        'description' => 'Convertissez des températures entre Celsius, Fahrenheit, Kelvin et Rankine.',
        'faq' => [
            [
                'question' => 'Quelle est la formule pour convertir des Celsius en Fahrenheit ?',
                'answer' => '°F = °C × 9/5 + 32. Par exemple, 20 °C correspondent à 68 °F.',
            ],
            [
                'question' => 'Puis-je convertir des températures négatives ?',
                'answer' => 'Oui. Saisissez un signe moins, comme -40. À -40, les échelles Celsius et Fahrenheit se rejoignent.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ce n\'est pas un nombre : :value',
            'invalid_unit' => 'Unité inconnue : :value',
            'unknown_unit' => 'Choisissez l\'unité de départ et l\'unité d\'arrivée',
        ],
    ],

    'speed-converter' => [
        'name' => 'Convertisseur de vitesse',
        'title' => 'Convertisseur de vitesse : km/h, mph, m/s, nœuds et Mach',
        'description' => 'Convertissez une vitesse entre mètres par seconde, kilomètres par heure, miles par heure, nœuds, pieds par seconde et Mach.',
        'faq' => [
            [
                'question' => 'Comment convertir des km/h en mph ?',
                'answer' => 'Divisez par 1,609344. Par exemple, 100 km/h font environ 62,14 mph.',
            ],
            [
                'question' => 'À quelle vitesse correspond Mach 1 ici ?',
                'answer' => '343 m/s, la vitesse du son dans l\'air sec à 20 °C. La valeur réelle varie selon la température et l\'altitude.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ce n\'est pas un nombre : :value',
            'invalid_unit' => 'Unité inconnue : :value',
            'unknown_unit' => 'Choisissez l\'unité de départ et l\'unité d\'arrivée',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Convertisseur de stockage de données',
        'title' => 'Convertisseur de stockage : octets, Ko, Mo, Go, To et Gio',
        'description' => 'Convertissez des tailles de fichiers et de disques entre bits, octets, kilooctets, mégaoctets, gigaoctets et téraoctets, ainsi que leurs versions binaires Kio, Mio, Gio et Tio.',
        'faq' => [
            [
                'question' => 'Pourquoi mon disque de 1 To affiche-t-il environ 931 Go ?',
                'answer' => 'Les fabricants de disques utilisent des unités décimales (1 To = 10¹² octets) et de nombreux systèmes affichent des unités binaires (1 Tio = 2⁴⁰ octets). 1 To vaut environ 0,909 Tio, affiché comme « 931 Go ».',
            ],
            [
                'question' => 'Quelle est la différence entre b et B ?',
                'answer' => 'Un b minuscule désigne un bit et un B majuscule un octet (byte), soit 8 bits. Les débits réseau sont généralement exprimés en bits.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ce n\'est pas un nombre : :value',
            'invalid_unit' => 'Unité inconnue : :value',
            'unknown_unit' => 'Choisissez l\'unité de départ et l\'unité d\'arrivée',
        ],
    ],

    'currency-converter' => [
        'name' => 'Convertisseur de devises',
        'title' => 'Convertisseur de devises : USD, EUR, GBP, JPY, VND et 60 devises',
        'description' => 'Convertissez de l’argent entre 60 devises, dont le dollar américain, l’euro, la livre, le yen et le dong vietnamien, avec des taux mis à jour chaque jour.',
        'faq' => [
            [
                'question' => 'À quelle fréquence les taux de change sont-ils mis à jour ?',
                'answer' => 'Une fois par jour. Ce sont des taux moyens du marché, entre le prix d’achat et le prix de vente : votre banque ou votre carte peut appliquer un taux légèrement différent.',
            ],
            [
                'question' => 'Puis-je partager une conversion ?',
                'answer' => 'Oui. L’adresse de la page conserve le montant et les devises : vous pouvez l’ajouter aux favoris ou envoyer le lien.',
            ],
        ],
        'labels' => [
            'amount' => 'Montant',
            'rate_updated' => 'Taux moyen du marché · mis à jour :date',
            'common_amounts' => 'Montants courants',
            'other_currencies' => 'Dans d’autres devises',
            'invalid' => 'Montant invalide : :value',
            'rates_unavailable' => 'Impossible de charger les taux de change. Vérifiez votre connexion et réessayez.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Calculateur de frais Etsy',
        'title' => 'Calculateur de frais Etsy - Frais Etsy, bénéfice et prix seuil de rentabilité',
        'description' => 'Calculez les frais de mise en vente, de transaction, de traitement des paiements et de publicité hors site (Offsite Ads) d\'Etsy, et découvrez votre bénéfice et votre marge sur chaque vente.',
        'faq' => [
            [
                'question' => 'Quels frais Etsy prélève-t-il par vente ?',
                'answer' => 'Des frais de mise en vente de 0,20 $, des frais de transaction de 6,5 % sur le prix de l\'article plus la livraison, et des frais de traitement des paiements, qui sont de 3 % + 0,25 $ aux États-Unis. Offsite Ads ajoute 12 % ou 15 % lorsqu\'une publicité génère la vente.',
            ],
            [
                'question' => 'Que dois-je indiquer comme coûts ?',
                'answer' => 'Tout ce que l\'article vous coûte : matériaux, emballage et frais d\'affranchissement que vous payez. Laissez la livraison ou les coûts à 0 s\'ils ne s\'appliquent pas.',
            ],
            [
                'question' => 'Qu\'est-ce que le prix seuil de rentabilité ?',
                'answer' => 'Le prix d\'article le plus bas auquel la vente couvre tous les frais Etsy et vos coûts, de sorte que votre bénéfice est nul.',
            ],
            [
                'question' => 'Les frais sont-ils toujours exacts ?',
                'answer' => 'Ils suivent les tarifs standard publiés par Etsy. Certains pays ajoutent des frais de fonctionnement réglementaires ou des frais de conversion de devise, et la taxe de vente n\'est pas incluse : vérifiez donc votre compte de paiement Etsy pour connaître le montant final.',
            ],
        ],
        'fields' => [
            'price' => 'Prix de l\'article',
            'shipping' => 'Frais de livraison facturés',
            'costs' => 'Vos coûts',
        ],
        'labels' => [
            'order_total' => 'Total de la commande',
            'total_fees' => 'Total des frais',
            'of_order' => ':percent de la commande',
            'costs' => 'Vos coûts',
            'profit' => 'Bénéfice',
            'margin' => 'Marge',
            'break_even' => 'Prix seuil de rentabilité',
            'break_even_hint' => 'Prix le plus bas sans perte',
            'listing_fee' => 'Frais de mise en vente',
            'transaction_fee' => 'Frais de transaction',
            'processing_fee' => 'Traitement des paiements',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Calculateur de frais Shopify',
        'title' => 'Calculateur de frais Shopify - Frais de transaction et bénéfice par commande',
        'description' => 'Calculez les frais de carte Shopify Payments et les frais de transaction tiers sur les forfaits Basic, Grow et Advanced, et découvrez votre bénéfice par commande.',
        'faq' => [
            [
                'question' => 'Combien Shopify prélève-t-il par vente ?',
                'answer' => 'Avec Shopify Payments aux États-Unis, les paiements par carte en ligne coûtent 2,9 % + 0,30 $ sur Basic, 2,7 % + 0,30 $ sur Grow et 2,5 % + 0,30 $ sur Advanced.',
            ],
            [
                'question' => 'Que sont les frais de transaction tiers ?',
                'answer' => 'Si vous utilisez un autre prestataire de paiement comme PayPal, Shopify facture 2 % sur Basic, 1 % sur Grow et 0,6 % sur Advanced, en plus des frais propres au prestataire.',
            ],
            [
                'question' => 'Le prix de l\'abonnement mensuel est-il inclus ?',
                'answer' => 'Non. Le calculateur affiche les frais de chaque commande. Divisez le prix de votre abonnement mensuel par votre nombre de commandes pour connaître son coût par commande.',
            ],
        ],
        'fields' => [
            'price' => 'Prix de l\'article',
            'shipping' => 'Frais de livraison facturés',
            'costs' => 'Vos coûts',
        ],
        'labels' => [
            'order_total' => 'Total de la commande',
            'total_fees' => 'Total des frais',
            'of_order' => ':percent de la commande',
            'costs' => 'Vos coûts',
            'profit' => 'Bénéfice',
            'margin' => 'Marge',
            'break_even' => 'Prix seuil de rentabilité',
            'break_even_hint' => 'Prix minimum pour ne pas perdre d\'argent',
            'card_fee' => 'Frais de carte',
            'third_party_fee' => 'Frais de tiers',
            'paypal_fee' => 'Frais PayPal',
            'gateway_note' => 'Les frais propres à votre prestataire de paiement ne sont pas inclus.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Calculateur de frais eBay',
        'title' => 'Calculateur de frais eBay - Frais de valeur finale et bénéfice',
        'description' => 'Calculez les frais de valeur finale eBay, les frais par commande et le coût des Promoted Listings, et découvrez votre bénéfice et votre prix seuil de rentabilité.',
        'faq' => [
            [
                'question' => 'Combien coûtent les frais de valeur finale eBay ?',
                'answer' => 'Pour la plupart des catégories aux États-Unis, ils s\'élèvent à 13,6 % du total payé par l\'acheteur jusqu\'à 7 500 $, puis à 2,35 % au-delà. Certaines catégories appliquent d\'autres taux, vous pouvez donc modifier le taux.',
            ],
            [
                'question' => 'Qu\'est-ce que les frais par commande ?',
                'answer' => '0,30 $ pour les commandes de 10 $ ou moins et 0,40 $ pour les commandes plus importantes.',
            ],
            [
                'question' => 'Comment sont comptés les Promoted Listings ?',
                'answer' => 'Saisissez votre taux publicitaire. Le calculateur l\'applique au total de la commande, ce qui correspond à la facturation d\'une vente promue.',
            ],
            [
                'question' => 'La taxe de vente est-elle incluse ?',
                'answer' => 'Non. eBay applique aussi les frais de valeur finale sur la taxe de vente qu\'il perçoit, vos frais réels peuvent donc être légèrement plus élevés.',
            ],
        ],
        'fields' => [
            'price' => 'Prix de l\'article',
            'shipping' => 'Frais de port facturés',
            'costs' => 'Vos coûts',
        ],
        'labels' => [
            'order_total' => 'Total de la commande',
            'total_fees' => 'Total des frais',
            'of_order' => ':percent de la commande',
            'costs' => 'Vos coûts',
            'profit' => 'Bénéfice',
            'margin' => 'Marge',
            'break_even' => 'Prix seuil de rentabilité',
            'break_even_hint' => 'Prix minimum pour ne pas perdre d\'argent',
            'final_value_fee' => 'Frais de valeur finale',
            'per_order_fee' => 'Frais par commande',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Calculateur de frais PayPal',
        'title' => 'Calculateur de frais PayPal - Frais et montant à demander',
        'description' => 'Découvrez combien PayPal prélève sur un paiement, ou quel montant demander pour recevoir une somme exacte après frais.',
        'faq' => [
            [
                'question' => 'Combien PayPal facture-t-il ?',
                'answer' => 'Aux États-Unis, les paiements PayPal Checkout coûtent 3,49 % + 0,49 $, les paiements par carte 2,99 % + 0,49 $ et les paiements de biens et services 2,99 %. Les paiements internationaux ajoutent 1,5 %.',
            ],
            [
                'question' => 'Comment recevoir un montant exact ?',
                'answer' => 'Choisissez « Montant à demander » et saisissez la somme que vous souhaitez recevoir. Le calculateur détermine le montant à réclamer pour que vous receviez cette somme après déduction des frais.',
            ],
            [
                'question' => 'Quel type de paiement dois-je choisir ?',
                'answer' => 'PayPal Checkout pour les paiements via un bouton PayPal sur votre site, paiement par carte pour les cartes réglées via PayPal, et biens et services pour les paiements envoyés depuis un compte PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Montant du paiement',
            'target' => 'Montant que vous souhaitez recevoir',
        ],
        'labels' => [
            'payment' => 'Paiement',
            'fee' => 'Frais PayPal',
            'you_receive' => 'Vous recevez',
            'request' => 'Montant à demander',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Calculateur de marge bénéficiaire',
        'title' => 'Calculateur de marge bénéficiaire - Marge, taux de marque et prix de vente',
        'description' => 'Calculez le bénéfice, la marge et le taux de marque à partir du coût et du prix, ou trouvez le prix de vente pour une marge ou un taux de marque cible.',
        'faq' => [
            [
                'question' => 'Quelle est la différence entre marge et taux de marque ?',
                'answer' => 'La marge est le bénéfice exprimé en part du prix de vente. Le taux de marque (ou coefficient de majoration) est le bénéfice exprimé en part du coût. Un article à 40 $ vendu 100 $ a une marge de 60 % et une majoration de 150 %.',
            ],
            [
                'question' => 'Comment trouver le prix pour une marge cible ?',
                'answer' => 'Choisissez « Prix à partir de la marge » et saisissez le coût et la marge souhaitée. Le prix est égal à coût ÷ (1 − marge).',
            ],
            [
                'question' => 'Pourquoi la marge ne peut-elle pas être de 100 % ?',
                'answer' => 'Une marge de 100 % signifie que l\'article ne coûte rien : aucun prix ne peut donc l\'atteindre à partir d\'un coût réel.',
            ],
        ],
        'fields' => [
            'cost' => 'Coût',
            'price' => 'Prix de vente',
            'margin' => 'Marge cible',
            'markup' => 'Majoration cible',
        ],
        'labels' => [
            'margin_too_high' => 'La marge doit être inférieure à 100 %',
            'cost' => 'Coût',
            'price' => 'Prix',
            'profit' => 'Bénéfice',
            'margin' => 'Marge',
            'markup' => 'Majoration',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Calculateur de prêt',
        'title' => 'Calculateur de prêt - Mensualité, intérêts et durée de remboursement',
        'description' => 'Calculez la mensualité, le total des intérêts et le coût total d\'un prêt, et découvrez comment des versements supplémentaires le raccourcissent.',
        'faq' => [
            [
                'question' => 'Comment la mensualité est-elle calculée ?',
                'answer' => 'Elle utilise la formule d\'amortissement standard : mensualité = P × r ÷ (1 − (1 + r)^−n), où P est le montant du prêt, r le taux mensuel (taux annuel ÷ 12) et n le nombre de mois.',
            ],
            [
                'question' => 'Quel est l\'effet d\'un versement mensuel supplémentaire ?',
                'answer' => 'Chaque somme supplémentaire est directement affectée au capital, ce qui réduit les intérêts cumulés chaque mois. Le prêt se termine plus tôt et coûte moins cher au total.',
            ],
            [
                'question' => 'Les frais, l\'assurance ou les taxes sont-ils inclus ?',
                'answer' => 'Non. Le calcul porte uniquement sur le capital et les intérêts à taux fixe. Ajoutez séparément les frais de dossier, l\'assurance ou les taxes foncières.',
            ],
            [
                'question' => 'Que se passe-t-il si le taux d\'intérêt est de 0 % ?',
                'answer' => 'Le montant du prêt est simplement divisé par le nombre de mois, et aucun intérêt n\'est appliqué.',
            ],
        ],
        'fields' => [
            'amount' => 'Montant du prêt',
            'rate' => 'Taux d\'intérêt annuel',
            'term_years' => 'Durée du prêt (années)',
            'term_months' => 'Durée du prêt (mois)',
            'extra' => 'Versement mensuel supplémentaire',
        ],
        'labels' => [
            'term_required' => 'Saisissez une durée de prêt d\'au moins 1 mois',
            'term_too_long' => 'La durée du prêt ne peut pas dépasser 100 ans',
            'monthly_payment' => 'Mensualité',
            'includes_extra' => 'Dont :amount supplémentaires',
            'total_interest' => 'Total des intérêts',
            'of_total' => 'soit :percent du total payé',
            'interest_saved' => ':amount d\'intérêts en moins',
            'total_paid' => 'Total payé',
            'payoff_time' => 'Durée de remboursement',
            'payments' => ':count mensualités',
            'time_saved' => ':time plus tôt',
            'principal' => 'Montant du prêt',
            'interest' => 'Intérêts',
            'note' => 'Suppose un taux d\'intérêt fixe, des mensualités et aucuns frais.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Calculateur de prêt immobilier',
        'title' => 'Calculateur de prêt immobilier - Mensualité avec taxes et assurance',
        'description' => 'Calculez votre mensualité de prêt immobilier à partir du prix du bien, de l\'apport, du taux et de la durée, avec la taxe foncière, l\'assurance habitation et les charges de copropriété.',
        'faq' => [
            [
                'question' => 'Qu\'est-ce qui est inclus dans la mensualité ?',
                'answer' => 'Le capital et les intérêts du prêt, plus un douzième de la taxe foncière annuelle et de l\'assurance habitation, plus les éventuelles charges de copropriété mensuelles.',
            ],
            [
                'question' => 'De quel apport ai-je besoin ?',
                'answer' => 'Cela dépend du prêteur et du type de prêt. 20 % est un montant courant, car il permet généralement d\'éviter l\'assurance hypothécaire privée (PMI), mais de nombreux prêts acceptent moins.',
            ],
            [
                'question' => 'L\'assurance PMI est-elle incluse ?',
                'answer' => 'Non. Si votre apport est inférieur à 20 %, votre prêteur peut ajouter une assurance PMI. Ajoutez son coût annuel au champ d\'assurance habitation pour l\'inclure.',
            ],
            [
                'question' => 'Cela fonctionne-t-il pour les prêts à taux variable ?',
                'answer' => 'Le calcul suppose un taux fixe pendant toute la durée du prêt. Pour un prêt à taux variable, il affiche la mensualité au taux actuel uniquement.',
            ],
        ],
        'fields' => [
            'price' => 'Prix du bien',
            'down_payment' => 'Apport',
            'rate' => 'Taux d\'intérêt annuel',
            'term_years' => 'Durée du prêt (années)',
            'property_tax' => 'Taxe foncière par an',
            'insurance' => 'Assurance habitation par an',
            'hoa' => 'Charges de copropriété par mois',
        ],
        'labels' => [
            'down_payment_too_high' => 'L\'apport ne peut pas dépasser 100 %',
            'term_required' => 'Saisissez une durée de prêt d\'au moins 1 an',
            'monthly_payment' => 'Mensualité',
            'principal_interest' => 'Capital et intérêts',
            'of_payment' => '​:percent de la mensualité',
            'loan_amount' => 'Montant du prêt',
            'down_payment_amount' => 'Apport de :amount',
            'total_interest' => 'Total des intérêts',
            'over_term' => 'Sur :count mensualités',
            'property_tax' => 'Taxe foncière',
            'insurance' => 'Assurance habitation',
            'hoa' => 'Charges de copropriété',
            'taxes_fees' => 'Taxes, assurance et charges de copropriété',
            'note' => 'Suppose un taux d\'intérêt fixe. L\'assurance PMI et les frais de dossier ne sont pas inclus.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Calculateur d\'intérêts composés',
        'title' => 'Calculateur d\'intérêts composés - Croissance de l\'épargne et des placements',
        'description' => 'Découvrez comment un capital de départ et des versements mensuels fructifient grâce aux intérêts composés, capitalisés chaque année, trimestre, mois ou jour.',
        'faq' => [
            [
                'question' => 'Qu\'est-ce que les intérêts composés ?',
                'answer' => 'Des intérêts qui sont ajoutés à votre solde et qui produisent ensuite eux-mêmes des intérêts. Avec le temps, les intérêts sur les intérêts croissent plus vite que les versements.',
            ],
            [
                'question' => 'Que change la fréquence de capitalisation ?',
                'answer' => 'La fréquence à laquelle les intérêts sont ajoutés. Plus elle est élevée, plus vous gagnez au même taux : 7 % capitalisés chaque mois équivalent à un taux effectif de 7,23 % par an.',
            ],
            [
                'question' => 'Quand les versements sont-ils ajoutés ?',
                'answer' => 'À la fin de chaque mois. Chaque versement rapporte ensuite des intérêts pour les mois restants.',
            ],
            [
                'question' => 'Les impôts ou l\'inflation sont-ils pris en compte ?',
                'answer' => 'Non. Le résultat correspond au solde avant impôts, frais et inflation.',
            ],
        ],
        'fields' => [
            'principal' => 'Montant de départ',
            'contribution' => 'Versement mensuel',
            'rate' => 'Taux d\'intérêt annuel',
            'years' => 'Années',
        ],
        'labels' => [
            'years_too_long' => 'Saisissez 100 ans au maximum',
            'final_balance' => 'Solde final',
            'interest_earned' => 'Intérêts gagnés',
            'of_balance' => ':percent du solde final',
            'total_contributions' => 'Total des versements',
            'effective_rate' => 'Taux annuel effectif',
            'effective_rate_hint' => 'Taux intérêts composés inclus',
            'principal' => 'Montant de départ',
            'contributions' => 'Versements mensuels',
            'interest' => 'Intérêts',
            'note' => 'Les versements sont ajoutés à la fin de chaque mois. Les impôts, les frais et l\'inflation ne sont pas pris en compte.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Calculateur d\'objectif d\'épargne',
        'title' => 'Calculateur d\'objectif d\'épargne - Combien épargner chaque mois',
        'description' => 'Calculez combien épargner chaque mois pour atteindre un objectif d\'épargne à une date donnée, en tenant compte de ce que vous avez déjà et des intérêts qu\'il rapporte.',
        'faq' => [
            [
                'question' => 'Comment le versement mensuel est-il calculé ?',
                'answer' => 'Votre épargne actuelle fructifie avec les intérêts jusqu\'à l\'échéance. Le calculateur détermine le versement mensuel constant qui couvre le reste de l\'objectif, intérêts de ces versements compris.',
            ],
            [
                'question' => 'Et si je n\'ai aucun intérêt ?',
                'answer' => 'Saisissez 0 %. Le versement mensuel correspond alors au montant restant à épargner divisé par le nombre de mois.',
            ],
            [
                'question' => 'Pourquoi le versement mensuel est-il de 0 ?',
                'answer' => 'Votre épargne actuelle atteint l\'objectif à elle seule grâce aux intérêts qu\'elle rapporte, aucun versement n\'est donc nécessaire.',
            ],
        ],
        'fields' => [
            'goal' => 'Objectif d\'épargne',
            'current' => 'Épargne actuelle',
            'rate' => 'Taux d\'intérêt annuel',
            'years' => 'Années pour atteindre l\'objectif',
        ],
        'labels' => [
            'years_required' => 'Saisissez au moins 1 an',
            'years_too_long' => 'Saisissez 100 ans au maximum',
            'monthly_deposit' => 'Versement mensuel',
            'for_months' => 'Pendant :count mois',
            'total_deposits' => 'Total des versements',
            'interest_earned' => 'Intérêts gagnés',
            'final_balance' => 'Solde final',
            'reached_without_deposits' => 'Votre épargne actuelle atteint l\'objectif à elle seule',
            'current' => 'Épargne actuelle',
            'deposits' => 'Versements mensuels',
            'interest' => 'Intérêts',
            'note' => 'Les intérêts sont capitalisés chaque mois et les versements sont effectués à la fin de chaque mois.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Calculateur de ROI',
        'title' => 'Calculateur de ROI - Retour sur investissement et ROI annualisé',
        'description' => 'Calculez le retour sur investissement, le gain ou la perte et le ROI annualisé à partir du montant investi, du montant récupéré et de la durée de détention.',
        'faq' => [
            [
                'question' => 'Comment calcule-t-on le ROI ?',
                'answer' => 'ROI = (montant récupéré − montant investi) ÷ montant investi. Un investissement de 10 000 qui rapporte 15 000 a un ROI de 50 %.',
            ],
            [
                'question' => 'Qu\'est-ce que le ROI annualisé ?',
                'answer' => 'Le taux de croissance annuel qui donne le même résultat, aussi appelé TCAC : (montant récupéré ÷ montant investi)^(1 ÷ années) − 1. Il permet de comparer des investissements détenus pendant des durées différentes.',
            ],
            [
                'question' => 'Le ROI peut-il être négatif ?',
                'answer' => 'Oui. Si vous récupérez moins que ce que vous avez investi, le ROI est négatif et indique la part que vous avez perdue.',
            ],
        ],
        'fields' => [
            'invested' => 'Montant investi',
            'returned' => 'Montant récupéré',
            'years' => 'Années de détention',
        ],
        'labels' => [
            'invested_required' => 'Saisissez le montant investi',
            'roi' => 'ROI',
            'gain' => 'Gain',
            'annualized_roi' => 'ROI annualisé',
            'annualized_hint' => 'Saisissez la durée de détention en années pour l\'afficher',
            'multiple' => 'Multiple du capital',
            'returned' => 'Montant récupéré',
            'invested' => 'Montant investi',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Piano virtuel',
        'title' => 'Piano virtuel - Jouez du piano en ligne avec votre clavier',
        'description' => 'Jouez du piano dans votre navigateur avec la souris, l\'écran tactile, le clavier de l\'ordinateur ou un clavier MIDI, et découvrez le nom de chaque note et de chaque accord que vous jouez.',
        'faq' => [
            [
                'question' => 'Quelles touches de l\'ordinateur permettent de jouer du piano ?',
                'answer' => 'A, S, D, F, G, H, J, K, L et ; jouent les touches blanches, et W, E, T, Y, U, O et P jouent les touches noires. Z et X descendent et montent d\'une octave.',
            ],
            [
                'question' => 'Pourquoi certains accords ne sonnent-ils pas avec le clavier de mon ordinateur ?',
                'answer' => 'De nombreux claviers d\'ordinateur ne peuvent pas détecter certaines combinaisons de trois touches ou plus appuyées en même temps. L\'écran tactile ou un clavier MIDI n\'a pas cette limite.',
            ],
            [
                'question' => 'Puis-je brancher un vrai piano numérique ?',
                'answer' => 'Oui, s\'il dispose du MIDI par USB ou Bluetooth et que votre navigateur prend en charge Web MIDI, comme Chrome, Edge et Firefox. Le bouton de connexion est masqué lorsque le navigateur ne le prend pas en charge.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Clavier de piano',
            'playing' => 'Vous jouez',
            'octave' => 'Les touches de l\'ordinateur commencent à',
            'octave_down' => 'Une octave plus bas',
            'octave_up' => 'Une octave plus haut',
            'connect_midi' => 'Connecter un clavier MIDI',
            'midi_connected' => 'Connecté : :name',
            'midi_none' => 'Aucun clavier MIDI détecté. Branchez-en un et il se connectera automatiquement.',
            'midi_denied' => 'Le navigateur a bloqué l\'accès au MIDI. Autorisez-le dans les paramètres du site et réessayez.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Chercheur d\'accords de piano',
        'title' => 'Chercheur d\'accords de piano - Accords, notes et renversements',
        'description' => 'Découvrez quelles touches du piano composent n\'importe quel accord. Choisissez une fondamentale, un type d\'accord et un renversement pour obtenir les notes, le symbole de l\'accord et le son.',
        'faq' => [
            [
                'question' => 'Qu\'est-ce qu\'un renversement ?',
                'answer' => 'Le même accord avec une note différente en bas. Do majeur est do–mi–sol à l\'état fondamental, mi–sol–do au premier renversement et sol–do–mi au deuxième renversement.',
            ],
            [
                'question' => 'Que signifie la barre oblique dans C/E ?',
                'answer' => 'La lettre après la barre oblique est la note la plus grave. C/E est un accord de do majeur avec mi à la basse, c\'est-à-dire son premier renversement.',
            ],
            [
                'question' => 'Pourquoi une touche noire s\'appelle-t-elle ré♭ dans un accord et do♯ dans un autre ?',
                'answer' => 'C\'est la même touche. Le nom dépend de l\'accord, car chaque note de l\'accord utilise sa propre lettre. L\'outil choisit le nom de fondamentale qui demande le moins de dièses et de bémols.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Clavier de piano',
            'inversion_missing' => 'Cet accord n\'a pas de 3e renversement ici, le 2e renversement est donc affiché.',
            'play_chord' => 'Jouer l\'accord',
            'play_notes' => 'Note par note',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Chercheur de gammes de piano',
        'title' => 'Chercheur de gammes de piano - Gammes, notes et doigtés',
        'description' => 'Découvrez les touches, les notes et les numéros de doigts des gammes majeures, mineures, pentatoniques, blues et modales au piano, et écoutez chacune d\'elles.',
        'faq' => [
            [
                'question' => 'Que signifient les numéros de doigts ?',
                'answer' => 'Pour les deux mains, on compte à partir du pouce : 1 est le pouce, 2 l\'index, 3 le majeur, 4 l\'annulaire et 5 l\'auriculaire.',
            ],
            [
                'question' => 'Est-ce le seul doigté correct ?',
                'answer' => 'Non. C\'est un doigté largement enseigné pour une octave montante ; jouez-le à l\'envers pour descendre. Les professeurs et les méthodes diffèrent pour certaines gammes, et sur de plus longs passages le doigt de la note la plus haute change.',
            ],
            [
                'question' => 'Quelle est la différence entre les gammes mineures ?',
                'answer' => 'La gamme mineure naturelle utilise les notes de son armure. La mineure harmonique élève la 7e note. La mineure mélodique élève les 6e et 7e notes ; traditionnellement, on la joue ainsi en montant et en mineure naturelle en descendant. Ici, elle est jouée de la même façon dans les deux sens.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Clavier de piano',
            'notes' => 'Notes',
            'degrees' => 'Degrés',
            'finger_numbers' => '1 est le pouce et 5 est l\'auriculaire.',
            'no_fingering' => 'Le doigté est affiché pour les gammes majeure, mineure naturelle et mineure harmonique.',
            'play_scale' => 'Jouer la gamme',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Entraîneur de notes de piano',
        'title' => 'Entraîneur de notes de piano - Apprenez à lire les partitions',
        'description' => 'Apprenez à lire les notes de piano. Observez une note sur la portée en clé de sol ou de fa, appuyez sur la touche correspondante et suivez votre précision et votre série.',
        'faq' => [
            [
                'question' => 'Comment le score est-il calculé ?',
                'answer' => 'Seule votre première tentative sur chaque note compte. Utiliser un indice compte comme une erreur, et passer une note ne change pas le score.',
            ],
            [
                'question' => 'L\'octave a-t-elle de l\'importance ?',
                'answer' => 'Oui. Chaque emplacement sur la portée correspond à une touche précise : la bonne note dans une autre octave est donc considérée comme fausse. Tous les do du clavier sont indiqués pour vous aider à vous repérer.',
            ],
            [
                'question' => 'Puis-je répondre sur mon propre piano ?',
                'answer' => 'Oui, avec un piano numérique branché en MIDI, dans un navigateur compatible comme Chrome, Edge ou Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Clavier de piano',
            'staff' => 'Portée avec une note à lire',
            'prompt' => 'Quelle est cette note sur le clavier ?',
            'correct_answer' => 'Correct, c\'est :note',
            'wrong_answer' => 'C\'était :note. Réessayez.',
            'score' => 'Du premier coup',
            'accuracy' => 'Précision',
            'streak' => 'Série',
            'best_streak' => 'Meilleure série',
            'hint' => 'Afficher la touche',
            'skip' => 'Passer',
            'reset' => 'Recommencer',
            'connect_midi' => 'Connecter un clavier MIDI',
            'midi_connected' => 'Connecté : :name',
            'midi_none' => 'Aucun clavier MIDI détecté. Branchez-en un et il se connectera tout seul.',
            'midi_denied' => 'Le navigateur a bloqué l\'accès au MIDI. Autorisez-le dans les paramètres du site et réessayez.',
        ],
    ],

    'metronome' => [
        'name' => 'Métronome',
        'title' => 'Métronome en ligne - Clic BPM gratuit avec tap tempo',
        'description' => 'Gardez un rythme régulier avec un métronome en ligne de 30 à 250 BPM, avec premier temps accentué, subdivisions et tap tempo.',
        'faq' => [
            [
                'question' => 'Que signifie BPM ?',
                'answer' => 'Battements par minute. À 60 BPM, il y a un temps par seconde, et à 120 BPM, deux.',
            ],
            [
                'question' => 'Comment trouver le tempo d\'un morceau ?',
                'answer' => 'Appuyez sur Tap à chaque temps. Après quelques appuis, le métronome affiche le tempo moyen. Attendez deux secondes pour recommencer.',
            ],
            [
                'question' => 'À quel tempo dois-je m\'entraîner ?',
                'answer' => 'Commencez à une vitesse où vous ne faites aucune erreur, même si elle vous paraît lente. Augmentez de 2 à 5 BPM dès que vous jouez le passage correctement plusieurs fois de suite.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => '1 BPM de moins',
            'faster' => '1 BPM de plus',
            'start' => 'Démarrer',
            'stop' => 'Arrêter',
            'tap' => 'Tap tempo',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Calculateur de pourcentage',
        'title' => 'Calculateur de pourcentage - Pourcentage d\'un nombre, augmentation et remise',
        'description' => 'Calculez le pourcentage d\'un nombre, le pourcentage que représente un nombre par rapport à un autre, une variation en pourcentage, ou un prix après une remise ou une augmentation.',
        'faq' => [
            [
                'question' => 'Comment calculer le pourcentage d\'un nombre ?',
                'answer' => 'Multipliez le nombre par le pourcentage, puis divisez par 100. 20 % de 150, c\'est 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Comment calculer un pourcentage d\'augmentation ?',
                'answer' => 'Soustrayez l\'ancien nombre du nouveau, divisez par l\'ancien nombre et multipliez par 100. De 80 à 100, on obtient (100 − 80) ÷ 80 × 100 = 25 %.',
            ],
            [
                'question' => 'Pourquoi une augmentation de 20 % suivie d\'une baisse de 20 % ne ramène-t-elle pas au point de départ ?',
                'answer' => 'Chaque pourcentage est calculé sur un nombre différent. 100 plus 20 % font 120, et 20 % de 120 font 24, donc vous finissez à 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Pourcentage',
            'number' => 'Nombre',
            'part' => 'Partie',
            'whole' => 'Total',
            'from_value' => 'Ancien nombre',
            'to_value' => 'Nouveau nombre',
        ],
        'labels' => [
            'result' => 'Résultat',
            'remaining' => 'Reste',
            'increase' => 'Augmentation',
            'decrease' => 'Diminution',
            'difference' => 'Différence',
            'added' => 'Ajouté',
            'saved' => 'Déduit',
            'percent' => 'Pourcentage',
            'number' => 'Nombre',
            'part' => 'Partie',
            'whole' => 'Total',
            'from_value' => 'Ancien nombre',
            'to_value' => 'Nouveau nombre',
            'formula' => 'Formule',
            'whole_required' => 'Le total ne peut pas être 0',
            'from_required' => 'L\'ancien nombre ne peut pas être 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Calculateur d\'âge',
        'title' => 'Calculateur d\'âge - Âge exact en années, mois et jours',
        'description' => 'Trouvez votre âge exact en années, mois et jours à partir de votre date de naissance, ainsi que le nombre total de jours vécus et le temps restant avant votre prochain anniversaire.',
        'faq' => [
            [
                'question' => 'Comment l\'âge est-il calculé ?',
                'answer' => 'Le calcul compte les années complètes depuis la date de naissance, puis les mois complets, puis les jours restants. Les années bissextiles et la durée variable des mois sont pris en compte.',
            ],
            [
                'question' => 'Puis-je connaître mon âge à une autre date ?',
                'answer' => 'Oui. Modifiez la deuxième date pour choisir n\'importe quel jour postérieur à la date de naissance, dans le passé ou dans le futur.',
            ],
            [
                'question' => 'Et si je suis né(e) le 29 février ?',
                'answer' => 'Les années sans 29 février, ce calculateur considère que votre anniversaire tombe le 28 février.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Date de naissance',
            'on_date' => 'Âge à cette date',
        ],
        'labels' => [
            'age' => 'Âge',
            'next_birthday' => 'Temps avant le prochain anniversaire',
            'born_on' => 'Né(e) le',
            'total_months' => 'Total de mois',
            'total_weeks' => 'Total de semaines',
            'total_days' => 'Total de jours',
            'total_hours' => 'Total d\'heures',
            'next_age' => 'Âge au prochain anniversaire',
            'date_required' => 'Saisissez les deux dates',
            'birth_after' => 'La date de naissance doit être antérieure à l\'autre date',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Calculateur d\'IMC',
        'title' => 'Calculateur d\'IMC - Indice de masse corporelle en kg ou en lb',
        'description' => 'Calculez votre indice de masse corporelle (IMC) à partir de la taille et du poids, découvrez votre catégorie et la plage de poids santé pour votre taille.',
        'faq' => [
            [
                'question' => 'Comment calcule-t-on l\'IMC ?',
                'answer' => 'L\'IMC correspond à votre poids en kilogrammes divisé par le carré de votre taille en mètres. Pour 65 kg et 1,70 m, il est de 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Quelles catégories dois-je choisir ?',
                'answer' => 'Les catégories de l\'OMS sont utilisées à l\'échelle internationale. Celles d\'Asie-Pacifique fixent le surpoids à 23 et l\'obésité à 25, car les risques pour la santé apparaissent à un IMC plus bas dans de nombreuses populations asiatiques.',
            ],
            [
                'question' => 'L\'IMC est-il fiable pour tout le monde ?',
                'answer' => 'Non. Il ne distingue pas la masse musculaire de la masse grasse, il peut donc être trompeur pour les sportifs et les personnes âgées. Il n\'est pas adapté à la grossesse, et les enfants ont besoin de courbes selon leur âge et leur sexe. Seul un médecin peut évaluer correctement votre santé.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Taille (cm)',
            'weight_kg' => 'Poids (kg)',
            'height_ft' => 'Taille (pieds)',
            'height_in' => 'Taille (pouces)',
            'weight_lb' => 'Poids (livres)',
        ],
        'labels' => [
            'bmi' => 'IMC',
            'healthy_weight' => 'Plage de poids santé',
            'for_your_height' => 'pour votre taille',
            'underweight' => 'Insuffisance pondérale',
            'healthy' => 'Poids normal',
            'overweight' => 'Surpoids',
            'obese' => 'Obésité',
            'size_required' => 'Saisissez votre taille et votre poids',
            'height_unlikely' => 'Vérifiez la taille. Elle doit être comprise entre 50 et 300 cm',
            'note' => 'Réservé aux adultes. L\'IMC est un indicateur de dépistage, pas un diagnostic.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Outil de recadrage d\'image',
        'title' => 'Recadrer une image en ligne - Outil de recadrage photo gratuit',
        'description' => 'Recadrez une image JPG, PNG ou WebP en faisant glisser un cadre, avec des ratios fixes (carré, 16:9, 4:5) ou une taille exacte en pixels. Fonctionne dans votre navigateur.',
        'faq' => [
            [
                'question' => 'Comment recadrer à une taille exacte ?',
                'answer' => 'Saisissez la largeur et la hauteur en pixels, puis faites glisser le cadre sur la partie que vous souhaitez conserver.',
            ],
            [
                'question' => 'Le recadrage réduit-il la qualité ?',
                'answer' => 'La partie conservée n\'est pas redimensionnée. Un PNG reste sans perte, tandis qu\'un JPG ou un WebP est réenregistré en haute qualité.',
            ],
            [
                'question' => 'Mon image est-elle envoyée sur un serveur ?',
                'answer' => 'Non. L\'image est recadrée dans votre navigateur et ne quitte jamais votre appareil.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Zone de recadrage : faites-la glisser ou utilisez les touches fléchées pour la déplacer',
            'unsupported' => 'Votre navigateur ne peut pas ouvrir cette image. Essayez un fichier PNG, JPG, GIF ou WebP',
            'original_size' => 'avant : :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Générateur de mot de passe',
        'title' => 'Générateur de mot de passe fort - Aléatoire et sécurisé',
        'description' => 'Générez des mots de passe aléatoires et robustes. Choisissez la longueur et l\'utilisation de majuscules, minuscules, chiffres et symboles. Créés dans votre navigateur.',
        'faq' => [
            [
                'question' => 'Quelle doit être la longueur d\'un mot de passe ?',
                'answer' => 'Utilisez au moins 12 caractères, et 16 ou plus pour les comptes importants. La longueur apporte plus de sécurité que l\'ajout de symboles.',
            ],
            [
                'question' => 'Ces mots de passe sont-ils sûrs ?',
                'answer' => 'Oui. Ils proviennent du générateur aléatoire cryptographique de votre navigateur et ne sont jamais envoyés ni stockés. Enregistrez celui que vous utilisez dans un gestionnaire de mots de passe.',
            ],
            [
                'question' => 'Que sont les caractères ambigus ?',
                'answer' => 'Des caractères faciles à confondre : I, l et 1, ainsi que O, o et 0. Excluez-les si le mot de passe doit être lu ou saisi à la main.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Activez au moins un type de caractères',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Générateur de Lorem Ipsum',
        'title' => 'Générateur de Lorem Ipsum - Faux texte',
        'description' => 'Générez du faux texte lorem ipsum par paragraphes, phrases ou mots, en texte brut ou avec des balises de paragraphe HTML.',
        'faq' => [
            [
                'question' => 'Qu\'est-ce que le lorem ipsum ?',
                'answer' => 'Du latin brouillé utilisé pour remplir une maquette avant que le vrai texte ne soit prêt. Il s\'inspire d\'une œuvre de Cicéron datant de 45 av. J.-C.',
            ],
            [
                'question' => 'Pourquoi ne pas utiliser du vrai texte ?',
                'answer' => 'Un texte lisible attire l\'attention sur son sens. Un faux texte permet de juger la mise en page, les polices et l\'espacement.',
            ],
            [
                'question' => 'Puis-je l\'obtenir en HTML ?',
                'answer' => 'Oui. Activez l\'option des balises HTML pour entourer chaque paragraphe de balises <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Comparateur de texte',
        'title' => 'Comparateur de texte - Comparer deux textes en ligne',
        'description' => 'Comparez deux textes et voyez ce qui a été ajouté, supprimé ou modifié, ligne par ligne et mot par mot. Votre texte reste dans votre navigateur.',
        'faq' => [
            [
                'question' => 'Que signifient les couleurs ?',
                'answer' => 'Les lignes rouges n\'existent que dans le texte d\'origine et les lignes vertes que dans le texte modifié. Les mots qui diffèrent à l\'intérieur d\'une ligne sont davantage mis en évidence.',
            ],
            [
                'question' => 'Puis-je ignorer les espaces ou les majuscules ?',
                'answer' => 'Oui. Activez Ignorer les espaces ou Ignorer la casse : les lignes qui ne diffèrent que sur ce point sont considérées comme identiques.',
            ],
            [
                'question' => 'Que me donne le bouton Copier ?',
                'answer' => 'Un diff unifié, le format utilisé par Git et les outils de patch, avec − pour les lignes supprimées et + pour les lignes ajoutées.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Collez la première version ici',
            'placeholder_changed' => 'Collez la seconde version ici',
            'empty' => 'Collez deux versions d\'un texte pour voir les différences.',
            'identical' => 'Les textes sont identiques',
            'added' => 'Lignes ajoutées : :count',
            'removed' => 'Lignes supprimées : :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Testeur de regex',
        'title' => 'Testeur de regex - Testez vos expressions régulières en ligne',
        'description' => 'Testez une expression régulière sur votre texte. Visualisez chaque correspondance surlignée avec sa position et ses groupes, et prévisualisez un remplacement.',
        'faq' => [
            [
                'question' => 'Quelle syntaxe de regex est utilisée ?',
                'answer' => 'JavaScript, tel qu\'exécuté par votre navigateur. La plupart des motifs fonctionnent de la même façon en PHP, Python et Java, mais certaines fonctionnalités diffèrent, comme le lookbehind et les groupes nommés.',
            ],
            [
                'question' => 'Comment utiliser les groupes dans le remplacement ?',
                'answer' => 'Écrivez $1 pour le premier groupe, $2 pour le deuxième, $<name> pour un groupe nommé et $& pour la correspondance entière.',
            ],
            [
                'question' => 'Pourquoi l\'outil indique-t-il que mon motif est trop long à exécuter ?',
                'answer' => 'Des répétitions imbriquées comme (a+)+ peuvent obliger le moteur à essayer un nombre énorme de combinaisons. Le test s\'arrête après 2 secondes pour éviter que la page ne se fige.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'ex. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Collez le texte à analyser',
            'placeholder_replacement' => 'ex. $1',
            'hint_pattern' => 'Sans barres obliques autour. Définissez les drapeaux ci-dessus.',
            'hint_replacement' => 'Facultatif. Renseignez-le pour voir le texte après remplacement.',
            'empty' => 'Saisissez un motif pour voir ses correspondances.',
            'match_count' => 'Correspondances : :count',
            'replaced' => 'Après remplacement',
            'too_slow' => 'Ce motif est trop long à exécuter. Simplifiez-le, par exemple en supprimant les répétitions imbriquées.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Minifieur HTML, CSS et JavaScript',
        'title' => 'Minifieur HTML, CSS et JS - Réduisez la taille de votre code en ligne',
        'description' => 'Supprimez les commentaires et les espaces superflus du HTML, du CSS ou du JavaScript pour accélérer le chargement des pages. Le code est traité dans votre navigateur.',
        'faq' => [
            [
                'question' => 'La minification modifie-t-elle le fonctionnement de mon code ?',
                'answer' => 'Non. Cet outil supprime uniquement les commentaires et les espaces que les navigateurs ignorent. Il ne renomme pas les variables et ne réécrit pas votre code.',
            ],
            [
                'question' => 'Puis-je rendre son aspect lisible à du code minifié ?',
                'answer' => 'Oui, utilisez l\'embellisseur de code pour rétablir les sauts de ligne et l\'indentation. Les commentaires sont définitivement perdus, alors conservez votre fichier d\'origine.',
            ],
            [
                'question' => 'Pourquoi le JavaScript obtenu est-il plus volumineux qu\'avec d\'autres minifieurs ?',
                'answer' => 'Les outils de build comme Terser raccourcissent aussi les noms de variables et réécrivent les expressions. Le gain est plus important, mais cela peut casser du code qui dépend des noms.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Ce JavaScript contient une erreur de syntaxe',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Formateur YAML',
        'title' => 'Formateur et validateur YAML - Corrigez l\'indentation en ligne',
        'description' => 'Formatez du YAML avec une indentation cohérente, vérifiez l\'absence d\'erreurs et triez les clés. Les commentaires, les guillemets et les nombres restent tels que vous les avez écrits.',
        'faq' => [
            [
                'question' => 'Mes commentaires sont-ils conservés ?',
                'answer' => 'Oui. Les commentaires restent à côté de la clé ou de la valeur à laquelle ils se rapportent. Les lignes vides sont supprimées.',
            ],
            [
                'question' => 'Le formatage modifie-t-il mes valeurs ?',
                'answer' => 'Non. Des valeurs comme 1.10, yes et 0o14 sont réécrites exactement comme saisies, et le texte entre guillemets le reste.',
            ],
            [
                'question' => 'Pourquoi YAML n\'accepte-t-il pas les tabulations ?',
                'answer' => 'La norme YAML n\'autorise que les espaces pour l\'indentation. Remplacez chaque tabulation par des espaces, puis formatez à nouveau.',
            ],
        ],
        'labels' => [
            'invalid' => 'YAML invalide',
            'comments_removed' => 'Les commentaires n\'ont pas pu être conservés dans ce fichier',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Explicateur d\'expressions cron',
        'title' => 'Explicateur d\'expressions cron - Signification et prochaines exécutions',
        'description' => 'Collez une planification cron pour voir la signification de chaque champ et les prochaines exécutions dans votre fuseau horaire.',
        'faq' => [
            [
                'question' => 'Que signifient les cinq champs ?',
                'answer' => 'De gauche à droite : minute, heure, jour du mois, mois et jour de la semaine. Un astérisque signifie toutes les valeurs.',
            ],
            [
                'question' => 'Que signifie */15 ?',
                'answer' => 'Toutes les 15 unités, à partir de la plus petite valeur. Dans le champ des minutes, cela correspond aux minutes 0, 15, 30 et 45 de chaque heure.',
            ],
            [
                'question' => 'Pourquoi ma tâche s\'exécute-t-elle des jours inattendus ?',
                'answer' => 'Si vous renseignez à la fois le jour du mois et le jour de la semaine, cron s\'exécute dès que l\'un des deux correspond, et pas seulement quand les deux correspondent.',
            ],
        ],
        'labels' => [
            'minute' => 'Minute',
            'hour' => 'Heure',
            'day' => 'Jour du mois',
            'month' => 'Mois',
            'weekday' => 'Jour de la semaine',
            'every_minute' => 'toutes les minutes',
            'every_hour' => 'toutes les heures',
            'every_day' => 'tous les jours',
            'every_month' => 'tous les mois',
            'every_weekday' => 'tous les jours de la semaine',
            'either_day' => 'S\'exécute lorsque le jour du mois ou le jour de la semaine correspond.',
            'next_runs' => 'Prochaines exécutions',
            'never' => 'Cette planification ne s\'exécute jamais, car la date n\'existe pas.',
            'five_fields' => 'Une planification cron nécessite 5 champs : ":line"',
            'seconds_field' => 'Cela ressemble à une planification avec un champ secondes. Supprimez le premier champ et utilisez 5 champs : ":line"',
            'invalid_field' => ':field : ":value" n\'est pas valide',
        ],
    ],

    'html-entities' => [
        'name' => 'Encodeur et décodeur d\'entités HTML',
        'title' => 'Encodeur et décodeur d\'entités HTML - Échapper du HTML en ligne',
        'description' => 'Transformez des caractères comme <, > et & en entités HTML pour qu\'ils s\'affichent comme du texte, ou reconvertissez des entités en caractères normaux.',
        'faq' => [
            [
                'question' => 'Quand dois-je encoder du HTML ?',
                'answer' => 'Quand vous voulez qu\'une page affiche du code ou des caractères spéciaux sous forme de texte. Sans encodage, le navigateur lit <b> comme une balise au lieu de l\'afficher.',
            ],
            [
                'question' => 'Quels caractères sont toujours encodés ?',
                'answer' => 'Les cinq qui ont une signification en HTML : &, <, >, " et \'. Activez l\'option pour encoder aussi les accents, symboles et emoji.',
            ],
            [
                'question' => 'L\'encodage rend-il sûre la saisie des utilisateurs ?',
                'answer' => 'C\'est sûr pour le texte entre les balises et dans les attributs entre guillemets. Ce n\'est pas suffisant dans les scripts, les styles ou les liens : utilisez alors l\'échappement propre à votre framework.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Supprimer les lignes en double',
        'title' => 'Supprimer les lignes en double en ligne - Nettoyer une liste',
        'description' => 'Supprimez les lignes répétées d\'une liste et conservez la première de chaque, dans l\'ordre d\'origine. Utile pour les e-mails, mots-clés et journaux.',
        'faq' => [
            [
                'question' => 'Quelle occurrence d\'une ligne est conservée ?',
                'answer' => 'La première. Les autres lignes restent dans le même ordre.',
            ],
            [
                'question' => 'Pourquoi deux lignes qui semblent identiques sont-elles toutes deux conservées ?',
                'answer' => 'Elles peuvent différer par les majuscules ou les espaces. Activez Ignorer la casse et Supprimer les espaces en début et fin de ligne pour les considérer comme identiques.',
            ],
            [
                'question' => 'Y a-t-il une limite de taille ?',
                'answer' => 'Il n\'y a pas de limite fixe. Les listes de centaines de milliers de lignes fonctionnent sur la plupart des ordinateurs, car tout s\'exécute dans votre navigateur.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Trier les lignes',
        'title' => 'Trier des lignes par ordre alphabétique en ligne - A à Z, longueur, aléatoire',
        'description' => 'Classez une liste par ordre alphabétique, inversez-la, triez-la par longueur de ligne ou mélangez-la au hasard.',
        'faq' => [
            [
                'question' => 'Comment les nombres sont-ils triés ?',
                'answer' => 'Avec Trier les nombres par valeur activé, "item 2" vient avant "item 10". Désactivez l\'option pour comparer chiffre par chiffre.',
            ],
            [
                'question' => 'Comment les lettres accentuées sont-elles triées ?',
                'answer' => 'Selon l\'alphabet de la langue dans laquelle vous consultez ce site, de sorte que des lettres comme é ou ñ soient placées là où un lecteur natif les attend.',
            ],
            [
                'question' => 'Puis-je mélanger une liste plusieurs fois ?',
                'answer' => 'Oui. Choisissez un autre ordre puis Mélangez à nouveau, ou modifiez le texte, pour obtenir un nouvel ordre aléatoire.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Générateur de texte fantaisie',
        'title' => 'Générateur de texte fantaisie - Polices à copier-coller',
        'description' => 'Transformez du texte simple en gras, italique, script, gothique et autres styles à copier dans vos bios de réseaux sociaux, publications et discussions.',
        'faq' => [
            [
                'question' => 'Ce sont de vraies polices ?',
                'answer' => 'Non. Ce sont des caractères Unicode spéciaux qui ressemblent à des lettres stylisées, ils gardent donc leur apparence où que vous les colliez.',
            ],
            [
                'question' => 'Pourquoi vois-je des cases vides ?',
                'answer' => 'L\'appareil ou l\'application n\'a pas de police contenant ces caractères. Essayez un autre style : le gras et l\'italique fonctionnent dans le plus d\'endroits.',
            ],
            [
                'question' => 'Y a-t-il des inconvénients ?',
                'answer' => 'Les lecteurs d\'écran peuvent ignorer ces lettres ou les lire une par une, et la recherche ne les trouve pas toujours. Utilisez-les pour la décoration, pas pour des informations importantes.',
            ],
        ],
        'labels' => [
            'bold' => 'Gras',
            'italic' => 'Italique',
            'bold_italic' => 'Gras italique',
            'sans_bold' => 'Gras moderne',
            'sans_italic' => 'Italique moderne',
            'script' => 'Script',
            'bold_script' => 'Script gras',
            'gothic' => 'Gothique',
            'double_struck' => 'Double barre',
            'monospace' => 'Machine à écrire',
            'circled' => 'Cercles',
            'squared' => 'Carrés',
            'wide' => 'Large',
            'strikethrough' => 'Barré',
            'underline' => 'Souligné',
            'upside_down' => 'À l\'envers',
            'copy' => 'Copier',
            'copied' => 'Copié !',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Générateur de favicon',
        'title' => 'Générateur de favicon - Créez un favicon.ico et des icônes d\'application à partir d\'une image',
        'description' => 'Transformez un logo ou une photo en favicon.ico et en toutes les tailles d\'icônes dont un site web a besoin, avec le code HTML pour les ajouter.',
        'faq' => [
            [
                'question' => 'Que contient le téléchargement ?',
                'answer' => 'Un ZIP avec favicon.ico (16, 32 et 48 pixels), des icônes PNG de 16 à 512 pixels, une icône Apple Touch, un manifeste web et le code HTML.',
            ],
            [
                'question' => 'Quelle image utiliser au départ ?',
                'answer' => 'Une image carrée d\'au moins 512 × 512 pixels, avec une forme simple. Les petits détails et les longs textes disparaissent à 16 pixels.',
            ],
            [
                'question' => 'Pourquoi mon ancien favicon s\'affiche-t-il encore ?',
                'answer' => 'Les navigateurs conservent les favicons très longtemps. Ouvrez la page dans une fenêtre privée ou videz le cache pour voir le nouveau.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Ce fichier n\'a pas pu être lu comme une image',
            'small_image' => 'Cette image ne fait que :size pixels. Les icônes plus grandes risquent d\'être floues ; utilisez au moins 512 × 512 si possible.',
            'html_heading' => 'Ajoutez ceci dans la balise <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Roue aléatoire',
        'title' => 'Roue aléatoire - Faites tourner la roue pour tirer un nom au sort',
        'description' => 'Ajoutez des noms ou des choix, faites tourner la roue et laissez-la en choisir un au hasard. Pour les concours, la classe, les jeux et les décisions.',
        'faq' => [
            [
                'question' => 'La roue est-elle équitable ?',
                'answer' => 'Oui. Chaque entrée a les mêmes chances à chaque tour. Le gagnant est choisi par le générateur aléatoire sécurisé de votre navigateur avant que la roue ne commence à tourner.',
            ],
            [
                'question' => 'Puis-je donner plus de chances à une entrée ?',
                'answer' => 'Oui. Ajoutez-la sur plusieurs lignes : chaque ligne a sa propre part.',
            ],
            [
                'question' => 'Comment tirer plusieurs gagnants différents ?',
                'answer' => 'Activez « Retirer le gagnant après chaque tirage » pour que personne ne puisse gagner deux fois.',
            ],
        ],
        'labels' => [
            'entry' => 'Option :number',
            'entries' => 'Participants (un par ligne)',
            'spin' => 'Lancer',
            'winner' => 'Le gagnant est',
            'history' => 'Résultats précédents',
            'need_two' => 'Ajoutez au moins deux participants pour lancer la roue.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Convertisseur de fuseaux horaires',
        'title' => 'Convertisseur de fuseaux horaires - Comparez l\'heure dans le monde entier',
        'description' => 'Convertissez une date et une heure vers un autre fuseau horaire et découvrez l\'heure qu\'il est dans les grandes villes. L\'heure d\'été est prise en compte.',
        'faq' => [
            [
                'question' => 'L\'heure d\'été est-elle prise en compte ?',
                'answer' => 'Oui. Le convertisseur utilise les règles en vigueur dans chaque ville à la date que vous choisissez, et non celles d\'aujourd\'hui.',
            ],
            [
                'question' => 'Qu\'est-ce que l\'UTC ?',
                'answer' => 'Le temps universel coordonné, la norme à partir de laquelle tous les fuseaux horaires sont mesurés. UTC+7 signifie 7 heures d\'avance sur l\'UTC.',
            ],
            [
                'question' => 'Ma ville ne figure pas dans la liste. Que dois-je choisir ?',
                'answer' => 'Choisissez une ville située dans le même fuseau horaire. Pour la plupart des pays, la capitale ou la plus grande ville convient très bien.',
            ],
        ],
        'fields' => [
            'date' => 'Date',
            'time' => 'Heure',
        ],
        'labels' => [
            'difference' => 'Décalage horaire',
            'ahead' => 'À :city, il est :hours de plus',
            'behind' => 'À :city, il est :hours de moins',
            'same_time' => 'Même heure',
            'skipped' => 'Les horloges avancent à ce moment précis, donc cette heure n\'existe pas dans le premier fuseau horaire. La prochaine heure valide a été utilisée.',
            'date_required' => 'Saisissez une date et une heure',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Calculatrice de TVA',
        'title' => 'Calculatrice de TVA - Ajouter ou retirer la TVA et la GST',
        'description' => 'Ajoutez la TVA à un prix, ou retrouvez le prix hors taxe et le montant de la taxe dans un prix TTC. Fonctionne avec n\'importe quel taux, y compris la GST et la taxe de vente.',
        'faq' => [
            [
                'question' => 'Comment retirer la TVA d\'un prix ?',
                'answer' => 'Divisez le prix par 1 plus le taux. Avec 20 % de TVA, 120 ÷ 1,20 = 100, donc la TVA est de 20.',
            ],
            [
                'question' => 'Pourquoi ne puis-je pas simplement soustraire 20 % du total ?',
                'answer' => 'Parce que la TVA représente 20 % du prix hors taxe, et non du total. 20 % de 120 font 24, mais la TVA incluse n\'est que de 20.',
            ],
            [
                'question' => 'Quel taux dois-je utiliser ?',
                'answer' => 'Les taux dépendent du pays et du produit. Vérifiez le taux en vigueur auprès de votre administration fiscale.',
            ],
        ],
        'fields' => [
            'price' => 'Prix',
            'vat_rate' => 'Taux de TVA',
        ],
        'labels' => [
            'net' => 'Prix HT',
            'vat' => 'TVA',
            'gross' => 'Prix TTC',
            'price_required' => 'Saisissez un prix',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Calculatrice de salaire au Vietnam',
        'title' => 'Calculateur de salaire brut en net au Vietnam 2027',
        'description' => 'Convertissez un salaire vietnamien du brut au net ou du net au brut, avec les taux de cotisation 2027, les déductions familiales et l\'impôt sur le revenu.',
        'faq' => [
            [
                'question' => 'Comment le salaire net est-il calculé au Vietnam ?',
                'answer' => 'Le salaire net correspond au salaire brut moins les cotisations sociales obligatoires (10,5 %) et l\'impôt sur le revenu. L\'impôt est calculé sur ce qui reste après déduction des cotisations et des abattements familiaux.',
            ],
            [
                'question' => 'Quelles sont les déductions familiales ?',
                'answer' => '15,5 millions de VND par mois pour vous-même et 6,2 millions de VND pour chaque personne à charge déclarée.',
            ],
            [
                'question' => 'Qu\'est-ce que le salaire de cotisation ?',
                'answer' => 'Le salaire que votre entreprise déclare pour la sécurité sociale. S\'il est inférieur à votre salaire brut, saisissez-le. Laissez 0 pour utiliser le salaire complet.',
            ],
        ],
        'fields' => [
            'salary' => 'Salaire mensuel (VND)',
            'dependents' => 'Nombre de personnes à charge',
            'insurance_salary' => 'Salaire de cotisation (VND, 0 = salaire complet)',
        ],
        'labels' => [
            'gross' => 'Salaire brut',
            'net' => 'Salaire net',
            'insurance' => 'Cotisations',
            'social' => 'Assurance sociale',
            'health' => 'Assurance maladie',
            'unemployment' => 'Assurance chômage',
            'income' => 'Revenu avant impôt',
            'personal_deduction' => 'Déduction personnelle',
            'dependents_deduction' => 'Déduction pour personnes à charge',
            'taxable' => 'Revenu imposable',
            'tax' => 'Impôt sur le revenu',
            'note' => 'Estimation pour les résidents fiscaux ayant un contrat de travail de 3 mois ou plus, selon les règles applicables à partir du 1er janvier 2027. Les indemnités exonérées d\'impôt ne sont pas incluses.',
            'salary_required' => 'Saisissez un salaire',
            'salary_too_high' => 'Ce salaire est trop élevé pour être calculé',
            'insurance_too_high' => 'Le salaire de cotisation est trop élevé par rapport à ce salaire',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Calculateur de pourboire',
        'title' => 'Calculateur de pourboire - Partagez l\'addition avec le pourboire',
        'description' => 'Calculez le pourboire sur une addition et la part de chaque personne lorsque vous la partagez.',
        'faq' => [
            [
                'question' => 'Combien dois-je laisser de pourboire ?',
                'answer' => 'Cela dépend du pays. Aux États-Unis, 15 % à 20 % est l\'usage au restaurant, alors que dans beaucoup d\'autres pays le service est compris ou une petite somme suffit.',
            ],
            [
                'question' => 'Dois-je calculer le pourboire avant ou après les taxes ?',
                'answer' => 'Les deux conviennent. Le montant avant taxes est le choix traditionnel et donne un pourboire un peu plus bas.',
            ],
            [
                'question' => 'À quoi sert l\'arrondi supérieur ?',
                'answer' => 'Chaque part est arrondie au montant entier supérieur, et la différence est ajoutée au pourboire.',
            ],
        ],
        'fields' => [
            'bill' => 'Addition',
            'tip_percent' => 'Pourboire',
            'people' => 'Nombre de personnes',
        ],
        'labels' => [
            'per_person' => 'Chaque personne paie',
            'tip' => 'Pourboire',
            'bill' => 'Addition',
            'total' => 'Total avec pourboire',
            'people' => 'Personnes',
            'tip_per_person' => 'Pourboire par personne',
            'bill_required' => 'Saisissez le montant de l\'addition',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Calculateur de moyenne (GPA)',
        'title' => 'Calculateur de GPA - Moyenne pondérée par crédits',
        'description' => 'Calculez votre moyenne à partir de notes en lettres sur l\'échelle de 4,0, ou une moyenne pondérée de notes chiffrées sur n\'importe quelle échelle.',
        'faq' => [
            [
                'question' => 'Comment calcule-t-on un GPA ?',
                'answer' => 'Multipliez les points de chaque note par les crédits du cours, additionnez les résultats, puis divisez par le total des crédits.',
            ],
            [
                'question' => 'Combien de points vaut chaque lettre ?',
                'answer' => 'A vaut 4, B vaut 3, C vaut 2, D vaut 1 et F vaut 0. Un plus ajoute 0,3 et un moins retire 0,3, mais A+ compte aussi pour 4.',
            ],
            [
                'question' => 'Puis-je l\'utiliser pour des notes sur 10, 20 ou 100 ?',
                'answer' => 'Oui. Choisissez les notes chiffrées et saisissez toutes les notes sur la même échelle. Le résultat est lui aussi sur cette échelle.',
            ],
        ],
        'labels' => [
            'course' => 'Cours',
            'credits' => 'Crédits',
            'grade' => 'Note',
            'add' => 'Ajouter un cours',
            'remove' => 'Supprimer le cours',
            'gpa' => 'GPA',
            'average' => 'Moyenne',
            'total_credits' => 'Total des crédits',
            'empty' => 'Choisissez une note pour au moins un cours.',
        ],
    ],

    'online-timer' => [
        'name' => 'Minuteur en ligne',
        'title' => 'Minuteur en ligne, chronomètre et Pomodoro - Gratuit avec son',
        'description' => 'Un minuteur avec compte à rebours et sonnerie, un chronomètre avec tours et un minuteur Pomodoro pour travailler en concentration, le tout sur une seule page.',
        'faq' => [
            [
                'question' => 'Le minuteur continue-t-il de tourner dans un autre onglet ?',
                'answer' => 'Oui. Il continue de compter et sonne même si vous utilisez d\'autres onglets, et le temps restant s\'affiche dans le titre de l\'onglet. Ne fermez pas l\'onglet et ne mettez pas l\'ordinateur en veille.',
            ],
            [
                'question' => 'Pourquoi n\'entends-je aucun son ?',
                'answer' => 'Vérifiez que le son est activé, que l\'onglet n\'est pas muet et que le volume est monté. Sur téléphone, désactivez aussi le mode silencieux.',
            ],
            [
                'question' => 'Qu\'est-ce que la technique Pomodoro ?',
                'answer' => 'Vous travaillez 25 minutes, puis vous faites une pause de 5 minutes. Après quatre sessions, vous prenez une pause plus longue de 15 minutes.',
            ],
        ],
        'labels' => [
            'hours' => 'Heures',
            'minutes' => 'Minutes',
            'seconds' => 'Secondes',
            'minutes_short' => 'min',
            'start' => 'Démarrer',
            'pause' => 'Pause',
            'lap' => 'Tour',
            'skip' => 'Passer',
            'finished' => 'Le temps est écoulé !',
            'focus' => 'Concentration',
            'short_break' => 'Pause courte',
            'long_break' => 'Pause longue',
            'sessions' => 'Sessions terminées',
            'lap_time' => 'Temps au tour',
            'total_time' => 'Temps total',
        ],
    ],
];
