/* Summernote editor for every description field: add data-rich to a <textarea> to use it.
   Rich.init(scope) starts editors on rows added later; Rich.set(el, value) changes the text from a script. */
const Rich = (() => {
    const TAGS = /<(p|br|strong|b|em|i|u|ul|ol|li|h[1-6]|blockquote|a|hr|div|span)(\s[^>]*)?\/?>/i;
    const ready = !!(window.jQuery && jQuery.fn.summernote); // editor files not loaded: fields stay plain text boxes
    const esc = s => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

    // text saved before the editor existed is plain text: show it as written
    function toHtml(v) {
        v = String(v ?? '').trim();
        return !v || TAGS.test(v) ? v : '<p>' + esc(v).replace(/\r\n|\r|\n/g, '<br>') + '</p>';
    }
    function hasText(html) {
        return new DOMParser().parseFromString(html, 'text/html').body.textContent.replace(/[\s\u00a0]+/g, '') !== '';
    }
    // the textarea always holds what will be submitted ('' when nothing is written)
    function sync(el, html) {
        const v = !hasText(html) ? '' : TAGS.test(html) ? html : '<p>' + html + '</p>';
        if (v === el.value) return;
        el.value = v;
        if (el.richError && v) showError(el, '');
        el.dispatchEvent(new Event('input', { bubbles: true }));
    }
    function showError(el, msg) {
        el.richError = msg;
        const box = el.closest('.rich-field') || el.parentElement;
        let err = box.querySelector(':scope > .field-error');
        if (!err) { err = document.createElement('small'); err.className = 'field-error'; box.appendChild(err); }
        err.textContent = msg;
        box.querySelector('.note-editor')?.classList.toggle('invalid', !!msg);
    }
    // a <label> around an editor would steal clicks from it, so the label becomes a plain box
    function unwrapLabel(el) {
        const label = el.closest('label');
        if (!label) return;
        const box = document.createElement('div'), title = document.createElement('span');
        box.className = 'rich-field'; title.className = 'rich-label';
        while (label.firstChild && label.firstChild !== el) title.appendChild(label.firstChild);
        title.textContent = title.textContent.trim();
        box.append(title, ...label.childNodes);
        label.replaceWith(box);
        el.richLabel = title.textContent.replace(/\s*\*$/, '');
    }
    function start(el) {
        if (el.richReady) return;
        el.richReady = true;
        unwrapLabel(el);
        const start = toHtml(el.value);
        el.value = start;
        jQuery(el).summernote({
            height: Math.max(110, (+el.getAttribute('rows') || 4) * 28), placeholder: el.placeholder,
            disableDragAndDrop: true, tabDisable: true, dialogsInBody: true,
            toolbar: [
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['para', ['ul', 'ol']],
                ['insert', ['link']],
                ['misc', ['undo', 'redo']],
            ],
            callbacks: {
                onChange(html) { sync(el, html); },
                onImageUpload() { /* pictures are not supported in descriptions */ },
            },
        });
        const area = el.nextElementSibling?.querySelector('.note-editable');
        if (area && el.richLabel) area.setAttribute('aria-label', el.richLabel);
    }
    function init(scope = document) {
        if (ready) scope.querySelectorAll('textarea[data-rich]').forEach(start);
    }
    function set(el, value) {
        const html = toHtml(value);
        if (!el.richReady) { el.value = ready ? html : (value ?? ''); return; }
        jQuery(el).summernote('code', html);
        sync(el, html);
        showError(el, '');
    }

    document.addEventListener('submit', e => {
        let first = null;
        e.target.querySelectorAll('textarea[data-rich]').forEach(el => {
            if (el.richReady) sync(el, jQuery(el).summernote('code'));
            const msg = el.required && !el.value.trim() ? (el.richLabel || 'Description') + ' is required.' : '';
            showError(el, msg);
            if (msg && !first) first = el;
        });
        if (!first) return;
        if (!e.defaultPrevented) (first.richReady ? first.nextElementSibling.querySelector('.note-editable') : first).focus();
        e.preventDefault();
    });

    init();
    return { init, set };
})();
