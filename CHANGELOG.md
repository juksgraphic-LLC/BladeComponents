# Changelog

All notable changes to `BladeComponents` will be documented in this file.

## v1.4.1 - 2027-01-01

### Added

- Documentation: a `README.md` in every folder (props, events, classes, rules) and `architecture.docx`, the full guide.

### Fixed

- README: view names use dots (`jkc.forms.textarea`). The `jkc::` form shown before is not found by BladeOne.

## v1.4.0 - 2026-12-29

### Added

- Textarea (Quill): `output` option. `'html'` submits clean HTML (real `<ul>` / `<ol>` lists, no editor markup)
  instead of the Delta. The default stays `'delta'`: without the option, nothing changes.
- Form: textarea fields pass `output` through `fieldParams()`.

## v1.3.0 - 2026-12-04

### Added

- Textarea (Quill): optional server image uploads with `uploadUrl`, `uploadField`, `maxImageSize`, `imageTypes`
  and `uploadHeaders`. Images from the toolbar, drop, paste and pasted HTML are uploaded and stored as URLs in
  the Delta instead of base64. Upload progress and errors are shown below the editor.
- Form: textarea fields pass the upload options through `fieldParams()`.

### Fixed

- Textarea (Quill): the Quill instance is kept out of Alpine reactivity, so selection calls no longer fail on
  a proxied editor.

