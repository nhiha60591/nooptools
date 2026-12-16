import { pick, randomInt } from '../lib/words.js';

/** Common Japanese family and given names, in kanji with their romaji reading. */
const FAMILY = [
    ['佐藤', 'Sato'], ['鈴木', 'Suzuki'], ['高橋', 'Takahashi'], ['田中', 'Tanaka'], ['渡辺', 'Watanabe'], ['伊藤', 'Ito'], ['山本', 'Yamamoto'], ['中村', 'Nakamura'],
    ['小林', 'Kobayashi'], ['加藤', 'Kato'], ['吉田', 'Yoshida'], ['山田', 'Yamada'], ['佐々木', 'Sasaki'], ['山口', 'Yamaguchi'], ['松本', 'Matsumoto'], ['井上', 'Inoue'],
    ['木村', 'Kimura'], ['林', 'Hayashi'], ['清水', 'Shimizu'], ['斎藤', 'Saito'], ['森', 'Mori'], ['池田', 'Ikeda'], ['橋本', 'Hashimoto'], ['阿部', 'Abe'],
    ['石川', 'Ishikawa'], ['小川', 'Ogawa'], ['藤田', 'Fujita'], ['岡田', 'Okada'], ['後藤', 'Goto'], ['長谷川', 'Hasegawa'],
];

const MALE = [
    ['陽翔', 'Haruto'], ['湊', 'Minato'], ['蒼太', 'Sota'], ['悠斗', 'Yuto'], ['蓮', 'Ren'], ['陸', 'Riku'], ['陽向', 'Hinata'], ['海斗', 'Kaito'],
    ['拓海', 'Takumi'], ['健太', 'Kenta'], ['大輝', 'Daiki'], ['翔太', 'Shota'], ['涼太', 'Ryota'], ['一輝', 'Kazuki'], ['健二', 'Kenji'], ['明', 'Akira'],
    ['浩', 'Hiroshi'], ['大和', 'Yamato'], ['樹', 'Itsuki'], ['颯太', 'Sota'],
];

const FEMALE = [
    ['陽葵', 'Himari'], ['芽依', 'Mei'], ['結衣', 'Yui'], ['桜', 'Sakura'], ['葵', 'Aoi'], ['凛', 'Rin'], ['花', 'Hana'], ['結菜', 'Yuna'],
    ['澪', 'Mio'], ['咲希', 'Saki'], ['遥', 'Haruka'], ['彩花', 'Ayaka'], ['美咲', 'Misaki'], ['七海', 'Nanami'], ['恵美', 'Emi'], ['彩', 'Aya'],
    ['美優', 'Miyu'], ['灯', 'Akari'], ['紬', 'Tsumugi'], ['杏', 'An'],
];

export function transform(input, { gender, count }) {
    const total = Math.min(Math.max(Number(count) || 1, 1), 100);

    return Array.from({ length: total }, () => {
        const pool = gender === 'male' ? MALE : gender === 'female' ? FEMALE : randomInt(2) ? MALE : FEMALE;
        const [familyKanji, familyRomaji] = pick(FAMILY);
        const [givenKanji, givenRomaji] = pick(pool);

        return `${familyKanji} ${givenKanji} (${givenRomaji} ${familyRomaji})`;
    }).join('\n');
}
