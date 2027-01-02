# Dropdowns

A button that opens a menu. View: `jkc.dropdowns.dropdown`. Needs Alpine.js.

```blade
@include('jkc.dropdowns.dropdown', [
    'buttonText' => 'Actions',
    'align'      => 'end',
    'items'      => [
        ['type' => 'header', 'text' => 'Order'],
        ['text' => 'Edit',   'href' => '/orders/4/edit'],
        ['type' => 'divider'],
        ['text' => 'Delete', 'href' => '/orders/4/delete', 'color' => 'danger'],
    ],
])
```

## Props

| Prop | Default | Values |
|---|---|---|
| `id` | random | |
| `trigger` | `button` | `button`, `link`, `split` (button + arrow) |
| `color` | `primary` | `primary`, `secondary`, `success`, `danger`, `warning`, `info`, `light`, `dark` |
| `size` | `null` | `lg`, `sm` |
| `align` | `null` | `start`, `end`, `start-lg`, `end-lg`, `dropstart`, `dropend`, `dropup` |
| `autoClose` | `true` | Closes after a click: `inside` the menu, `outside` it, `true` = both, `false` = never |
| `darkMenu` | `false` | Dark menu |
| `buttonText` | `Dropdown` | |
| `buttonIcon` | arrow SVG | **Raw HTML** |
| `splitAction` | `null` (`#`) | Link of the main button with `split` |
| `header`, `text` | `null` | Text at the top of the menu |
| `menuClass` | `''` | Extra classes on the menu |
| `items` | `[]` | See below |

Item: `type` (`link`, `divider`, `header`, `text`, `form`), `text`, `href`, `icon` (**raw HTML**), `color`, `active`,
`disabled`, `content` (**raw HTML**, for `form`).

## Classes

| Class | Job |
|---|---|
| `Dropdown` | Cleans the props, `closesInside()`, `closesOutside()` |
| `DropdownStyles` | Classes of the trigger, the menu and each item |

`href` is **not** checked for `javascript:` links, unlike lists and breadcrumbs: never put a user value there unchecked.

Depends on `Component`.
