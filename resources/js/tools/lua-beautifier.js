import init, { Config, formatCode, IndentType, OutputVerification, QuoteStyle } from '@johnnymorganz/stylua/web';
import wasmUrl from '@johnnymorganz/stylua/stylua_lib_bg.wasm?url';

/** StyLua (compiled to WebAssembly) is loaded the first time the tool runs. */
let ready = null;

const QUOTES = { double: QuoteStyle.AutoPreferDouble, single: QuoteStyle.AutoPreferSingle };

export async function transform(input, { indent, quotes }, { t }) {
    ready ??= init({ module_or_path: wasmUrl });
    await ready;

    // formatCode takes ownership of the config and frees it.
    const config = Config.new();

    config.indent_type = indent === 'tab' ? IndentType.Tabs : IndentType.Spaces;
    config.indent_width = indent === 'tab' ? 4 : Number(indent);
    config.quote_style = QUOTES[quotes] ?? QuoteStyle.AutoPreferDouble;

    try {
        return formatCode(input, config, null, OutputVerification.None).trimEnd();
    } catch (error) {
        // StyLua reports "error parsing:" followed by one "- message (line:col to line:col)" per problem.
        const first = String(error?.message ?? error).split('\n').find((line) => line.trim().startsWith('-')) ?? String(error);
        const match = /^\s*-\s*(.*?)\s*\((\d+):(\d+) to [^)]*\)/.exec(first);
        const message = match ? `${match[1]} (${t('location', { line: match[2], column: match[3] })})` : first.replace(/^\s*-\s*/, '');

        throw new Error(`${t('invalid')}: ${message}`);
    }
}

export function extension() {
    return 'lua';
}
