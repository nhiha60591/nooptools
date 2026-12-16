import { ADJECTIVES, NOUNS, randomInt, VERBS } from '../lib/words.js';

/** Common French and Spanish words with their English meaning. */
const FRENCH = [
    ['maison', 'house'], ['chat', 'cat'], ['chien', 'dog'], ['livre', 'book'], ['pomme', 'apple'], ['soleil', 'sun'], ['lune', 'moon'], ['étoile', 'star'],
    ['fleur', 'flower'], ['arbre', 'tree'], ['eau', 'water'], ['pain', 'bread'], ['fromage', 'cheese'], ['ville', 'city'], ['voiture', 'car'], ['école', 'school'],
    ['ami', 'friend'], ['famille', 'family'], ['travail', 'work'], ['temps', 'time / weather'], ['jour', 'day'], ['nuit', 'night'], ['mer', 'sea'], ['montagne', 'mountain'],
    ['rouge', 'red'], ['bleu', 'blue'], ['vert', 'green'], ['heureux', 'happy'], ['petit', 'small'], ['grand', 'big / tall'], ['beau', 'beautiful'], ['nouveau', 'new'],
    ['manger', 'to eat'], ['boire', 'to drink'], ['parler', 'to speak'], ['aimer', 'to love / to like'], ['aller', 'to go'], ['venir', 'to come'], ['voir', 'to see'], ['dormir', 'to sleep'],
    ['bonjour', 'hello'], ['merci', 'thank you'], ['toujours', 'always'], ['jamais', 'never'], ['aujourd\'hui', 'today'], ['demain', 'tomorrow'], ['hier', 'yesterday'], ['beaucoup', 'a lot'],
    ['fenêtre', 'window'], ['porte', 'door'], ['cuisine', 'kitchen'], ['jardin', 'garden'], ['musique', 'music'], ['oiseau', 'bird'], ['nuage', 'cloud'], ['pluie', 'rain'],
    ['neige', 'snow'], ['cœur', 'heart'], ['rêve', 'dream'], ['voyage', 'trip / journey'],
];

const SPANISH = [
    ['casa', 'house'], ['gato', 'cat'], ['perro', 'dog'], ['libro', 'book'], ['manzana', 'apple'], ['sol', 'sun'], ['luna', 'moon'], ['estrella', 'star'],
    ['flor', 'flower'], ['árbol', 'tree'], ['agua', 'water'], ['pan', 'bread'], ['queso', 'cheese'], ['ciudad', 'city'], ['coche', 'car'], ['escuela', 'school'],
    ['amigo', 'friend'], ['familia', 'family'], ['trabajo', 'work'], ['tiempo', 'time / weather'], ['día', 'day'], ['noche', 'night'], ['mar', 'sea'], ['montaña', 'mountain'],
    ['rojo', 'red'], ['azul', 'blue'], ['verde', 'green'], ['feliz', 'happy'], ['pequeño', 'small'], ['grande', 'big'], ['bonito', 'pretty'], ['nuevo', 'new'],
    ['comer', 'to eat'], ['beber', 'to drink'], ['hablar', 'to speak'], ['amar', 'to love'], ['ir', 'to go'], ['venir', 'to come'], ['ver', 'to see'], ['dormir', 'to sleep'],
    ['hola', 'hello'], ['gracias', 'thank you'], ['siempre', 'always'], ['nunca', 'never'], ['hoy', 'today'], ['mañana', 'tomorrow / morning'], ['ayer', 'yesterday'], ['mucho', 'a lot'],
    ['ventana', 'window'], ['puerta', 'door'], ['cocina', 'kitchen'], ['jardín', 'garden'], ['música', 'music'], ['pájaro', 'bird'], ['nube', 'cloud'], ['lluvia', 'rain'],
    ['nieve', 'snow'], ['corazón', 'heart'], ['sueño', 'dream / sleep'], ['viaje', 'trip'],
];

const LISTS = {
    noun: NOUNS,
    adjective: ADJECTIVES,
    verb: VERBS,
    french: FRENCH.map(([word, meaning]) => `${word} (${meaning})`),
    spanish: SPANISH.map(([word, meaning]) => `${word} (${meaning})`),
};

export function transform(input, { word_type: type, count }) {
    const pool = [...(LISTS[type] ?? NOUNS)];
    const total = Math.min(Math.max(Number(count) || 1, 1), Math.min(100, pool.length));

    return Array.from({ length: total }, () => pool.splice(randomInt(pool.length), 1)[0]).join('\n');
}
