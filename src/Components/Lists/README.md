# Lists

A list of lines: links, badges, check boxes... View: `jkc.lists.list`.

```blade
@include('jkc.lists.list', [
    'type'   => 'link',
    'active' => 0,
    'items'  => [
        ['title' => 'Profile',  'href' => '/profile'],
        ['title' => 'Messages', 'href' => '/messages', 'badge' => '4', 'badgeColor' => 'danger'],
    ],
])
```

## Props

| Prop | Default | Values |
|---|---|---|
| `id` | random | |
| `type` | `default` | `default`, `flush`, `horizontal`, `link`, `button`, `custom`, `numbered`, `icon`, `checkbox`, `radio`, `badge`, `contextual`, `colored` |
| `color` | `primary` | `primary`, `secondary`, `success`, `danger`, `warning`, `info`, `light`, `dark` |
| `active` | `null` | Index of the active item (starts at 0) |
| `disabled` | `[]` | Indexes of the disabled items |
| `items` | `[]` | See below |
| `class`, `attrs` | `''` | `attrs` is **raw HTML** |

Item: `title`, `subtitle`, `content` (**raw HTML**), `icon` (**raw HTML**), `badge`, `badgeColor`, `color`, `avatar`, `action`,
`href`, `active`, `disabled`.

## Classes

| Class | Job |
|---|---|
| `ListGroup` | Cleans the items, adds `number` (starts at 1), removes dangerous links |
| `ListGroupStyles` | Classes per type, color and state |

Rules:

- `javascript:`, `data:` and `vbscript:` are removed from `href` and `avatar`.
- A disabled item always gets `href="#"`.

Depends on `Component`.
