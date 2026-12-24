# Summernote descriptions Implementation Plan

**Goal:** every admin description (incl. SEO) is a Summernote editor without limits, and renders correctly on the site.
**Architecture:** `App\Support\RichText` owns validation, normalising and output; the `RichHtml` cast sanitises on every model save;
`public/assets/js/admin-rich.js` turns each `textarea[data-rich]` into an editor.
**Spec:** docs/superpowers/specs/2026-12-22-summernote-descriptions-design.md

## Global Constraints
- Required fields stay required; an "empty" editor (`<p><br></p>`) counts as empty.
- Headings, titles, addresses, bullet lists, visitor forms and the focus keyword rule are unchanged.

## Review Focus
- Old plain text containing `&`, `<` or line breaks still displays as written.
- `<script>`, event handlers and `javascript:` links never reach a page, including from old rows.
- Meta description contains no tags and is escaped once.
- Text over 64 KB saves.
- A description inside a card that is itself a link renders as plain text (no nested links).

### Task 1: RichText + cast + migration
- `RichText::rule(bool $required): array`, `normalize(?string): ?string`, `html(?string): string`, `words(?string): string`, `text(?string): string`
- `App\Casts\RichHtml` on every description column; longText migration. Test: tests/Unit/RichTextTest.php
### Task 2: controllers
- Swap the length/character rules for `RichText::rule()`. Test: tests/Feature/RichDescriptionsTest.php
### Task 3: admin editor
- admin-rich.js + layout include; `data-rich` on every field; admin.js skips `data-rich` in its character checks.
### Task 4: public views + CSS
- `<div class="... rich">{!! RichText::html() !!}</div>`; meta tags and card previews use `RichText::text()`.
### Task 5: verify
- Test suite, every admin and public page over HTTP, and the editor in a real browser.
