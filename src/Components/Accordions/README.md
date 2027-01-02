# Accordions

Panels that open and close. View: `jkc.accordions.accordion`. Needs Alpine.js and its **collapse** plugin.

```blade
@include('jkc.accordions.accordion', [
    'type'  => 'plus',
    'items' => [
        ['title' => 'Delivery', 'content' => '<p>3 to 5 days.</p>', 'expanded' => true],
        ['title' => 'Returns',  'content' => '<p>30 days.</p>'],
    ],
])
```

## Props

| Prop | Default | Values |
|---|---|---|
| `id` | random | Used for the `aria` ids |
| `type` | `default` | `default`, `flush`, `always-open`, `icon`, `plus`, `arrow`, `left-icon`, `custom`, `nested` |
| `color` | `primary` | `primary`, `secondary`, `success`, `danger`, `warning`, `info`, `light`, `dark` |
| `multiple` | `false` | Several panels open at once (always `true` with `always-open`) |
| `flush` | `false` | View only: shortcut for `type => 'flush'` |
| `items` | `[]` | See below |

Item: `title`, `content` (**raw HTML**), `icon` (**raw HTML**), `disabled`, `expanded`, `color`, `nested` (list of items).

## Classes

| Class | Job |
|---|---|
| `Accordion` | Cleans the items, decides which panels start open (`expanded()`) |
| `AccordionStyles` | Classes per type and color |

Rules:

- Without `multiple`, only the **first** item with `expanded` starts open.
- A disabled item never starts open.
- `toArray()` returns the Alpine state only: `id`, `multiple`, `expanded`, `disabled`.

Depends on `Component`.
