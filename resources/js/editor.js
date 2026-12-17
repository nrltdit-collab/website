/**
 * HugeRTE rich-text editor for long-form settings fields.
 *
 * Loaded only on the settings screens (see dashboard/settings-group.blade.php).
 * Values round-trip through the plain textarea so the existing settings
 * pipeline (validation, sanitizing, storage) is unchanged.
 */
import 'hugerte';
import 'hugerte/icons/default/icons.min.js';
import 'hugerte/models/dom/model.min.js';
import 'hugerte/themes/silver/theme.min.js';
import 'hugerte/skins/ui/oxide/skin.min.css';

const root = window.hugerte;

if (root && typeof root.init === 'function') {
    root.init({
        selector: 'textarea.hugerte-field',
        menubar: false,
        branding: false,
        statusbar: false,
        height: 280,
        skin: false,
        content_css: false,
        content_style:
            'body { font-family: Inter, sans-serif; font-size: 13px; line-height: 1.7; color: #0f172a; padding: 8px; } a { color: #3730a3; text-decoration: underline; }',
        toolbar: 'undo redo | bold italic underline strikethrough | link removeformat',
        valid_elements: 'br,b,strong,i,em,u,s,a[href|target]',
        forced_root_block: false,
        convert_urls: false,
        setup: (editor) => {
            editor.on('change keyup input', () => {
                editor.save();
            });
        },
    });

    // Keep the underlying textareas in sync before the form posts.
    document.querySelectorAll('form').forEach((form) => {
        form.addEventListener('submit', () => {
            root.triggerSave();
        });
    });
}
