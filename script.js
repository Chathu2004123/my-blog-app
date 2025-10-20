/* script.js
 * Simple client-side utilities:
 * - simpleMarkdownToHtml: a tiny Markdown-like renderer for preview
 *   (supports headings #, bold **, italics *, code blocks ``` and inline `, lists -, and paragraphs)
 *
 * Keep this small — for production consider using a library like marked.js
 */

/**
 * Convert a basic Markdown-like text into HTML for preview.
 * This is intentionally simple and escapes HTML for safety.
 */
function escapeHtml(str) {
    return str.replace(/[&<>"']/g, function (m) {
        return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]);
    });
}

function simpleMarkdownToHtml(text) {
    if (!text) return '';
    // Escape HTML
    text = escapeHtml(text);

    // Code block (``` ... ```)
    text = text.replace(/```([\s\S]*?)```/g, function(_, code) {
        return '<pre><code>' + code + '</code></pre>';
    });

    // Headings: ###, ##, #
    text = text.replace(/^### (.*$)/gim, '<h3>$1</h3>');
    text = text.replace(/^## (.*$)/gim, '<h2>$1</h2>');
    text = text.replace(/^# (.*$)/gim, '<h1>$1</h1>');

    // Bold **text**
    text = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');

    // Italic *text*
    text = text.replace(/\*(.*?)\*/g, '<em>$1</em>');

    // Inline code `code`
    text = text.replace(/`([^`]+)`/g, '<code>$1</code>');

    // Unordered lists - item
    text = text.replace(/(^|\n)- (.*)/g, function(_, nl, item) {
        return nl + '<li>' + item + '</li>';
    });
    // wrap consecutive <li> into <ul>
    text = text.replace(/(<li>[\s\S]*?<\/li>)/g, function(match) {
        // if already wrapped, skip
        if (match.indexOf('<ul>') !== -1) return match;
        return '<ul>' + match + '</ul>';
    });

    // Convert double line breaks into paragraphs
    const parts = text.split(/\n\s*\n/);
    for (let i = 0; i < parts.length; i++) {
        // Skip if already block element
        if (!/^<(h1|h2|h3|ul|pre|blockquote)/.test(parts[i].trim())) {
            parts[i] = '<p>' + parts[i].replace(/\n/g, '<br>') + '</p>';
        }
    }
    return parts.join('\n');
}

// Expose to global for usage in other inline scripts
window.simpleMarkdownToHtml = simpleMarkdownToHtml;
