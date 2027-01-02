# Cards

A box with an optional header, body and footer. View: `jkc.cards.card`.

```blade
@include('jkc.cards.card', ['title' => 'Sales', 'subtitle' => 'This month', 'body' => $html])

@component('jkc.cards.card', ['title' => 'Team'])
    @slot('headerAction') <button>Add</button> @endslot
    <p>The body.</p>
    @slot('footer') 4 members @endslot
@endcomponent
```

## Props

| Prop | Default | What it does |
|---|---|---|
| `title` | `null` | Header title. No title and no `headerAction` = no header |
| `subtitle` | `null` | Shown in the header only |
| `noPadding` | `false` | Removes the body padding (for a table or an image) |
| `class` | `''` | Extra classes on the box |
| `body` or the slot | `''` | **Raw HTML**. An empty body is not printed |
| `headerAction` | – | Slot, **raw HTML**, right side of the header |
| `footer` | – | Slot, **raw HTML** |

## Classes

| Class | Job |
|---|---|
| `Card` | Cleans the props, `hasHeader()`, `hasBody()`, `hasFooter()` |
| `CardStyles` | Classes of the container, header, body and footer |

Watch out: `@include` gives the view **every variable of the page**. A page with its own `$title` or `$footer` shows it in
the card unless you pass the key yourself (`'title' => null`). True for every component.

Depends on `Component`.
