# Navigation

| Component | View |
|---|---|
| `BreadCrumb` | `jkc.navigations.breadcrumb` |
| `Pagination` | `jkc.navigations.pagination` |
| `Tabs` | `jkc.tabs.tab` |

## BreadCrumb

```blade
@include('jkc.navigations.breadcrumb', ['items' => [['label' => 'Home', 'url' => '/'], ['label' => 'Orders']]])
```

| Prop | Default | Values |
|---|---|---|
| `items` | `[]` | `label`, `url`, `icon` (**raw HTML**). The last one is the current page |
| `style` | `chevron` | `chevron`, `slash`, `bullet`, `background` |
| `class`, `attrs` | `''` | `attrs` is **raw HTML** |

Dangerous links become `#`.

## Pagination

Classic links, one page load per click. For a list loaded in JavaScript use [`Filters\Pagers`](../Filters/Pagers/README.md).

```blade
@include('jkc.navigations.pagination', ['total' => 120, 'current' => $page, 'perPage' => 15, 'baseUrl' => '/orders?page='])
```

| Prop | Default | What it does |
|---|---|---|
| `total`, `current`, `perPage` | `50`, `1`, `10` | Number of items, current page, items per page |
| `baseUrl` | `?page=` | The page number is added **at the end** |
| `window` | `1` | Pages shown on each side of the current one |
| `style` | `default` | `default`, `pill`, `bordered`, `minimal` |
| `prevLabel`, `nextLabel` | `Previous`, `Next` | |
| `class`, `attrs` | `''` | `attrs` is **raw HTML** |

`current` is kept between 1 and the last page. With one page or less, `hasPages()` is `false`.

## Tabs

Needs Alpine.js.

```blade
@include('jkc.tabs.tab', [
    'variant' => 'pills',
    'tabs'    => [
        ['label' => 'Details', 'content' => '<p>...</p>', 'active' => true],
        ['label' => 'Reviews', 'content' => $html, 'badge' => '12'],
    ],
])
```

| Prop | Default | Values |
|---|---|---|
| `id` | random | |
| `variant` | `default` | `default`, `pills`, `pills-justified`, `justified`, `vertical`, `card-header`, `card-footer`, `arrow`, `custom-tabs`, `custom-hover`, `custom-vertical`, `animation`, `border-top`, `border-top-justified`, `outline`, `custom`, `colored`, `light` |
| `color` | `primary` | `primary`, `secondary`, `success`, `danger`, `warning`, `info` |
| `tabs` | `[]` | `label`, `icon` and `content` (**raw HTML**), `badge`, `active`, `disabled` |
| `tabClass`, `contentClass` | `''` | Extra classes |

The content can also come from slots named by index: `@slot('slot_0')`, `@slot('slot_1')`...
The first tab that is `active` and not `disabled` is open, else the first one.

## Classes

Each config class has its `…Styles` class. All depend on `Component`.
