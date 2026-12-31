/**
 * Grade point average weighted by credits, from US letter grades on the 4.0
 * scale or from number grades on any scale.
 */
export const POINTS = { 'A+': 4, A: 4, 'A-': 3.7, 'B+': 3.3, B: 3, 'B-': 2.7, 'C+': 2.3, C: 2, 'C-': 1.7, 'D+': 1.3, D: 1, 'D-': 0.7, F: 0 };

/** A typed number, or null when the field is empty, invalid or negative. */
function numberOf(value) {
    const number = parseFloat(String(value ?? '').replace(',', '.'));

    return Number.isFinite(number) && number >= 0 ? number : null;
}

/**
 * Courses without credits or a grade are left out.
 *
 * @returns {{ average: number | null, credits: number }}
 */
export function average(courses, byLetter) {
    const graded = courses
        .map((course) => ({ credits: numberOf(course.credits), points: byLetter ? (POINTS[course.letter] ?? null) : numberOf(course.number) }))
        .filter(({ credits, points }) => credits > 0 && points !== null);
    const credits = graded.reduce((sum, course) => sum + course.credits, 0);

    return { credits, average: credits > 0 ? graded.reduce((sum, course) => sum + course.credits * course.points, 0) / credits : null };
}

export function createTool({ options, locale }) {
    let lastId = 0;
    const course = (credits = 3, letter = '') => ({ id: ++lastId, name: '', credits, letter, number: '' });
    const format = new Intl.NumberFormat(locale, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    const creditFormat = new Intl.NumberFormat(locale, { maximumFractionDigits: 2 });

    return {
        letters: Object.keys(POINTS),
        courses: [course(), course(), course(), course()],

        get byLetter() {
            return options.grade_type !== 'number_grades';
        },

        get result() {
            return average(this.courses, this.byLetter);
        },

        get averageText() {
            return this.result.average === null ? '—' : format.format(this.result.average);
        },

        get creditsText() {
            return creditFormat.format(this.result.credits);
        },

        add() {
            this.courses.push(course());
        },

        remove(id) {
            this.courses = this.courses.filter((item) => item.id !== id);
        },

        reset() {
            this.courses = [course(), course(), course(), course()];
        },
    };
}
