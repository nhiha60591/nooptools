/**
 * Split "getUserByID", "user_profile" or "HTTP response" into words.
 */
function words(line) {
    return line
        .replace(/([\p{Ll}\p{N}])(\p{Lu})/gu, '$1 $2')
        .replace(/(\p{Lu}+)(\p{Lu}\p{Ll})/gu, '$1 $2')
        .split(/[^\p{L}\p{N}]+/u)
        .filter(Boolean);
}

const capitalize = (word) => word.charAt(0).toLocaleUpperCase() + word.slice(1).toLocaleLowerCase();

const CONVERTERS = {
    camel: (parts) => parts.map((word, index) => (index === 0 ? word.toLocaleLowerCase() : capitalize(word))).join(''),
    pascal: (parts) => parts.map(capitalize).join(''),
    snake: (parts) => parts.map((word) => word.toLocaleLowerCase()).join('_'),
    kebab: (parts) => parts.map((word) => word.toLocaleLowerCase()).join('-'),
    constant: (parts) => parts.map((word) => word.toLocaleUpperCase()).join('_'),
    title: (parts) => parts.map(capitalize).join(' '),
    sentence: (parts) => parts.map((word, index) => (index === 0 ? capitalize(word) : word.toLocaleLowerCase())).join(' '),
};

export function transform(input, { case: targetCase }) {
    return input
        .split('\n')
        .map((line) => {
            if (targetCase === 'lower') {
                return line.toLocaleLowerCase();
            }

            if (targetCase === 'upper') {
                return line.toLocaleUpperCase();
            }

            return (CONVERTERS[targetCase] ?? CONVERTERS.camel)(words(line));
        })
        .join('\n');
}
