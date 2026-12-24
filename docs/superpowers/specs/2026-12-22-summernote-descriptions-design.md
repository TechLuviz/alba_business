# Summernote for all admin descriptions (approved 2026-12-22)

**Intent:** admins can write longer, formatted descriptions without the form rejecting them.

**Approach:** one shared editor setup (partial + JS) driven by a `data-rich` attribute, one shared rule/sanitiser on save,
one shared output helper. Rejected: copying the editor into each page (about 20 copies); admin-only change (public pages would show raw tags).

**In scope**
- Every section, banner, card and edit-panel description; three SEO descriptions (site SEO, program, article).
- About story paragraphs and quote, program about text, program format descriptions, Programs page points, article entry text.
- No min/max length, word limits or blocked characters on these fields. Required stays required.
- Length limits removed from the Content Section and policy pages.
- HTML is sanitised on save (HtmlSanitizer allow-list) and rendered formatted; old plain text still renders.
- Meta description tags and article card previews are plain text.
- Migration so long text fits every column.

**Unchanged:** headings, titles, addresses, bullet lists, visitor forms, focus keyword 100-150 word rule.
