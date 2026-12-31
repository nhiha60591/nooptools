/**
 * Myers' O(ND) difference between two lists, as a shortest list of steps.
 */

/** Most edits searched for; beyond this the differing middle is reported as fully replaced, to bound memory. */
const MAX_EDITS = 3000;

/**
 * @template T
 * @param {T[]} before
 * @param {T[]} after
 * @param {(item: T) => unknown} key  Items with the same key count as equal.
 * @returns {Array<{ type: 'same'|'removed'|'added', before?: T, after?: T }>}
 */
export function diff(before, after, key = (item) => item) {
    const a = before.map(key);
    const b = after.map(key);
    let start = 0;
    let [endA, endB] = [a.length, b.length];

    while (start < endA && start < endB && a[start] === b[start]) {
        start++;
    }

    while (endA > start && endB > start && a[endA - 1] === b[endB - 1]) {
        endA--;
        endB--;
    }

    const same = (x, y) => ({ type: 'same', before: before[x], after: after[y] });
    const steps = [];

    for (let index = 0; index < start; index++) {
        steps.push(same(index, index));
    }

    for (const [type, x, y] of middle(a.slice(start, endA), b.slice(start, endB))) {
        if (type === 'same') {
            steps.push(same(start + x, start + y));
        } else {
            steps.push(type === 'removed' ? { type, before: before[start + x] } : { type, after: after[start + y] });
        }
    }

    for (let index = 0; endA + index < a.length; index++) {
        steps.push(same(endA + index, endB + index));
    }

    return steps;
}

/** @returns {Array<['same'|'removed'|'added', number, number]>} */
function middle(a, b) {
    const replaced = () => [...a.map((_, x) => ['removed', x, 0]), ...b.map((_, y) => ['added', a.length, y])];

    if (a.length === 0 || b.length === 0) {
        return replaced();
    }

    const limit = Math.min(a.length + b.length, MAX_EDITS);
    const offset = limit + 1;
    const furthest = new Int32Array(2 * limit + 3);
    const trace = [];

    for (let edits = 0; edits <= limit; edits++) {
        trace.push(furthest.slice(offset - edits - 1, offset + edits + 2));

        for (let k = -edits; k <= edits; k += 2) {
            const down = k === -edits || (k !== edits && furthest[offset + k - 1] < furthest[offset + k + 1]);
            let x = down ? furthest[offset + k + 1] : furthest[offset + k - 1] + 1;

            while (x < a.length && x - k < b.length && a[x] === b[x - k]) {
                x++;
            }

            furthest[offset + k] = x;

            if (x >= a.length && x - k >= b.length) {
                return backtrack(trace, a.length, b.length);
            }
        }
    }

    return replaced();
}

function backtrack(trace, x, y) {
    const steps = [];

    for (let edits = trace.length - 1; edits >= 0; edits--) {
        const at = (k) => trace[edits][k + edits + 1];
        const k = x - y;
        const down = k === -edits || (k !== edits && at(k - 1) < at(k + 1));
        const previousX = edits === 0 ? 0 : at(down ? k + 1 : k - 1);
        const previousY = edits === 0 ? 0 : previousX - (down ? k + 1 : k - 1);

        while (x > previousX && y > previousY) {
            steps.push(['same', --x, --y]);
        }

        if (edits > 0) {
            steps.push(down ? ['added', x, --y] : ['removed', --x, y]);
        }
    }

    return steps.reverse();
}
