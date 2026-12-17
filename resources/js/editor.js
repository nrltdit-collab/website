/**
 * HugeRTE rich-text editor for content fields.
 *
 * Loaded only on the settings and blog screens. Values round-trip through
 * the plain textarea so the existing validation, sanitizing and storage
 * pipeline is unchanged.
 *
 * Two modes:
 * - default (inline): bold/italic/underline/links for settings fields
 * - data-hugerte-mode="full": paragraphs, headings, lists for blog bodies
 */
import 'hugerte';
import 'hugerte/icons/default/icons.min.js';
import 'hugerte/models/dom/model.min.js';
import 'hugerte/themes/silver/theme.min.js';
import 'hugerte/plugins/link';
import 'hugerte/plugins/lists';
import 'hugerte/skins/ui/oxide/skin.min.css';

const root = window.hugerte;

const baseConfig = {
    menubar: false,
    branding: false,
    statusbar: false,
    skin: false,
    content_css: false,
    content_style:
        'body { font-family: Inter, sans-serif; font-size: 13px; line-height: 1.7; color: #0f172a; padding: 8px; } a { color: #3730a3; text-decoration: underline; } h2 { font-size: 18px; margin: 14px 0 6px; } h3 { font-size: 15px; margin: 12px 0 4px; } ul, ol { padding-left: 22px; margin: 8px 0; }',
    convert_urls: false,
    setup: (editor) => {
        editor.on('change keyup input', () => {
            editor.save();
        });
    },
};

const inlineConfig = {
    height: 280,
    toolbar: 'undo redo | bold italic underline strikethrough | link removeformat',
    valid_elements: 'br,b,strong,i,em,u,s,a[href|target]',
    forced_root_block: false,
};

const fullConfig = {
    height: 420,
    toolbar: 'blocks | bold italic underline strikethrough | bullist numlist blockquote | link removeformat',
    valid_elements: 'p,br,b,strong,i,em,u,s,a[href|target],ul,ol,li,h2,h3,h4,blockquote',
};

if (root && typeof root.init === 'function') {
    document.querySelectorAll('textarea.hugerte-field').forEach((el) => {
        const full = el.dataset.hugerteMode === 'full';

        root.init({
            ...baseConfig,
            ...(full ? fullConfig : inlineConfig),
            target: el,
        });
    });

    // Keep the underlying textareas in sync before the form posts.
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', () => {
            root.triggerSave();
        });
    });
}
