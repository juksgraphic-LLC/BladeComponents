# Juksgraphic Blade Components

[![Latest Version on Packagist](https://img.shields.io/packagist/v/juksgraphic/bladecomponents.svg?style=flat-square)](https://packagist.org/packages/juksgraphic/bladecomponents)
[![Total Downloads](https://img.shields.io/packagist/dt/juksgraphic/bladecomponents.svg?style=flat-square)](https://packagist.org/packages/juksgraphic/bladecomponents)
[![License](https://img.shields.io/packagist/l/juksgraphic/bladecomponents.svg?style=flat-square)](LICENSE.md)

**Juksgraphic Blade Components** is a robust, cross-framework UI component library built with Tailwind CSS, Alpine.js, and Penguin UI principles. It is engineered to work seamlessly in native Laravel applications or lightweight standalone PHP projects using BladeOne.

## Installation

You can install the package via Composer:


```bash
composer require juksgraphic/bladecomponents
```

## Setup

**1. Give the views to your Blade engine.**

```php
use Juksgraphic\BladeComponents\BladeComponents;

// BladeOne
$blade = new BladeOne([__DIR__.'/views', BladeComponents::path()], __DIR__.'/cache');

// Laravel, in a service provider
View::addLocation(BladeComponents::path());
```

**2. Add the theme to your Tailwind CSS 4 file.**

```css
@import "tailwindcss";
@import "../../vendor/juksgraphic/bladecomponents/resources/theme.css";
@source "../../vendor/juksgraphic/bladecomponents";

[x-cloak] { display: none !important; }
```

**3. Load the JavaScript** your components need, before `Alpine.start()`:

| For | Load |
|---|---|
| Almost everything | `alpinejs` |
| Accordion, sidebar | `@alpinejs/collapse` |
| Theme switch with `storageKey` | `@alpinejs/persist` |
| Table, filter bar, pager | `resources/js/jkc-table.js`, `resources/js/jkc-filters.js` and `BladeComponents::useBundledScripts()`; or nothing, the views then print the scripts themselves |
| Chart, carousel, editor | `window.ApexCharts`, `window.Swiper`, `window.Quill` |

## Usage

```blade
@include('jkc.feedbacks.alert', [
    'type' => 'success',
    'style' => 'left-border',
    'title' => 'System Operational',
    'message' => 'All components are successfully loaded.'
])
```

Every component, its view name and its documentation: [`components/README.md`](components/README.md).

Values documented as **raw HTML** (`message`, `content`, `icon`, `attrs`, slots...) are printed as is: escape what
comes from users.

## Project structure and docs

```
src/                 PHP classes: props, validation, CSS classes
components/jkc/      public Blade views
components/jkc-internal/   parts of the table and the filter bar
resources/           theme.css and the JavaScript sources
dist/                built JavaScript, for apps without a bundler
docs/                documentation site
tests/               Pest tests
architecture.docx    full guide: how it works, class by class
```

| To | Read |
|---|---|
| Use a component | [`src/Components`](src/Components/README.md), one README per family |
| Understand the code or add a component | [`src`](src/README.md), [`src/Components`](src/Components/README.md) |
| Work on the views | [`components`](components/README.md), [`components/jkc-internal`](components/jkc-internal/README.md) |
| Change the theme or the JavaScript | [`resources`](resources/README.md), [`resources/js`](resources/js/README.md) |
| Run the tests or the site | [`tests`](tests/README.md), [`docs`](docs/README.md) |

## Rich text editor: Delta or HTML

By default the Quill editor submits its Delta (JSON). To store HTML that a page can print directly, set `output`:

```blade
@include('jkc.forms.textarea', ['name' => 'content', 'useQuill' => true, 'output' => 'html'])
```

It also works in a form field array (`['type' => 'textarea', 'useQuill' => true, 'output' => 'html']`).

- **`'delta'` (default):** same behavior as before v1.4.0. Any unknown value falls back to it.
- **`'html'`:** real `<ul>` and `<ol>` lists, without the editor's own markup. An empty editor submits an empty string.
- Both read an existing value in either format, so a saved Delta can be edited and saved again as HTML.
- The browser can send any HTML: sanitize it on the server if the authors are not trusted.

## Rich text editor: image uploads

By default the Quill editor (`jkc.forms.textarea` with `useQuill`) stores images as base64 inside the content.
Give it an `uploadUrl` and every image goes to your server instead, and only its URL is kept in the Delta, at
the same position in the text:

```blade
@include('jkc.forms.textarea', [
    'name'          => 'content',
    'useQuill'      => true,
    'uploadUrl'     => '/admin/uploads/editor-image',
    'uploadHeaders' => ['X-CSRF-Token' => $csrfToken],
])
```

The same keys work in a form field array (`['type' => 'textarea', 'uploadUrl' => '...']`).

- **Covered:** the toolbar image button, dropped files, pasted files, and pasted HTML containing base64 `<img>`
  (copied from Word or a web page).
- **Request:** `POST multipart/form-data`, the file in the `image` field (`uploadField`), header
  `Accept: application/json`, cookies included.
- **Expected response:** `200` with `{"url": "/storage/editor/photo.jpg"}`. Any other answer shows its `error` or
  `message` below the editor, and a pasted base64 image is removed rather than kept.
- **Limits:** `maxImageSize` (bytes, default 5 MB, `0` = no limit) and `imageTypes` are checked in the browser
  before sending. Validate again on the server.
- Without `uploadUrl`, the editor behaves exactly as before.

## Testing

The package includes comprehensive test suites powered by Pest PHP:

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## Contributing

Please see [CONTRIBUTING](https://github.com/juksgraphic-LLC/BladeComponents/blob/main/CONTRIBUTING.md) for details.

## Security Vulnerabilities

Please review our [security policy](https://github.com/juksgraphic-LLC/BladeComponents/security/policy) on how to report security vulnerabilities.

## Credits

- [Kingsley Guillaume](https://github.com/juksgraphic-LLC)
- [All Contributors](../../contributors)

## License

The MIT License (MIT). Please see the [License File](LICENSE.md) for more information.
