# components

The Blade views. This is the folder returned by `BladeComponents::path()`.

| Folder | What it holds |
|---|---|
| `jkc/` | **Public** components: the only ones your app includes |
| [`jkc-internal/`](jkc-internal/README.md) | Parts of the table and the filter bar: can change at any time |

## Name of a view

The folder must be a **view path** of the engine, next to your own views. Names use dots:

```php
// BladeOne
$blade = new BladeOne([$myViews, BladeComponents::path()], $cache);

// Laravel, in a service provider
View::addLocation(BladeComponents::path());
```

```blade
@include('jkc.feedbacks.alert', ['message' => 'Saved'])
```

Do not write `jkc::forms.textarea`: BladeOne throws "Template not found". The views include each other with the dot names,
so a Laravel namespace would not be enough either.

## All the public views

| View | Needs | Documentation |
|---|---|---|
| `jkc.accordions.accordion` | Alpine + collapse | [Accordions](../src/Components/Accordions/README.md) |
| `jkc.cards.card` | – | [Cards](../src/Components/Cards/README.md) |
| `jkc.charts.apex` | Alpine, ApexCharts | [Charts](../src/Components/Charts/README.md) |
| `jkc.dropdowns.dropdown` | Alpine | [Dropdowns](../src/Components/Dropdowns/README.md) |
| `jkc.feedbacks.alert`, `.notification`, `.toast` | Alpine | [Feedbacks](../src/Components/Feedbacks/README.md) |
| `jkc.feedbacks.loader` | htmx | [Feedbacks](../src/Components/Feedbacks/README.md) |
| `jkc.filters.bar`, `.pager` | Alpine, `jkc-filters`, Bootstrap Icons | [Filters](../src/Components/Filters/README.md) |
| `jkc.forms.form` and the fields | Alpine (Quill for the editor) | [Forms](../src/Components/Forms/README.md) |
| `jkc.lists.list` | – | [Lists](../src/Components/Lists/README.md) |
| `jkc.media.carousel` | Alpine, Swiper | [Media](../src/Components/Media/README.md) |
| `jkc.modals.modal`, `jkc.overlays.offcanvas` | Alpine | [Overlays](../src/Components/Overlays/README.md) |
| `jkc.navigations.breadcrumb`, `.pagination` | – | [Navigation](../src/Components/Navigation/README.md) |
| `jkc.sidebars.sidebar` | Alpine + collapse, Boxicons | below |
| `jkc.switches.theme` | Alpine (+ persist) | [Theme](../src/Components/Theme/README.md) |
| `jkc.tables.table` | Alpine, `jkc-table` | [Tables](../src/Components/Tables/README.md) |
| `jkc.tabs.tab` | Alpine | [Navigation](../src/Components/Navigation/README.md) |

## Sidebar

The only component without a PHP class. It needs a parent with `sidebarIsOpen`:

```blade
<div x-data="{ sidebarIsOpen: false }">
    @include('jkc.sidebars.sidebar', [
        'logo'  => 'My<b>App</b>',
        'items' => [
            ['heading' => 'Shop'],
            ['label' => 'Home', 'href' => '/admin', 'icon' => 'bx bx-home'],
            ['label' => 'Products', 'icon' => 'bx bx-box', 'children' => [['label' => 'All', 'href' => '/admin/products', 'badge' => '12']]],
        ],
    ])
</div>
```

Props: `items`, `logo` (**raw HTML**), `search` (`true`), `searchLabel`, `navLabel`, `homeHref` (`/`), `id` (`sidebar`).
The active link is the one equal to the current URL path, or the one with `'active' => true`.
The `current` prop of the file comment is ignored today: the view always reads the URL.

## Rules for a view

- The page's variables are visible in the view (`@include` shares them): read **every** prop with `??`.
- No logic in the view: questions go to the config class, CSS classes to the `…Styles` class.
- Print with `{{ }}`. Use `{!! !!}` only for slots and values documented as **raw HTML**.
- Names of events start with `jkc-`; events sent **by** a component start with `jkc-on-` (older ones, like
  `jkc-table-view` and `jkc-alert-close`, do not).
- Add `[x-cloak] { display: none !important; }` to your CSS, or hidden parts flash when the page loads.
